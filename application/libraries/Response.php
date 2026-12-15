<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Response {
	protected $ci;

	public function __construct()
	{
        $this->ci =& get_instance();
	}
	
	function send($status,$message,$data = null){
		header('Content-type: application/json');
		echo json_encode([
			"status" => $status,
			"message" => $message,
			"data" => $data
		]);
	}

	function cek_token_web(){
		if (!$this->ci->session->has_userdata('token')){
			$this->_deny_unauthenticated();
		}

		try {
			$x = JWT::decode($this->ci->session->userdata('token'),$this->ci->config->item("jwt_key"));
			if (empty($x->id) || empty($x->username) || empty($x->id_role)){
				$this->_deny_unauthenticated();
			}
			$cek = $this->ci->db->get_where("users",["id"=>$x->id, "username"=>$x->username, "status"=>"1"]);
			if ($cek->num_rows() < 1){
				$this->_deny_unauthenticated();
			}
			$db_role = $cek->row("id_role");
			if ((string)$db_role !== (string)$x->id_role){
				$x->id_role = $db_role;
				$new_token = JWT::encode($x, $this->ci->config->item("jwt_key"));
				$this->ci->session->set_userdata('token', $new_token);
			}
		} catch(Exception $err){
			$this->_deny_unauthenticated();
		}
	}

	private function _deny_unauthenticated(){
		$this->ci->session->unset_userdata('token');
		$this->ci->session->unset_userdata('nama');
		if ($this->ci->input->is_ajax_request()){
			header('Content-Type: application/json', true, 401);
			echo json_encode([
				"status" => false,
				"message" => "Sesi berakhir atau akun tidak aktif",
				"msg" => "Sesi berakhir atau akun tidak aktif"
			]);
			exit;
		}
		redirect(base_url());
		exit;
	}

	function has_permission($id_role, $menu_ref, $action = 'status'){
		$allowed = ['status', 'created', 'updated', 'deleted'];
		if (!in_array($action, $allowed, true)){
			return false;
		}
		if (is_numeric($menu_ref)){
			$this->ci->db->from('otori')
						 ->where('id_role', (int)$id_role)
						 ->where('id_menu', (int)$menu_ref)
						 ->where('status', 1);
			if ($action !== 'status'){
				$this->ci->db->where($action, 1);
			}
		} else {
			$link = trim((string)$menu_ref, '/');
			$this->ci->db->select('otori.id')
						 ->from('otori')
						 ->join('menu', 'otori.id_menu = menu.id', 'inner')
						 ->where('otori.id_role', (int)$id_role)
						 ->where('menu.link', $link)
						 ->where('otori.status', 1);
			if ($action !== 'status'){
				$this->ci->db->where('otori.' . $action, 1);
			}
		}
		return $this->ci->db->limit(1)->get()->num_rows() > 0;
	}

	function require_permission($id_role, $menu_ref, $action = 'status'){
		if (!$this->has_permission($id_role, $menu_ref, $action)){
			if ($this->ci->input->is_ajax_request()){
				header('Content-Type: application/json', true, 403);
				echo json_encode([
					"status" => false,
					"message" => "Anda tidak memiliki hak akses untuk aksi ini",
					"msg" => "Anda tidak memiliki hak akses untuk aksi ini"
				]);
				exit;
			}
			show_error("Anda tidak memiliki hak akses untuk mengakses halaman ini.", 403, "Akses Ditolak");
		}
	}
	

}

/* End of file Response.php */
/* Location: ./application/libraries/Response.php */
