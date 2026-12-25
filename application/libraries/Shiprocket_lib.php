<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Shiprocket_lib {
    protected $CI;
    protected $baseUrl = 'https://apiv2.shiprocket.in/v1/external';

    public function __construct() {
        $this->CI =& get_instance();
    }

    public function ensureColumns($db) {
        static $done = false;
        if ($done) return;
        $done = true;

        $cols = [];
        $q = $db->query("SHOW COLUMNS FROM `order`");
        if ($q) {
            foreach ($q->result_array() as $r) {
                $cols[strtolower($r['Field'])] = true;
            }
        }

        $wanted = [
            'shiprocket_order_id'      => "VARCHAR(64) NULL",
            'shiprocket_shipment_id'   => "VARCHAR(64) NULL",
            'shiprocket_awb'           => "VARCHAR(64) NULL",
            'shiprocket_courier'       => "VARCHAR(120) NULL",
            'shiprocket_status'        => "VARCHAR(64) NULL",
            'shiprocket_label_url'     => "TEXT NULL",
            'shiprocket_tracking_url'  => "TEXT NULL",
            'shipping_tracking_number' => "VARCHAR(100) NULL",
            'shipping_carrier'         => "VARCHAR(100) NULL",
        ];

        foreach ($wanted as $col => $def) {
            if (!isset($cols[$col])) {
                @$db->query("ALTER TABLE `order` ADD COLUMN `{$col}` {$def}");
            }
        }
    }

    public function getSettings() {
        $this->CI->load->model('Product_model');
        return $this->CI->Product_model->getSettings('shiprocket');
    }

    protected function request($method, $endpoint, $token = null, $payload = null) {
        $url = $this->baseUrl . $endpoint;
        $ch = curl_init($url);
        $headers = ['Content-Type: application/json'];
        if ($token) {
            $headers[] = 'Authorization: Bearer ' . $token;
        }
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => strtoupper($method),
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_HTTPHEADER     => $headers,
        ]);
        if ($payload !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        }
        $raw  = curl_exec($ch);
        $err  = curl_error($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($err) {
            return ['ok' => false, 'code' => 0, 'error' => 'Connection error: ' . $err, 'data' => null];
        }
        $json = json_decode($raw, true);
        if ($code < 200 || $code >= 300) {
            $msg = $json['message'] ?? ($json['errors'][0] ?? ('HTTP ' . $code));
            if (is_array($msg)) $msg = json_encode($msg);
            return ['ok' => false, 'code' => $code, 'error' => (string)$msg, 'data' => $json];
        }
        return ['ok' => true, 'code' => $code, 'error' => '', 'data' => $json];
    }

    public function authenticate($email, $password) {
        $res = $this->request('POST', '/auth/login', null, [
            'email'    => trim($email),
            'password' => $password,
        ]);
        if (!$res['ok'] || empty($res['data']['token'])) {
            return ['ok' => false, 'error' => 'Shiprocket Auth failed: ' . ($res['error'] ?: 'Invalid credentials')];
        }
        return ['ok' => true, 'token' => $res['data']['token']];
    }

    public function createAndShip($order, $products, $totals, $shipping, $overrides = []) {
        $db = $this->CI->db;
        $this->ensureColumns($db);

        $order    = is_object($order) ? get_object_vars($order) : (is_array($order) ? $order : []);
        $shipping = is_object($shipping) ? get_object_vars($shipping) : (is_array($shipping) ? $shipping : []);
        if (!is_array($products)) $products = [];

        $settings = $this->getSettings();
        if (empty($settings['enabled']) || (int)$settings['enabled'] !== 1) {
            return ['ok' => false, 'error' => 'Shiprocket is disabled. Enable it in Admin → Settings → Shiprocket Settings.'];
        }

        $email    = trim($settings['api_email'] ?? '');
        $password = $settings['api_password'] ?? '';
        if ($email === '' || $password === '') {
            return ['ok' => false, 'error' => 'Shiprocket API Email and Password are not configured.'];
        }

        $auth = $this->authenticate($email, $password);
        if (!$auth['ok']) return $auth;
        $token = $auth['token'];

        $pickup  = !empty($overrides['pickup_location']) ? trim($overrides['pickup_location']) : (!empty($settings['pickup_location']) ? trim($settings['pickup_location']) : 'Home');
        $weight  = !empty($overrides['weight']) ? (float)$overrides['weight'] : (float)($settings['default_weight'] ?? 0.5);
        $length  = !empty($overrides['length']) ? (float)$overrides['length'] : (float)($settings['default_length'] ?? 15);
        $breadth = !empty($overrides['breadth']) ? (float)$overrides['breadth'] : (float)($settings['default_breadth'] ?? 15);
        $height  = !empty($overrides['height']) ? (float)$overrides['height'] : (float)($settings['default_height'] ?? 10);
        if ($weight <= 0) $weight = 0.5;
        if ($length <= 0) $length = 15;
        if ($breadth <= 0) $breadth = 15;
        if ($height <= 0) $height = 10;

        $orderItems = [];
        $subTotal = 0.0;
        foreach ($products as $p) {
            $qty   = max(1, (int)($p['quantity'] ?? 1));
            $price = (float)($p['price'] ?? 0);
            $subTotal += ($price * $qty);
            $orderItems[] = [
                'name'          => substr($p['product_name'] ?? 'Product', 0, 120),
                'sku'           => !empty($p['product_sku']) ? (string)$p['product_sku'] : ('SKU-' . (int)($p['product_id'] ?? 1)),
                'units'         => $qty,
                'selling_price' => round($price, 2),
                'discount'      => 0,
                'tax'           => 0,
            ];
        }
        if ($subTotal <= 0) {
            $subTotal = (float)($order['total'] ?? 1);
        }

        $customerName = trim(($order['firstname'] ?? '') . ' ' . ($order['lastname'] ?? ''));
        if ($customerName === '') $customerName = trim($shipping['firstname'] ?? 'Customer');
        if ($customerName === '') $customerName = 'Customer';

        $pickFirst = function($candidates, $default = '') {
            foreach ($candidates as $c) {
                if (is_string($c) || is_numeric($c)) {
                    $v = trim((string)$c);
                    if ($v !== '') return $v;
                }
            }
            return $default;
        };

        $address = $pickFirst([$order['address'] ?? '', $shipping['address'] ?? ''], 'Address');
        $city    = $pickFirst([$order['city'] ?? '', $shipping['city'] ?? ''], 'Chennai');
        $state   = $pickFirst([$order['state_name'] ?? '', $shipping['state'] ?? ''], 'Tamil Nadu');
        $rawPin  = $pickFirst([$order['zip_code'] ?? '', $shipping['zip_code'] ?? ''], '600001');
        $pincode = preg_replace('/\D+/', '', $rawPin);
        if (strlen($pincode) !== 6) $pincode = '600001';

        $rawPhone = $pickFirst([
            $order['phone'] ?? '',
            $shipping['phone'] ?? '',
            $order['uc_phone'] ?? '',
            $order['telephone'] ?? '',
        ], '9876543210');
        $phone = preg_replace('/\D+/', '', $rawPhone);
        if (strlen($phone) > 10) {
            $phone = substr($phone, -10);
        }
        if (strlen($phone) < 10 || $phone === '9999999999') {
            $phone = '9876543210';
        }
        $emailTo = $pickFirst([$order['email'] ?? '', $shipping['email'] ?? ''], 'customer@nooryak.com');

        $pmLower = strtolower($order['payment_method'] ?? '');
        $payMode = (strpos($pmLower, 'cod') !== false || strpos($pmLower, 'cash') !== false) ? 'COD' : 'Prepaid';

        $createPayload = [
            'order_id'              => 'NY-' . (int)$order['id'],
            'order_date'            => date('Y-m-d H:i', strtotime($order['created_at'] ?? 'now')),
            'pickup_location'       => $pickup ?: 'Primary',
            'billing_customer_name' => $customerName,
            'billing_last_name'     => '',
            'billing_address'       => $address ?: 'Address',
            'billing_city'          => $city ?: 'Chennai',
            'billing_pincode'       => $pincode,
            'billing_state'         => $state ?: 'Tamil Nadu',
            'billing_country'       => trim($order['country_name'] ?? 'India') ?: 'India',
            'billing_email'         => $emailTo,
            'billing_phone'         => $phone,
            'shipping_is_billing'   => true,
            'order_items'           => $orderItems,
            'payment_method'        => $payMode,
            'sub_total'             => round($subTotal, 2),
            'length'                => $length,
            'breadth'               => $breadth,
            'height'                => $height,
            'weight'                => $weight,
        ];

        $createRes = $this->request('POST', '/orders/create/adhoc', $token, $createPayload);
        if (!$createRes['ok']) {
            return ['ok' => false, 'error' => 'Order create failed: ' . $createRes['error']];
        }

        $d = $createRes['data'];
        $srOrderId    = (string)($d['order_id'] ?? '');
        $srShipmentId = (string)($d['shipment_id'] ?? '');
        if ($srOrderId === '') {
            $errDetail = $d['message'] ?? (is_array($d) ? json_encode($d) : 'Missing order_id from Shiprocket');
            return ['ok' => false, 'error' => 'Shiprocket rejected order: ' . $errDetail];
        }
        $awb          = '';
        $courier      = '';
        $labelUrl     = '';
        $shipStatus   = 'Order Created';

        if ($srShipmentId !== '') {
            $awbRes = $this->request('POST', '/courier/assign/awb', $token, [
                'shipment_id' => (int)$srShipmentId,
            ]);
            if ($awbRes['ok'] && !empty($awbRes['data']['response']['data'])) {
                $awbData    = $awbRes['data']['response']['data'];
                $awb        = (string)($awbData['awb_code'] ?? '');
                $courier    = (string)($awbData['courier_name'] ?? '');
                $shipStatus = $awb ? 'AWB Assigned' : 'Order Created';
            }

            if ($awb !== '') {
                $this->request('POST', '/courier/generate/pickup', $token, [
                    'shipment_id' => [(int)$srShipmentId],
                ]);
                $labelRes = $this->request('POST', '/courier/generate/label', $token, [
                    'shipment_id' => [(int)$srShipmentId],
                ]);
                if ($labelRes['ok'] && !empty($labelRes['data']['label_url'])) {
                    $labelUrl = (string)$labelRes['data']['label_url'];
                }
                $shipStatus = 'Ready to Ship';
            }
        }

        $trackingUrl = $awb ? ('https://shiprocket.co/tracking/' . urlencode($awb)) : '';

        $updateData = [
            'shiprocket_order_id'      => $srOrderId,
            'shiprocket_shipment_id'   => $srShipmentId,
            'shiprocket_awb'           => $awb,
            'shiprocket_courier'       => $courier,
            'shiprocket_status'        => $shipStatus,
            'shiprocket_label_url'     => $labelUrl,
            'shiprocket_tracking_url'  => $trackingUrl,
            'shipping_tracking_number' => $awb,
            'shipping_carrier'         => $courier,
        ];
        $db->where('id', (int)$order['id'])->update('order', $updateData);

        $comment = 'Shiprocket Order #' . $srOrderId
            . ($courier ? ' | Courier: ' . $courier : '')
            . ($awb ? ' | AWB: ' . $awb : '');

        $db->insert('orders_history', [
            'order_id'        => (int)$order['id'],
            'paypal_status'   => 7,
            'comment'         => $comment,
            'payment_mode'    => '',
            'history_type'    => 'order',
            'created_at'      => date('Y-m-d H:i:s'),
            'order_status_id' => 7,
        ]);

        return [
            'ok'          => true,
            'order_id'    => $srOrderId,
            'shipment_id' => $srShipmentId,
            'awb'         => $awb,
            'courier'     => $courier,
            'status'      => $shipStatus,
        ];
    }

    public function syncTracking($order) {
        $db = $this->CI->db;
        $this->ensureColumns($db);

        $awb = trim($order['shiprocket_awb'] ?? ($order['shipping_tracking_number'] ?? ''));
        if ($awb === '') {
            return ['ok' => false, 'error' => 'No AWB tracking number assigned to this order yet.'];
        }

        $settings = $this->getSettings();
        $auth = $this->authenticate($settings['api_email'] ?? '', $settings['api_password'] ?? '');
        if (!$auth['ok']) return $auth;

        $res = $this->request('GET', '/courier/track/awb/' . urlencode($awb), $auth['token']);
        if (!$res['ok']) {
            return ['ok' => false, 'error' => 'Tracking sync failed: ' . $res['error']];
        }

        $td = $res['data']['tracking_data'] ?? [];
        $currentStatus = $td['shipment_track'][0]['current_status'] ?? ($order['shiprocket_status'] ?? 'In Transit');
        $trackUrl      = $td['track_url'] ?? ('https://shiprocket.co/tracking/' . urlencode($awb));

        $update = [
            'shiprocket_status'       => $currentStatus,
            'shiprocket_tracking_url' => $trackUrl,
        ];
        if (stripos($currentStatus, 'DELIVERED') !== false) {
            $update['status'] = 1;
        }
        $db->where('id', (int)$order['id'])->update('order', $update);

        return ['ok' => true, 'status' => $currentStatus, 'track_url' => $trackUrl];
    }
}
