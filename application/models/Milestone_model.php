<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Milestone_model extends CI_Model {
    private static $schemaReady = false;

    public function __construct() {
        parent::__construct();
        $this->ensureSchema();
    }

    public function ensureSchema() {
        if (self::$schemaReady) {
            return;
        }

        $this->db->query("
            CREATE TABLE IF NOT EXISTS `milestone_rules` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `title` VARCHAR(191) NOT NULL,
                `rule_type` ENUM('referral_count','referral_purchase_count') NOT NULL,
                `target_count` INT UNSIGNED NOT NULL,
                `bonus_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
                `status` TINYINT(1) NOT NULL DEFAULT 1,
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                KEY `idx_type_status` (`rule_type`, `status`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $this->db->query("
            CREATE TABLE IF NOT EXISTS `milestone_payouts` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `rule_id` INT UNSIGNED NOT NULL,
                `user_id` INT UNSIGNED NOT NULL,
                `related_user_id` INT UNSIGNED NOT NULL DEFAULT 0,
                `achieved_count` INT UNSIGNED NOT NULL DEFAULT 0,
                `bonus_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
                `wallet_id` INT UNSIGNED NOT NULL DEFAULT 0,
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uniq_rule_user_rel` (`rule_id`, `user_id`, `related_user_id`),
                KEY `idx_user` (`user_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        self::$schemaReady = true;
    }

    public function getRules($onlyActive = false) {
        if ($onlyActive) {
            $this->db->where('status', 1);
        }
        return $this->db->order_by('rule_type', 'ASC')
            ->order_by('target_count', 'ASC')
            ->order_by('id', 'ASC')
            ->get('milestone_rules')
            ->result_array();
    }

    public function getRule($id) {
        return $this->db->where('id', (int)$id)->get('milestone_rules')->row_array();
    }

    public function saveRule($data, $id = 0) {
        $payload = [
            'title'        => trim((string)($data['title'] ?? '')),
            'rule_type'    => ($data['rule_type'] ?? '') === 'referral_purchase_count' ? 'referral_purchase_count' : 'referral_count',
            'target_count' => max(1, (int)($data['target_count'] ?? 1)),
            'bonus_amount' => round((float)($data['bonus_amount'] ?? 0), 2),
            'status'       => isset($data['status']) && (int)$data['status'] === 1 ? 1 : 0,
        ];

        if ($payload['title'] === '') {
            $payload['title'] = $payload['rule_type'] === 'referral_count'
                ? 'Refer ' . $payload['target_count'] . ' Affiliates Milestone'
                : 'Referred Buyer ' . $payload['target_count'] . ' Products Bonus';
        }

        if ((int)$id > 0) {
            $this->db->where('id', (int)$id)->update('milestone_rules', $payload);
            return (int)$id;
        }

        $this->db->insert('milestone_rules', $payload);
        return (int)$this->db->insert_id();
    }

    public function toggleRule($id) {
        $rule = $this->getRule($id);
        if (!$rule) {
            return false;
        }
        $nextStatus = ((int)$rule['status'] === 1) ? 0 : 1;
        $this->db->where('id', (int)$id)->update('milestone_rules', ['status' => $nextStatus]);
        return true;
    }

    public function deleteRule($id) {
        $this->db->where('id', (int)$id)->delete('milestone_rules');
        return $this->db->affected_rows() > 0;
    }

    public function getPayouts($limit = 50) {
        $sql = "
            SELECT mp.*,
                   mr.title AS rule_title,
                   mr.rule_type,
                   mr.target_count,
                   u.username AS user_username,
                   u.firstname AS user_firstname,
                   u.lastname AS user_lastname,
                   ru.username AS related_username
            FROM milestone_payouts mp
            LEFT JOIN milestone_rules mr ON mr.id = mp.rule_id
            LEFT JOIN users u ON u.id = mp.user_id
            LEFT JOIN users ru ON ru.id = mp.related_user_id
            ORDER BY mp.id DESC
            LIMIT ?
        ";
        return $this->db->query($sql, [(int)$limit])->result_array();
    }

    public function evaluateReferralCount($referrerId) {
        $referrerId = (int)$referrerId;
        if ($referrerId <= 0) {
            return 0;
        }

        $referrer = $this->db->query("SELECT id, type FROM users WHERE id = ? LIMIT 1", [$referrerId])->row_array();
        if (!$referrer || $referrer['type'] !== 'user') {
            return 0;
        }

        $cntRow = $this->db->query(
            "SELECT COUNT(*) AS cnt FROM users WHERE refid = ? AND type = 'user'",
            [$referrerId]
        )->row_array();
        $refCount = (int)($cntRow['cnt'] ?? 0);
        if ($refCount <= 0) {
            return 0;
        }

        $rules = $this->db->where('rule_type', 'referral_count')
            ->where('status', 1)
            ->where('target_count <=', $refCount)
            ->order_by('target_count', 'ASC')
            ->get('milestone_rules')
            ->result_array();

        $awarded = 0;
        foreach ($rules as $rule) {
            if ((float)$rule['bonus_amount'] <= 0) {
                continue;
            }
            if ($this->awardOnce($rule, $referrerId, 0, $refCount, "Milestone Bonus: {$rule['title']} ({$refCount} referred affiliates)")) {
                $awarded++;
            }
        }
        return $awarded;
    }

    public function evaluatePurchaseMilestonesForOrder($orderId) {
        $orderId = (int)$orderId;
        if ($orderId <= 0) {
            return 0;
        }

        $order = $this->db->query("SELECT id, user_id, status FROM `order` WHERE id = ? LIMIT 1", [$orderId])->row_array();
        if (!$order || (int)$order['status'] !== 1 || (int)$order['user_id'] <= 0) {
            return 0;
        }

        return $this->evaluateBuyerPurchaseMilestones((int)$order['user_id']);
    }

    public function evaluateBuyerPurchaseMilestones($buyerId) {
        $buyerId = (int)$buyerId;
        if ($buyerId <= 0) {
            return 0;
        }

        $buyer = $this->db->query("SELECT id, username, refid FROM users WHERE id = ? LIMIT 1", [$buyerId])->row_array();
        if (!$buyer || (int)$buyer['refid'] <= 0) {
            return 0;
        }

        $referrerId = (int)$buyer['refid'];
        $referrer = $this->db->query("SELECT id, type FROM users WHERE id = ? LIMIT 1", [$referrerId])->row_array();
        if (!$referrer || $referrer['type'] !== 'user') {
            return 0;
        }

        $qtyRow = $this->db->query(
            "SELECT COALESCE(SUM(op.quantity), 0) AS total_qty
             FROM `order` o
             INNER JOIN order_products op ON op.order_id = o.id
             WHERE o.user_id = ? AND o.status = 1",
            [$buyerId]
        )->row_array();
        $totalQty = (int)($qtyRow['total_qty'] ?? 0);
        if ($totalQty <= 0) {
            return 0;
        }

        $rules = $this->db->where('rule_type', 'referral_purchase_count')
            ->where('status', 1)
            ->where('target_count <=', $totalQty)
            ->order_by('target_count', 'ASC')
            ->get('milestone_rules')
            ->result_array();

        $awarded = 0;
        $buyerLabel = !empty($buyer['username']) ? $buyer['username'] : ('#' . $buyerId);
        foreach ($rules as $rule) {
            if ((float)$rule['bonus_amount'] <= 0) {
                continue;
            }
            $comment = "Milestone Bonus: {$rule['title']} (referred user {$buyerLabel} purchased {$totalQty} products)";
            if ($this->awardOnce($rule, $referrerId, $buyerId, $totalQty, $comment)) {
                $awarded++;
            }
        }
        return $awarded;
    }

    public function recalculateAll() {
        $awarded = 0;

        $referrers = $this->db->query("SELECT DISTINCT refid FROM users WHERE refid > 0")->result_array();
        foreach ($referrers as $row) {
            $awarded += $this->evaluateReferralCount((int)$row['refid']);
        }

        $buyers = $this->db->query(
            "SELECT DISTINCT o.user_id
             FROM `order` o
             INNER JOIN users u ON u.id = o.user_id
             WHERE o.status = 1 AND u.refid > 0"
        )->result_array();
        foreach ($buyers as $row) {
            $awarded += $this->evaluateBuyerPurchaseMilestones((int)$row['user_id']);
        }

        return $awarded;
    }

    private function awardOnce($rule, $userId, $relatedUserId, $achievedCount, $comment) {
        $exists = $this->db->query(
            "SELECT id FROM milestone_payouts WHERE rule_id = ? AND user_id = ? AND related_user_id = ? LIMIT 1",
            [(int)$rule['id'], (int)$userId, (int)$relatedUserId]
        )->row_array();

        if ($exists) {
            return false;
        }

        $this->load->model('Wallet_model');
        $walletId = $this->Wallet_model->addTransaction([
            'status'         => 1,
            'user_id'        => (int)$userId,
            'amount'         => (float)$rule['bonus_amount'],
            'comment'        => $comment,
            'type'           => 'milestone_bonus',
            'dis_type'       => (string)$rule['rule_type'],
            'comm_from'      => 'mlm',
            'reference_id'   => (int)$rule['id'],
            'reference_id_2' => (int)$relatedUserId,
            'ip_details'     => '',
            'domain_name'    => '',
            'group_id'       => time() . rand(10, 99),
        ]);

        if (!$walletId) {
            return false;
        }

        $this->db->insert('milestone_payouts', [
            'rule_id'         => (int)$rule['id'],
            'user_id'         => (int)$userId,
            'related_user_id' => (int)$relatedUserId,
            'achieved_count'  => (int)$achievedCount,
            'bonus_amount'    => (float)$rule['bonus_amount'],
            'wallet_id'       => (int)$walletId,
        ]);

        return true;
    }

    public function getUserProgress($userId) {
        $userId = (int)$userId;
        $rules = $this->getRules(true);

        $affCntRow = $this->db->query(
            "SELECT COUNT(*) AS cnt FROM users WHERE refid = ? AND type = 'user'",
            [$userId]
        )->row_array();
        $affiliateCount = (int)($affCntRow['cnt'] ?? 0);

        $payoutRows = $this->db->query(
            "SELECT * FROM milestone_payouts WHERE user_id = ? ORDER BY id DESC",
            [$userId]
        )->result_array();

        $paidMap = [];
        $totalEarned = 0.0;
        foreach ($payoutRows as $pr) {
            $paidMap[(int)$pr['rule_id'] . ':' . (int)$pr['related_user_id']] = $pr;
            $totalEarned += (float)$pr['bonus_amount'];
        }

        $referralRules = [];
        $purchaseRules = [];
        foreach ($rules as $r) {
            $target = max(1, (int)$r['target_count']);
            if ($r['rule_type'] === 'referral_count') {
                $paid = isset($paidMap[(int)$r['id'] . ':0']);
                $pct = min(100, (int)round(($affiliateCount / $target) * 100));
                $referralRules[] = array_merge($r, [
                    'current_count' => $affiliateCount,
                    'remaining'     => max(0, $target - $affiliateCount),
                    'pct'           => $pct,
                    'achieved'      => $paid,
                ]);
            } else {
                $purchaseRules[] = $r;
            }
        }

        // Per-referred-buyer product purchase progress
        $buyers = $this->db->query(
            "SELECT u.id, u.username, u.firstname, u.lastname,
                    COALESCE(SUM(CASE WHEN o.status = 1 THEN op.quantity ELSE 0 END), 0) AS total_qty
             FROM users u
             LEFT JOIN `order` o ON o.user_id = u.id
             LEFT JOIN order_products op ON op.order_id = o.id
             WHERE u.refid = ? AND u.type = 'user'
             GROUP BY u.id
             ORDER BY total_qty DESC, u.id DESC",
            [$userId]
        )->result_array();

        $maxPurchaseTarget = 0;
        foreach ($purchaseRules as $pr) {
            if ((int)$pr['target_count'] > $maxPurchaseTarget) {
                $maxPurchaseTarget = (int)$pr['target_count'];
            }
        }

        $buyerProgress = [];
        foreach ($buyers as $b) {
            $qty = (int)($b['total_qty'] ?? 0);
            $nextTarget = $maxPurchaseTarget;
            $nextRuleTitle = '';
            $nextBonus = 0;
            $unlockedForBuyer = 0;
            foreach ($purchaseRules as $pr) {
                $key = (int)$pr['id'] . ':' . (int)$b['id'];
                if (isset($paidMap[$key])) {
                    $unlockedForBuyer++;
                } elseif ($nextRuleTitle === '' && $qty < (int)$pr['target_count']) {
                    $nextTarget = (int)$pr['target_count'];
                    $nextRuleTitle = $pr['title'];
                    $nextBonus = (float)$pr['bonus_amount'];
                }
            }
            if ($nextRuleTitle === '' && !empty($purchaseRules)) {
                $last = end($purchaseRules);
                $nextTarget = (int)$last['target_count'];
                $nextRuleTitle = $last['title'];
                $nextBonus = (float)$last['bonus_amount'];
            }
            $pct = $nextTarget > 0 ? min(100, (int)round(($qty / $nextTarget) * 100)) : 0;
            $buyerProgress[] = [
                'id'            => (int)$b['id'],
                'username'      => $b['username'],
                'name'          => trim(($b['firstname'] ?? '') . ' ' . ($b['lastname'] ?? '')) ?: $b['username'],
                'total_qty'     => $qty,
                'next_target'   => $nextTarget,
                'next_title'    => $nextRuleTitle,
                'next_bonus'    => $nextBonus,
                'remaining'     => max(0, $nextTarget - $qty),
                'pct'           => $pct,
                'unlocked_cnt'  => $unlockedForBuyer,
                'all_unlocked'  => !empty($purchaseRules) && $unlockedForBuyer >= count($purchaseRules),
            ];
        }

        return [
            'affiliate_count' => $affiliateCount,
            'total_earned'    => $totalEarned,
            'unlocked_count'  => count($payoutRows),
            'referral_rules'  => $referralRules,
            'purchase_rules'  => $purchaseRules,
            'buyer_progress'  => $buyerProgress,
        ];
    }
}

