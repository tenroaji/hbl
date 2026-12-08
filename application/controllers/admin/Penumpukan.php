<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penumpukan extends CI_Controller {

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
		$data["menu"] = "Penumpukan";
		$data["submenu"] = "";
		$data["otoritas"] = $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"]];
// 		$data["wilayah"] = $this->db->get("wilayah");
		 $data["wilayah"] = $this->db->query("select b.* from stpk a left join wilayah b on a.dari = b.id where a.status in (1,2,3) GROUP by a.dari");
	
		$this->load->view('admin/penumpukan', $data, FALSE);
	}

	public function wilayah($id = ""){
		if ($id === ""){
			redirect(base_url("admin/penumpukan"));
		}

		$data_wilayah = $this->db->get_where("wilayah",["id"=>$id]);

		$data["title"] = $this->appinfo->appname;
		$data["menu"] = "Penumpukan";
		$data["submenu"] = "wilayah ".$data_wilayah->row("nama");
		$data["otoritas"] = $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$data["id_wilayah"] = $id;
		$data["total"] = $this->db->query("SELECT * FROM stpk WHERE (dari = '$id' AND status = '1')")->num_rows();
		$data["nm_wilayah"] = $data_wilayah->row("nama");
		$data["penumpukan"] = $this->db_model->get_penumpukan($id);
		$data["expedisi"] = $this->db_model->get_penumpukan2($id);
		$this->load->view('admin/p_wilayah', $data, FALSE);
	}


	public function get_penumpukan($id_wilayah){

		$this->load->model('DataTable');
		  $query = $this->db->select("a.*, e.nama as tujuan_b")
		  ->from("stpk a")
		  ->join("wilayah e","a.tujuan = e.id","left")
		  ->where("(a.dari = '$id_wilayah' and a.status = '1')");

	      $column_order = array(null,"a.nomor","a.nama_jenis","e.nama","a.nama_pengirim","a.nama_penerima","a.status");
	      $column_search = array('a.nomor','a.nama_jenis','e.nama','a.nama_pengirim','a.nama_penerima'); //set column field database for datatable searchable 
	      $order = array('a.id' => 'desc'); // default order

	      $list = $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
	      $data = array();
	        $no = $_POST['start'];
	        foreach ($list['result'] as $rowi) {

	        	$sts = "";
	        	if ($rowi->status == "0"){
	        		$sts = "<span style='font-size:13px;color:red;'>Belum bayar</span>";
	        	} else if ($rowi->status == "1"){
	        		$sts = "<span style='font-size:13px;color:red;'>Penumpukan awal</span>";
	        	} else if ($rowi->status == "3"){
	        		$sts = "<span style='font-size:13px;color:#C5840C;'>Penumpukan Tujuan</span>";
	        	}

	            $no++;
	            $row = array();
	            $row[] = $no;
	            $row[] = $rowi->nomor;
	            $row[] = $rowi->nama_jenis;
	            $row[] = $rowi->tujuan_b;
	            $row[] = $rowi->nama_pengirim;
	            $row[] = $rowi->nama_penerima;
	            $row[] = $sts;
	            
	            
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

}

/* End of file Penumpukan.php */
/* Location: ./application/controllers/admin/Penumpukan.php */