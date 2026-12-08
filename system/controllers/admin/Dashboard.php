<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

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
		$data["menu"] = "Dashboard";
		$data["submenu"] = "";
		$data["otoritas"] = $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"]];

		$tgl = date("Y-m-d");
		$bulan = date("m");
		$j = $this->db->query("SELECT sum(harga) as jumlah, count(id) as jum_kiriman FROM stpk WHERE status < 3 ");
		$j1 = $this->db->query("SELECT sum(harga) as jumlah, count(id) as jum_kiriman FROM stpk WHERE MONTH(created_at) = '$bulan' ");
		$pemasukan = $j->row("jumlah");
		$pemasukan2 = $j1->row("jumlah");
		$data["kiriman"] = $j->row("jum_kiriman");
		$data["pemasukan_hari_ini"] = number_format($pemasukan,0,'.','.');
		$data["pemasukan_bulan_ini"] = number_format($pemasukan2,0,'.','.');
		$data["manifest"] = $this->db->get_where("stpk",["status"=>2])->num_rows();
		$data["jum_stpk"] = $this->db->get("stpk")->num_rows();
		$data["jum_s"] = $this->db->get_where("stpk",["status"=>4])->num_rows();
		$data["unit_tiba"] = $this->db->query("SELECT id FROM stpk WHERE status = '3' AND date(last_update) = '$tgl' ")->num_rows();
		$data["grafik"] = $this->db->query("SELECT a.singkatan,a.nama, ifnull(b.jum,0) as jum FROM kat_kendaraan a 
				LEFT JOIN (
					SELECT count(id) as jum, kategori_kendaraan as kategori
					FROM stpk WHERE status < 3
					GROUP BY kategori_kendaraan 
				)b ON a.nama=b.kategori");
		$data["d_manifest"] = $this->db->query("SELECT a.nama as kapal, ifnull(b.jum,0) as jumlah FROM kapal a
		LEFT JOIN (
			SELECT a.id_kapal, count(b.id) as jum FROM manifest a
			LEFT JOIN det_manifest b ON a.id=b.id_manifest
			WHERE b.status = 1
			GROUP BY a.id_kapal
		)b ON a.id = b.id_kapal");

		$this->load->view('admin/dashboard', $data, FALSE);
	}

	public function hapus(){
		$table = $this->input->post("table");
		$field = $this->input->post("field");
		$value = $this->input->post("value");
		$data = $this->db->get_where($table,[$field=>$value]);

		if ($table == "det_manifest"){
			$this->db->where("id",$data->row("id_stpk"));
			$this->db->update("stpk",["status"=>'1']);
		}

		if($data->row("foto") != '' && $data->row("foto") != null){
			unlink("assets/upload/".$data->row("foto"));
		}
		$this->db_model->hapus($table,$field,$value);
		echo json_encode(["status"=>true,"msg"=>"Berhasil dihapus"]);
	}

	public function realupdate(){
		$table = $this->input->post("table");
		$field = $this->input->post("field");
		$value = $this->input->post("value");
		$where = $this->input->post("where");
		$key   = $this->input->post("key");
		$data = [
			$field => $value
		];
		$this->db->where($where,$key);
		$this->db->update($table,$data);
		echo json_encode(["status"=>true,"msg"=>"Berhasil diubah"]);
	}

}

/* End of file Dashboard.php */
/* Location: ./application/controllers/admin/Dashboard.php */