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
		$this->load->model('Stpk_history_model');
		$this->load->model('Harga_model');
    }
    
    public function index(){
        $data["title"] 			= $this->appinfo->appname;
		$data["menu"] 			= "Pengiriman Kendaraan";
		$data["submenu"] 		= "";
		$data["otoritas"] 		= $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] 	= ["Admin",$data["menu"]];
		$data["kapal"] 			= $this->db->get("kapal");
		$data["kendaraan"] 		= $this->db->get("kendaraan");
		$data["wilayah"] 		= $this->db->get("wilayah");
		$query 					= $this->db->query("select * from otori where id_menu=4 and id_role=$this->role");
		$data["created"] 		= $query->row("created");
		$data["updated"] 		= $query->row("updated");
		$data["deleted"] 		= $query->row("deleted");
		$this->load->view('admin/stpk', $data, FALSE);
	}

    public function get_filter_kategori($id_kapal,$id_voyage){
        $scope_sql = $this->response->scope_where_sql($this->role, 'a');
        $list_filter = $this->db->query(" SELECT c.id,c.nama_kategori FROM stpk a 
            inner join kat_kendaraan b on a.id_kategori = b.id 
            inner join kategori c on b.id_kategori=c.id
            WHERE a.id_kapal=$id_kapal and a.id_voyage = '$id_voyage' $scope_sql group by c.id ");
		$html = '<option value=""></option>';
		foreach ($list_filter->result() as $d) {
			$html .= "<option value='$d->id'>$d->nama_kategori</option>";
		}
		echo $html;
    }
    
     public function get_kategori2($id_kapal,$id_voyage,$id_filter){
        $scope_sql = $this->response->scope_where_sql($this->role, 'a');
        $list_filter = $this->db->query(" SELECT b.id,b.nama FROM stpk a 
            left join kat_kendaraan b on a.id_kategori = b.id 
            left join kategori c on b.id_kategori=c.id
            WHERE a.id_kapal=$id_kapal and a.id_voyage = '$id_voyage' and c.id='$id_filter' $scope_sql group by b.id ");
		$html = '<option value=""></option>';
		foreach ($list_filter->result() as $d) {
			$html .= "<option value='$d->id'>$d->nama</option>";
		}
		echo $html;
    }
    
	public function edit_data($id = '0'){
		$data = $this->db->query("
			SELECT a.*,g.id as id_filter,f.nama as nama_kategori,b.nama as nm_kapal, d.nama as awal, e.nama as akhir FROM stpk a
			LEFT JOIN kapal b ON a.id_kapal = b.id 
			LEFT JOIN wilayah d ON a.dari=d.id
			LEFT JOIN wilayah e ON a.tujuan=e.id
			LEFT JOIN kat_kendaraan f on a.id_kategori=f.id
			LEFT JOIN kategori g on g.id=f.id_kategori
			WHERE a.id = '$id'
		");
		if ($data->num_rows() > 0){
			$row_data = $data->result_array()[0];
			if (!$this->response->is_stpk_allowed_for_role($this->role, $row_data['dari'])){
				echo '<div class="alert alert-danger mb-0">Anda tidak memiliki akses untuk data ini.</div>';
				return;
			}
			$kirim["data"] = $row_data;
			$kirim["kapal"] = $this->db->get("kapal");
			$kirim["voyage"] = $this->db->get_where("voyage",["id_kapal"=>$data->row('id_kapal')]);
			$kirim["kat_kendaraan"] = $this->db->get_where("kat_kendaraan",["id_kategori"=>$data->row('id_filter')]);
			$kirim["wilayah"] = $this->db->get("wilayah");
			$this->load->view('admin/form/edit_stpk', $kirim, FALSE);
		}
	}
	
	public function delete_stpk($id = '0'){
	    date_default_timezone_set('Asia/Makassar');
	    $update_date 	= date("Y-m-d H:i:s");
		$last_update    = $update_date;
		$last_user      = $this->id_user;
		$target_row     = $this->db->where('id', (int)$id)->get('stpk')->row();
		if ($target_row && !$this->response->is_stpk_allowed_for_role($this->role, $target_row->dari)){
			$this->response->send(false, "Anda tidak memiliki akses untuk data ini");
			return;
		}
		$before         = $this->Stpk_history_model->get_rows_by_id($id);
	    $this->db->query("update stpk set status = 10, last_user = $last_user, last_update = '$update_date' where id = $id");
	    $this->Stpk_history_model->log_diff_rows($before, ['status' => 10], 'DELETE', 'admin/stpk/delete_stpk', $this->id_user);
	    $this->response->send(true,"Stpk Berhasil Di Hapus");
	}

	public function get_kategori($id_filter){
		$list_voyage = $this->db->query(" SELECT * FROM kat_kendaraan WHERE id_kategori = '$id_filter' ");
		$html = '<option value=""></option>';
		foreach ($list_voyage->result() as $d) {
			if (isset($_GET["id_kategori"])){
				$html .= "<option value='$d->id' ". ($_GET["id_kategori"] == $d->id ? "selected":"") .">$d->nama</option>";
			} else {
				$html .= "<option value='$d->id'>$d->nama</option>";
			}
		}
		echo $html;
	}
	
	
	public function get_voyage($id_filter){
		$list_voyage = $this->db->query("SELECT * FROM voyage WHERE id_kapal = '$id_filter' order by id desc ");
		$html = '<option value=""></option>';
		foreach ($list_voyage->result() as $d) {
			if (isset($_GET["id_kategori"])){
				$html .= "<option value='$d->id' ". ($_GET["id"] == $d->id ? "selected":"") .">$d->no</option>";
			} else {
				$html .= "<option value='$d->id'>$d->no</option>";
			}
		}
		echo $html;
	}
	
		public function get_kapal($id_filter){
		$list_voyage = $this->db->query(" SELECT * FROM kapal WHERE id = '$id_filter' ");
		$html = '<option value=""></option>';
		foreach ($list_voyage->result() as $d) {
			if (isset($_GET["id_kategori"])){
				$html .= "<option value='$d->id' ". ($_GET["id"] == $d->id ? "selected":"") .">$d->nama</option>";
			} else {
				$html .= "<option value='$d->id'>$d->no</option>";
			}
		}
		echo $html;
	}

	public function edit_stpk2(){
		$data = $_POST;
		unset($data["token"]);
		$data["last_user"] = $this->id_user;
		$data["harga"] = $this->Harga_model->resolve_harga(
			$data["id_kategori"],
			isset($data["id_ekspedisi"]) ? $data["id_ekspedisi"] : 0,
			isset($data["dari"]) ? $data["dari"] : 0,
			isset($data["tujuan"]) ? $data["tujuan"] : 0,
			$data["muatan"],
			false
		);
		$id_kategori= $_POST['id_kategori'];
		$data['kategori_kendaraan'] = $this->db->query("select nama from kat_kendaraan where id=$id_kategori")->row('nama');
		date_default_timezone_set('Asia/Makassar');
		$update_date 	= date("Y-m-d H:i:s");
		$data['last_update'] = $update_date;
		$data['last_user'] = $this->id_user;
		$foto = null;
		$pic_foto = null;
         if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0){
         	$ext2 = explode(".", $_FILES["foto"]["name"]);
			$ext2 = end($ext2);
			$nameGbr2 = "IMG_".strtotime("now").rand(100000,999999).".jpg";
			$pathx = "assets/upload/";
			$data["foto"] = $nameGbr2;
			move_uploaded_file($_FILES["foto"]["tmp_name"], $pathx.$nameGbr2);
		}

		if (isset($_FILES["pic_foto"]) && $_FILES["pic_foto"]["error"] == 0){
		    $ext = explode(".", $_FILES["pic_foto"]["name"]);
			$ext = end($ext);
			$nameGbrPic = "IMG_".strtotime("now").rand(100000,999999)."_PIC.jpg";
			$path = "assets/upload/";
			$data["pic_foto"] = $nameGbrPic;
			
			move_uploaded_file($_FILES["pic_foto"]["tmp_name"], $path.$nameGbrPic);
		}
		
		$nomor_stpk = $data["nomor"];
		$existing_stpk = $this->db->where("nomor", $nomor_stpk)->get("stpk")->row();
		if ($existing_stpk && !$this->response->is_stpk_allowed_for_role($this->role, $existing_stpk->dari)){
			$this->response->send(false, "Anda tidak memiliki akses untuk data ini");
			return;
		}
		if (isset($data["dari"]) && !$this->response->is_stpk_allowed_for_role($this->role, $data["dari"])){
			$this->response->send(false, "Anda tidak memiliki akses untuk asal pengiriman tersebut");
			return;
		}
		$before = $this->Stpk_history_model->get_rows_by_nomor($nomor_stpk);
		$this->db->where("nomor",$nomor_stpk);
		unset($data["nomor"]);
        $this->db->update("stpk",$data);
		$this->Stpk_history_model->log_diff_rows($before, $data, 'UPDATE', 'admin/stpk/edit_stpk2', $this->id_user);

       

        $this->response->send(true,"Stpk Berhasil di Edit");
	}

	public function det_stpk($id = '0'){
		// $data = $this->db->get_where("stpk",["id"=>$id]);
		$data = $this->db->query("
			SELECT a.*, b.nama as nm_kapal, d.nama as awal, e.nama as akhir,f.nama_ekspedisi,h.nama_kategori as kategori, g.nama as merk_type FROM stpk a
			LEFT JOIN kapal b ON a.id_kapal = b.id 
			LEFT JOIN wilayah d ON a.dari=d.id
			LEFT JOIN wilayah e ON a.tujuan=e.id
			LEFT JOIN ekspedisi f ON a.id_ekspedisi = f.id
			LEFT JOIN kat_kendaraan g ON a.id_kategori = g.id
			LEFT JOIN kategori h ON g.id_kategori = h.id
			WHERE a.id = '$id'
		");
		$nomor  = $data->row("nomor"); 
		$detail = $this->db->query("
		    select * from det_stpk where nomor_stpk='$nomor'
		");
		if ($data->num_rows() > 0){
			$row_data = $data->row();
			if (!$this->response->is_stpk_allowed_for_role($this->role, $row_data->dari)){
				echo '<div class="alert alert-danger mb-0">Anda tidak memiliki akses untuk melihat data ini.</div>';
				return;
			}
			$kirim["data"] = $row_data;
			$kirim['role'] = $this->role;
			$kirim['detail'] = $detail;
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
			$row_data = $data->row();
			if (!$this->response->is_stpk_allowed_for_role($this->role, $row_data->dari)){
				show_error("Anda tidak memiliki akses untuk data ini.", 403, "Akses Ditolak");
				return;
			}
			$kirim["data"] = $row_data;
			$kirim["title"] = $this->appinfo->appname;
			$kirim["user"] = $this->db_model->get_user($this->id_user)->result()[0];
			$this->load->view('admin/html/invoice_stpk', $kirim, FALSE);
		}
	}

	public function print_stpk($id='0'){
		$data = $this->db->query("
			SELECT a.*, b.nama as nm_kapal, d.nama as awal, e.nama as akhir,h.nama_kategori,
			lpad(day(a.created_at),2,0) as hari, lpad(month(a.created_at),2,0) as bulan,
			year(a.created_at) as tahun,DATE_FORMAT(a.created_at, '%d-%m-%Y') as tgl, g.nama as merk_type  FROM stpk a
			LEFT JOIN kapal b ON a.id_kapal = b.id 
			LEFT JOIN wilayah d ON a.dari=d.id
			LEFT JOIN wilayah e ON a.tujuan=e.id
			LEFT JOIN kat_kendaraan g ON a.id_kategori=g.id
			left join kategori h on g.id_kategori=h.id
			WHERE a.id = '$id'
		");
		if ($data->num_rows() > 0){
			$row_data = $data->row();
			if (!$this->response->is_stpk_allowed_for_role($this->role, $row_data->dari)){
				show_error("Anda tidak memiliki akses untuk data ini.", 403, "Akses Ditolak");
				return;
			}
			$kirim["data"] = $row_data;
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
			$row_data = $data->row();
			if (!$this->response->is_stpk_allowed_for_role($this->role, $row_data->dari)){
				show_error("Anda tidak memiliki akses untuk data ini.", 403, "Akses Ditolak");
				return;
			}
			$kirim["data"] = $row_data;
			header("Content-type: application/vnd-ms-excel");
			header("Content-Disposition: attachment; filename=Stpk.xls");
			$this->load->view('admin/html/data_stpk', $kirim, FALSE);
		}
	}

	public function diterima(){
		$id = $this->input->post("id");
		date_default_timezone_set('Asia/Makassar');
		$target_row = $this->db->where('id', (int)$id)->get('stpk')->row();
		if ($target_row && !$this->response->is_stpk_allowed_for_role($this->role, $target_row->dari)){
			echo json_encode(["status"=>false,"message"=>"Anda tidak memiliki akses untuk data ini"]);
			return;
		}
		$before = $this->Stpk_history_model->get_rows_by_id($id);
		$upd = ["status"=>4,"tgl_tiba"=>date("Y-m-d"),"last_user"=>$this->id_user,"last_update"=>date("Y-m-d H:i:s")];
		$this->db->where("id",$id);
		$this->db->update("stpk",$upd);
		$this->Stpk_history_model->log_diff_rows($before, $upd, 'STATUS', 'admin/stpk/diterima', $this->id_user);
		echo json_encode(["status"=>true,"message"=>"Berhasil.."]);
	}
	
	
	public function get_stpk(){
		$this->load->model('DataTable');
		$updated 		= $this->input->post("updated");
	  	$deleted 		= $this->input->post("deleted");

		$has_get_filter = isset($_GET["id_kapal"]) && isset($_GET["voyage"]) && $_GET["id_kapal"] !== '' && $_GET["voyage"] !== '';
		$search_value   = isset($_POST['search']['value']) ? trim($_POST['search']['value']) : '';

		if ($has_get_filter){
			$query = $this->db->select("a.id,a.created_at,a.nomor,a.status,i.nama_kategori,f.nama as rc,d.nama as dari_b,e.nama as tujuan_b")
			->from("stpk a")
			->join("kapal b","a.id_kapal = b.id","left")
			->join("wilayah d","a.dari = d.id","left")
			->join("wilayah e","a.tujuan = e.id","left")
			->join("pengguna f","a.created_by = f.id_user","left")
			->join("voyage g","a.id_voyage = g.id","left")
			->join("kat_kendaraan h","a.id_kategori = h.id","left")
			->join("kategori i","h.id_kategori = i.id","left")
			->where("a.id_kapal", $_GET["id_kapal"])
			->where("g.id", $_GET["voyage"]);

			if (isset($_GET["filter_kategori"]) && $_GET["filter_kategori"] != ''){
				$this->db->where("i.id", $_GET["filter_kategori"]);
			}

			if (isset($_GET["kategori"]) && $_GET["kategori"] != ''){
				$this->db->where("a.id_kategori", $_GET["kategori"]);
			}

			if (isset($_GET["status"]) && $_GET["status"] != ''){
				$this->db->where("a.status", $_GET["status"]);
			}

			if (isset($_GET["service"]) && $_GET["service"] != ''){
				$this->db->where("a.service", $_GET["service"]);
			}

		} else {
			$query = $this->db->select("a.id,a.created_at,a.nomor,a.status,h.nama_kategori,f.nama as rc,d.nama as dari_b,e.nama as tujuan_b")
		  ->from("stpk a")
		  ->join("kapal b","a.id_kapal = b.id","left")
		  ->join("wilayah d","a.dari = d.id","left")
		  ->join("wilayah e","a.tujuan = e.id","left")
		  ->join("pengguna f","a.created_by = f.id_user","left")
		  ->join("kat_kendaraan g","a.id_kategori = g.id","left")
	      ->join("kategori h","g.id_kategori = h.id","left");
		}


	      $this->response->apply_scope_qb($this->role, 'a');

	      $column_order = array(null,"a.created_at","a.nama_jenis","a.nomor","d.nama","e.nama","f.nama","a.status",null);
	      $column_search = array('b.nama','a.nama_jenis','a.lansir','a.nomor','a.penanggung_jawab','a.no_rangka','a.no_mesin','a.no_polisi','f.nama','a.status'); //set column field database for datatable searchable 
	      $order = array('a.id' => 'desc'); // default order

	      $list = $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
	      $data = array();
	        $no = isset($_POST['start']) ? (int)$_POST['start'] : 0;
	        foreach ($list['result'] as $rowi) {

	        	$sts = "";
	        	$he = "";
	        	if ($rowi->status == "1"){
	        		$sts = "<span style='font-size:13px;color:red;'>Penumpukan</span>";
	        	} else if ($rowi->status == "2"){
	        		$sts = "<span style='font-size:13px;color:#13558F;'>Di Kapal</span>";
	        		
	        	} else if ($rowi->status == "3"){
	        		$sts = "<span style='font-size:13px;color:#C5840C;'>Sampai Tujuan</span>";
	        		
	        	}  else if ($rowi->status == "4"){
	        		$sts = "<span style='font-size:13px;color:#19A302;'>Selesai</span>";
	        	}  else if ($rowi->status == "5"){
	        		$sts = "<span style='font-size:13px;color:#3816B5;'>Batal Penumpukan</span>";
	        	} else if ($rowi->status == "6"){
	        		$sts = "<span style='font-size:13px;color:#3816B5;'>Batal Di Kapal</span>";
	        	}else if ($rowi->status == "7"){
	        		$sts = "<span style='font-size:13px;color:#3816B5;'>Unit Singgah</span>";
	        	}else if ($rowi->status == "10"){
	        		$sts = "<span style='font-size:13px;color:#3816B5;'>Data Telah dihapus</span>";
	        	}
				if($updated == 1 && $deleted == 1){
					$he = '
						<a class="dropdown-item" href="#" onclick="editStpk(\''.$rowi->id.'\')">Edit</a>
						<a class="dropdown-item" href="#" onclick="hapusStpk(\''.$rowi->id.'\')">Hapus</a>
					';
				}
				else if($updated == 0 && $deleted == 1){
					$he = '
						<a class="dropdown-item" href="#" onclick="hapusStpk(\''.$rowi->id.'\')">Hapus</a>
					';
				}
				else if($updated == 1 && $deleted == 0){
					$he = '
						<a class="dropdown-item" href="#" onclick="editStpk(\''.$rowi->id.'\')">Edit</a>
					';
				}
				else{
					$he = '';
				}


	            $no++;
	            $row = array();
	            $row[] = $no;
	            $row[] = explode(" ", $rowi->created_at)[0];
	            $row[] = $rowi->nama_kategori;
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

	      if ($search_value === '' && !$has_get_filter){
	        $records_total = $list['count_filtered'];
	      } else {
	        $this->db->from('stpk a');
	        $this->response->apply_scope_qb($this->role, 'a');
	        $records_total = $this->db->count_all_results();
	      }

	      $output = array(
	        "draw" => isset($_POST['draw']) ? $_POST['draw'] : 0,
	        "recordsTotal" => $records_total,
	        "recordsFiltered" => $list['count_filtered'],
	        "data" => $data
	      );
	      echo json_encode($output);
	}

	public function history(){
		$this->response->require_permission($this->role, 'admin/stpk/history', 'status');
		$data["title"]       = $this->appinfo->appname;
		$data["menu"]        = "Report";
		$data["submenu"]     = "Riwayat Perubahan STPK";
		$data["otoritas"]    = $this->db_model->get_role_name($this->role);
		$data["breadcrumb"]  = ["Admin", $data["menu"], $data["submenu"]];
		$data["table_ready"] = $this->Stpk_history_model->is_ready();
		$data["nomor"]       = trim((string)$this->input->get("nomor"));
		$data["pengguna"]    = $this->db->select("a.id, COALESCE(b.nama, a.username) as nama")
			->from("users a")
			->join("pengguna b", "a.id = b.id_user", "left")
			->order_by("nama", "asc")
			->get();
		$this->load->view('admin/stpk_history', $data, FALSE);
	}

	public function get_history(){
		$this->response->require_permission($this->role, 'admin/stpk/history', 'status');
		if (!$this->Stpk_history_model->is_ready()){
			echo json_encode([
				"draw" => isset($_POST['draw']) ? (int)$_POST['draw'] : 0,
				"recordsTotal" => 0,
				"recordsFiltered" => 0,
				"data" => []
			]);
			return;
		}

		$this->load->model('DataTable');

		$nomor     = trim((string)$this->input->post("nomor"));
		$aksi      = trim((string)$this->input->post("aksi"));
		$id_user   = trim((string)$this->input->post("id_user"));
		$tgl_awal  = trim((string)$this->input->post("tgl_awal"));
		$tgl_akhir = trim((string)$this->input->post("tgl_akhir"));

		$query = $this->db->select("a.id, a.id_stpk, a.nomor_stpk, a.aksi, a.sumber, a.perubahan, a.keterangan, a.updated_at, COALESCE(b.nama, c.username, CONCAT('User #', a.updated_by)) as nama_pelaku, d.name as nama_role")
			->from("histori_stpk a")
			->join("pengguna b", "a.updated_by = b.id_user", "left")
			->join("users c", "a.updated_by = c.id", "left")
			->join("role d", "c.id_role = d.id", "left");

		if ($nomor !== ''){
			$this->db->like("a.nomor_stpk", $nomor);
		}
		if ($aksi !== ''){
			$this->db->where("a.aksi", $aksi);
		}
		if ($id_user !== ''){
			$this->db->where("a.updated_by", (int)$id_user);
		}
		if ($tgl_awal !== ''){
			$this->db->where("DATE(a.updated_at) >=", $tgl_awal);
		}
		if ($tgl_akhir !== ''){
			$this->db->where("DATE(a.updated_at) <=", $tgl_akhir);
		}

		$column_order  = [null, "a.updated_at", "a.nomor_stpk", "a.aksi", "a.sumber", "b.nama", null, null];
		$column_search = ["a.nomor_stpk", "a.aksi", "a.sumber", "b.nama", "c.username", "a.keterangan"];
		$order         = ["a.id" => "desc"];

		$list = $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
		$data = [];
		$no = isset($_POST['start']) ? (int)$_POST['start'] : 0;

		$badge_map = [
			'CREATE'    => 'badge-success',
			'UPDATE'    => 'badge-info',
			'STATUS'    => 'badge-warning',
			'REALISASI' => 'badge-primary',
			'DELETE'    => 'badge-danger',
		];

		foreach ($list['result'] as $rowi){
			$no++;
			$badge = isset($badge_map[$rowi->aksi]) ? $badge_map[$rowi->aksi] : 'badge-secondary';
			$pelaku = htmlspecialchars((string)$rowi->nama_pelaku, ENT_QUOTES, 'UTF-8');
			if (!empty($rowi->nama_role)){
				$pelaku .= '<br><small class="text-muted">' . htmlspecialchars($rowi->nama_role, ENT_QUOTES, 'UTF-8') . '</small>';
			}

			$formatted = $this->Stpk_history_model->format_changes($rowi->perubahan);
			$summary_items = [];
			foreach (array_slice($formatted, 0, 3) as $chg){
				$summary_items[] = '<b>' . htmlspecialchars($chg['field'], ENT_QUOTES, 'UTF-8') . '</b>: '
					. htmlspecialchars($chg['lama'], ENT_QUOTES, 'UTF-8')
					. ' &rarr; '
					. htmlspecialchars($chg['baru'], ENT_QUOTES, 'UTF-8');
			}
			$more = count($formatted) > 3 ? '<br><small class="text-info">+' . (count($formatted) - 3) . ' perubahan lainnya</small>' : '';
			$ringkasan = !empty($summary_items) ? implode('<br>', $summary_items) . $more : '<span class="text-muted">-</span>';

			$row = [];
			$row[] = $no;
			$row[] = date('d-m-Y H:i:s', strtotime($rowi->updated_at));
			$row[] = htmlspecialchars((string)$rowi->nomor_stpk, ENT_QUOTES, 'UTF-8');
			$row[] = '<span class="badge ' . $badge . '">' . htmlspecialchars((string)$rowi->aksi, ENT_QUOTES, 'UTF-8') . '</span>';
			$row[] = '<small>' . htmlspecialchars((string)$rowi->sumber, ENT_QUOTES, 'UTF-8') . '</small>';
			$row[] = $pelaku;
			$row[] = $ringkasan;
			$row[] = '<button type="button" class="btn btn-xs btn-info" onclick="detailHistory(' . (int)$rowi->id . ')"><i class="fa fa-eye"></i> Detail</button>';
			$data[] = $row;
		}

		echo json_encode([
			"draw"            => isset($_POST['draw']) ? (int)$_POST['draw'] : 0,
			"recordsTotal"    => $this->db->count_all('histori_stpk'),
			"recordsFiltered" => $list['count_filtered'],
			"data"            => $data
		]);
	}

	public function detail_history($id = 0){
		$this->response->require_permission($this->role, 'admin/stpk/history', 'status');
		if (!$this->Stpk_history_model->is_ready()){
			echo '<div class="alert alert-warning mb-0">Tabel histori_stpk belum tersedia.</div>';
			return;
		}

		$row = $this->db->select("a.*, COALESCE(b.nama, c.username, CONCAT('User #', a.updated_by)) as nama_pelaku, d.name as nama_role")
			->from("histori_stpk a")
			->join("pengguna b", "a.updated_by = b.id_user", "left")
			->join("users c", "a.updated_by = c.id", "left")
			->join("role d", "c.id_role = d.id", "left")
			->where("a.id", (int)$id)
			->get()
			->row();

		if (!$row){
			echo '<div class="alert alert-danger mb-0">Data riwayat tidak ditemukan.</div>';
			return;
		}

		$changes = $this->Stpk_history_model->format_changes($row->perubahan);
		$html = '<table class="table table-sm table-bordered mb-3">'
			. '<tr><th style="width:150px">Nomor STPK</th><td>' . htmlspecialchars((string)$row->nomor_stpk, ENT_QUOTES, 'UTF-8') . '</td></tr>'
			. '<tr><th>Waktu Update</th><td>' . date('d-m-Y H:i:s', strtotime($row->updated_at)) . '</td></tr>'
			. '<tr><th>Pelaku</th><td>' . htmlspecialchars((string)$row->nama_pelaku, ENT_QUOTES, 'UTF-8') . (!empty($row->nama_role) ? ' (' . htmlspecialchars($row->nama_role, ENT_QUOTES, 'UTF-8') . ')' : '') . '</td></tr>'
			. '<tr><th>Aksi / Sumber</th><td><span class="badge badge-info">' . htmlspecialchars((string)$row->aksi, ENT_QUOTES, 'UTF-8') . '</span> <small class="ml-1">' . htmlspecialchars((string)$row->sumber, ENT_QUOTES, 'UTF-8') . '</small></td></tr>';
		if (!empty($row->keterangan)){
			$html .= '<tr><th>Keterangan</th><td>' . htmlspecialchars((string)$row->keterangan, ENT_QUOTES, 'UTF-8') . '</td></tr>';
		}
		$html .= '</table>';

		$html .= '<table class="table table-sm table-bordered table-striped mb-0">'
			. '<thead><tr><th>Kolom</th><th>Sebelum</th><th>Sesudah</th></tr></thead><tbody>';
		if (empty($changes)){
			$html .= '<tr><td colspan="3" class="text-center text-muted">Tidak ada detail perubahan kolom</td></tr>';
		} else {
			foreach ($changes as $c){
				$html .= '<tr>'
					. '<td><b>' . htmlspecialchars($c['field'], ENT_QUOTES, 'UTF-8') . '</b></td>'
					. '<td>' . htmlspecialchars($c['lama'], ENT_QUOTES, 'UTF-8') . '</td>'
					. '<td>' . htmlspecialchars($c['baru'], ENT_QUOTES, 'UTF-8') . '</td>'
					. '</tr>';
			}
		}
		$html .= '</tbody></table>';
		echo $html;
	}

}