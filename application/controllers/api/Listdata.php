<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Listdata extends CI_Controller {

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
	
	

	public function getTujuanKapal(){
	    $id_kapal = $this->input->post("id_kapal");	
	    $query_kapal = "a.id_kapal = $id_kapal and";
	    if ($id_kapal == 0){
	        $query_kapal = "";
	    }
        // $data = $this->db->query("SELECT d.id,d.nama as tujuan, d.id FROM manifest a LEFT JOIN det_manifest b ON a.id = b.id_manifest LEFT JOIN stpk c ON b.id_stpk = c.id LEFT JOIN wilayah d ON a.tujuan = d.id WHERE $query_kapal c.status < 4 and c.status > 1 GROUP BY a.tujuan")->result();
        
        $data = $this->db->query("SELECT b.id,b.nama as tujuan FROM stpk a 
        LEFT JOIN wilayah b ON a.tujuan = b.id
        LEFT JOIN voyage c ON a.id_voyage = c.id
        WHERE $query_kapal a.status in (2,3,4) and c.status in ('Siap','Sandar','Jalan') GROUP BY a.tujuan")->result();
		$this->response->send(true,"Berhasil",$data);
	    
	}
	
	public function getVoyage(){
	    $id_kapal = $this->input->post("id_kapal");	
	    $status = $this->input->post("status");	
	    $query_kapal = "where id_kapal = $id_kapal";
	    $thisMonth = "and MONTH(created_at) = MONTH(CURDATE())";
	    if ($id_kapal == 0){
	        $query_kapal = "";
	        $thisMonth = "where MONTH(created_at) = MONTH(CURDATE())";    
	    }
	    if ($status){
	        $data = $this->db->query("SELECT id, no, nama_kapal FROM `voyage` $query_kapal order by id desc ")->result();
	    }else{
	        $data = $this->db->query("SELECT id, no, nama_kapal FROM `voyage` $query_kapal $thisMonth order by id desc ")->result();
	    }
		$this->response->send(true,"Berhasil",$data);
	    
	}

    public function getEkspedisi(){
		$data = $this->db->select("id,singkatan as nama_ekspedisi")->get("ekspedisi")->result();
		$this->response->send(true,"Berhasil",$data);
	}
	
	public function getKategori(){
		$data = $this->db->select("id,nama_kategori as nama")->get("kategori")->result();
		$this->response->send(true,"Berhasil",$data);
	}
	
	public function getDetailKategori(){
	    $id_kategori = $this->input->post("id_kategori");	
		$data = $this->db->select("id,nama,id_kategori")->where('id_kategori',$id_kategori)->get("kat_kendaraan")->result();
        // $data = $this->db->query("SELECT s* FROM kat_kendaraan WHERE id_kategori = $id_kategori ");
		$this->response->send(true,"Berhasil",$data);
	}

	public function wilayah(){
		$data = $this->db->select("kode,nama,id")->get("wilayah")->result();
		$this->response->send(true,"Berhasil",$data);
	}

	public function kapal(){
		$data = $this->db->select("id,nama,warna")->get("kapal")->result();
		$this->response->send(true,"Berhasil",$data);
		
	}
	
	public function getKapalPenumpukan(){
	    $query = $this->db->query("
    		SELECT b.id, b.nama FROM stpk a
            LEFT JOIN kapal b ON a.id_kapal = b.id
            LEFT JOIN voyage c on a.id_voyage = c.id
            WHERE c.status in ('Siap','Sandar','Jalan') and a.status in (1)
            GROUP BY b.id
    	");
    	$data = $query->result();
    	
    	if ($query->num_rows() > 0){
    	    $this->response->send(true,"Berhasil",$data);
    	}else {
    	    $this->response->send(false,'Tidak ada penumpukan',$data);
    	}
	}
	
	
	public function getDariPenumpukan(){
	    $id_kapal = $this->input->post("id_kapal");	
	    $query_kapal = "a.id_kapal = $id_kapal and";
	    if ($id_kapal == 0){
	        $query_kapal = "";
	    }
        
        $data = $this->db->query("SELECT b.id,b.nama as tujuan FROM stpk a 
        LEFT JOIN wilayah b ON a.dari = b.id
        LEFT JOIN voyage c ON a.id_voyage = c.id
        WHERE $query_kapal a.status in (1) and c.status in ('Siap','Sandar','Jalan') GROUP BY a.dari")->result();
		$this->response->send(true,"Berhasil",$data);
	    
	}

	public function get_info(){
		$tgl = date("Y-m-d");
		$bulan = date("m");
		$j = $this->db->query("SELECT sum(harga) as jumlah, count(id) as jum_kiriman FROM stpk WHERE date(created_at) = '$tgl' ");
		$j1 = $this->db->query("SELECT sum(harga) as jumlah, count(id) as jum_kiriman FROM stpk WHERE MONTH(created_at) = '$bulan' ");
		$pemasukan = $j->row("jumlah");
		$pemasukan2 = $j1->row("jumlah");
		$data["pemasukan_hari_ini"] = number_format($pemasukan,0,'.','.');
		$data["manifest"] = ''.$this->db->get_where("stpk",["status"=>2])->num_rows();
		$data["unit_tiba"] = ''.$this->db->query("SELECT id FROM stpk WHERE (status = '3' OR status = '4') AND MONTH(last_update) = '$bulan' ")->num_rows();
		$data["penumpukan"] = ''.$this->db->query("SELECT count(id) as jum FROM stpk WHERE status = '1' AND MONTH(last_update) = '$bulan' ")->row("jum");
		$data["kiriman"] = ''.$this->db->query("SELECT count(id) as jum FROM stpk WHERE MONTH(created_at) = '$bulan' AND status < 5 ")->row("jum");
		$data["pemasukan_bulan_ini"] = number_format($pemasukan2,0,'.','.');
		$data["tgl"] = $tgl;
		$data["bln"] = $bulan;
                                                    
		$this->response->send(true,"Berhasil",$data);
	}
	
	
	//$status = report this month
	
	public function getReport(){
	    $id_kapal  = $this->input->post('id_kapal');
	    $id_voyage = $this->input->post('id_voyage');
	    $status = $this->input->post('status');
	    
	    if ($status == 'true' && $id_kapal=='0' && $id_voyage=='0'){
	        $where = "where  MONTH(c.tanggal2) = MONTH(CURDATE())";
	       //$where = " INNER JOIN (
        //       SELECT  MAX(id) AS id FROM voyage
        //     )as mx on c.id = mx.id";
	    }
	    else if($status=='true' && $id_kapal!='0' && $id_voyage!='0'){
	        $where = "where  MONTH(c.tanggal2) = MONTH(CURDATE()) and a.id_kapal='$id_kapal' and a.id_voyage='$id_voyage'";
	    }
	    else if($status=='true' && $id_kapal!='0' && $id_voyage=='0'){
	        $where = "where  MONTH(c.tanggal2) = MONTH(CURDATE()) and a.id_kapal='$id_kapal'";
	    }
	    else if($status=='false' && $id_kapal=='0'&& $id_voyage==0){
	        $where = "" ;
	    }
	    else if($status=='false' && $id_kapal == '0' and $id_voyage!='0'){
	        $where = "where a.id_voyage='$id_voyage'";
	    } 
	    
	    else if($status=='false' && $id_kapal != '0' and $id_voyage=='0'){
	        $where = "where a.id_kapal='$id_kapal'";
	        
	    }
	    else{
	        $where = "where a.id_kapal='$id_kapal' and a.id_voyage='$id_voyage'";
	    }
	    
	    $data["list"] = $this->db->query("
	        SELECT a.id_kapal,b.nama as nama_kapal,a.id_voyage,c.no AS nama_voyage,
            SUM(IF(a.status IN('1'),unit,0)) AS jumlah_penumpukan,
            SUM(IF(a.status IN('1'),a.harga*unit,0)) AS price,
            SUM(IF(a.status IN('2','3','4','7'),unit,0)) AS jumlah_manifest,
            SUM(IF(a.status IN('2','3','4','7'),a.harga*unit,0)) AS price_manifest,
            SUM(IF(a.status IN('2','3','4','7'),unit,0)) AS jumlah_realisasi,
            SUM(
                CASE
                    WHEN a.status IN('2','3','4','7') AND (a.realisasi IS NULL or a.realisasi = 0)
                    THEN a.harga*a.unit
                    WHEN a.status IN('2','3','4','7') AND (a.realisasi IS NOT NULL and a.realisasi > 0)
                    THEN a.realisasi*a.unit
                    ELSE 0 
                END
            ) AS price_realisasi,
            IFNULL(SUM(IF( (a.status IN('2','3','4','7') AND e.id = 10) ,unit,0)),0) AS jumlah_motor,
            IFNULL(SUM(IF( (a.status IN('2','3','4','7')  AND e.id not in (17,10)) ,unit,0)),0) AS jumlah_unit,
            IFNULL(SUM(IF( (a.status IN('2','3','4','7') AND e.id = 17) ,unit,0)),0) AS jumlah_kargo,
            
            IFNULL(SUM(
    		    IF(a.status IN('2','3','4','7') and a.dari in(8,9) ,unit,0)
		    ),0) AS total_muatan_tujuan, 
    		IFNULL(SUM(
    		    IF(a.status IN('2','3','4','7') AND e.id not in(10,17) and a.dari in(8,9),unit,0)
		    ),0) AS unit_tujuan,
    		IFNULL(SUM(
    		    IF(a.status IN('2','3','4','7') AND e.id in(10) and a.dari in(8,9),unit,0)
		    ),0) AS motor_tujuan,
    		IFNULL(SUM(
    		    IF(a.status IN('2','3','4','7') AND e.id in(17) and a.dari in(8,9),unit,0)
		    ),0) AS kargo_tujuan,
    		IFNULL(SUM( 
        		CASE 
        		WHEN a.status IN('2','3','4','7') AND (a.realisasi IS NULL) and a.dari in(8,9)
        		THEN a.harga*a.unit
        		WHEN a.status IN('2','3','4','7') AND (a.realisasi IS NOT NULL ) and a.dari in(8,9)
        		THEN a.realisasi*a.unit 
        		ELSE 0 END 
    		),0) AS realisasi_tujuan,
    		
    		IFNULL(SUM(
    		    IF(a.status IN('2','3','4','7') and a.dari not in(8,9) ,unit,0)
		    ),0) AS total_muatan_balik, 
    		IFNULL(SUM(
    		    IF(a.status IN('2','3','4','7') AND e.id not in(10,17) and a.dari not in(8,9),unit,0)
		    ),0) AS unit_balik,
    		IFNULL(SUM(
    		    IF(a.status IN('2','3','4','7') AND e.id in(10) and a.dari not in(8,9),unit,0)
		    ),0) AS motor_balik,
    		IFNULL(SUM(
    		    IF(a.status IN('2','3','4','7') AND e.id in(17) and a.dari not in(8,9),unit,0)
		    ),0) AS kargo_balik,
    		IFNULL(SUM( 
        		CASE 
        		WHEN a.status IN('2','3','4','7') AND (a.realisasi IS NULL) and a.dari not in(8,9)
        		THEN a.harga*a.unit
        		WHEN a.status IN('2','3','4','7') AND (a.realisasi IS NOT NULL ) and a.dari not in(8,9)
        		THEN a.realisasi*a.unit 
        		ELSE 0 END 
    		),0) AS realisasi_balik 
            
            
            FROM stpk a 
            LEFT JOIN kapal b ON a.id_kapal=b.id
            LEFT JOIN voyage c ON a.id_voyage=c.id
            LEFT JOIN kat_kendaraan d ON a.id_kategori = d.id
            LEFT JOIN kategori e ON d.id_kategori = e.id
            $where 
            GROUP BY a.id_kapal,a.id_voyage order by id_kapal,id_voyage desc
        ")->result();
        
        
        $data["total"] = $this->db->query("
           select
            IFNULL(SUM(IF(a.status IN('1','2','3','4','7'),unit,0)),0) AS jumlah_penumpukan,
            IFNULL(SUM(IF(a.status IN('1','2','3','4','7'),harga*unit,0)),0) AS price,
            IFNULL(SUM(IF(a.status IN('2','3','4','7'),unit,0)),0) AS jumlah_manifest,
            IFNULL(SUM(IF(a.status IN('2','3','4','7'),harga*unit,0)),0) AS price_manifest,
            IFNULL(SUM(IF(a.status IN('2','3','4','7'),unit,0)),0) AS jumlah_realisasi,
            IFNULL(SUM(
                CASE
                    WHEN a.status IN('2','3','4','7') AND (a.realisasi IS NULL or a.realisasi = 0)
                    THEN a.harga*a.unit
                    WHEN a.status IN('2','3','4','7') AND (a.realisasi IS NOT NULL and a.realisasi > 0)
                    THEN a.realisasi*a.unit
                    ELSE 0 
                END
            ),0) AS price_realisasi
            FROM stpk a 
            LEFT JOIN kapal b ON a.id_kapal=b.id
            LEFT JOIN voyage c ON a.id_voyage=c.id
            $where
        ")->row();
        
        
        $data["total"] = $this->db->query("
          select
            IFNULL(SUM(IF(a.status IN('1','2','3','4','7'),unit,0)),0) AS jumlah_penumpukan,
            IFNULL(SUM(IF(a.status IN('1','2','3','4','7'),a.harga*unit,0)),0) AS price,
            IFNULL(SUM(IF(a.status IN('2','3','4','7'),unit,0)),0) AS jumlah_manifest,
            IFNULL(SUM(IF(a.status IN('2','3','4','7'),a.harga*unit,0)),0) AS price_manifest,
            IFNULL(SUM(IF(a.status IN('2','3','4','7'),unit,0)),0) AS jumlah_realisasi,
            IFNULL(SUM(
                CASE
                    WHEN a.status IN('2','3','4','7') AND (a.realisasi IS NULL or a.realisasi = 0)
                    THEN a.harga*a.unit
                    WHEN a.status IN('2','3','4','7') AND (a.realisasi IS NOT NULL and a.realisasi > 0)
                    THEN a.realisasi*a.unit
                    ELSE 0 
                END
            ),0) AS price_realisasi,
            IFNULL(SUM(IF( (a.status IN('2','3','4','7') AND e.id = 10) ,unit,0)),0) AS jumlah_motor,
            IFNULL(SUM(IF( (a.status IN('2','3','4','7')  AND e.id != 10) ,unit,0)),0) AS jumlah_unit
            FROM stpk a 
            LEFT JOIN kapal b ON a.id_kapal=b.id
            LEFT JOIN voyage c ON a.id_voyage=c.id
            LEFT JOIN kat_kendaraan d ON a.id_kategori = d.id
            LEFT JOIN kategori e ON d.id_kategori = e.id
            $where
        ")->row();
        
        
        
        
    	$data["by_kategori"] = $this->db->query("
			SELECT
			concat(d.singkatan,if(a.muatan=1,' B','')) as kategori,
			sum(a.unit) as jumlah
			FROM stpk a
			LEFT JOIN kat_kendaraan b ON a.id_kategori = b.id
			LEFT JOIN kategori d ON b.id_kategori = d.id
			LEFT JOIN voyage c ON a.id_voyage=c.id
			$where and a.status in (1,2,3,4,7) 
			GROUP BY d.id,a.muatan order by d.nama_kategori asc
		")->result();
        
		$data["by_service"] = $this->db->query("
			SELECT
			service,
			sum(a.unit) as jumlah
			FROM stpk a
			LEFT JOIN voyage c ON a.id_voyage=c.id
			$where and a.status in (1,2,3,4,7)
			GROUP BY service
		")->result();
        
        
	    $this->response->send(true,"berhasil $status",$data);
	}

	public function get_list_kategori(){
		$kirim["list"] = $this->db->query("SELECT * FROM kat_kendaraan ORDER BY singkatan ASC")->result();
		$this->response->send(true,"Berhasil",$kirim);
	}


	public function get_jenis_total_by_id_kapal(){
		$id_kapal       = $this->input->post("id_kapal");
		$nama_pengirim  = $this->input->post("nama_pengirim");
		$jenis          = $this->input->post("jenis");
		$id_voyage      = $this->input->post("id_voyage"); 
		//$id_tujuan      = $this->input->post("id_tujuan"); 
		$where_voyage   = "";
		if(!empty($id_voyage)){
		    $where_voyage = "a.id_voyage = $id_voyage AND";
		}
		else{
		    $where_voyage = "";
		}
		$xp = "";
		if ($nama_pengirim != null && $nama_pengirim != ""){
			$xp = "and a.nama_pengirim = '$nama_pengirim' ";
		}
		
		//$tujuan = "";
// 		if($id_tujuan != null && $id_tujuan != "0"){
// 		    $ujuan = "and a.tujuan = $id_tujuan"
// 		}
		
		if ($jenis == "naik"){
		    $status = "a.status in (2) ";
		}else if ($jenis == "turun"){
		    $status = "a.status in (3,4,7) ";
		}else {
		    $status = "a.status in (1,2,3,4) ";
		}
		$by_kategori = $this->db->query("
			SELECT
			d.nama_kategori as kategori,
			d.nama_kategori as nama,
			d.id as id,
			sum(a.unit) as jumlah
			FROM stpk a
			JOIN kat_kendaraan b ON a.id_kategori = b.id
			LEFT JOIN kategori d ON b.id_kategori = d.id
			LEFT JOIN voyage c ON a.id_voyage = c.id
			WHERE $where_voyage a.id_kapal = '$id_kapal' $xp AND c.status IN ('Siap','Sandar','Jalan') AND $status
			GROUP BY d.id order by d.nama_kategori asc
		")->result();
		
		
		for ($i = 0; $i < count($by_kategori); $i++) {
			$d = $by_kategori[$i];
			$data = $this->db->query("
				SELECT sum(a.unit) as jumlah, e.nama as tujuan
				FROM stpk a
                JOIN kat_kendaraan b ON a.id_kategori = b.id
				LEFT JOIN kategori d ON b.id_kategori = d.id
				LEFT JOIN wilayah e ON a.tujuan=e.id
				LEFT JOIN voyage c ON a.id_voyage = c.id
				WHERE $where_voyage d.id = '$d->id' and a.id_kapal = '$id_kapal' $xp and c.status IN ('Siap','Sandar','Jalan') AND $status
				GROUP BY d.id, a.tujuan
			")->result();
			$by_kategori[$i]->tujuan = $data;
		}
		$this->response->send(true,"Berhasil",$by_kategori);
	}
	
// 		public function get_jenis_total_by_id_kapal(){
// 		$id_kapal = $this->input->post("id_kapal");
// 		$nama_pengirim = $this->input->post("nama_pengirim");
// 		$xp = "";
// 		if ($nama_pengirim != null && $nama_pengirim != ""){
// 			$xp = "and a.nama_pengirim = '$nama_pengirim' ";
// 		}
// 		$by_kategori = $this->db->query("
// 			SELECT
// 			d.nama_kategori as kategori,
// 			d.nama_kategori as nama,
// 			d.id as id,
// 			count(a.id) as jumlah
// 			FROM stpk a
// 			JOIN kat_kendaraan b ON a.kategori_kendaraan = b.nama
// 			LEFT JOIN kategori d ON b.id_kategori = d.id
// 			LEFT JOIN voyage c ON a.id_voyage = c.id
// 			WHERE a.id_kapal = '$id_kapal' $xp AND c.status IN ('Siap','Sandar') AND a.status in (1,2,3,4) 
// 			GROUP BY d.id order by d.nama_kategori asc
// 		")->result();
		
		
// 		for ($i = 0; $i < count($by_kategori); $i++) {
// 			$d = $by_kategori[$i];
// 			$data = $this->db->query("
// 				SELECT count(a.id) as jumlah, e.nama as tujuan
// 				FROM stpk a
//                 JOIN kat_kendaraan b ON a.id_kategori = b.id
// 				LEFT JOIN kategori d ON b.id_kategori = d.id
// 				LEFT JOIN wilayah e ON a.tujuan=e.id
// 				LEFT JOIN voyage c ON a.id_voyage = c.id
// 				WHERE d.id = '$d->id' and a.id_kapal = '$id_kapal' $xp and c.status IN ('Siap','Sandar') AND a.status in (1,2,3,4) 
// 				GROUP BY d.id, a.tujuan
// 			")->result();
// 			$by_kategori[$i]->tujuan = $data;
// 		}
// 		$this->response->send(true,"Berhasil",$by_kategori);
// 	}


	public function get_info_kapal_by_jenis(){
		$id_kapal = $this->input->post("id_kapal");
		$jenis = $this->input->post("jenis");
		$nama_pengirim = $this->input->post("nama_pengirim");

		$xp = "";
		if ($nama_pengirim != null && $nama_pengirim != ""){
			$xp = "and a.nama_pengirim = '$nama_pengirim' ";
		}

		$status = 1;
		if ($jenis == "naik"){
			$status = 1;
		} else if ($jenis == "turun") {
			$status = 2;
		}

		$data["total_unit"] = $this->db->query("SELECT
			count(b.id) as total_unit
			FROM manifest a
			LEFT JOIN det_manifest b ON a.id=b.id_manifest
			LEFT JOIN stpk c ON b.id_stpk = c.id
			WHERE a.id_kapal = '$id_kapal' and c.nama_pengirim = '$nama_pengirim' and b.status = '$status' and c.status < 4 and c.status > 1 
		")->row("total_unit");
		$data["jenis_total"] = $this->db->query("
			SELECT
			b.id,
			b.singkatan,
			b.nama,
			count(a.id) as jum
			FROM stpk a
			JOIN kat_kendaraan b ON a.kategori_kendaraan = b.nama
			LEFT JOIN voyage c ON a.id_voyage = c.id
			WHERE a.id_kapal = '$id_kapal' $xp AND (a.status = '2' OR a.status = '3') AND (c.status = 'Siap' OR c.status = 'Sandar' OR c.status = 'Jalan' )
			GROUP BY kategori_kendaraan
		")->result();
		for ($i = 0; $i < count($data["jenis_total"]); $i++) {
			$d = $data["jenis_total"][$i];
			$ss = $this->db->query("
				SELECT count(a.id) as jumlah, b.nama as tujuan
				FROM stpk a
				LEFT JOIN wilayah b ON a.tujuan=b.id
				LEFT JOIN voyage c ON a.id_voyage = c.id
				WHERE (a.kategori_kendaraan = '$d->nama' OR a.id_kategori = '$d->id') $xp and a.id_kapal = '$id_kapal' and (a.status = '2' or a.status = '3')
				AND (c.status = 'Siap' OR c.status = 'Sandar' OR c.status = 'Jalan' )
				GROUP BY a.kategori_kendaraan, a.tujuan
			")->result();
			$data["jenis_total"][$i]->tujuan = $ss;
		}

		$data["tujuan_total"] = $this->db->query("
			SELECT count(c.id) as jum, d.nama as tujuan, a.id
			FROM manifest a
			LEFT JOIN det_manifest b ON a.id = b.id_manifest
			LEFT JOIN stpk c ON b.id_stpk = c.id
			LEFT JOIN wilayah d ON a.tujuan = d.id
			WHERE a.id_kapal = '$id_kapal' and b.status = '$status' and c.status < 4 and c.status > 1
			GROUP BY a.tujuan;
		")->result();
		$this->response->send(true,"Berhasil",$data);
	}

	public function get_manifest_kapal(){
		$id_kapal = $this->input->post("id_kapal");
		$data["total_unit"] = $this->db->query("SELECT
			sum(a.unit) as total_unit
			FROM stpk a
			JOIN voyage b ON a.id_voyage=b.id 
			WHERE a.id_kapal = '$id_kapal' AND a.status in (2) and b.status  in ('Siap','Sandar','Jalan')
		")->row("total_unit");
		
		$data["jenis_total"] = $this->db->query("
		select  concat(d.singkatan,if(a.muatan=1,' B','')) as singkatan ,d.nama_kategori as nama, sum(a.unit) as jum from stpk a
        left join voyage b on a.id_voyage=b.id
        left join kat_kendaraan c on a.id_kategori = c.id
        left join kategori d on c.id_kategori = d.id
        where a.id_kapal = '$id_kapal' and a.status in (2) and b.status  in ('Siap','Sandar','Jalan')
        GROUP by d.id,a.muatan
		
		")->result();
		
// 		SELECT
// 			concat(d.singkatan,if(a.muatan=1,' B','')) as kategori,
// 			sum(a.unit) as jumlah
// 			FROM stpk a
// 			LEFT JOIN kat_kendaraan b ON a.id_kategori = b.id
// 			LEFT JOIN kategori d ON b.id_kategori = d.id
// 			LEFT JOIN voyage c ON a.id_voyage=c.id
// 			$where and a.status in (1,2,3,4) 
// 			GROUP BY d.id,a.muatan order by d.nama_kategori asc
		
		
		$data["tujuan_total"] = $this->db->query("
			SELECT sum(a.unit) as jum, d.nama as tujuan,d.singkatan, d.id as id_wilayah FROM stpk a
			JOIN voyage b ON a.id_voyage=b.id 
			JOIN wilayah d ON a.tujuan=d.id 
			WHERE a.id_kapal = $id_kapal and a.status in (2)
			and b.status  in ('Siap','Sandar','Jalan')
			GROUP BY a.tujuan
		")->result();
		$data['list'] = $this->db->query("
		SELECT sum(a.unit) as jum_unit, d.singkatan as pengirim,d.nama_ekspedisi , e.nama as tujuan
			FROM stpk a 
			LEFT JOIN voyage b ON a.id_voyage=b.id 
			LEFT JOIN wilayah c ON a.dari = c.id
            LEFT JOIN wilayah e ON a.tujuan = e.id
            LEFT JOIN ekspedisi d ON a.id_ekspedisi = d.id
			WHERE a.id_kapal = $id_kapal AND a.status in (2) AND b.status in ('Siap','Sandar','Jalan')
			GROUP BY d.id, a.tujuan ORDER BY d.nama_ekspedisi asc
		")->result(); 
		$this->response->send(true,"Berhasil",$data);
	}
	
// 	public function get_manifest_kapal(){
// 		$id_kapal = $this->input->post("id_kapal");
// 		$data["total_unit"] = $this->db->query("SELECT
// 			count(b.id) as total_unit
// 			FROM manifest a
// 			LEFT JOIN det_manifest b ON a.id=b.id_manifest
// 			WHERE a.id_kapal = '$id_kapal' AND a.status = '0'
// 		")->row("total_unit");
// 		$data["jenis_total"] = $this->db->query("
// 			SELECT a.singkatan,a.nama, ifnull(b.jum,0) as jum FROM kat_kendaraan a 
// 				LEFT JOIN (
// 					SELECT count(c.id) as jum, kategori_kendaraan as kategori
// 					FROM manifest a
// 					LEFT JOIN det_manifest b ON a.id = b.id_manifest
// 					LEFT JOIN stpk c ON b.id_stpk = c.id
// 					WHERE a.id_kapal = '$id_kapal' AND a.status = '0'
// 					GROUP BY c.kategori_kendaraan 
// 			)b ON a.nama=b.kategori
// 		")->result();
// 		$data["tujuan_total"] = $this->db->query("
// 			SELECT count(a.id) as jum, d.nama as tujuan,e.id FROM stpk a
// 			JOIN voyage b ON a.id_voyage=b.id 
// 			JOIN det_manifest c ON a.id=c.id_stpk
// 			JOIN wilayah d ON a.tujuan=d.id 
// 			JOIN manifest e ON c.id_manifest = e.id
// 			WHERE a.id_kapal = '$id_kapal' and (b.status = 'Siap' OR b.status = 'Sandar' OR b.status = 'Jalan')
// 			GROUP BY a.tujuan
// 		")->result();
// 		$this->response->send(true,"Berhasil",$data);
// 	}

	public function data_masuk_unit(){
		$tgl = date("Y-m-d");
		$j = $this->db->query("SELECT sum(harga) as jumlah, count(id) as jum_kiriman FROM stpk WHERE status < 3 ");
		$data = [
			"jumlah" => number_format($j->row("jumlah"),0,'.','.'),
			"unit" => $j->row("jum_kiriman")
		];
		$this->response->send(true,"Berhasil",$data);
	}



	public function get_lap(){
		$awal = $this->input->post("tgl_awal");
		$akhir = $this->input->post("tgl_akhir");
		$id_kapal = $this->input->post("id_kapal");	

		$where = "";
		if ($id_kapal != '0'){
			$where = " and id_kapal = '$id_kapal' ";
		}

		$kategori = $this->db->query("
			SELECT
			b.singkatan as kategori,
			count(a.id) as jumlah
			FROM stpk a
			LEFT JOIN kat_kendaraan b ON a.kategori_kendaraan = b.nama
			WHERE status < 5 and date(created_at) >= '$awal' and date(created_at) <= '$akhir' $where
			GROUP BY kategori_kendaraan
		")->result();

		$cyTl = $this->db->query("
			SELECT
			service,
			count(id) as jumlah
			FROM stpk 
			WHERE status < 5 and date(created_at) >= '$awal' and date(created_at) <= '$akhir' $where
			GROUP BY service
		")->result();

		$total = $this->db->query("
			SELECT count(id) as total FROM stpk
			WHERE status < 5 and date(created_at) >= '$awal' and date(created_at) <= '$akhir' $where
		")->row("total");

		$total_income = $this->db->query("
			SELECT sum(harga) as total FROM stpk
			WHERE status < 5 and date(created_at) >= '$awal' and date(created_at) <= '$akhir'
			$where
		")->row("total");

		$this->response->send(true,"Berhasil",[
			"by_kategori" => $kategori,
			"by_service" => $cyTl,
			"total" => $total,
			"total_income" => number_format($total_income,0,'.','.'),
			"total_penumpukan" => ''.$this->db->query("SELECT count(id) as jum FROM stpk WHERE date(last_update) >= '$awal' and date(last_update) <= '$akhir' and (status = '1' OR status = '3') ")->row("jum"),
			"total_unit_tiba" => ''.$this->db->query("SELECT count(id) as jum FROM stpk WHERE status = '3' AND date(last_update) >= '$awal' and date(last_update) <= '$akhir' ")->row("jum"),
			"total_manifest" => ''.$this->db->query("SELECT count(id) as jum FROM stpk WHERE status = '2' AND date(last_update) >= '$awal' and date(last_update) <= '$akhir' ")->row("jum")
		]);
	}




}

/* End of file List.php */
/* Location: ./application/controllers/api/List.php */