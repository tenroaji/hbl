<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tally extends CI_Controller {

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
		$this->load->model('Stpk_history_model');
		$this->load->model('Harga_model');
    }

    public function data_stpk(){
    	$no_stpk = $this->input->post("no_stpk");
    	$id_kapal = $this->input->post("id_kapal");
    	
    	$cek_kapal = $this->db->query("select id_kapal from stpk where nomor='$no_stpk'")->row("id_kapal");
    	if($cek_kapal == $id_kapal){
        	$data = $this->db->query("
        	    SELECT a.keterangan, a.nomor, a.muatan, a.penanggung_jawab, a.pelayaran, a.service, 
        	    a.nama_pengirim, a.nama_penerima, a.km, a.bbm, a.nama_jenis, if(a.merk='',f.nama,a.merk) AS merk, 
        	    a.jum_roda, a.warna,a.id_kategori, f.nama as kategori_kendaraan, a.no_polisi, a.no_rangka, 
        	    a.no_mesin, a.foto, b.nama as nm_kapal, d.nama as awal, e.nama as akhir, a.dari as id_dari, a.tujuan as id_tujuan,
        	    g.nama_kategori as nama_kategori, h.nama_ekspedisi as nama_ekspedisi, a.unit FROM stpk a
    			LEFT JOIN kapal b ON a.id_kapal = b.id 
    			LEFT JOIN wilayah d ON a.dari=d.id
    			LEFT JOIN wilayah e ON a.tujuan=e.id
    			LEFT JOIN kat_kendaraan f ON a.id_kategori = f.id
    			LEFT JOIN kategori g ON f.id_kategori = g.id
    			LEFT JOIN ekspedisi h ON a.id_ekspedisi = h.id
    			WHERE a.nomor = $no_stpk and a.id_kapal=$id_kapal");
        	if ( $data->num_rows() > 0 ){
        		$this->response->send(true,"Berhasil.",$data->row());
        	} else {
        		$this->response->send(false,"Nomor STPK tidak ditemukan.");
        	}
    	}
    	else{
    	    $nm_kapal = $this->db->query("select nama from kapal where id='$cek_kapal'")->row("nama");
    	    $this->response->send(false,"Nomor STPK Ini Terdaftar di kapal $nm_kapal.");   
    	}
    }

    public function get_unit_by_id(){
    	$id_manifest = $this->input->post("id");
    	$jenis = $this->input->post("jenis_unit");
    	$limit = $this->input->post("limit");
    	$offset = $this->input->post("offset");
    	if ($jenis == "naik"){
			$status = 1;
		} else if ($jenis == "turun") {
			$status = 2;
		} else if ($jenis == "singgah"){
			$status = 3;
		}
		$data = $this->db->query("
    		SELECT b.nama_pengirim,b.nomor, ifnull(b.no_polisi,'-') as no_polisi,b.no_rangka,
			concat(b.nama_jenis,' ',b.merk) as merk_type, d.singkatan as kategori, x.nama as dari, e.nama as tujuan, ifnull(b.muatan,'') as muatan
			FROM det_manifest a
			LEFT JOIN stpk b ON a.id_stpk = b.id
			LEFT JOIN kat_kendaraan d ON b.kategori_kendaraan = d.nama
			LEFT JOIN manifest c ON a.id_manifest = c.id
			LEFT JOIN wilayah x ON b.dari=x.id
			LEFT JOIN wilayah e ON b.tujuan=e.id
			LEFT JOIN voyage f ON b.id_voyage = f.id
			WHERE c.id = '$id_manifest' and (b.status = '2' OR b.status = '3' or b.status = '4') and (f.status = 'Siap' or f.status = 'Sandar' or f.status = 'Jalan') order by a.last_update desc
			LIMIT $limit OFFSET $offset
    	")->result();

    	$this->response->send(true,"Berhasil",$data);
    }

    /*public function get_list_unit(){
		$id_kapal = $this->input->post("id_kapal");
		$jenis = $this->input->post("jenis_unit");

		if ($jenis == "naik"){
			$status = 1;
		} else if ($jenis == "turun") {
			$status = 2;
		} else if ($jenis == "singgah"){
			$status = 3;
		}

		$data["total_unit"] = $this->db->query("SELECT
			count(b.id) as total_unit
			FROM manifest a
			LEFT JOIN det_manifest b ON a.id=b.id_manifest
			WHERE a.id_kapal = '$id_kapal' AND a.status = '0' and 
		")->row("total_unit");
		$data["jenis_total"] = $this->db->query("
			SELECT a.singkatan,a.nama, ifnull(b.jum,0) as jum FROM kat_kendaraan a 
				LEFT JOIN (
					SELECT count(c.id) as jum, kategori_kendaraan as kategori
					FROM manifest a
					LEFT JOIN det_manifest b ON a.id = b.id_manifest
					LEFT JOIN stpk c ON b.id_stpk = c.id
					WHERE a.id_kapal = '$id_kapal' AND a.status = '0'
					GROUP BY c.kategori_kendaraan 
			)b ON a.nama=b.kategori
		")->result();
		$data["tujuan_total"] = $this->db->query("
			SELECT count(c.id) as jum, d.nama as tujuan, a.id
			FROM manifest a
			LEFT JOIN det_manifest b ON a.id = b.id_manifest
			LEFT JOIN stpk c ON b.id_stpk = c.id
			LEFT JOIN wilayah d ON a.tujuan = d.id
			WHERE a.id_kapal = '$id_kapal' AND a.status = '0'	
			GROUP BY a.tujuan;
		")->result();
		$this->response->send(true,"Berhasil",$data);
	}*/

    public function get_info(){
    	$id_kapal = $this->input->post("id_kapal");
    	$jenis = $this->input->post("jenis_unit");
    	$id_tujuan = $this->input->post("id_tujuan");
    	$id_voyage  = $this->input->post("id_voyage");
    	$tujuan = "";
		$where_voyage = "";
    	$statusNaikTurun="";
    	if ($jenis == "naik"){
			$status = "(2)";
			$statusNaikTurun="1";
		} else if ($jenis == "turun" and $id_tujuan ==0) {
			$status = "(6)";
			$statusNaikTurun="0";
		}else {
	    	$status = "(3,4)";
			$tujuan = "AND b.tujuan = $id_tujuan";
			$statusNaikTurun="7";
		}
		
		if(!empty($id_voyage)){
		    $where_voyage   = "AND b.id_voyage=$id_voyage";
		    $where_voyage2  = "AND a.id_voyage=$id_voyage";
		}
		else{
		    $where_voyage   = "";
		    $where_voyage2  = "";
		}
		$scan = $this->db->query("
			SELECT ifnull(sum(b.unit),0) as jum
			FROM stpk b
			LEFT JOIN voyage z ON b.id_voyage = z.id
			WHERE b.status in $status AND b.id_kapal = '$id_kapal' $tujuan
			and z.status in ('Siap','Sandar','Jalan')  $where_voyage
		")->row("jum");
		
		$unit = $this->db->query("
			SELECT ifnull(sum(b.unit),0) as jum
			FROM stpk b
			LEFT JOIN voyage z ON b.id_voyage = z.id
			LEFT JOIN kat_kendaraan c ON b.id_kategori = c.id
			LEFT JOIN kategori d ON c.id_kategori = d.id
			WHERE b.status in $status AND b.id_kapal = '$id_kapal' $tujuan and d.id not in (10,17)
			and z.status in ('Siap','Sandar','Jalan') $where_voyage
		")->row("jum");
		
		$motor = $this->db->query("
			SELECT ifnull(sum(b.unit),0) as jum
			FROM stpk b
			LEFT JOIN voyage z ON b.id_voyage = z.id
			LEFT JOIN kat_kendaraan c ON b.id_kategori = c.id
			LEFT JOIN kategori d ON c.id_kategori = d.id
			WHERE b.status in $status AND b.id_kapal = '$id_kapal' $tujuan and d.id = 10
			and z.status in ('Siap','Sandar','Jalan') $where_voyage
		")->row("jum");
		
		$kargo = $this->db->query("
			SELECT ifnull(sum(b.unit),0) as jum
			FROM stpk b
			LEFT JOIN voyage z ON b.id_voyage = z.id
			LEFT JOIN kat_kendaraan c ON b.id_kategori = c.id
			LEFT JOIN kategori d ON c.id_kategori = d.id
			WHERE b.status in $status AND b.id_kapal = '$id_kapal' $tujuan and d.id = 17
			and z.status in ('Siap','Sandar','Jalan') $where_voyage
		")->row("jum");

		$scan_user = $this->db->query("
			SELECT ifnull(sum(b.unit),0) as jum
			FROM stpk b
			LEFT JOIN voyage z ON b.id_voyage = z.id
			LEFT JOIN det_manifest c ON c.id_stpk = b.id
			WHERE b.status in $status AND b.id_kapal = '$id_kapal' and  c.last_user = '$this->id_user' $tujuan
			and (z.status = 'Siap' OR z.status = 'Sandar' OR z.status = 'Jalan') $where_voyage
		")->row("jum");
		
		$penumpukan = $this->db->query("
			SELECT ifnull(sum(a.unit),0) as jum FROM stpk a
			LEFT JOIN voyage z ON a.id_voyage = z.id
			WHERE a.status = $statusNaikTurun and (z.status = 'Siap' OR z.status = 'Sandar' OR z.status = 'Jalan') $where_voyage2
		")->row("jum");
		
		$this->response->send(true,"Berhasil",[
			"scan" => $scan,
			"user_scan" => $scan_user,
			"penumpukan" => $penumpukan,
			"unit" => $unit,
			"motor" => $motor,
			"kargo" => $kargo
		]);
    }
    

    public function get_unit(){
    	$id_kapal   = $this->input->post("id_kapal");
    	$id_tujuan  = $this->input->post("id_tujuan");
    	$jenis      = $this->input->post("jenis_unit");
    	$limit      = $this->input->post("limit");
    	$offset     = $this->input->post("offset");
    	$nomor      = $this->input->post("nomor");
    	$id_voyage  = $this->input->post("id_voyage");
        $where_voyage = "";
		if(!empty($id_voyage)){
		    $where_voyage = "AND b.id_voyage = $id_voyage";
		}
		else{
		    $where_voyage = "";
		}	
    	
    	if ($nomor == "-1"){
            $where_search = "";
        }else {
            $where_search = "AND (b.nomor = '$nomor' OR b.no_polisi = '$nomor' OR b.no_rangka = '$nomor' OR b.no_mesin = '$nomor' OR b.nama_pengirim = '$nomor')";
        }
		
		if ($id_tujuan == 0 ){
		    $query_tujuan = "";
		}else {
		    $query_tujuan = "and b.tujuan = $id_tujuan";
		}
    	
    	if ($jenis == "naik"){
			$status = "(2)";
		} else if ($jenis == "turun" AND $id_tujuan == 0) {
			$status = "(6)";
		}else {
		    $status = "(3,4,7)";
		    $query_tujuan = "and ((b.status in (3,4) and b.tujuan = $id_tujuan) or (b.status = 7 and b.tujuan != $id_tujuan))";
		}  
		
		

//     	$data = $this->db->query("
//     		SELECT b.nama_pengirim,b.nomor, ifnull(b.no_polisi,'-') as no_polisi,b.no_rangka,b.unit,
// 			concat(b.nama_jenis,' ',b.merk) as merk_type, d.nama as kategori, x.nama as dari, e.nama as tujuan, ifnull(b.muatan,'') as muatan, g.nama_kategori, h.nama_ekspedisi as nama_ekspedisi
// 			FROM stpk b
// 			LEFT JOIN kat_kendaraan d ON b.kategori_kendaraan = d.nama
// 			LEFT JOIN wilayah x ON b.dari=x.id
// 			LEFT JOIN wilayah e ON b.tujuan=e.id
// 			LEFT JOIN voyage f ON b.id_voyage = f.id
// 			LEFT JOIN kategori g ON d.id_kategori = g.id
// 			LEFT JOIN ekspedisi h ON b.id_ekspedisi = h.id
// 			WHERE b.status in $status AND b.id_kapal = '$id_kapal' $query_tujuan
// 			and (f.status = 'Siap' OR f.status = 'Sandar' OR f.status = 'Jalan') order by b.last_update desc
// 			LIMIT $limit OFFSET $offset 
//     	")->result();


    	$data = $this->db->query("
    		SELECT b.nama_pengirim,b.nomor, ifnull(b.no_polisi,'-') as no_polisi,b.no_rangka,b.unit,
			if (merk='',d.nama,merk) as merk_type, d.nama as kategori, x.nama as dari, e.nama as tujuan, 
			ifnull(b.muatan,'') as muatan,b.id_kategori, g.nama_kategori, h.singkatan as nama_ekspedisi , b.dari as id_dari, b.tujuan as id_tujuan
			FROM stpk b
			LEFT JOIN kat_kendaraan d ON b.id_kategori = d.id
			LEFT JOIN wilayah x ON b.dari=x.id
			LEFT JOIN wilayah e ON b.tujuan=e.id
			LEFT JOIN voyage f ON b.id_voyage = f.id
			LEFT JOIN kategori g ON d.id_kategori = g.id
			LEFT JOIN ekspedisi h ON b.id_ekspedisi = h.id
			WHERE b.status in $status $query_tujuan $where_search $where_voyage
			and f.status in ('Siap','Sandar','Jalan') 
			order by b.last_update desc
			LIMIT $limit OFFSET $offset 
    	")->result();


    	$this->response->send(true,"Berhasil",$data);
    }
    
//     public function get_unit(){
//     	$id_kapal = $this->input->post("id_kapal");
//     	// $id_manifest = $this->input->post("id_data_kapal");
//     	$jenis = $this->input->post("jenis_unit");
//     	$limit = $this->input->post("limit");
//     	$offset = $this->input->post("offset");

//     	if ($jenis == "naik"){
// 			$status = 1;
// 		} else if ($jenis == "turun") {
// 			$status = 2;
// 		} else if ($jenis == "singgah") {
// 			$status = 3;
// 		}

//     	$data = $this->db->query("
//     		SELECT b.nama_pengirim,b.nomor, ifnull(b.no_polisi,'-') as no_polisi,b.no_rangka,
// 			concat(b.nama_jenis,' ',b.merk) as merk_type, d.singkatan as kategori, x.nama as dari, e.nama as tujuan, ifnull(b.muatan,'') as muatan
// 			FROM det_manifest a
// 			LEFT JOIN stpk b ON a.id_stpk = b.id
// 			LEFT JOIN kat_kendaraan d ON b.kategori_kendaraan = d.nama
// 			LEFT JOIN manifest c ON a.id_manifest = c.id
// 			LEFT JOIN wilayah x ON b.dari=x.id
// 			LEFT JOIN wilayah e ON b.tujuan=e.id
// 			LEFT JOIN voyage f ON b.id_voyage = f.id
// 			WHERE a.status = '$status' AND c.id_kapal = '$id_kapal'
// 			and (f.status = 'Siap' OR f.status = 'Sandar' OR f.status = 'Jalan') and
// 			a.last_user = '$this->id_user'
// 			LIMIT $limit OFFSET $offset
//     	")->result();

//     	$this->response->send(true,"Berhasil",$data);
//     }



    public function get_data_kapal(){
    	$id_kapal = $this->input->post("id_kapal");
    	$x = $this->db->get_where("kapal",["id"=>$id_kapal]);
    	if ($x->num_rows() > 0){
			$data_manifest = $this->db->query("
				SELECT 
				a.id, a.w_sandar, a.w_berangkat, a.keterangan
				,b.nama as dari,c.nama as tujuan FROM manifest a
				LEFT JOIN wilayah b ON a.dari=b.id
				LEFT JOIN wilayah c ON a.tujuan=c.id
				WHERE a.status='0' AND id_kapal='".$x->row("id")."'
			");
			if ($data_manifest->num_rows() > 0){
				$this->response->send(true,"Berhasil",$data_manifest->result());
			} else {
				$this->response->send(false,"Mohon maaf, Kapal belum sandar..");
			}
		} else {
			$this->response->send(false,"Mohon maaf, Kapal tidak diketahui..");
		}
    }

    public function cari_stpk(){
    	$id_kapal = $this->input->post("id_kapal");
		$nomor = $this->input->post("nomor");
		$query = $this->db->query("
		  	SELECT a.*, d.nama as dari_b, e.nama as tujuan_b ,concat(b.nama,' (', b.warna ,') ') as nama_kapal
		  	, date(a.created_at) as tgl
		  	FROM stpk a
		  	LEFT JOIN kapal b ON a.id_kapal = b.id
		  	LEFT JOIN wilayah d ON a.dari = d.id
		  	LEFT JOIN wilayah e ON a.tujuan = e.id
		  	WHERE (a.nomor = '$nomor' OR a.no_polisi = '$nomor' OR a.no_rangka = '$nomor' OR a.no_mesin = '$nomor' OR a.nama_pengirim = '$nomor') AND id_kapal = '$id_kapal' AND status = 2
		");
		$this->response->send(true,$query->num_rows()." data ditemukan", $query->result());
	}

	public function cari_stpk2(){
    	$id_kapal = $this->input->post("id_kapal");
		$nomor = $this->input->post("nomor");
		$query = $this->db->query("
		  	SELECT a.*, d.nama as dari_b, e.nama as tujuan_b ,concat(b.nama,' (', b.warna ,') ') as nama_kapal
		  	, date(a.created_at) as tgl
		  	FROM stpk a
		  	LEFT JOIN kapal b ON a.id_kapal = b.id
		  	LEFT JOIN wilayah d ON a.dari = d.id
		  	LEFT JOIN wilayah e ON a.tujuan = e.id
		  	WHERE (a.nomor = '$nomor' OR a.no_polisi = '$nomor' OR a.no_rangka = '$nomor' OR a.no_mesin = '$nomor') AND id_kapal = '$id_kapal' AND status = 3
		");
		$this->response->send(true,$query->num_rows()." data ditemukan", $query->result());
	}

    public function tambah_detail_tally(){
    	$data = $_POST;
    	$data["last_update"] = date("Y-m-d H:i:s");
    	$data["last_user"] = $this->id_user;
    	$this->db->insert("manifest",$data);
    	$this->response->send(true,"Berhasil di simpan");
    }

    public function edit_detail_tally(){
    	$data = $_POST;
    	$data["last_update"] = date("Y-m-d H:i:s");
    	$data["last_user"] = $this->id_user;
    	$this->db->where("id",$data["id"]);
    	$this->db->update("manifest",$data);
    	$this->response->send(true,"Berhasil di simpan");
    }
    
    public function updateStatusSTPK_angka(){
        
        $no_stpk        = $this->input->post("kode");
        $id_tujuan      = $this->input->post("id_tujuan");
        $token          = $this->input->post("token");
    	$keterangan     = $this->input->post("keterangan");
    	$jenis          = $this->input->post("jenis");
    	$date           = date("Y-m-d H:i:s");
        
        $data_stpk      = $this->db->get_where("stpk",["nomor"=>$no_stpk, "status"=>'2']);
        
        $cek_data       = $data_stpk->num_rows();   
        $id_stpk        = $data_stpk->row('id');
        
        if ($jenis == "naik"){
            $data_kendaraan = $this->db->query("select * from stpk where nomor='$no_stpk' AND status = 1");
            $data_stpk_singgah = $this->db->query("select * from stpk where nomor='$no_stpk' AND status = 7");
            $checkNaik = $data_kendaraan->num_rows();
            $checkSinggah = $data_stpk_singgah->num_rows();
            if ($checkNaik > 0){
                
                $cek = $this->db->query("
					SELECT *,a.id as id_m FROM manifest a
					JOIN stpk b ON a.tujuan=b.tujuan and a.dari = b.dari and a.id_kapal = b.id_kapal
					WHERE b.nomor = '$no_stpk' AND a.status = 0
				");

				$id_manifest = '';

				if ($cek->num_rows() == 0){
					$data_mm = [
						"id_kapal" => $data_kendaraan->row("id_kapal"),
						"dari" => $data_kendaraan->row("dari"),
						"tujuan" => $data_kendaraan->row("tujuan"),
						"status" => 0,
						"last_update" => date("Y-m-d H:i:s"),
						"last_user" => $this->id_user
 					];
					$this->db->insert("manifest",$data_mm);

					$id_manifest = $this->db->insert_id();
				} else {
					$id_manifest = $cek->row("id_m");
				}

				$data = [
	    			"id_manifest" => $id_manifest,
	    			"id_stpk" => $data_kendaraan->row("id"),
	    			"status" => 1,
	    			"last_user" => $this->id_user,
	    			"last_update" => date("Y-m-d H:i:s")
	    		];

	    		$this->db->insert("det_manifest",$data);
                
                $before_stpk = $this->Stpk_history_model->get_rows_by_nomor($no_stpk);
                $this->db->query("update stpk set status='2', keterangan='$keterangan',last_update='$date',last_user=$this->id_user where nomor='$no_stpk'");
                $this->Stpk_history_model->log_diff_rows($before_stpk, ['status' => '2', 'keterangan' => $keterangan], 'STATUS', 'api/tally/m_input_stpk2', $this->id_user, $keterangan);
                $this->response->send(true,"Berhasil Tally Naik");
            }else if ($checkSinggah > 0){
                $before_stpk = $this->Stpk_history_model->get_rows_by_nomor($no_stpk);
                $this->db->query("update stpk set status='2',last_user = $this->id_user,last_update='$date' where nomor='$no_stpk'");
                $this->db->query("update det_manifest set status='2',last_user = $this->id_user,last_update='$date' where id_stpk='$id_stpk'");
                $this->Stpk_history_model->log_diff_rows($before_stpk, ['status' => '2'], 'STATUS', 'api/tally/m_input_stpk2', $this->id_user);
                $this->response->send(true,"Berhasil Tally Naik");
            }else {
                $this->response->send(false,"Data STPK Tidak Ditemukan, Silahkan Daftarkan STPK");
            }
			
		} else if ($jenis == "turun") {
			if($cek_data > 0){
                $before_stpk = $this->Stpk_history_model->get_rows_by_nomor($no_stpk);
                if($id_tujuan == '0'){
                    $this->db->query("update stpk set status='6',last_update='$date',last_user=$this->id_user, keterangan='$keterangan' where nomor='$no_stpk'");
                    $this->Stpk_history_model->log_diff_rows($before_stpk, ['status' => '6', 'keterangan' => $keterangan], 'STATUS', 'api/tally/m_input_stpk2', $this->id_user, $keterangan);
                    $this->response->send(true,"Berhasil Melakukan Pembatalan");
                }else if($id_tujuan == $data_stpk->row('tujuan')){
                    $this->db->query("update stpk set status='3', last_user=$this->id_user,last_update='$date' where nomor='$no_stpk'");
                    $this->db->query("update det_manifest set status='3',last_user=$this->id_user,last_update='$date' where id_stpk='$id_stpk'");
                    $this->Stpk_history_model->log_diff_rows($before_stpk, ['status' => '3'], 'STATUS', 'api/tally/m_input_stpk2', $this->id_user);
                    $this->response->send(true,"Berhasil Tally Turun");
                }else{
                    $this->db->query("update stpk set status = '7',last_user='$this->id_user' ,last_update='$date' where nomor='$no_stpk'");
                    $this->db->query("update det_manifest set status='3',last_user=$this->id_user,last_update='$date' where id_stpk='$id_stpk'");
                    $this->Stpk_history_model->log_diff_rows($before_stpk, ['status' => '7'], 'STATUS', 'api/tally/m_input_stpk2', $this->id_user);
                    $this->response->send(true,"Berhasil Tally Singgah");
                }
                
            }
            else{
                $this->response->send(false,"Data STPK Tidak Ditemukan, Silahkan Tally Naik Terlebih Dahulu");
            }
		}else {
		    $this->response->send(false,"Masukkan Data Yang Benar");
		}
            
        
    }
    
    public function set_muatan(){
        $nomor          = $this->input->post("nomor");
        $muatan         = $this->input->post("muatan");
        $id_kategori    = $this->input->post("id_kategori");
        $dari           = $this->input->post("id_dari");
        $tujuan         = $this->input->post("id_tujuan");
        $no_rangka      = $this->input->post("no_rangka");
        $no_polisi      = $this->input->post("no_polisi");
    	$date           = date("Y-m-d H:i:s");
        $stpk_row       = $this->db->where("nomor", $nomor)->get("stpk")->row();
        $id_ekspedisi   = $stpk_row ? $stpk_row->id_ekspedisi : 0;
        $harga          = $this->Harga_model->resolve_harga($id_kategori, $id_ekspedisi, $dari, $tujuan, $muatan, false);
        $before_stpk = $this->Stpk_history_model->get_rows_by_nomor($nomor);
        $query = $this->db->query("
            update stpk set muatan = '$muatan', harga= $harga, dari=$dari, tujuan=$tujuan, 
            no_polisi='$no_polisi',no_rangka='$no_rangka',last_user=$this->id_user,last_update='$date' where nomor = '$nomor'
        ");
        if($this->db->affected_rows()>0){
            $this->Stpk_history_model->log_diff_rows($before_stpk, [
                'muatan' => $muatan, 'harga' => $harga, 'dari' => $dari, 'tujuan' => $tujuan,
                'no_polisi' => $no_polisi, 'no_rangka' => $no_rangka
            ], 'UPDATE', 'api/tally/set_muatan', $this->id_user);
            $this->response->send(true,"Berhasil Mengubah Muatan");
        }
        else{
            $this->response->send(false,"Gagal Mengubah Data");
        }
    }
    
    
    public function updateStatusSTPK(){
        
        $no_stpk        = $this->input->post("kode");
        $id_tujuan      = $this->input->post("id_tujuan");
        $token          = $this->input->post("token");
    	$keterangan     = $this->input->post("keterangan");
    	$jenis          = $this->input->post("jenis");
    	$id_kategori    = $this->input->post("id_kategori");
    	$date           = date("Y-m-d H:i:s");
    	$update_tujuan  = $this->input->post("update_tujuan");
        $id_dari        = $this->input->post("id_dari");
        $no_rangka      = $this->input->post("no_rangka");
        $no_polisi      = $this->input->post("no_polisi");
        $muatan = $this->input->post("muatan");
        
        $data_stpk      = $this->db->get_where("stpk",["nomor"=>$no_stpk, "status"=>'2']);
        
        $cek_data       = $data_stpk->num_rows();   
        $id_stpk        = $data_stpk->row('id');
        
        if ($jenis == "naik"){
            
            $data_kendaraan = $this->db->query("select * from stpk where nomor='$no_stpk' AND status = 1");
            $data_stpk_singgah = $this->db->query("select * from stpk where nomor='$no_stpk' AND status = 7");
            $checkNaik = $data_kendaraan->num_rows();
            $checkSinggah = $data_stpk_singgah->num_rows();
            $ref_stpk = ($checkNaik > 0) ? $data_kendaraan->row() : $data_stpk_singgah->row();
            $id_ekspedisi_stpk = $ref_stpk ? $ref_stpk->id_ekspedisi : 0;
            $dari_stpk = !empty($id_dari) ? $id_dari : ($ref_stpk ? $ref_stpk->dari : 0);
            $tujuan_stpk = !empty($update_tujuan) ? $update_tujuan : ($ref_stpk ? $ref_stpk->tujuan : 0);
            $harga = $this->Harga_model->resolve_harga($id_kategori, $id_ekspedisi_stpk, $dari_stpk, $tujuan_stpk, $muatan, false);
            if ($checkNaik > 0){
                
                $cek = $this->db->query("
					SELECT *,a.id as id_m FROM manifest a
					JOIN stpk b ON a.tujuan=b.tujuan and a.dari = b.dari and a.id_kapal = b.id_kapal
					WHERE b.nomor = '$no_stpk' AND a.status = 0
				");

				$id_manifest = '';

				if ($cek->num_rows() == 0){
					$data_mm = [
						"id_kapal" => $data_kendaraan->row("id_kapal"),
						"dari" => $data_kendaraan->row("dari"),
						"tujuan" => $data_kendaraan->row("tujuan"),
						"status" => 0,
						"last_update" => date("Y-m-d H:i:s"),
						"last_user" => $this->id_user
 					];
					$this->db->insert("manifest",$data_mm);

					$id_manifest = $this->db->insert_id();
				} else {
					$id_manifest = $cek->row("id_m");
				}

				$data = [
	    			"id_manifest" => $id_manifest,
	    			"id_stpk" => $data_kendaraan->row("id"),
	    			"status" => 1,
	    			"last_user" => $this->id_user,
	    			"last_update" => date("Y-m-d H:i:s")
	    		];
                
                $before_stpk = $this->Stpk_history_model->get_rows_by_nomor($no_stpk);
                $this->db->trans_start();
	    		$this->db->insert("det_manifest",$data);
                
                $this->db->query("update stpk set status='2',muatan='$muatan',harga=$harga , keterangan='$keterangan',last_update='$date',last_user=$this->id_user, dari = $id_dari , tujuan = $update_tujuan, no_polisi = '$no_polisi',
                    no_rangka = '$no_rangka'  where nomor='$no_stpk'");
                $this->db->trans_complete();
                $response = $this->db->trans_status();
                if($response === false){
                    $this->response->send(false,"Gagal Tally Naik");
                }
                else{
                    $this->Stpk_history_model->log_diff_rows($before_stpk, [
                        'status' => '2', 'muatan' => $muatan, 'harga' => $harga, 'keterangan' => $keterangan,
                        'dari' => $id_dari, 'tujuan' => $update_tujuan, 'no_polisi' => $no_polisi, 'no_rangka' => $no_rangka
                    ], 'STATUS', 'api/tally/updateStatusSTPK', $this->id_user, $keterangan);
                    $this->response->send(true,"Berhasil Tally Naik");
                }
            }else if ($checkSinggah > 0){
                $before_stpk = $this->Stpk_history_model->get_rows_by_nomor($no_stpk);
                $this->db->trans_start();
                $this->db->query("
                    update stpk set status = '2', muatan = '$muatan', harga = $harga , last_update='$date',
                    dari = $id_dari , tujuan = $update_tujuan, no_polisi = '$no_polisi',
                    no_rangka = '$no_rangka', last_user = $this->id_user  
                    where nomor='$no_stpk'
                ");
                $this->db->query("update det_manifest set status='2',last_user = $this->id_user,last_update='$date' where id_stpk='$id_stpk'");
                $this->db->trans_complete();
                $response = $this->db->trans_status();
                if($response === false){
                    $this->response->send(false,"Gagal Tally Naik");
                }
                else{
                    $this->Stpk_history_model->log_diff_rows($before_stpk, [
                        'status' => '2', 'muatan' => $muatan, 'harga' => $harga,
                        'dari' => $id_dari, 'tujuan' => $update_tujuan, 'no_polisi' => $no_polisi, 'no_rangka' => $no_rangka
                    ], 'STATUS', 'api/tally/updateStatusSTPK', $this->id_user);
                    $this->response->send(true,"Berhasil Tally Naik");
                }
            }else {
                $this->response->send(false,"Data STPK Tidak Ditemukan, Silahkan Daftarkan STPK");
            }
			
		} else if ($jenis == "turun") {
			if($cek_data > 0){
                $before_stpk = $this->Stpk_history_model->get_rows_by_nomor($no_stpk);
                if($id_tujuan == '0'){
                    $this->db->query("update stpk set status='6',last_update='$date',last_user=$this->id_user, keterangan='$keterangan' where nomor='$no_stpk'");
                    $this->Stpk_history_model->log_diff_rows($before_stpk, ['status' => '6', 'keterangan' => $keterangan], 'STATUS', 'api/tally/updateStatusSTPK', $this->id_user, $keterangan);
                    $this->response->send(true,"Berhasil Melakukan Pembatalan");
                }else if($id_tujuan == $data_stpk->row('tujuan')){
                    $this->db->trans_start();
                    $this->db->query("update stpk set status='3', last_user=$this->id_user,last_update='$date' where nomor='$no_stpk'");
                    $this->db->query("update det_manifest set status='3',last_user=$this->id_user,last_update='$date' where id_stpk='$id_stpk'");
                    // $this->response->send(true,"Berhasil Tally Turun");
                    $this->db->trans_complete();
                    $response = $this->db->trans_status();
                    if($response === false){
                        $this->response->send(false,"Gagal Tally Turun");
                    }
                    else{
                        $this->Stpk_history_model->log_diff_rows($before_stpk, ['status' => '3'], 'STATUS', 'api/tally/updateStatusSTPK', $this->id_user);
                        $this->response->send(true,"Berhasil Tally Turun");
                    }
                }else{
                    $this->db->trans_start();
                    $this->db->query("update stpk set status = '7',last_user='$this->id_user' ,last_update='$date' where nomor='$no_stpk'");
                    $this->db->query("update det_manifest set status='3',last_user=$this->id_user,last_update='$date' where id_stpk='$id_stpk'");
                    $this->db->trans_complete();
                    $response = $this->db->trans_status();
                    if($response === false){
                        $this->response->send(false,"Gagal Tally Singgah");
                    }
                    else{
                        $this->Stpk_history_model->log_diff_rows($before_stpk, ['status' => '7'], 'STATUS', 'api/tally/updateStatusSTPK', $this->id_user);
                        $this->response->send(true,"Berhasil Tally Singgah");
                    }
                }
                
            }
            else{
                $this->response->send(false,"Data STPK Tidak Ditemukan, Silahkan Tally Naik Terlebih Dahulu");
            }
		}else {
		    $this->response->send(false,"Masukkan Data Yang Benar");
		}
            
        
    }

    public function m_input_stpk(){
    	$no_stpk = $this->input->post("kode");
    	// $id_manifest = $this->input->post("id_manifest");
    	$jenis = $this->input->post("jenis");
    	$keterangan = $this->input->post("keterangan");
    	$status = "";
		if ($jenis == "unit naik" || $jenis == "naik"){
			$status = 1;
		} else if ($jenis == "unit turun" || $jenis == "turun") {
			$status = 2;
		} else if ($jenis == "unit singgah" || $jenis == "singgah") {
			$status = 3;
		}

		$data_kendaraan = $this->db->get_where("stpk",["nomor"=>$no_stpk,"status"=>$status]);

		if ($status == 3){
			$data_kendaraan = $this->db->get_where("stpk",["nomor"=>$no_stpk,"status"=>2]);
			if ($data_kendaraan->num_rows() > 0 && $data_kendaraan->num_rows() == 1 ){
				$data_det_manifest = $this->db->get_where("det_manifest",["id_stpk"=>$data_kendaraan->row("id"),"status"=>1]);
				if ($data_det_manifest->num_rows() > 0 && $data_det_manifest->num_rows() == 1){
					$this->db->where("id",$data_det_manifest->row("id"));
		    		$this->db->update("det_manifest",["status"=>$status,"last_update"=>date("Y-m-d H:i:s")]);
		    		$this->response->send(true,"Berhasil..");
				} else {
					$this->response->send(false,"Nomor tidak ditemukan..");
				}
			} else {
	    		$this->response->send(false,"Nomor tidak ditemukan");
	    	}
		} else if ($status == 2){
			$data_det_manifest = $this->db->get_where("det_manifest",["id_stpk"=>$data_kendaraan->row("id"),"status"=>1]);
			if ($data_det_manifest->num_rows() > 0 && $data_det_manifest->num_rows() == 1){
				$this->db->where("id",$data_det_manifest->row("id"));
	    		$this->db->update("det_manifest",["status"=>2,"last_update"=>date("Y-m-d H:i:s")]);

				$before_stpk = $this->Stpk_history_model->get_rows_by_id($data_kendaraan->row("id"));
				$this->db->where("id",$data_kendaraan->row("id"));
				$du1 = ["status"=>3,"last_user"=>$this->id_user,"last_update"=>date("Y-m-d H:i:s")];
				if ($keterangan != null && $keterangan != ''){
		    		$du1["keterangan"] = $keterangan;
				}
	    		$this->db->update("stpk",$du1);
				$this->Stpk_history_model->log_diff_rows($before_stpk, $du1, 'STATUS', 'api/tally/m_input_stpk', $this->id_user, $keterangan);

	    		$this->response->send(true,"Berhasil..");
			} else {
				$this->response->send(false,"Nomor tidak ditemukan, mungkin tidak discan saat pengecekan unit naik");
			}
		} else if ($status == 1) {
			if ($data_kendaraan->num_rows() > 0 && $data_kendaraan->num_rows() == 1 ){

				$cek = $this->db->query("
					SELECT *,a.id as id_m FROM manifest a
					JOIN stpk b ON a.tujuan=b.tujuan and a.dari = b.dari and a.id_kapal = b.id_kapal
					WHERE b.nomor = '$no_stpk' AND a.status = 0
				");

				$id_manifest = '';

				if ($cek->num_rows() == 0){
					$data_mm = [
						"id_kapal" => $data_kendaraan->row("id_kapal"),
						"dari" => $data_kendaraan->row("dari"),
						"tujuan" => $data_kendaraan->row("tujuan"),
						"status" => 0,
						"last_update" => date("Y-m-d H:i:s"),
						"last_user" => $this->id_user
 					];
					$this->db->insert("manifest",$data_mm);

					$id_manifest = $this->db->insert_id();
				} else {
					$id_manifest = $cek->row("id_m");
				}

				$data = [
	    			"id_manifest" => $id_manifest,
	    			"id_stpk" => $data_kendaraan->row("id"),
	    			"status" => $status,
	    			"last_user" => $this->id_user,
	    			"last_update" => date("Y-m-d H:i:s")
	    		];

	    		$this->db->insert("det_manifest",$data);

	    		$before_stpk = $this->Stpk_history_model->get_rows_by_id($data_kendaraan->row("id"));
	    		$this->db->where("id",$data_kendaraan->row("id"));
	    		$du1 = ["status"=>2,"last_user"=>$this->id_user,"last_update"=>date("Y-m-d H:i:s")];
	    		if ($keterangan != null && $keterangan != ''){
		    		$du1["keterangan"] = $keterangan;
	    		}
	    		$this->db->update("stpk",$du1);
	    		$this->Stpk_history_model->log_diff_rows($before_stpk, $du1, 'STATUS', 'api/tally/m_input_stpk', $this->id_user, $keterangan);

	    		$this->response->send(true,"Berhasil..");
	    	} else {
	    		$data_kendaraan = $this->db->get_where("stpk",["nomor"=>$no_stpk,"status"=>2]);
	    		if ($data_kendaraan->num_rows() > 0 && $data_kendaraan->num_rows() == 1 ){
	    			$data_det_manifest = $this->db->get_where("det_manifest",["id_stpk"=>$data_kendaraan->row("id"),"status"=>3]);
					if ($data_det_manifest->num_rows() > 0 && $data_det_manifest->num_rows() == 1){
						$this->db->where("id",$data_det_manifest->row("id"));
			    		$this->db->update("det_manifest",["status"=>$status,"last_update"=>date("Y-m-d H:i:s")]);
			    		$this->response->send(true,"Berhasil..");
					} else if ($data_kendaraan->num_rows() > 0 && $data_kendaraan->num_rows() >= 1 ){
					    $this->response->send(false,"Nomor STPK telah tertally");
					 }else   {
						$this->response->send(false,"Nomor STPK tidak ditemukan");
					}
	    		} else {
		    		$this->response->send(false,"Nomor STPK tidak ditemukan");
		    	}
	    	}
			
		}

    	
    }

}

/* End of file Tally.php */
/* Location: ./application/controllers/api/Tally.php */