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

	public function get_kapal(){
		$sql 	= "select * from kapal order by id asc";
		$query 	= $this->db->query($sql);
		$html 	= "<option value=''>Pilih</option>";
		$html 	.= "<option value='0'>Pilih Semua Kapal</option>";
		foreach($query->result() as $a ){
			$html .= "<option value='$a->id'>$a->nama</option>";
		}
		echo $html;
	}
	
	public function get_voyage($id_kapal){
		if($id_kapal==0){
			$sql 	= "select b.id_voyage,c.no as nama from log_scan a inner join stpk b on a.id_stpk=b.id inner join voyage c on b.id_voyage=c.id where b.id_kapal=$id_kapal group by b.id_voyage order by a.id desc";
		}
		else{
			$sql 	= "select b.id_voyage,c.no as nama from log_scan a inner join stpk b on a.id_stpk=b.id inner join voyage c on b.id_voyage=c.id group by b.id_voyage order by a.id desc";
		}
		$query 	= $this->db->query($sql);
		$html 	= "<option value=''>Pilih</option>";
		$html 	.= "<option value='0'>Pilih Semua Voyage</option>";
		foreach($query->result() as $a ){
			$html .= "<option value='$a->id_voyage'>$a->nama</option>";
		}
		echo $html;
	}
	
	public function get_status($id_kapal,$id_voyage){
		if($id_kapal!=0 && $id_voyage!=0){
			$sql 	= "select a.status from log_scan a inner join stpk b on a.id_stpk=b.id where b.id_kapal=$id_kapal and b.id_voyage='$id_voyage' group by a.status order by a.status";
		}
		else if($id_kapal==0 && $id_voyage!=0){
			$sql 	= "select a.status from log_scan a inner join stpk b on a.id_stpk=b.id where b.id_voyage='$id_voyage' asc group by a.status order by a.status";
		}
		else if($id_kapal!=0 && $id_voyage==0){
			$sql 	= "select a.status from log_scan a inner join stpk b on a.id_stpk=b.id where b.id_kapal=$id_kapal  group by a.status order by a.status";
		}
		else{
			$sql 	= "select a.status from log_scan a inner join stpk b on a.id_stpk=b.id order  group by a.status order by a.status";
		}		$query 	= $this->db->query($sql);
		$html 	= "<option value=''>Pilih</option>";
		$html 	.= "<option value='0'>Pilih Semua Voyage</option>";
		foreach($query->result() as $a ){
		    if ($a->status == 1){
		        $status = 'Di Penumpukan';
		    }else {
		        $status = 'Di Kapal';
		    }
			$html .= "<option value='$a->status'>$status</option>";
		}
		echo $html;
	}

	public function get_scan(){
		$this->load->model('DataTable');
		$id_kapal 	= $this->input->post("id_kapal");
		$id_voyage 	= $this->input->post("id_voyage");
		$status 	= $this->input->post("status");
		if($id_kapal!=0 && $id_voyage!=0 && $status!=0){
			$query = $this->db->select("a.*,b.nomor,e.username,d.nama_kategori")->from("log_scan a")
				->join("stpk b","a.id_stpk = b.id","left")
				->join("kat_kendaraan c","b.id_kategori = c.id","left")
				->join("kategori d","c.id_kategori = d.id","left")
				->join("users e", "a.id_user = e.id","left") 
				->where("b.id_kapal=$id_kapal and b.id_voyage=$id_voyage and a.status=$status");
		}
		else if($id_kapal!=0 && $id_voyage==0 && $status==0){
			$query = $this->db->select("a.*,b.nomor,e.username,d.nama_kategori")->from("log_scan a")
				->join("stpk b","a.id_stpk = b.id","left")
				->join("kat_kendaraan c","b.id_kategori = c.id","left")
				->join("kategori d","c.id_kategori = d.id","left")
				->join("users e", "a.id_user = e.id","left") 
				->where("b.id_kapal=$id_kapal");
		}
		else if($id_kapal!=0 && $id_voyage!=0 && $status==0){
			$query = $this->db->select("a.*,b.nomor,e.username,d.nama_kategori")->from("log_scan a")
				->join("stpk b","a.id_stpk = b.id","left")
				->join("kat_kendaraan c","b.id_kategori = c.id","left")
				->join("kategori d","c.id_kategori = d.id","left")
				->join("users e", "a.id_user = e.id","left") 
				->where("b.id_kapal=$id_kapal and b.id_voyage=$id_voyage");
		}
		else if($id_kapal!=0 && $id_voyage==0 && $status!=0){
			$query = $this->db->select("a.*,b.nomor,e.username,d.nama_kategori")->from("log_scan a")
				->join("stpk b","a.id_stpk = b.id","left")
				->join("kat_kendaraan c","b.id_kategori = c.id","left")
				->join("kategori d","c.id_kategori = d.id","left")
				->join("users e", "a.id_user = e.id","left") 
				->where("b.id_kapal=$id_kapal and a.status=$status");
		}
		else if($id_kapal==0 && $id_voyage==0 && $status==0){
			$query = $this->db->select("a.*,b.nomor,e.username,d.nama_kategori")->from("log_scan a")
				->join("stpk b","a.id_stpk = b.id","left")
				->join("kat_kendaraan c","b.id_kategori = c.id","left")
				->join("kategori d","c.id_kategori = d.id","left")
				->join("users e", "a.id_user = e.id","left");
		}
		else if($id_kapal==0 && $id_voyage!=0 && $status!=0){
			$query = $this->db->select("a.*,b.nomor,e.username,d.nama_kategori")->from("log_scan a")
				->join("stpk b","a.id_stpk = b.id","left")
				->join("kat_kendaraan c","b.id_kategori = c.id","left")
				->join("kategori d","c.id_kategori = d.id","left")
				->join("users e", "a.id_user = e.id","left") 
				->where("b.id_voyage=$id_voyage and a.status=$status");
		}
		else if($id_kapal==0 && $id_voyage!=0 && $status==0){
			$query = $this->db->select("a.*,b.nomor,e.username,d.nama_kategori")->from("log_scan a")
				->join("stpk b","a.id_stpk = b.id","left")
				->join("kat_kendaraan c","b.id_kategori = c.id","left")
				->join("kategori d","c.id_kategori = d.id","left")
				->join("users e", "a.id_user = e.id","left") 
				->where("b.id_voyage=$id_voyage");
		}
		else 
		// if($id_kapal==0 && $id_voyage==0 && $status!=0)
		{
			$query = $this->db->select("a.*,b.nomor,e.username,d.nama_kategori")->from("log_scan a")
				->join("stpk b","a.id_stpk = b.id","left")
				->join("kat_kendaraan c","b.id_kategori = c.id","left")
				->join("kategori d","c.id_kategori = d.id","left")
				->join("users e", "a.id_user = e.id","left") 
				->where("a.status=$status");
		}

	    $column_order = array(null,"b.nomor","d.nama_kategori","a.status","a.created_at","a.keterangan",null);
	    $column_search = array("b.nomor","d.nama_kategori","a.status","a.created_at","a.keterangan"); //set column field database for datatable searchable 
	    $order = array('a.created_at' => 'desc'); // default order

	    $list = $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
	    $data = array();
	        $no = $_POST['start'];
	        foreach ($list['result'] as $rowi) {

	            $no++;
	            $row = array();
	            $row[] = $no;
	            $row[] = $rowi->nomor;
	            $row[] = $rowi->username;
	            $row[] = $rowi->nama_kategori;
	            $row[] = $rowi->status;
	            $row[] = $rowi->created_at;
	            $row[] = $rowi->keterangan;
	            $row[] = "<button class='btn btn-primary' href='#' onclick='detail($rowi->nomor)'>Detail</button>";
	            
	            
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
                $url    = base_url('assets/upload/'.$rowi->foto);
	            $no++;
	            $row = array();
	            $row[] = $no;

	            $row[] = $rowi->nama;
	            $row[] = $rowi->keterangan;
	            $row[] = "<img onClick=\"test('$url')\" src='".base_url('assets/upload/'.$rowi->foto)."'  height='auto' width='100px'>";
	            
	            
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
				SELECT a.*,if(a.merk='',f.nama,a.merk) as merkx,g.nama_kategori,b.nama as nm_kapal, d.nama as awal, e.nama as akhir FROM stpk a
				LEFT JOIN kapal b ON a.id_kapal = b.id 
				LEFT JOIN wilayah d ON a.dari=d.id
				LEFT JOIN wilayah e ON a.tujuan=e.id
				LEFT JOIN kat_kendaraan f ON a.id_kategori = f.id
				LEFT JOIN kategori g ON f.id_kategori=g.id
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