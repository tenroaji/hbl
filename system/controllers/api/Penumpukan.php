<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penumpukan extends CI_Controller {

	private $role = "";
	private $id_user = "";

	public function __construct()
	{
		parent::__construct();
		$dtoken = $this->generate->data_token($this->input->post("token"));
		if ($dtoken === 'gagal'){
			$this->response->send(false,"Token tidak valid.");die();
		}
		$this->role = $dtoken->id_role;
		$this->id_user = $dtoken->id;
	}

	public function jumlah_unit_by_wilayah(){
		$kode = $this->input->post("kode");
		$data_wilayah = $this->db->get_where("wilayah",["kode"=>$kode]);
		if ($data_wilayah->num_rows() > 0){
			$id = $data_wilayah->row("id");
			$data = $this->db_model->get_penumpukan($id);
			$this->response->send(true,"Berhasil.",$data->result());
		} else {
			$this->response->send(false,"Kode wilayah tidak ditemukan.");
		}
	}

	public function jumlah_unit_expedisi_by_wilayah(){
		$kode = $this->input->post("kode");
		$data_wilayah = $this->db->get_where("wilayah",["kode"=>$kode]);
		if ($data_wilayah->num_rows() > 0){
			$id = $data_wilayah->row("id");
			$data = $this->db_model->get_penumpukan2($id);
			$this->response->send(true,"Berhasil.",$data->result());
		} else {
			$this->response->send(false,"Kode wilayah tidak ditemukan.");
		}
	}

}

/* End of file Penumpukan.php */
/* Location: ./application/controllers/api/Penumpukan.php */