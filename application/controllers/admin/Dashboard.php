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
		$data_scope = $this->response->get_role_scope($this->role);
		$is_bongkaran = $this->response->is_bongkaran_scope($data_scope);
		$scope_sql  = $this->response->scope_where_sql($this->role, 'a');
		$scope_s_sql = $this->response->scope_where_sql($this->role, 's');
		$jakarta_ids_sql = implode(',', array_map('intval', $this->response->get_jakarta_wilayah_ids()));
		$bongkaran_filter_sql = $is_bongkaran ? $scope_sql : " and a.dari not in ($jakarta_ids_sql)";
		$data["data_scope"] = $data_scope;
		$data["is_bongkaran"] = $is_bongkaran;
		$data["bongkaran_title"] = $is_bongkaran ? strtoupper($this->response->get_scope_label($data_scope)) : 'MUATAN BALIK';

		$dataTahunan = $this->db->query("SELECT SUM( CASE WHEN a.status IN('2','3','4','7') AND (a.realisasi IS NULL or a.realisasi = 0) 
		THEN a.harga*a.unit WHEN a.status IN('2','3','4','7') AND (a.realisasi IS NOT NULL and a.realisasi > 0) 
		THEN a.realisasi*a.unit ELSE 0 END ) as harga, sum(a.unit) as jumlah FROM stpk a LEFT JOIN voyage c ON a.id_voyage=c.id WHERE YEAR(c.tanggal2) = YEAR(CURDATE()) AND a.status in (2,3,4,7) and c.status in ('Siap','Sandar','Jalan','Selesai') $scope_sql ");
		$data["hargaTahunan"] =number_format($dataTahunan->row("harga"),0,'.','.');
		$data["totalTahunan"] = $dataTahunan->row("jumlah");
		
		$dataBulanan = $this->db->query("SELECT SUM( CASE WHEN a.status IN('2','3','4','7') AND (a.realisasi IS NULL or a.realisasi = 0) 
		THEN a.harga*a.unit WHEN a.status IN('2','3','4','7') AND (a.realisasi IS NOT NULL and a.realisasi > 0) 
		THEN a.realisasi*a.unit ELSE 0 END ) as harga, sum(a.unit) as jumlah FROM stpk a LEFT JOIN voyage c ON a.id_voyage=c.id WHERE MONTH(c.tanggal2) = MONTH(CURDATE()) AND a.status in (2,3,4,7) and c.status in ('Siap','Sandar','Jalan','Selesai') $scope_sql ");
		$data["hargaBulanan"] =number_format($dataBulanan->row("harga"),0,'.','.');
		$data["totalBulanan"] = $dataBulanan->row("jumlah");
		
		// !- 10 >>> kecuali motor
		if ($is_bongkaran) {
			$dataVoyage = $this->db->query("SELECT 0 AS jumlah_penumpukan, 0 AS jumlah_manifest, 0 AS harga_realisasi, '' AS nama_voyage");
		} else {
			$dataVoyage = $this->db->query("
			SELECT a.id_kapal,b.nama as nama_kapal,a.id_voyage,c.no as nama_voyage, 
			IFNULL(SUM(IF(a.status IN('1'),unit,0)),0) AS jumlah_penumpukan, 
			IFNULL(SUM(IF(a.status IN('2','3','4','7'),unit,0)),0) AS jumlah_manifest,
			IFNULL(SUM( CASE WHEN a.status IN('2','3','4','7') AND (a.realisasi IS NULL) 
			THEN a.harga*a.unit WHEN a.status IN('2','3','4','7') AND (a.realisasi IS NOT NULL) 
			THEN a.realisasi*a.unit ELSE 0 END ),0) AS harga_realisasi 
			FROM stpk a LEFT JOIN kapal b ON a.id_kapal=b.id 
			LEFT JOIN voyage c ON a.id_voyage=c.id 
			LEFT JOIN kat_kendaraan d ON a.id_kategori = d.id 
			LEFT JOIN kategori e ON d.id_kategori = e.id 
			where c.no= (select max(no) from voyage) and a.status in (1,2,3,4,7) and a.dari in ($jakarta_ids_sql)
			");
		}
		
		// !- 10 >>>  motor
		if ($data_scope === 'muatan') {
			$dataVoyageMotor = $this->db->query("SELECT 0 AS jumlah_penumpukan, 0 AS jumlah_manifest, 0 AS harga_realisasi, '' AS nama_voyage");
		} else {
			$dataVoyageMotor = $this->db->query("
			SELECT a.id_kapal,b.nama as nama_kapal,a.id_voyage,c.no as nama_voyage, 
			IFNULL(SUM(IF(a.status IN('1'),unit,0)),0) AS jumlah_penumpukan, 
			IFNULL(SUM(IF(a.status IN('2','3','4','7'),unit,0)),0) AS jumlah_manifest,
			IFNULL(SUM( CASE WHEN a.status IN('2','3','4','7') AND (a.realisasi IS NULL or a.realisasi = 0) 
			THEN a.harga*a.unit WHEN a.status IN('2','3','4','7') AND (a.realisasi IS NOT NULL and a.realisasi > 0) 
			THEN a.realisasi*a.unit ELSE 0 END ),0) AS harga_realisasi 
			FROM stpk a LEFT JOIN kapal b ON a.id_kapal=b.id 
			LEFT JOIN voyage c ON a.id_voyage=c.id 
			LEFT JOIN kat_kendaraan d ON a.id_kategori = d.id 
			LEFT JOIN kategori e ON d.id_kategori = e.id 
			where c.no= (select max(no) from voyage) and a.status in (1,2,3,4,7) $bongkaran_filter_sql
			");
		}
		
		
		$data["voyageMotor"] = $dataVoyageMotor;
		$data["voyagePenumpukan"] = $dataVoyage->row("jumlah_penumpukan");
		$data["voyageManifest"] = $dataVoyage->row("jumlah_manifest");
		$data["voyageRealisasi"] = number_format($dataVoyage->row("harga_realisasi"),0,'.','.');
		$data["voyage"] = $is_bongkaran ? $dataVoyageMotor->row("nama_voyage") : $dataVoyage->row("nama_voyage");
		
		$data["grafik"] = $this->db->query("select d.singkatan, d.nama_kategori as nama, sum(a.unit) as jum from stpk a
		left join voyage b on a.id_voyage=b.id left join kat_kendaraan c on a.id_kategori = c.id left join kategori d on c.id_kategori = d.id 
		where a.id_kapal = '2' and a.status in (1,2,3,4) and b.status in ('Siap','Sandar','Jalan') $scope_sql GROUP by d.nama_kategori");
				
		$data['id_role'] = $this->role;		
		$data["d_manifest"] = $this->db->query("SELECT a.nama as kapal, ifnull(b.jum,0) as jumlah FROM kapal a
		LEFT JOIN (
			SELECT a.id_kapal, count(b.id) as jum FROM manifest a
			LEFT JOIN det_manifest b ON a.id=b.id_manifest
			LEFT JOIN stpk s ON b.id_stpk = s.id
			WHERE b.status = 1 $scope_s_sql
			GROUP BY a.id_kapal
		)b ON a.id = b.id_kapal");

		$this->load->view('admin/dashboard', $data, FALSE);
	}
	
	public function get_info_voyage(){
	    $id_voyage = (int)$this->input->post("id_voyage");
	    $data_scope = $this->response->get_role_scope($this->role);
	    $is_bongkaran = $this->response->is_bongkaran_scope($data_scope);
	    $scope_sql = $this->response->scope_where_sql($this->role, 'a');
	    $jakarta_ids_sql = implode(',', array_map('intval', $this->response->get_jakarta_wilayah_ids()));
	    $bongkaran_filter_sql = $is_bongkaran ? $scope_sql : " and a.dari not in ($jakarta_ids_sql)";

	    if ($is_bongkaran) {
	    	$dataVoyage = $this->db->query("SELECT 0 AS jumlah_penumpukan, 0 AS jumlah_manifest, 0 AS harga_realisasi");
	    } else {
	    	$dataVoyage = $this->db->query("
	    		SELECT a.id_kapal,b.nama as nama_kapal,a.id_voyage,c.no as nama_voyage, 
	    		IFNULL(SUM(IF(a.status IN('1'),unit,0)),0) AS jumlah_penumpukan, 
	    		IFNULL(SUM(IF(a.status IN('2','3','4','7'),unit,0)),0) AS jumlah_manifest,
	    		IFNULL(SUM( CASE WHEN a.status IN('2','3','4','7') AND (a.realisasi IS NULL ) 
	    		THEN a.harga*a.unit WHEN a.status IN('2','3','4','7') AND (a.realisasi IS NOT NULL) 
	    		THEN a.realisasi*a.unit ELSE 0 END ),0) AS harga_realisasi 
	    		FROM stpk a LEFT JOIN kapal b ON a.id_kapal=b.id 
	    		LEFT JOIN voyage c ON a.id_voyage=c.id 
	    		LEFT JOIN kat_kendaraan d ON a.id_kategori = d.id 
	    		LEFT JOIN kategori e ON d.id_kategori = e.id 
	    		where c.id= $id_voyage and a.status in (1,2,3,4,7) and a.dari in ($jakarta_ids_sql)
			");
	    }

	    if ($data_scope === 'muatan') {
	    	$dataVoyageMotor = $this->db->query("SELECT 0 AS jumlah_penumpukan, 0 AS jumlah_manifest, 0 AS harga_realisasi");
	    } else {
			$dataVoyageMotor = $this->db->query("
	    		SELECT a.id_kapal,b.nama as nama_kapal,a.id_voyage,c.no as nama_voyage, 
	    		IFNULL(SUM(IF(a.status IN('1'),unit,0)),0) AS jumlah_penumpukan, 
	    		IFNULL(SUM(IF(a.status IN('2','3','4','7'),unit,0)),0) AS jumlah_manifest,
	    		IFNULL(SUM( CASE WHEN a.status IN('2','3','4','7') AND (a.realisasi IS NULL) 
	    		THEN a.harga*a.unit WHEN a.status IN('2','3','4','7') AND (a.realisasi IS NOT NULL ) 
	    		THEN a.realisasi*a.unit ELSE 0 END ),0) AS harga_realisasi 
	    		FROM stpk a LEFT JOIN kapal b ON a.id_kapal=b.id 
	    		LEFT JOIN voyage c ON a.id_voyage=c.id 
	    		LEFT JOIN kat_kendaraan d ON a.id_kategori = d.id 
	    		LEFT JOIN kategori e ON d.id_kategori = e.id 
	    		where c.id = $id_voyage and a.status in (1,2,3,4,7) $bongkaran_filter_sql
			");
	    }
		$data = array(
		    "voyagePenumpukan"      => $dataVoyage->row("jumlah_penumpukan"),
		    "voyageManifest"        => $dataVoyage->row("jumlah_manifest"),
		    "voyageRealisasi"       => number_format($dataVoyage->row("harga_realisasi"),0,'.','.'),
		    "voyagePenumpukanMotor" => $dataVoyageMotor->row("jumlah_penumpukan"),
		    "voyageManifestMotor"   => $dataVoyageMotor->row("jumlah_manifest"),
		    "voyageRealisasiMotor"  => number_format($dataVoyageMotor->row("harga_realisasi"),0,'.','.'),
	    );
		echo json_encode($data);
	}
    
    public function get_voyage(){
        $list_voyage = $this->db->query("SELECT id,concat(nama_kapal,' Voyage ',no,' ETD ',date_format(tanggal2,'%d %M %Y')) as nama from voyage ORDER BY id DESC ");
		$html = '<option></option>';
		foreach ($list_voyage->result() as $d) {
			
		    $html .= "<option value='$d->id' data-nama='$d->nama'>$d->nama</option>";
		
		}
		echo $html;
    }
    
	public function hapus(){
		$table = $this->input->post("table");
		$field = $this->input->post("field");
		$value = $this->input->post("value");
		$data = $this->db->get_where($table,[$field=>$value]);
        // echo json_encode(["status"=>true,"msg"=>"Berhasil dihapus"]);
		if ($table == "det_manifest"){
			$this->load->model('Stpk_history_model');
			$id_stpk = $data->row("id_stpk");
			$before = $this->Stpk_history_model->get_rows_by_id($id_stpk);
			$upd = ["status"=>'1', "last_user"=>$this->id_user, "last_update"=>date("Y-m-d H:i:s")];
			$this->db->where("id",$id_stpk);
			$this->db->update("stpk",$upd);
			$this->Stpk_history_model->log_diff_rows($before, $upd, 'STATUS', 'admin/dashboard/hapus_det_manifest', $this->id_user);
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