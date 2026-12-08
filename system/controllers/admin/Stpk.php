<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH .'third_party/mpdf/vendor/autoload.php';

class Stpk extends CI_Controller {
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
		$data["menu"] = "Pengiriman Kendaraan";
		$data["submenu"] = "";
		$data["otoritas"] = $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"]];
		$data["kapal"] = $this->db->get("kapal");
		$data["kendaraan"] = $this->db->get("kendaraan");
		$data["wilayah"] = $this->db->get("wilayah");
		$data["kat_kendaraan"] = $this->db->get("kat_kendaraan");
		$this->load->view('admin/stpk', $data, FALSE);
	}

	public function edit_data($id = '0'){
		$data = $this->db->query("
			SELECT a.*, b.nama as nm_kapal, d.nama as awal, e.nama as akhir FROM stpk a
			LEFT JOIN kapal b ON a.id_kapal = b.id 
			LEFT JOIN wilayah d ON a.dari=d.id
			LEFT JOIN wilayah e ON a.tujuan=e.id
			WHERE a.id = '$id'
		");
		if ($data->num_rows() > 0){
			$kirim["data"] = $data->result_array()[0];
			$kirim["kapal"] = $this->db->get("kapal");
			$kirim["wilayah"] = $this->db->get("wilayah");
			$this->load->view('admin/form/edit_stpk', $kirim, FALSE);
		}
	}

	public function det_stpk($id = '0'){
		// $data = $this->db->get_where("stpk",["id"=>$id]);
		$data = $this->db->query("
			SELECT a.*, b.nama as nm_kapal, d.nama as awal, e.nama as akhir FROM stpk a
			LEFT JOIN kapal b ON a.id_kapal = b.id 
			LEFT JOIN wilayah d ON a.dari=d.id
			LEFT JOIN wilayah e ON a.tujuan=e.id
			WHERE a.id = '$id'
		");
		if ($data->num_rows() > 0){
			$kirim["data"] = $data->row();
			$this->load->view('admin/html/detail_stpk', $kirim, FALSE);
		}
	}

	public function get_invoice($id='0'){
		$data = $this->db->query("
			SELECT a.*, b.nama as nm_kapal, d.nama as awal, e.nama as akhir FROM stpk a
			LEFT JOIN kapal b ON a.id_kapal = b.id 
			LEFT JOIN wilayah d ON a.dari=d.id
			LEFT JOIN wilayah e ON a.tujuan=e.id
			WHERE a.id = '$id'
		");
		if ($data->num_rows() > 0){
			$kirim["data"] = $data->row();
			$kirim["title"] = $this->appinfo->appname;
			$kirim["user"] = $this->db_model->get_user($this->id_user)->result()[0];
			$this->load->view('admin/html/invoice_stpk', $kirim, FALSE);
		}
	}

	public function print_stpk($id='0'){
		$data = $this->db->query("
			SELECT a.*, b.nama as nm_kapal, d.nama as awal, e.nama as akhir,g.singkatan as kat FROM stpk a
			LEFT JOIN kapal b ON a.id_kapal = b.id 
			LEFT JOIN wilayah d ON a.dari=d.id
			LEFT JOIN wilayah e ON a.tujuan=e.id
			LEFT JOIN kat_kendaraan g ON a.kategori_kendaraan=g.nama
			WHERE a.id = '$id'
		");
		if ($data->num_rows() > 0){
			$kirim["data"] = $data->row();;
			$html = $this->load->view('admin/html/data_stpk', $kirim, TRUE);
			$mpdf = new \Mpdf\Mpdf();	
			$mpdf->WriteHTML($html);
			$mpdf->Output("stpk.pdf",\Mpdf\Output\Destination::DOWNLOAD);
		}
	}

	public function print_stpk2($id='0'){
		$data = $this->db->query("
			SELECT a.*, b.nama as nm_kapal, d.nama as awal, e.nama as akhir,g.singkatan as kat FROM stpk a
			LEFT JOIN kapal b ON a.id_kapal = b.id 
			LEFT JOIN wilayah d ON a.dari=d.id
			LEFT JOIN wilayah e ON a.tujuan=e.id
			LEFT JOIN kat_kendaraan g ON a.kategori_kendaraan=g.nama
			WHERE a.id = '$id'
		");
		if ($data->num_rows() > 0){
			$kirim["data"] = $data->row();;
			header("Content-type: application/vnd-ms-excel");
			header("Content-Disposition: attachment; filename=Stpk.xls");
			$this->load->view('admin/html/data_stpk', $kirim, FALSE);
		}
	}

	public function diterima(){
		$id = $this->input->post("id");
		$this->db->where("id",$id);
		$this->db->update("stpk",["status"=>4,"tgl_tiba"=>date("Y-m-d")]);
		echo json_encode(["status"=>true,"message"=>"Berhasil.."]);
	}
	
	
	public function get_stpk(){
		$this->load->model('DataTable');

		if (isset($_GET["f_tanggal"]) && $_GET["f_tanggal"] != ''){

			$query = $this->db->select("a.*,f.nama as rc, d.nama as dari_b, e.nama as tujuan_b ,concat(b.nama,' (', b.warna ,') ') as nama_kapal")->from("stpk a")
		  ->join("kapal b","a.id_kapal = b.id","left")
		  ->join("wilayah d","a.dari = d.id","left")
		  ->join("wilayah e","a.tujuan = e.id","left")
		  ->join("pengguna f","a.last_user = f.id_user","left")
		  ->where("date(a.created_at) = '$_GET[f_tanggal]' ");

		} else if (isset($_GET["kategori"]) && $_GET["kategori"] != '') {

			$query = $this->db->select("a.*,f.nama as rc, d.nama as dari_b, e.nama as tujuan_b ,concat(b.nama,' (', b.warna ,') ') as nama_kapal")->from("stpk a")
			  ->join("kapal b","a.id_kapal = b.id","left")
			  ->join("wilayah d","a.dari = d.id","left")
			  ->join("wilayah e","a.tujuan = e.id","left")
			  ->join("pengguna f","a.last_user = f.id_user","left")
			  ->where("kategori_kendaraan = '$_GET[kategori]' ");

		} else {
			$query = $this->db->select("a.*,f.nama as rc, d.nama as dari_b, e.nama as tujuan_b ,concat(b.nama,' (', b.warna ,') ') as nama_kapal")->from("stpk a")
		  ->join("kapal b","a.id_kapal = b.id","left")
		  ->join("wilayah d","a.dari = d.id","left")
		  ->join("wilayah e","a.tujuan = e.id","left")
		  ->join("pengguna f","a.last_user = f.id_user","left");
		}


	      $column_order = array(null,"a.created_at","a.nama_jenis","a.nomor","d.nama","e.nama","f.nama","a.status",null);
	      $column_search = array('b.nama','a.nama_jenis','a.lansir','a.nomor','a.penanggung_jawab','a.no_rangka','a.no_mesin','a.no_polisi','f.nama'); //set column field database for datatable searchable 
	      $order = array('a.id' => 'desc'); // default order

	      $list = $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
	      $data = array();
	        $no = $_POST['start'];
	        foreach ($list['result'] as $rowi) {

	        	$sts = "";
	        	$he = "";
	        	if ($rowi->status == "0"){
	        		$he = '
	        			<a class="dropdown-item" href="#" onclick="editStpk(\''.$rowi->id.'\')">Edit</a>
	                        <a class="dropdown-item" href="#" onclick="hapus(\'stpk\',\'id\',\''.$rowi->id.'\',\'#mTable\')">Hapus</a>
	        		';
	        		$sts = "<span style='font-size:13px;color:red;'>Belum bayar</span>";
	        	} else if ($rowi->status == "1"){
	        		$sts = "<span style='font-size:13px;color:red;'>Penumpukan awal</span>";
	        		$he = '
	        			<!-- <a class="dropdown-item" href="#" onclick="editStpk(\''.$rowi->id.'\')">Edit</a> -->
	                        <a class="dropdown-item" href="#" onclick="hapus(\'stpk\',\'id\',\''.$rowi->id.'\',\'#mTable\')">Hapus</a>
	        		';
	        	} else if ($rowi->status == "2"){
	        		$sts = "<span style='font-size:13px;color:#13558F;'>Di Kapal</span>";
	        		if ($this->role == "1"){
	        			$he = '
		        			<!-- <a class="dropdown-item" href="#" onclick="editStpk(\''.$rowi->id.'\')">Edit</a> -->
		                        <a class="dropdown-item" href="#" onclick="hapus(\'stpk\',\'id\',\''.$rowi->id.'\',\'#mTable\')">Hapus</a>
		        		';
	        		}
	        	} else if ($rowi->status == "3"){
	        		$sts = "<span style='font-size:13px;color:#C5840C;'>Penumpukan Tujuan</span>";
	        		$he = '
	        			<a class="dropdown-item" href="#" onclick="diterima(\''.$rowi->id.'\')">Diterima</a>
	        		';
	        	}  else if ($rowi->status == "4"){
	        		$sts = "<span style='font-size:13px;color:#19A302;'>Selesai</span>";
	        	}  else if ($rowi->status == "5"){
	        		$sts = "<span style='font-size:13px;color:#3816B5;'>Batal</span>";
	        	}


	            $no++;
	            $row = array();
	            $row[] = $no;
	            $row[] = explode(" ", $rowi->created_at)[0];
	            $row[] = $rowi->nama_jenis;
	            $row[] = $rowi->nomor;
	            $row[] = $rowi->dari_b;
	            $row[] = $rowi->tujuan_b;
	            $row[] = $rowi->rc;
	            $row[] = $sts;
		        $row[] = '
		        	<div class="btn-group">
	                    <button type="button" class="btn btn-xs btn-secondary btn-flat dropdown-toggle dropdown-icon" data-toggle="dropdown" aria-expanded="false">
	                      Action
	                      <div class="dropdown-menu" style="z-index:9999" role="menu" style="">
	                      <a class="dropdown-item" href="#" onclick="cetak_qr(\''.$rowi->nomor.'\')"">Cetak QR</a>
	                      <a class="dropdown-item" href="#" onclick="cetakInvoice(\''.$rowi->id.'\')"">Cetak Invoice</a>
	                        <a class="dropdown-item" href="#" onclick="detailStpk(\''.$rowi->id.'\')">Detail</a>
	                        '.$he.'
	                      </div>
	                    </button>
	                  </div>

	                  <div class="btn-group">
	                    <button type="button" class="btn btn-xs btn-info btn-flat dropdown-toggle dropdown-icon" data-toggle="dropdown" aria-expanded="false">
	                      STPK
	                      <div class="dropdown-menu" style="z-index:9999" role="menu" style="">
	                      <a class="dropdown-item" href="#" onclick="printStpk(\''.$rowi->id.'\')"">Cetak PDF</a>
	                      <a class="dropdown-item" href="#" onclick="excelStpk(\''.$rowi->id.'\')"">Download Excel</a>
	                      </div>
	                    </button>
	                  </div>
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

}