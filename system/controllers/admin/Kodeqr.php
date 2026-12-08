<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kodeqr extends CI_Controller {

	private $role = "0";
	private $id_user = "0";

	public function __construct()
	{
		parent::__construct();
		$this->response->cek_token_web();
		$dtoken = $this->generate->data_token();
		$this->role = $dtoken->id_role;
		$this->id_user = $dtoken->id;
	}

	public function index()
	{
		$data["title"] = $this->appinfo->appname;
		$data["menu"] = "Kode QR";
		$data["submenu"] = "";
		$data["otoritas"] = $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"]];

		$this->load->view('admin/kodeqr', $data, FALSE);
	}

	public function generate(){
		$jum = $this->input->get("jum");
		$html = "";
		for ($i = 1; $i <= $jum; $i++){
			$kode = (intval(strtotime("now"))-110544992 )+$i;
			// $html .= '<img src="https://api.qrserver.com/v1/create-qr-code/?data='.$kode.'&amp;size=85x85" style="margin:9px;">';
			$html .= '<div style="font-size:14px;display:inline-block;width:122px;text-align:center;margin-bottom:14.5px;margin-top:15px;"> <img src="https://api.qrserver.com/v1/create-qr-code/?data='.$kode.'&amp;size=80x80"> <br>'.$kode.'</div>';
		}

		echo $html;
	}

}