<?php

class repurchase_wallet {

	public $title = 'Pay via Repurchase / Shopping Wallet';
	public $icon = 'assets/payment_gateway/cod.png';
	public $website = '';

	function __construct($api){
		$this->api = $api;
	}

	public function getPaymentGatewayView($settingData,$gatewayData){
		$view = APPPATH.'payment_gateway/views/repurchase_wallet.php';
		require $view;
	}

	public function setPaymentGatewayRequest($settingData,$gatewayData){
		$uncompletedId = (int)($gatewayData['id'] ?? 0);
		$uncompletedData = $this->api->Product_model->getByField('uncompleted_payment', 'id', $uncompletedId);

		if (empty($uncompletedData) || empty($uncompletedData['content'])) {
			return [
				'success' => false,
				'warning' => 'Order session expired. Please refresh checkout and try again.',
			];
		}

		$content = explode(' || ', $uncompletedData['content']);
		$order = @unserialize($content[0]);
		$userId = (int)($order['user_id'] ?? 0);
		$orderTotal = round((float)($order['total'] ?? 0), 2);

		if ($userId <= 0) {
			return [
				'success' => false,
				'warning' => 'Please log in to pay with your Repurchase Wallet.',
			];
		}

		if ($orderTotal <= 0) {
			return [
				'success' => false,
				'warning' => 'Invalid order total.',
			];
		}

		$this->api->db->query(
			'UPDATE users SET repurchase_balance = repurchase_balance - ? WHERE id = ? AND repurchase_balance >= ?',
			[$orderTotal, $userId, $orderTotal]
		);

		if ($this->api->db->affected_rows() <= 0) {
			$userRow = $this->api->db->select('repurchase_balance')->where('id', $userId)->get('users')->row_array();
			$available = (float)($userRow['repurchase_balance'] ?? 0);
			return [
				'success' => false,
				'warning' => 'Insufficient Repurchase Wallet balance (Available: ' . number_format($available, 2) . ').',
			];
		}

		$this->api->confirmPaymentGateway($uncompletedId, 1, 'REPURCHASE-' . time());

		return [
			'success'  => true,
			'redirect' => $gatewayData['redirect'],
		];
	}
}
