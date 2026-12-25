<?php

if (!class_exists('razorpayx')) {
    class razorpayx {
        public $title = 'RazorpayX Payouts';
        public $icon = 'assets/withdrawal_payment/razorpayx.png';
        public $website = 'https://x.razorpay.com';
        public $api;

        function __construct($api) {
            $this->api = $api;
        }

        public function onInstall() { }

        public function onUnInstall() { }

        public function saveUserSubmit() {
            $data = $this->api->input->post(null, true);
            $json = [];

            $payout_mode = strtoupper(trim($data['payout_mode'] ?? 'IMPS'));
            if (!in_array($payout_mode, ['IMPS', 'NEFT', 'UPI'], true)) {
                $payout_mode = 'IMPS';
            }

            $holder = trim($data['account_holder_name'] ?? '');
            $phone  = preg_replace('/\D+/', '', trim($data['contact_phone'] ?? ''));
            $email  = trim($data['contact_email'] ?? '');

            if ($holder === '') {
                $json['errors']['account_holder_name'] = 'Account holder name is required';
            }
            if (strlen($phone) < 10) {
                $json['errors']['contact_phone'] = 'Valid 10-digit mobile number is required';
            }
            if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $json['errors']['contact_email'] = 'Invalid email address';
            }

            $saveSetting = [
                'payout_mode'         => $payout_mode,
                'account_holder_name' => $holder,
                'contact_phone'       => $phone,
                'contact_email'       => $email,
            ];

            if ($payout_mode === 'UPI') {
                $upi = trim($data['upi_id'] ?? '');
                if ($upi === '' || strpos($upi, '@') === false) {
                    $json['errors']['upi_id'] = 'Valid UPI ID (e.g. name@upi) is required';
                }
                $saveSetting['upi_id'] = $upi;
            } else {
                $acc  = preg_replace('/\s+/', '', trim($data['account_number'] ?? ''));
                $ifsc = strtoupper(trim($data['ifsc'] ?? ''));
                if ($acc === '' || strlen($acc) < 6) {
                    $json['errors']['account_number'] = 'Valid bank account number is required';
                }
                if (!preg_match('/^[A-Z]{4}0[A-Z0-9]{6}$/', $ifsc)) {
                    $json['errors']['ifsc'] = 'Valid 11-character IFSC code is required (e.g. HDFC0001234)';
                }
                $saveSetting['account_number'] = $acc;
                $saveSetting['ifsc']           = $ifsc;
            }

            if (!isset($json['errors'])) {
                $this->api->load->model('Withdrawal_payment_model');
                $status = $this->api->Withdrawal_payment_model->apiAddWithdrwalRequest($data['code'], $data['ids'], $saveSetting);

                if ((int)$status['status'] === 1) {
                    $json['success'] = 1;
                } else {
                    $json['errors']['account_holder_name'] = $status['error_message'] ?? 'Unable to submit withdrawal request';
                }
            }

            return $json;
        }

        public function doPayment($request_id) {
            $request_id = (int)$request_id;
            $this->api->load->model('Withdrawal_payment_model');
            $w_request    = $this->api->Withdrawal_payment_model->getRequestDetails($request_id);
            $setting_data = $this->api->Withdrawal_payment_model->getSettings('withdrawalpayment_razorpayx');

            if (!$w_request) {
                $this->api->session->set_flashdata('error', 'Withdrawal request not found.');
                redirect('admincontrol/wallet_requests_details/' . $request_id);
                return;
            }

            $user_data = json_decode($w_request['settings'], true);
            if (!is_array($user_data)) {
                $user_data = [];
            }

            $is_live = (int)($setting_data['environment'] ?? 0) === 1;
            $key_id     = $is_live ? trim($setting_data['live_key_id'] ?? '') : trim($setting_data['test_key_id'] ?? 'rzp_test_U9tR0kzHR6Mp5B');
            $key_secret = $is_live ? trim($setting_data['live_key_secret'] ?? '') : trim($setting_data['test_key_secret'] ?? 'YWxcuZ9efY7xrMkfOui2aBDE');
            $account_no = $is_live ? trim($setting_data['live_account_number'] ?? '') : trim($setting_data['test_account_number'] ?? '2323230058947141');

            if (!$is_live) {
                if ($key_id === '') $key_id = 'rzp_test_U9tR0kzHR6Mp5B';
                if ($key_secret === '') $key_secret = 'YWxcuZ9efY7xrMkfOui2aBDE';
                if ($account_no === '') $account_no = '2323230058947141';
            }

            if ($key_id === '' || $key_secret === '' || $account_no === '') {
                $this->api->session->set_flashdata('error', 'RazorpayX API credentials or Account Number are not configured in Admin Settings.');
                redirect('admincontrol/wallet_requests_details/' . $request_id);
                return;
            }

            $amount_paise = (int)round((float)$w_request['total'] * 100);
            if ($amount_paise < 100) {
                $this->api->session->set_flashdata('error', 'Payout amount must be at least ₹1.00 (100 paise).');
                redirect('admincontrol/wallet_requests_details/' . $request_id);
                return;
            }

            $payout_mode = strtoupper(trim($user_data['payout_mode'] ?? ($setting_data['default_bank_mode'] ?? 'IMPS')));
            $holder      = trim($user_data['account_holder_name'] ?? 'Partner');
            $phone       = preg_replace('/\D+/', '', trim($user_data['contact_phone'] ?? '9999999999'));
            $email       = trim($user_data['contact_email'] ?? '');

            $contact = [
                'name'         => $holder,
                'contact'      => $phone ?: '9999999999',
                'type'         => 'vendor',
                'reference_id' => 'USR-' . (int)($w_request['user_id'] ?? 0),
            ];
            if ($email !== '') {
                $contact['email'] = $email;
            }

            if ($payout_mode === 'UPI') {
                $upi = trim($user_data['upi_id'] ?? '');
                if ($upi === '') {
                    $this->api->session->set_flashdata('error', 'User UPI ID is missing on this withdrawal request.');
                    redirect('admincontrol/wallet_requests_details/' . $request_id);
                    return;
                }
                $fund_account = [
                    'account_type' => 'vpa',
                    'vpa'          => ['address' => $upi],
                    'contact'      => $contact,
                ];
            } else {
                $acc  = trim($user_data['account_number'] ?? '');
                $ifsc = strtoupper(trim($user_data['ifsc'] ?? ''));
                if ($acc === '' || $ifsc === '') {
                    $this->api->session->set_flashdata('error', 'User bank account number or IFSC code is missing.');
                    redirect('admincontrol/wallet_requests_details/' . $request_id);
                    return;
                }
                $fund_account = [
                    'account_type' => 'bank_account',
                    'bank_account' => [
                        'name'           => $holder,
                        'ifsc'           => $ifsc,
                        'account_number' => $acc,
                    ],
                    'contact' => $contact,
                ];
            }

            $payload = [
                'account_number'       => $account_no,
                'amount'               => $amount_paise,
                'currency'             => 'INR',
                'mode'                 => $payout_mode,
                'purpose'              => 'payout',
                'fund_account'         => $fund_account,
                'queue_if_low_balance' => true,
                'reference_id'         => 'WD-' . $request_id,
                'narration'            => 'Nooryak Payout ' . $request_id,
            ];

            $idempotency_key = 'nyx_wd_' . $request_id . '_' . substr(md5(json_encode($payload)), 0, 12);

            $ch = curl_init('https://api.razorpay.com/v1/payouts');
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST           => true,
                CURLOPT_TIMEOUT        => 30,
                CURLOPT_USERPWD        => $key_id . ':' . $key_secret,
                CURLOPT_HTTPHEADER     => [
                    'Content-Type: application/json',
                    'X-Payout-Idempotency: ' . $idempotency_key,
                ],
                CURLOPT_POSTFIELDS     => json_encode($payload),
            ]);

            $raw_response = curl_exec($ch);
            $curl_error   = curl_error($ch);
            $http_code    = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($curl_error) {
                $this->api->session->set_flashdata('error', 'RazorpayX connection error: ' . $curl_error);
                redirect('admincontrol/wallet_requests_details/' . $request_id);
                return;
            }

            $res = json_decode($raw_response, true);
            if ($http_code < 200 || $http_code >= 300 || empty($res['id'])) {
                $err_msg = $res['error']['description'] ?? ($res['error']['reason'] ?? 'RazorpayX Payout failed (HTTP ' . $http_code . ')');
                $this->api->session->set_flashdata('error', 'RazorpayX Error: ' . $err_msg);
                redirect('admincontrol/wallet_requests_details/' . $request_id);
                return;
            }

            $rp_id     = $res['id'];
            $rp_status = strtolower($res['status'] ?? 'processing');
            $utr       = $res['utr'] ?? '';

            if ($rp_status === 'processed') {
                $status_id = (int)($setting_data['success_status_id'] ?? 1);
            } elseif (in_array($rp_status, ['reversed', 'rejected', 'cancelled', 'failed'], true)) {
                $status_id = (int)($setting_data['failed_status_id'] ?? 5);
            } else {
                $status_id = (int)($setting_data['processing_status_id'] ?? 7);
            }

            $comment = 'RazorpayX Payout (' . strtoupper($rp_status) . ') - ID: ' . $rp_id . ($utr ? ' | UTR: ' . $utr : '');

            $this->api->Withdrawal_payment_model->apiAddWithdrwalRequestHistory($request_id, [
                'status_id'      => $status_id,
                'comment'        => $comment,
                'transaction_id' => $rp_id,
            ]);

            $this->api->session->set_flashdata('success', 'RazorpayX Payout initiated! Status: ' . strtoupper($rp_status) . ' | Payout ID: ' . $rp_id);
            redirect('admincontrol/wallet_requests_details/' . $request_id);
        }
    }
}
?>
