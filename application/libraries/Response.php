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
			redirect(base_url());
		}

		try {
			$x = JWT::decode($this->ci->session->userdata('token'),$this->ci->config->item("jwt_key"));
			if ( !($x->id && $x->username && $x->id_role) ){
				redirect(base_url());
			}
			$cek = $this->ci->db->get_where("users",["id"=>$x->id, "username"=>$x->username]);
			if ($cek->num_rows() < 1){
				redirect(base_url());
			}
		} catch(Exception $err){
			redirect(base_url());
		}
	}
	

}

/* End of file Response.php */
/* Location: ./application/libraries/Response.php */
