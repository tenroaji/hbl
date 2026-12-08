<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Qc extends CI_Controller {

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

	public function index(){
		$data["title"] = $this->appinfo->appname;
		$data["menu"] = "Quality Control";
		$data["submenu"] = "";
		$data["otoritas"] = $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"]];
		$this->load->view('admin/scan', $data, FALSE);
	}

	public function list_data_wilayah(){
		$data["title"] = $this->appinfo->appname;
		$data["menu"] = "Quality Control";
		$data["submenu"] = "QC wilayah";
		$data["otoritas"] = $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$data["metode"] = "wiayah";
		$this->load->view('admin/scan', $data, FALSE);
	}

	public function get_kerusakan($id){
		$this->load->model('DataTable');
		  $query = $this->db->select("*")->from("kondisi_kendaraan")
		  ->where("id_stpk = '$id' ");


	      $column_order = array(null,"nama");
	      $column_search = array('nama'); //set column field database for datatable searchable 
	      $order = array('id' => 'desc'); // default order

	      $list = $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
	      $data = array();
	        $no = $_POST['start'];
	        foreach ($list['result'] as $rowi) {

	            $no++;
	            $row = array();
	            $row[] = $no;

	            $row[] = $rowi->nama;
	            $row[] = $rowi->keterangan;
	            $row[] = '
	            	<button class="btn btn-info btn-sm" onclick="edit_kerusakan(\''.$rowi->id.'\',`'.$rowi->nama.'`,`'.$rowi->keterangan.'`,`'. $rowi->foto .'`)"> <i class="fa fa-eye"></i> </button>
	            	<button class="btn btn-danger btn-sm" onclick="hapus(\'kondisi_kendaraan\',\'id\',\''.$rowi->id.'\',\'#tableD\')"> <i class="fa fa-trash"></i> </button>
	            ';
	            
	            
	            $data[] = $row;
	        }

	      $output = array(
	        "draw" => $_POST['draw'],
	        "recordsTotal" => $this->DataTable->count_all($query),
	        "recordsFiltered" => $list['count_filtered'],
	        "data" => $data
	      );
	      echo json_encode($output);
	}

	public function html_pengecekan(){
		$nomor = $this->input->post("nomor");
		$stpk = $this->db->get_where("stpk",["nomor"=>$nomor]);
		if ($stpk->num_rows() > 0){
			$id_stpk = $stpk->row("id");
			$kelengkapan = $this->db->query("
				SELECT a.id,b.nama,a.iya,a.tidak FROM dk_kendaraan a 
				LEFT JOIN kelengkapan_kendaraan b ON a.id_kelengkapan = b.id
				LEFT JOIN stpk c ON a.id_stpk=c.id
				WHERE a.id_stpk = '$id_stpk'
			");
			$kondisi = $this->db->get_where("kondisi_kendaraan",["id_stpk"=>$id_stpk]);
			$kirim["kelengkapan"] = $kelengkapan->result();
			$kirim["kondisi"] = $kondisi->result();
			$kirim["stpk"] = $this->db->query("
				SELECT a.*, b.nama as nm_kapal, d.nama as awal, e.nama as akhir FROM stpk a
				LEFT JOIN kapal b ON a.id_kapal = b.id 
				LEFT JOIN wilayah d ON a.dari=d.id
				LEFT JOIN wilayah e ON a.tujuan=e.id
				WHERE a.id = '$id_stpk'
			")->result()[0];
			echo json_encode([
				"status" => true,
				"message" => $this->load->view('admin/form/qc_kendaraan', $kirim, TRUE)
			]);
		} else {
			echo json_encode([
				"status" => false,
				"message" => "<h5>Nomor STPK tidak ditemukan.</h5>"
			]);
		}
	}


	function update_iya(){
		$iya = $this->input->post("d_iya");
		$id = $this->input->post("id");
		$this->db->where("id",$id);
		$this->db->update("dk_kendaraan",["iya"=>$iya]);
		echo json_encode(["status"=>true]);
	}
	function update_tidak(){
		$tidak = $this->input->post("d_tidak");
		$id = $this->input->post("id");
		$this->db->where("id",$id);
		$this->db->update("dk_kendaraan",["tidak"=>$tidak]);
		echo json_encode(["status"=>true]);
	}

}

/* End of file Qc.php */
/* Location: ./application/controllers/admin/Qc.php */