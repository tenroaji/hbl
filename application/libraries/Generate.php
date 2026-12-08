<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Generate {

	protected $ci;

	public function __construct()
	{
        $this->ci =& get_instance();
	}

	function hash_password($password){
		$str = md5($password);
		$password = substr($str, 0,15);
		return $password;
	}

	function status_pengiriman($s){
		$status = "";
		if ($s == 2){
			$status = "Penumpukan Awal";
		}
		return $status;
	}

	function data_token($token = ''){
		$dToken = "";
		if ($token == ''){
			$dToken = $this->ci->session->userdata('token');
		} else {
			$dToken = $token;
		}
		try {
			$x = JWT::decode($dToken,$this->ci->config->item("jwt_key"));
			return $x;
		} catch(Exception $err){
			return 'gagal';
		}
	}



}

/* End of file Generate.php */
/* Location: ./application/libraries/Generate.php */
