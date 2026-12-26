<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Mlm_rules_model
 *
 * Implements configurable unilevel MLM business rules:
 * - Minimum purchase amount enforcement & qualification
 * - Member activation upon admin order/payment-proof approval
 * - Direct referral qualifying purchase commission (e.g. 5 qualifying direct referrals)
 * - Per-member cumulative earning cap (e.g. ₹10,00,000)
 * - Team-business rank system with per-member min purchase, qualifying count & period
 * - Monthly payout processing on the configured day of the month (default: 5th)
 */
class Mlm_rules_model extends CI_Model {
    private static $schemaReady = false;

    public function __construct() {
        parent::__construct();
        $this->ensureSchema();
    }

    /**
     * Ensure custom MLM tables and user columns exist.
     */
    public function ensureSchema() {
        if (self::$schemaReady) {
            return;
        }

        $this->db->query("
            CREATE TABLE IF NOT EXISTS `mlm_ranks` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `name` VARCHAR(191) NOT NULL,
                `min_member_purchase` DECIMAL(12,2) NOT NULL DEFAULT 10000.00,
                `qualifying_member_count` INT UNSIGNED NOT NULL DEFAULT 5,
                `team_business_target` DECIMAL(14,2) NOT NULL DEFAULT 50000.00,
                `qualification_days` INT UNSIGNED NOT NULL DEFAULT 30,
                `reward_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
                `reward_title` VARCHAR(191) NOT NULL DEFAULT '',
                `sort_order` INT NOT NULL DEFAULT 1,
                `status` TINYINT(1) NOT NULL DEFAULT 1,
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                KEY `idx_status_sort` (`status`, `sort_order`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $this->db->query("
            CREATE TABLE IF NOT EXISTS `mlm_rank_awards` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `rank_id` INT UNSIGNED NOT NULL,
                `user_id` INT UNSIGNED NOT NULL,
                `team_business` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
                `qualifying_members` INT UNSIGNED NOT NULL DEFAULT 0,
                `reward_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
                `wallet_id` INT UNSIGNED NOT NULL DEFAULT 0,
                `period_start` DATETIME NULL,
                `period_end` DATETIME NULL,
                `awarded_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uniq_rank_user` (`rank_id`, `user_id`),
                KEY `idx_user` (`user_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $this->db->query("
            CREATE TABLE IF NOT EXISTS `mlm_monthly_payouts` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `payout_month` VARCHAR(7) NOT NULL,
                `user_id` INT UNSIGNED NOT NULL,
                `amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
                `wallet_request_id` INT UNSIGNED NOT NULL DEFAULT 0,
                `wallet_ids` TEXT NULL,
                `status` VARCHAR(32) NOT NULL DEFAULT 'queued',
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uniq_month_user` (`payout_month`, `user_id`),
                KEY `idx_month` (`payout_month`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $this->db->query("
            CREATE TABLE IF NOT EXISTS `mlm_admin_funds` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
                `note` VARCHAR(255) NOT NULL DEFAULT '',
                `created_by` INT UNSIGNED NOT NULL DEFAULT 1,
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $fundCnt = (int)($this->db->query("SELECT COUNT(*) AS cnt FROM `mlm_admin_funds`")->row_array()['cnt'] ?? 0);
        if ($fundCnt === 0) {
            $this->db->insert('mlm_admin_funds', [
                'amount'     => 75000.00,
                'note'       => 'Initial Admin Wallet Fund',
                'created_by' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        $colActive = $this->db->query("SHOW COLUMNS FROM `users` LIKE 'is_mlm_active'")->row_array();
        if (empty($colActive)) {
            $this->db->query("ALTER TABLE `users` ADD COLUMN `is_mlm_active` TINYINT(1) NOT NULL DEFAULT 0");
        }

        $colRefCode = $this->db->query("SHOW COLUMNS FROM `users` LIKE 'referral_code'")->row_array();
        if (empty($colRefCode)) {
            $this->db->query("ALTER TABLE `users` ADD COLUMN `referral_code` VARCHAR(64) NULL DEFAULT NULL");
        }

        // Unify legacy client rows into user rows so all members/customers live in Users List
        $this->db->query("UPDATE `users` SET `type` = 'user' WHERE `type` = 'client'");

        self::$schemaReady = true;
    }

    /**
     * Default business rule settings merged with saved DB settings.
     */
    public function getSettings() {
        $defaults = [
            'enabled'                           => 1,
            'min_purchase_amount'               => 1000,
            'enforce_min_purchase_checkout'     => 1,
            'activate_member_on_order_approval' => 1,
            'direct_referral_target'            => 5,
            'direct_referral_bonus'             => 500,
            'max_earning_limit'                 => 1000000,
            'monthly_payout_enabled'            => 1,
            'monthly_payout_day'                => 5,
            'rank_system_enabled'               => 1,
            'upi_only_checkout'                 => 1,
            'upi_id'                            => 'nooryak@upi',
            'upi_name'                          => 'Nooryak Network',
        ];

        $row = $this->db->get_where('setting', [
            'setting_type' => 'mlm_business_rules',
            'setting_key'  => 'config'
        ])->row_array();

        if (!empty($row['setting_value'])) {
            $saved = json_decode($row['setting_value'], true);
            if (is_array($saved)) {
                return array_merge($defaults, $saved);
            }
        }

        return $defaults;
    }

    /**
     * Save business rule settings.
     */
    public function saveSettings($post) {
        $current = $this->getSettings();
        $clean = [
            'enabled'                           => !empty($post['enabled']) ? 1 : 0,
            'min_purchase_amount'               => max(0, round((float)($post['min_purchase_amount'] ?? $current['min_purchase_amount']), 2)),
            'enforce_min_purchase_checkout'     => !empty($post['enforce_min_purchase_checkout']) ? 1 : 0,
            'activate_member_on_order_approval' => !empty($post['activate_member_on_order_approval']) ? 1 : 0,
            'direct_referral_target'            => max(1, (int)($post['direct_referral_target'] ?? $current['direct_referral_target'])),
            'direct_referral_bonus'             => max(0, round((float)($post['direct_referral_bonus'] ?? $current['direct_referral_bonus']), 2)),
            'max_earning_limit'                 => max(0, round((float)($post['max_earning_limit'] ?? $current['max_earning_limit']), 2)),
            'monthly_payout_enabled'            => !empty($post['monthly_payout_enabled']) ? 1 : 0,
            'monthly_payout_day'                => min(28, max(1, (int)($post['monthly_payout_day'] ?? $current['monthly_payout_day']))),
            'rank_system_enabled'               => !empty($post['rank_system_enabled']) ? 1 : 0,
            'upi_only_checkout'                 => !empty($post['upi_only_checkout']) ? 1 : 0,
            'upi_id'                            => trim((string)($post['upi_id'] ?? $current['upi_id'])),
            'upi_name'                          => trim((string)($post['upi_name'] ?? $current['upi_name'])),
        ];

        $exists = $this->db->get_where('setting', [
            'setting_type' => 'mlm_business_rules',
            'setting_key'  => 'config'
        ])->row_array();

        $payload = [
            'setting_type'  => 'mlm_business_rules',
            'setting_key'   => 'config',
            'setting_value' => json_encode($clean),
            'setting_is_default' => 0,
        ];

        if ($exists) {
            $this->db->where('setting_id', $exists['setting_id'])->update('setting', ['setting_value' => $payload['setting_value']]);
        } else {
            $this->db->insert('setting', $payload);
        }

        return $clean;
    }

    /**
     * Resolve a referral code (custom referral_code, username, base64 ID, or numeric ID) to user ID.
     */
    public function resolveReferralCode($code) {
        $code = trim((string)$code);
        if ($code === '') {
            return 0;
        }

        $row = $this->db->query(
            "SELECT id FROM users WHERE (referral_code = ? OR username = ?) AND type IN ('user', 'client') LIMIT 1",
            [$code, $code]
        )->row_array();
        if (!empty($row['id'])) {
            return (int)$row['id'];
        }

        $decoded = base64_decode($code, true);
        if ($decoded !== false && ctype_digit((string)$decoded)) {
            $row = $this->db->query(
                "SELECT id FROM users WHERE id = ? AND type IN ('user', 'client') LIMIT 1",
                [(int)$decoded]
            )->row_array();
            if (!empty($row['id'])) {
                return (int)$row['id'];
            }
        }

        if (ctype_digit($code)) {
            $row = $this->db->query(
                "SELECT id FROM users WHERE id = ? AND type IN ('user', 'client') LIMIT 1",
                [(int)$code]
            )->row_array();
            if (!empty($row['id'])) {
                return (int)$row['id'];
            }
        }

        return 0;
    }

    /**
     * Ensure a user has a unique human-readable referral code.
     */
    public function ensureUserReferralCode($userId) {
        $userId = (int)$userId;
        if ($userId <= 0) {
            return '';
        }

        $user = $this->db->select('id, referral_code, username')->get_where('users', ['id' => $userId])->row_array();
        if (!$user) {
            return '';
        }

        if (!empty($user['referral_code'])) {
            return $user['referral_code'];
        }

        $code = 'REF' . str_pad((string)$userId, 5, '0', STR_PAD_LEFT);
        $this->db->where('id', $userId)->update('users', ['referral_code' => $code]);
        return $code;
    }

    /**
     * Total cumulative positive earnings for a member across wallet transactions.
     */
    public function getUserTotalEarnings($userId) {
        $userId = (int)$userId;
        if ($userId <= 0) {
            return 0.0;
        }

        $row = $this->db->query(
            "SELECT COALESCE(SUM(amount), 0) AS total_earned
             FROM wallet
             WHERE user_id = ? AND amount > 0 AND status IN (0, 1, 2, 3)",
            [$userId]
        )->row_array();

        return round((float)($row['total_earned'] ?? 0), 2);
    }

    /**
     * Determine whether minimum purchase enforcement applies to a user at checkout.
     * Required only for first-time / unactivated buyers; optional for already-active members.
     */
    public function isMinPurchaseRequiredForUser($userId = 0) {
        $settings = $this->getSettings();
        if (empty($settings['enabled']) || empty($settings['enforce_min_purchase_checkout']) || (float)$settings['min_purchase_amount'] <= 0) {
            return false;
        }

        $userId = (int)$userId;
        if ($userId <= 0) {
            return true;
        }

        $user = $this->db->select('is_mlm_active')->get_where('users', ['id' => $userId])->row_array();
        if (!empty($user['is_mlm_active'])) {
            return false;
        }

        $approvedQualifying = $this->db->query(
            "SELECT id FROM `order` WHERE user_id = ? AND status = 1 AND total >= ? LIMIT 1",
            [$userId, (float)$settings['min_purchase_amount']]
        )->row_array();

        return empty($approvedQualifying);
    }

    /**
     * Enforce the configured maximum earning limit (e.g. ₹10,00,000) per member.
     * Returns the allowed amount (0 if limit already reached).
     */
    public function applyEarningCap($userId, $amount) {
        $userId = (int)$userId;
        $amount = round((float)$amount, 2);

        if ($userId <= 1 || $amount <= 0) {
            return $amount;
        }

        $settings = $this->getSettings();
        if (empty($settings['enabled'])) {
            return $amount;
        }

        $cap = (float)$settings['max_earning_limit'];
        if ($cap <= 0) {
            return $amount;
        }

        $earned = $this->getUserTotalEarnings($userId);
        $remaining = round($cap - $earned, 2);
        if ($remaining <= 0) {
            return 0.0;
        }

        return min($amount, $remaining);
    }

    /**
     * Activate a customer/user as an active MLM member after admin order/proof approval.
     */
    public function activateMember($userId) {
        $userId = (int)$userId;
        if ($userId <= 1) {
            return false;
        }

        $user = $this->db->get_where('users', ['id' => $userId])->row_array();
        if (!$user) {
            return false;
        }

        $update = [
            'is_mlm_active' => 1,
            'reg_approved'  => 1,
            'status'        => 1,
        ];

        if ($user['type'] === 'client') {
            $update['type'] = 'user';
        }

        $this->db->where('id', $userId)->update('users', $update);
        $this->ensureUserReferralCode($userId);

        return true;
    }

    /**
     * Hook called when an order is approved/completed (status = 1).
     */
    public function onOrderApproved($orderId) {
        $orderId = (int)$orderId;
        if ($orderId <= 0) {
            return;
        }

        $settings = $this->getSettings();
        if (empty($settings['enabled'])) {
            return;
        }

        $order = $this->db->query("SELECT id, user_id, total, status FROM `order` WHERE id = ? LIMIT 1", [$orderId])->row_array();
        if (!$order || (int)$order['status'] !== 1 || (int)$order['user_id'] <= 0) {
            return;
        }

        $buyerId = (int)$order['user_id'];
        $minPurchase = (float)$settings['min_purchase_amount'];

        if (!empty($settings['activate_member_on_order_approval'])) {
            if ($minPurchase <= 0 || (float)$order['total'] >= $minPurchase) {
                $this->activateMember($buyerId);
            }
        }

        $this->evaluateDirectReferralQualifyingCommission($buyerId);

        if (!empty($settings['rank_system_enabled'])) {
            $this->evaluateRanksForUplines($buyerId);
        }
    }

    /**
     * Award direct referral bonus when a referrer reaches the configured number of
     * direct referrals who have each made a qualifying purchase (>= min_purchase_amount).
     */
    public function evaluateDirectReferralQualifyingCommission($buyerId) {
        $settings = $this->getSettings();
        if (empty($settings['enabled'])) {
            return 0;
        }

        $target = (int)$settings['direct_referral_target'];
        $bonus = (float)$settings['direct_referral_bonus'];
        $minPurchase = (float)$settings['min_purchase_amount'];

        if ($target <= 0 || $bonus <= 0) {
            return 0;
        }

        $buyer = $this->db->select('id, refid')->get_where('users', ['id' => (int)$buyerId])->row_array();
        if (!$buyer || (int)$buyer['refid'] <= 1) {
            return 0;
        }

        $referrerId = (int)$buyer['refid'];
        $qualifyingCount = $this->getQualifyingDirectReferralCount($referrerId, $minPurchase);

        if ($qualifyingCount < $target) {
            return 0;
        }

        $alreadyAwarded = $this->db->query(
            "SELECT id FROM wallet WHERE user_id = ? AND type IN ('direct_referral_qualifying_bonus', 'direct_referral_qualifying_bon') LIMIT 1",
            [$referrerId]
        )->row_array();

        if ($alreadyAwarded) {
            return 0;
        }

        $cappedAmount = $this->applyEarningCap($referrerId, $bonus);
        if ($cappedAmount <= 0) {
            return 0;
        }

        $this->db->insert('wallet', [
            'status'         => 1,
            'user_id'        => $referrerId,
            'from_user_id'   => (int)$buyerId,
            'amount'         => $cappedAmount,
            'comment'        => "Direct Referral Qualifying Bonus ({$qualifyingCount}/{$target} direct referrals with qualifying purchase)",
            'type'           => 'direct_referral_qualifying_bonus',
            'reference_id'   => $target,
            'reference_id_2' => $qualifyingCount,
            'comm_from'      => 'store',
            'group_id'       => 'drq_' . $referrerId . '_' . time(),
            'created_at'     => date('Y-m-d H:i:s'),
        ]);

        return (int)$this->db->insert_id();
    }

    /**
     * Count direct referrals of $referrerId who have at least one approved order >= $minPurchase.
     */
    public function getQualifyingDirectReferralCount($referrerId, $minPurchase = 0) {
        $sql = "
            SELECT COUNT(DISTINCT u.id) AS cnt
            FROM users u
            INNER JOIN `order` o ON o.user_id = u.id
            WHERE u.refid = ?
              AND o.status = 1
              AND o.total >= ?
        ";
        $row = $this->db->query($sql, [(int)$referrerId, (float)$minPurchase])->row_array();
        return (int)($row['cnt'] ?? 0);
    }

    /**
     * Get all downline user IDs up to 10 levels deep.
     */
    public function getDownlineUserIds($userId, $maxDepth = 10) {
        $allIds = [];
        $frontier = [(int)$userId];

        for ($depth = 1; $depth <= $maxDepth && !empty($frontier); $depth++) {
            $placeholders = implode(',', array_fill(0, count($frontier), '?'));
            $rows = $this->db->query(
                "SELECT id FROM users WHERE refid IN ({$placeholders})",
                $frontier
            )->result_array();

            $nextFrontier = [];
            foreach ($rows as $r) {
                $id = (int)$r['id'];
                if ($id > 0 && !in_array($id, $allIds, true) && $id !== (int)$userId) {
                    $allIds[] = $id;
                    $nextFrontier[] = $id;
                }
            }
            $frontier = $nextFrontier;
        }

        return $allIds;
    }

    /**
     * Calculate team business and qualifying member count for a user within a qualification period.
     */
    public function getTeamRankMetrics($userId, $minMemberPurchase, $qualificationDays = 30) {
        $downlineIds = $this->getDownlineUserIds((int)$userId, 10);
        if (empty($downlineIds)) {
            return [
                'team_business'      => 0.0,
                'qualifying_members' => 0,
                'downline_count'     => 0,
                'period_start'       => $qualificationDays > 0 ? date('Y-m-d H:i:s', strtotime("-{$qualificationDays} days")) : null,
                'period_end'         => date('Y-m-d H:i:s'),
            ];
        }

        $periodEnd = date('Y-m-d H:i:s');
        $periodStart = $qualificationDays > 0 ? date('Y-m-d H:i:s', strtotime("-{$qualificationDays} days")) : null;

        $placeholders = implode(',', array_fill(0, count($downlineIds), '?'));
        $params = $downlineIds;
        $dateSql = '';
        if ($periodStart !== null) {
            $dateSql = ' AND created_at >= ? AND created_at <= ?';
            $params[] = $periodStart;
            $params[] = $periodEnd;
        }

        $rows = $this->db->query(
            "SELECT user_id, COALESCE(SUM(total), 0) AS member_total
             FROM `order`
             WHERE user_id IN ({$placeholders})
               AND status = 1
               {$dateSql}
             GROUP BY user_id",
            $params
        )->result_array();

        $teamBusiness = 0.0;
        $qualifyingMembers = 0;
        foreach ($rows as $r) {
            $memberTotal = (float)$r['member_total'];
            $teamBusiness += $memberTotal;
            if ($memberTotal >= (float)$minMemberPurchase) {
                $qualifyingMembers++;
            }
        }

        return [
            'team_business'      => round($teamBusiness, 2),
            'qualifying_members' => $qualifyingMembers,
            'downline_count'     => count($downlineIds),
            'period_start'       => $periodStart,
            'period_end'         => $periodEnd,
        ];
    }

    /**
     * Evaluate ranks for up to 10 upline levels above a buyer.
     */
    public function evaluateRanksForUplines($buyerId) {
        $awarded = 0;
        $currentId = (int)$buyerId;
        $visited = [];

        for ($i = 0; $i < 10; $i++) {
            $row = $this->db->select('refid')->get_where('users', ['id' => $currentId])->row_array();
            $uplineId = (int)($row['refid'] ?? 0);
            if ($uplineId <= 1 || in_array($uplineId, $visited, true)) {
                break;
            }
            $visited[] = $uplineId;
            $awarded += $this->evaluateRanksForUser($uplineId);
            $currentId = $uplineId;
        }

        return $awarded;
    }

    /**
     * Evaluate all active ranks for a single user and award any newly qualified ranks.
     */
    public function evaluateRanksForUser($userId) {
        $userId = (int)$userId;
        if ($userId <= 1) {
            return 0;
        }

        $settings = $this->getSettings();
        if (empty($settings['enabled']) || empty($settings['rank_system_enabled'])) {
            return 0;
        }

        $ranks = $this->getRanks(true);
        if (empty($ranks)) {
            return 0;
        }

        $awarded = 0;
        foreach ($ranks as $rank) {
            $exists = $this->db->get_where('mlm_rank_awards', [
                'rank_id' => (int)$rank['id'],
                'user_id' => $userId,
            ])->row_array();
            if ($exists) {
                continue;
            }

            $metrics = $this->getTeamRankMetrics(
                $userId,
                (float)$rank['min_member_purchase'],
                (int)$rank['qualification_days']
            );

            if (
                $metrics['qualifying_members'] >= (int)$rank['qualifying_member_count'] &&
                $metrics['team_business'] >= (float)$rank['team_business_target']
            ) {
                $rewardAmount = $this->applyEarningCap($userId, (float)$rank['reward_amount']);
                $walletId = 0;

                if ($rewardAmount > 0) {
                    $this->db->insert('wallet', [
                        'status'         => 1,
                        'user_id'        => $userId,
                        'amount'         => $rewardAmount,
                        'comment'        => "Rank Reward: {$rank['name']} (Team Business: {$metrics['team_business']}, Qualifying Members: {$metrics['qualifying_members']})",
                        'type'           => 'mlm_rank_reward',
                        'reference_id'   => (int)$rank['id'],
                        'reference_id_2' => $metrics['qualifying_members'],
                        'comm_from'      => 'store',
                        'group_id'       => 'rank_' . $rank['id'] . '_' . $userId . '_' . time(),
                        'created_at'     => date('Y-m-d H:i:s'),
                    ]);
                    $walletId = (int)$this->db->insert_id();
                }

                $this->db->insert('mlm_rank_awards', [
                    'rank_id'            => (int)$rank['id'],
                    'user_id'            => $userId,
                    'team_business'      => $metrics['team_business'],
                    'qualifying_members' => $metrics['qualifying_members'],
                    'reward_amount'      => $rewardAmount,
                    'wallet_id'          => $walletId,
                    'period_start'       => $metrics['period_start'],
                    'period_end'         => $metrics['period_end'],
                    'awarded_at'         => date('Y-m-d H:i:s'),
                ]);

                $awarded++;
            }
        }

        return $awarded;
    }

    /**
     * Rank CRUD helpers.
     */
    public function getRanks($onlyActive = false) {
        if ($onlyActive) {
            $this->db->where('status', 1);
        }
        return $this->db->order_by('sort_order', 'ASC')
            ->order_by('team_business_target', 'ASC')
            ->order_by('id', 'ASC')
            ->get('mlm_ranks')
            ->result_array();
    }

    public function getRank($id) {
        return $this->db->get_where('mlm_ranks', ['id' => (int)$id])->row_array();
    }

    public function saveRank($data, $id = 0) {
        $payload = [
            'name'                    => trim((string)($data['name'] ?? '')),
            'min_member_purchase'     => max(0, round((float)($data['min_member_purchase'] ?? 10000), 2)),
            'qualifying_member_count' => max(1, (int)($data['qualifying_member_count'] ?? 5)),
            'team_business_target'    => max(0, round((float)($data['team_business_target'] ?? 50000), 2)),
            'qualification_days'      => max(1, (int)($data['qualification_days'] ?? 30)),
            'reward_amount'           => max(0, round((float)($data['reward_amount'] ?? 0), 2)),
            'reward_title'            => trim((string)($data['reward_title'] ?? '')),
            'sort_order'              => max(1, (int)($data['sort_order'] ?? 1)),
            'status'                  => isset($data['status']) && (int)$data['status'] === 1 ? 1 : 0,
        ];

        if ((int)$id > 0) {
            $this->db->where('id', (int)$id)->update('mlm_ranks', $payload);
            return (int)$id;
        }

        $this->db->insert('mlm_ranks', $payload);
        return (int)$this->db->insert_id();
    }

    public function toggleRank($id) {
        $rank = $this->getRank($id);
        if (!$rank) {
            return false;
        }
        $next = ((int)$rank['status'] === 1) ? 0 : 1;
        $this->db->where('id', (int)$id)->update('mlm_ranks', ['status' => $next]);
        return true;
    }

    public function deleteRank($id) {
        $this->db->where('id', (int)$id)->delete('mlm_ranks');
        return $this->db->affected_rows() > 0;
    }

    /**
     * Run monthly payout on the configured day (default: 5th of every month).
     * Creates wallet_requests + mlm_monthly_payouts idempotently per user per month.
     */
    public function runMonthlyPayout($force = false) {
        $settings = $this->getSettings();
        if (empty($settings['enabled']) || empty($settings['monthly_payout_enabled'])) {
            return ['status' => false, 'message' => 'Monthly payout is disabled in settings.', 'processed' => 0];
        }

        $payoutDay = (int)$settings['monthly_payout_day'];
        $todayDay = (int)date('j');
        if (!$force && $todayDay !== $payoutDay) {
            return ['status' => false, 'message' => "Today (day {$todayDay}) is not the configured payout day ({$payoutDay}).", 'processed' => 0];
        }

        $payoutMonth = date('Y-m');
        $rows = $this->db->query(
            "SELECT w.id, w.user_id, w.amount, u.primary_payment_method
             FROM wallet w
             INNER JOIN users u ON u.id = w.user_id
             WHERE w.status = 1
               AND w.parent_id = 0
               AND w.amount != 0
               AND w.user_id > 1
             ORDER BY w.user_id ASC, w.id ASC"
        )->result_array();

        if (empty($rows)) {
            return ['status' => true, 'message' => 'No eligible approved wallet balances found.', 'processed' => 0];
        }

        $grouped = [];
        foreach ($rows as $r) {
            $uid = (int)$r['user_id'];
            if (!isset($grouped[$uid])) {
                $grouped[$uid] = [
                    'ids'     => [],
                    'total'   => 0.0,
                    'method'  => $r['primary_payment_method'] ?: 'bank_transfer',
                ];
            }
            $grouped[$uid]['ids'][] = (int)$r['id'];
            $grouped[$uid]['total'] += (float)$r['amount'];
        }

        $this->load->model('Wallet_model');
        $processed = 0;

        foreach ($grouped as $uid => $info) {
            $alreadyPaid = $this->db->get_where('mlm_monthly_payouts', [
                'payout_month' => $payoutMonth,
                'user_id'      => $uid,
            ])->row_array();
            if ($alreadyPaid) {
                continue;
            }

            $totalAmount = round($info['total'], 2);
            if ($totalAmount <= 0) {
                continue;
            }

            $idsCsv = implode(',', $info['ids']);
            $pmSettings = [];
            if ($info['method'] === 'bank_transfer') {
                $pd = $this->db->query(
                    "SELECT * FROM payment_detail WHERE payment_created_by = ? ORDER BY payment_id DESC LIMIT 1",
                    [$uid]
                )->row_array();
                if ($pd) {
                    $pmSettings = [
                        'account_name'   => $pd['payment_account_name'] ?? '',
                        'account_number' => $pd['payment_account_number'] ?? '',
                        'bank_name'      => $pd['payment_bank_name'] ?? '',
                        'ifsc_code'      => $pd['payment_ifsc_code'] ?? '',
                    ];
                }
            } elseif ($info['method'] === 'paypal') {
                $pp = $this->db->query(
                    "SELECT paypal_email FROM paypal_accounts WHERE user_id = ? ORDER BY id DESC LIMIT 1",
                    [$uid]
                )->row_array();
                if ($pp) {
                    $pmSettings = ['paypal_email' => $pp['paypal_email'] ?? ''];
                }
            } else {
                $this->load->model('Payment_details_model');
                $pmSettings = $this->Payment_details_model->getUserPaymentData($uid, $info['method']);
                if (!is_array($pmSettings)) {
                    $pmSettings = [];
                }
            }

            $this->db->query("UPDATE wallet SET wv = 'V2', status = 2 WHERE id IN ({$idsCsv})");

            $this->db->insert('wallet_requests', [
                'tran_ids'      => $idsCsv,
                'status'        => 0,
                'user_id'       => $uid,
                'total'         => $totalAmount,
                'prefer_method' => $info['method'],
                'settings'      => json_encode($pmSettings),
                'created_at'    => date('Y-m-d H:i:s'),
            ]);
            $reqId = (int)$this->db->insert_id();

            $this->db->insert('wallet_requests_history', [
                'created_at' => date('Y-m-d H:i:s'),
                'req_id'     => $reqId,
                'status'     => 0,
                'comment'    => "Monthly payout ({$payoutMonth}, day {$payoutDay})",
            ]);

            $this->db->insert('mlm_monthly_payouts', [
                'payout_month'      => $payoutMonth,
                'user_id'           => $uid,
                'amount'            => $totalAmount,
                'wallet_request_id' => $reqId,
                'wallet_ids'        => $idsCsv,
                'status'            => 'queued',
                'created_at'        => date('Y-m-d H:i:s'),
            ]);

            $processed++;
        }

        return ['status' => true, 'message' => "Monthly payout processed for {$processed} member(s).", 'processed' => $processed];
    }

    /**
     * Member dashboard summary data.
     */
    public function getMemberDashboardSummary($userId) {
        $userId = (int)$userId;
        $settings = $this->getSettings();
        $refCode = $this->ensureUserReferralCode($userId);

        $totalEarned = $this->getUserTotalEarnings($userId);
        $cap = (float)$settings['max_earning_limit'];
        $capPercent = $cap > 0 ? min(100, round(($totalEarned / $cap) * 100, 2)) : 0;

        $directCount = (int)($this->db->query(
            "SELECT COUNT(*) AS cnt FROM users WHERE refid = ?",
            [$userId]
        )->row_array()['cnt'] ?? 0);

        $qualifyingDirectCount = $this->getQualifyingDirectReferralCount($userId, (float)$settings['min_purchase_amount']);

        $levelCommissions = $this->db->query(
            "SELECT COALESCE(SUM(amount), 0) AS total
             FROM wallet
             WHERE user_id = ? AND type = 'refer_sale_commission' AND status IN (0,1,2,3)",
            [$userId]
        )->row_array()['total'] ?? 0;

        $ranks = $this->getRanks(true);
        $awardedRanks = $this->db->query(
            "SELECT ra.*, r.name AS rank_name, r.reward_title
             FROM mlm_rank_awards ra
             INNER JOIN mlm_ranks r ON r.id = ra.rank_id
             WHERE ra.user_id = ?
             ORDER BY ra.awarded_at DESC",
            [$userId]
        )->result_array();

        $awardedIds = array_column($awardedRanks, 'rank_id');
        $nextRank = null;
        $nextRankMetrics = null;
        foreach ($ranks as $r) {
            if (!in_array((int)$r['id'], array_map('intval', $awardedIds), true)) {
                $nextRank = $r;
                $nextRankMetrics = $this->getTeamRankMetrics($userId, (float)$r['min_member_purchase'], (int)$r['qualification_days']);
                break;
            }
        }

        $payouts = $this->db->query(
            "SELECT mp.*, wr.status AS request_status
             FROM mlm_monthly_payouts mp
             LEFT JOIN wallet_requests wr ON wr.id = mp.wallet_request_id
             WHERE mp.user_id = ?
             ORDER BY mp.id DESC
             LIMIT 24",
            [$userId]
        )->result_array();

        $directReferrals = $this->db->query(
            "SELECT u.id, u.firstname, u.lastname, u.username, u.email, u.is_mlm_active, u.created_at,
                    COALESCE(SUM(CASE WHEN o.status = 1 THEN o.total ELSE 0 END), 0) AS approved_purchase_total
             FROM users u
             LEFT JOIN `order` o ON o.user_id = u.id
             WHERE u.refid = ?
             GROUP BY u.id
             ORDER BY u.id DESC
             LIMIT 50",
            [$userId]
        )->result_array();

        return [
            'settings'                => $settings,
            'referral_code'           => $refCode,
            'total_earned'            => $totalEarned,
            'max_earning_limit'       => $cap,
            'cap_percent'             => $capPercent,
            'direct_count'            => $directCount,
            'qualifying_direct_count' => $qualifyingDirectCount,
            'level_commissions'       => round((float)$levelCommissions, 2),
            'awarded_ranks'           => $awardedRanks,
            'next_rank'               => $nextRank,
            'next_rank_metrics'       => $nextRankMetrics,
            'payouts'                 => $payouts,
            'direct_referrals'        => $directReferrals,
        ];
    }

    /**
     * Admin reports summary data.
     */
    public function getAdminReportSummary() {
        $settings = $this->getSettings();
        $cap = (float)$settings['max_earning_limit'];

        $activeMembers = (int)($this->db->query(
            "SELECT COUNT(*) AS cnt FROM users WHERE is_mlm_active = 1"
        )->row_array()['cnt'] ?? 0);

        $rankAwards = $this->db->query(
            "SELECT ra.*, r.name AS rank_name, u.username, u.firstname, u.lastname
             FROM mlm_rank_awards ra
             LEFT JOIN mlm_ranks r ON r.id = ra.rank_id
             LEFT JOIN users u ON u.id = ra.user_id
             ORDER BY ra.id DESC
             LIMIT 50"
        )->result_array();

        $monthlyPayouts = $this->db->query(
            "SELECT mp.*, u.username, u.firstname, u.lastname, wr.status AS request_status
             FROM mlm_monthly_payouts mp
             LEFT JOIN users u ON u.id = mp.user_id
             LEFT JOIN wallet_requests wr ON wr.id = mp.wallet_request_id
             ORDER BY mp.id DESC
             LIMIT 50"
        )->result_array();

        $topEarners = $this->db->query(
            "SELECT u.id, u.username, u.firstname, u.lastname, u.email,
                    COALESCE(SUM(CASE WHEN w.amount > 0 AND w.status IN (0,1,2,3) THEN w.amount ELSE 0 END), 0) AS total_earned
             FROM users u
             INNER JOIN wallet w ON w.user_id = u.id
             WHERE u.id > 1
             GROUP BY u.id
             ORDER BY total_earned DESC
             LIMIT 25"
        )->result_array();

        return [
            'settings'        => $settings,
            'cap'             => $cap,
            'active_members'  => $activeMembers,
            'rank_awards'     => $rankAwards,
            'monthly_payouts' => $monthlyPayouts,
            'top_earners'     => $topEarners,
            'admin_funds_total' => $this->getAdminFundsTotal(),
            'admin_funds'       => $this->getAdminFunds(15),
        ];
    }

    public function addAdminFund($amount, $note = '', $adminId = 1) {
        $amount = round((float)$amount, 2);
        if ($amount == 0) {
            return false;
        }
        $this->db->insert('mlm_admin_funds', [
            'amount'     => $amount,
            'note'       => trim((string)$note) ?: 'Admin Wallet Top-up',
            'created_by' => (int)$adminId,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        return (int)$this->db->insert_id();
    }

    public function getAdminFundsTotal() {
        if (!$this->db->table_exists('mlm_admin_funds')) {
            return 0.0;
        }
        $row = $this->db->query("SELECT COALESCE(SUM(amount), 0) AS total FROM `mlm_admin_funds`")->row_array();
        return round((float)($row['total'] ?? 0), 2);
    }

    public function getAdminFunds($limit = 15) {
        if (!$this->db->table_exists('mlm_admin_funds')) {
            return [];
        }
        return $this->db->query("SELECT * FROM `mlm_admin_funds` ORDER BY id DESC LIMIT ?", [(int)$limit])->result_array();
    }
}
