<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class ReportController extends MY_Controller {
	function __construct() {
		parent::__construct();
		$this->load->model('user_model', 'user');
		$this->load->model('Product_model');
		$this->load->model('Report_model');
		$this->load->model('Tutorial_model');
		___construct(1);
		$this->checkSessionTimeout();
		if (function_exists('check_admin_permission')) {
			check_admin_permission();
		}
	}
	
	public function userdetails(){ return $this->session->userdata('administrator'); }
	public function userlogins(){ return $this->session->userdata('user'); }

	public function admin_transaction($page = 1){
		if(!$this->userdetails()){ redirect('admincontrol/dashboard', 'refresh'); }
		$filter['sortBy'] = isset($_GET['sortby']) ? $_GET['sortby'] : '';
		$filter['orderBy'] = isset($_GET['order']) ? $_GET['order'] : '';

		$filter['page'] = $page;
		$filter['limit'] = 20;
		$filter['control'] = 'admincontrol';

		$data['totals'] = $this->Wallet_model->getTotals([],true);
		$transaction = $this->Report_model->getAllTransaction($filter);
		$data['transaction'] = $transaction['data'];
		$data['current_page'] = $page;
		$data['per_page'] = $filter['limit'];

		// Generate pagination using utility helper
		$this->load->helper('utility');
		$pagination_settings = [
			'base_url' => base_url('reportController/admin_transaction'),
			'total_rows' => $transaction['total'],
			'per_page' => $filter['limit'],
			'current_page' => $page,
			'use_get_params' => false,
			'preserve_query' => false
		];
		
		$pagination_data = easy_pagination(
			$pagination_settings['base_url'],
			$pagination_settings['total_rows'],
			($page - 1) * $filter['limit'],
			$pagination_settings
		);
		
		$data['pagination'] = $pagination_data['html'];
		$data['pagination_summary'] = pagination_summary_html($page, $filter['limit'], $transaction['total']);

		$this->Report_model->view('reports/admin/admin_transaction', $data);
	}

	public function user_transaction($page = 1){
		$userdetails = $this->userlogins();
		if(!$userdetails){ redirect('usercontrol/dashboard', 'refresh'); }

		$filter['sortBy'] = isset($_GET['sortby']) ? $_GET['sortby'] : '';
		$filter['orderBy'] = isset($_GET['order']) ? $_GET['order'] : '';
		$filter['user_id'] = $userdetails['id'];
		$filter['status_gt'] = 1;
		$data['totals'] = $this->Wallet_model->getTotals(['user_id' => $userdetails['id']],true);


		$filter['page'] = $page;
		$filter['limit'] = 20;

		$transaction = $this->Report_model->getAllTransaction($filter);
		$data['transaction'] = $transaction['data'];

		$this->load->library('pagination');
		$config['base_url'] = base_url('ReportController/user_transaction');
		$config['per_page'] = $filter['limit'];
		$config['total_rows'] = $transaction['total'];
		$this->pagination->initialize($config);
		$data['pagination'] = $this->pagination->create_links();

		$this->Report_model->view('reports/user/user_transaction', $data, 'usercontrol');
	}

	public function admin_statistics(){
		if(!$this->userdetails()){ redirect('admincontrol/dashboard', 'refresh'); }
		$data['statistics'] = $this->Report_model->getStatistics();
		$this->Report_model->view('reports/admin/admin_statistics', $data);
	}

	public function user_reports(){
		$userdetails = $this->userlogins();
		if(!$userdetails){ redirect('usercontrol/dashboard', 'refresh'); }

		$referlevelSettings = $this->Product_model->getSettings('referlevel');
        $disabled_for = json_decode( (isset($referlevelSettings['disabled_for']) ? $referlevelSettings['disabled_for'] : '[]'),1);
        $refer_status = true;
        if((int)$referlevelSettings['status'] == 0){ $refer_status = false; }
        else if((int)$referlevelSettings['status'] == 2 && in_array($userdetails['id'], $disabled_for)){ $refer_status = false; }

        $data['refer_status'] = $refer_status;

		$data['statistics'] = $this->Report_model->getStatistics(['user_id' => $userdetails['id']]);


		/*Transaction*/
		$page = max(isset($_GET['per_page']) ? $_GET['per_page'] : 1,1);
		$filter = array();
		$filter['sortBy'] = isset($_GET['sortby']) ? $_GET['sortby'] : '';
		$filter['orderBy'] = isset($_GET['order']) ? $_GET['order'] : '';
		$filter['user_id'] = $userdetails['id'];
		$filter['status_gt'] = 1;
		$data['totals'] = $this->Wallet_model->getTotals(['user_id' => $userdetails['id']],true);

		$filter['page'] = $page;
		$filter['limit'] = 10;

		$transaction = $this->Report_model->getAllTransaction($filter);
		$data['transaction'] = $transaction['data'];

		$this->load->library('pagination');
		$config['base_url'] = base_url('ReportController/user_reports/');
		$config['per_page'] = $filter['limit'];
		$config['total_rows'] = $transaction['total'];
		$config['use_page_numbers'] = TRUE;
		$config['page_query_string'] = TRUE;
		$config['enable_query_strings'] = TRUE;
		$this->pagination->initialize($config);
		$data['pagination'] = $this->pagination->create_links();
		$this->Report_model->view('reports/user/user_reports', $data,'usercontrol');
	}

	public function user_statistics(){
		$userdetails = $this->userlogins();
		if(!$userdetails){ redirect('usercontrol/dashboard', 'refresh'); }

		$referlevelSettings = $this->Product_model->getSettings('referlevel');
        $disabled_for = json_decode( (isset($referlevelSettings['disabled_for']) ? $referlevelSettings['disabled_for'] : '[]'),1);
        $refer_status = true;
        if((int)$referlevelSettings['status'] == 0){ $refer_status = false; }
        else if((int)$referlevelSettings['status'] == 2 && in_array($userdetails['id'], $disabled_for)){ $refer_status = false; }

        $data['refer_status'] = $refer_status;

		$data['statistics'] = $this->Report_model->getStatistics(['user_id' => $userdetails['id']]);
		$this->Report_model->view('reports/user/user_statistics', $data,'usercontrol');
	}
}
