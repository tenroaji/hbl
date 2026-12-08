<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tally extends CI_Controller {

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

	public function html_edit($id = ""){
		if ($id != ""){
			$data["m"] = $this->db->get_where("manifest",["id"=>$id]);
			$data["w"] = $this->db->get_where("wilayah");
			$this->load->view('admin/html/edit_manifest', $data, FALSE);
		}
	}

	// get_data_unik

	public function get_data_unik(){
		$menu = $this->input->post("menu");
		$id_manifest = $this->input->post("id_manifest");
		$status = "";
		if ($menu == "unit naik"){
			$status = 1;
		} else if ($menu == "unit turun") {
			$status = 2;
		}

		$this->load->model('DataTable');
		  $query = $this->db->select("a.id, b.nama_pengirim,b.nomor, ifnull(b.no_polisi,'-') as no_polisi ,concat(b.nama_jenis,' ',b.merk) as merk_type, d.singkatan as kategori_kendaraan, b.no_rangka")->from("det_manifest a")
		  ->join("stpk b ","a.id_stpk = b.id","left")
		  ->join("kat_kendaraan d ","b.kategori_kendaraan = d.nama","left")
		  ->join("manifest c ","a.id_manifest = c.id","left")
		  ->where("a.status = '$status' AND c.id = '$id_manifest' ");


	      $column_order = array(null,"b.nama_pengirim","b.nomor","b.no_polisi","b.no_rangka","b.nama_jenis","d.singkatan");
	      $column_search = array('b.nama_pengirim','b.nomor','b.no_polisi','b.no_rangka','b.nama_jenis','b.merk','d.singkatan'); //set column field database for datatable searchable 
	      $order = array('a.id' => 'desc'); // default order

	      $list = $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
	      $data = array();
	        $no = $_POST['start'];
	        foreach ($list['result'] as $rowi) {

	            $no++;
	            $row = array();
	            $row[] = $no;

	            $row[] = $rowi->nama_pengirim;
	            $row[] = $rowi->nomor;
	            $row[] = $rowi->no_polisi;
	            $row[] = $rowi->no_rangka;
	            $row[] = $rowi->merk_type;
	            $row[] = $rowi->kategori_kendaraan;
	            $row[] = "<button type='button' class='btn btn-danger btn-sm' onclick='hapus(\"det_manifest\",\"id\",\"".$rowi->id."\",\"#mTable\")'> <i class='fa fa-trash'></i> </button>";
	            
	            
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

	public function selesai($id_manifest){
		$this->db->where("id",$id_manifest);
		$this->db->update("manifest",[
			"status" => 1,
			"last_update" => date("Y-m-d")
		]);
		echo json_encode(["status"=>true]);
	}

	public function index(){
		$data["title"] = $this->appinfo->appname;
		$data["menu"] = "Tally";
		$data["submenu"] = "";
		$data["otoritas"] = $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"]];
		$data["kapal"] = $this->db->get("kapal");

		if (isset($_GET["kapal_id"])){
			$x = $this->db->get_where("kapal",["id"=>$this->input->get("kapal_id")]);
			if ($x->num_rows() > 0){

				if (isset($_GET["menu"]) && $_GET["menu"] == "add-manifest"){
					$data["view"] = "add-manifest";
					$data["kapal_id"] = $x->row("id");
					$data["nama_kapal"] = $x->row("nama");
					$data["wilayah"] = $this->db->get("wilayah");
				} else if (isset($_GET["id_manifest"])) {
					$data_manifest = $this->db->query("
						SELECT a.*,b.nama as nm_dari,c.nama as nm_tujuan FROM manifest a
						LEFT JOIN wilayah b ON a.dari=b.id
						LEFT JOIN wilayah c ON a.tujuan=c.id
						WHERE a.status='0' AND id_kapal='".$x->row("id")."' AND a.id = '$_GET[id_manifest]'
					");
					if ($data_manifest->num_rows() > 0){
						$data["submenu"] = $x->row("nama");
						$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
						$data["view"] = "list-fitur";
						$data["kapal_id"] = $x->row("id");
						$data["manifest"] = $data_manifest;
					}
				} else {
					$data["view"] = "list-sandar";
					$data["kapal_id"] = $x->row("id");
					$data["nama_kapal"] = $x->row("nama");
					$data["list_sandar"] = $this->db->query("
						SELECT 
						a.id, a.w_sandar, a.w_berangkat, a.keterangan
						,b.nama as dari,c.nama as tujuan FROM manifest a
						LEFT JOIN wilayah b ON a.dari=b.id
						LEFT JOIN wilayah c ON a.tujuan=c.id
						WHERE a.status='0' AND id_kapal='".$x->row("id")."'
					")->result();
				}
				/*$data_manifest = $this->db->query("
					SELECT a.*,b.nama as nm_dari,c.nama as nm_tujuan FROM manifest a
					LEFT JOIN wilayah b ON a.dari=b.id
					LEFT JOIN wilayah c ON a.tujuan=c.id
					WHERE a.status='0' AND id_kapal='".$x->row("id")."'
				");
				if ($data_manifest->num_rows() > 0){
					$data["submenu"] = $x->row("nama");
					$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
					$data["view"] = "list-fitur";
					$data["kapal_id"] = $x->row("id");
					$data["manifest"] = $data_manifest;
				} else {
					$data["view"] = "add-manifest";
					$data["kapal_id"] = $x->row("id");
					$data["nama_kapal"] = $x->row("nama");
					$data["wilayah"] = $this->db->get("wilayah");
				}*/
			}
		}
		$this->load->view('admin/tally', $data, FALSE);
	}

}

/* End of file Tally.php */
/* Location: ./application/controllers/admin/Tally.php */