<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Response {
	protected $ci;
	private $scope_col_exists = null;
	private $role_scope_cache = [];
	private $jakarta_ids_cache = null;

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

	function get_role_scope($id_role){
		$id_role = (int)$id_role;
		if (isset($this->role_scope_cache[$id_role])){
			return $this->role_scope_cache[$id_role];
		}
		if ($this->scope_col_exists === null){
			$col_q = $this->ci->db->query("SHOW COLUMNS FROM `role` LIKE 'data_scope'");
			$this->scope_col_exists = ($col_q && $col_q->num_rows() > 0);
		}
		if (!$this->scope_col_exists){
			$this->role_scope_cache[$id_role] = 'all';
			return 'all';
		}
		$q = $this->ci->db->query("SELECT data_scope FROM `role` WHERE id = ?", [$id_role]);
		$row = $q ? $q->row() : null;
		$scope = $row ? (string)$row->data_scope : 'all';
		$valid = in_array($scope, ['all', 'muatan', 'bongkaran'], true) ? $scope : 'all';
		$this->role_scope_cache[$id_role] = $valid;
		return $valid;
	}

	function get_jakarta_wilayah_ids(){
		if ($this->jakarta_ids_cache === null){
			$ids = [8, 9];
			$q = $this->ci->db->query("SELECT id FROM `wilayah` WHERE nama LIKE '%JAKARTA%'");
			if ($q){
				foreach ($q->result() as $r){
					$id = (int)$r->id;
					if (!in_array($id, $ids, true)){
						$ids[] = $id;
					}
				}
			}
			$this->jakarta_ids_cache = $ids;
		}
		return $this->jakarta_ids_cache;
	}

	function scope_where_sql($id_role, $alias = 'a'){
		$scope = $this->get_role_scope($id_role);
		if ($scope === 'all'){
			return '';
		}
		$ids = implode(',', array_map('intval', $this->get_jakarta_wilayah_ids()));
		if ($scope === 'muatan'){
			return " AND {$alias}.dari IN ($ids)";
		}
		return " AND {$alias}.dari NOT IN ($ids)";
	}

	function apply_scope_qb($id_role, $alias = 'a'){
		$scope = $this->get_role_scope($id_role);
		if ($scope === 'all'){
			return;
		}
		$ids = $this->get_jakarta_wilayah_ids();
		if ($scope === 'muatan'){
			$this->ci->db->where_in("{$alias}.dari", $ids);
		} else {
			$this->ci->db->where_not_in("{$alias}.dari", $ids);
		}
	}

	function is_stpk_allowed_for_role($id_role, $dari){
		$scope = $this->get_role_scope($id_role);
		if ($scope === 'all'){
			return true;
		}
		$is_jakarta = in_array((int)$dari, $this->get_jakarta_wilayah_ids(), true);
		return ($scope === 'muatan') ? $is_jakarta : !$is_jakarta;
	}
	

}

/* End of file Response.php */
/* Location: ./application/libraries/Response.php */
