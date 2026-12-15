<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stpk extends CI_Controller {

	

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
		$this->wilayah = $dtoken->wilayah;
		$this->id_user = $dtoken->id;
		$this->load->model('Stpk_history_model');
		$this->load->model('Harga_model');
    }

    public function getVoyageByKapal(){
        $id_kapal = $this->input->post("id_kapal");
        $data['voyage'] = $this->db->query("
            select id,no as nama_voyage,
            tanggal2 as tgl_berangkat 
            from voyage
            where id_kapal='$id_kapal' and status in('Siap','Sandar','Jalan') order by id desc
        ")->result();
        $this->response->send(true,"",$data);
    }
    
    
	public function total_stpk(){
	    $where="";
	    $where_voyage ="";
	    if(!empty($this->wilayah)){
	        if($this->wilayah==8 || $this->wilayah==9){
	            $where = "a.dari in(8,9) AND";
    	    }
    	    else{
    	        $where = "a.dari =". $this->wilayah." AND";
    	    }
	    }
	    else{
	        $where = "";
	    }
	    $id_voyage = $this->input->post("id_voyage");
	    if(!empty($id_voyage)){
	        $where_voyage   = "a.id_voyage=$id_voyage AND";
	    }
	    else{
	        $where_voyage = "";
	    }
		$total = $this->db->query("
			SELECT IFNULL(sum(a.unit),0) as jum FROM stpk a
			LEFT JOIN voyage b ON a.id_voyage = b.id
			WHERE $where_voyage a.created_by = '$this->id_user' AND a.status in (1,2,3,4,7)  AND b.status in ('Siap' ,'Sandar')
		")->row("jum");
		

		$this->response->send(true,"",[
		    "unit" => $this->db->query("SELECT IFNULL(sum(a.unit),0) as jum FROM stpk a
			LEFT JOIN voyage b ON a.id_voyage = b.id
			LEFT JOIN kat_kendaraan c ON a.id_kategori = c.id
			LEFT JOIN kategori d ON c.id_kategori = d.id
			WHERE $where $where_voyage a.status in (1,2,3,4,7)  AND b.status in ('Siap','Sandar') and d.id not in(10,17) ")->row("jum"),
		    
		    "kargo" => $this->db->query("
    		    SELECT IFNULL(sum(a.unit),0) as jum FROM stpk a
    			LEFT JOIN voyage b ON a.id_voyage = b.id
    			LEFT JOIN kat_kendaraan c ON a.id_kategori = c.id
    			LEFT JOIN kategori d ON c.id_kategori = d.id
    			WHERE $where $where_voyage a.status in (1,2,3,4,7)  AND b.status in ('Siap','Sandar') and d.id = 17 
			")->row("jum"),
		    "motor" => $this->db->query("SELECT IFNULL(sum(a.unit),0) as jum FROM stpk a
			LEFT JOIN voyage b ON a.id_voyage = b.id
			LEFT JOIN kat_kendaraan c ON a.id_kategori = c.id
			LEFT JOIN kategori d ON c.id_kategori = d.id
			WHERE $where $where_voyage a.status in (1,2,3,4,7)  AND b.status in ('Siap','Sandar') and d.id = 10 ")->row("jum"),
			
			"user" => $total,
			
			"total" => $this->db->query("SELECT IFNULL(sum(a.unit),0) as jum FROM stpk a
			LEFT JOIN voyage b ON a.id_voyage = b.id
			WHERE $where $where_voyage a.status in (1,2,3,4,7)  AND (b.status = 'Siap' OR b.status = 'Sandar') ")->row("jum"),
			
			"manifest" => $this->db->query("SELECT IFNULL(sum(a.unit),0) as jum FROM stpk a
			LEFT JOIN voyage b ON a.id_voyage = b.id
			WHERE $where_voyage a.status = '2' AND (b.status = 'Siap' OR b.status = 'Sandar')")->row("jum")
		]);
	}

	public function list_data_stpk(){
	    $nomor      = $this->input->post("nomor");
	    $id_voyage  = $this->input->post("id_voyage");
	    $where_voyage = "";
	    if(!empty($id_voyage)){
	       $where_voyage = "AND a.id_voyage=$id_voyage"; 
	    }
	    else{
	       $where_voyage = "";
	    }
	    $where = "";
	    if ($nomor == "-1"){
	        $where = "a.created_by = '$this->id_user' AND a.status < '4' and f.status in ('Siap','Sandar') $where_voyage ";
	    }else {
	        $where = "(a.nomor = '$nomor' OR a.no_rangka = '$nomor' OR a.no_mesin = '$nomor' OR a.no_polisi = '$nomor' OR a.nama_pengirim = '$nomor') and a.status in (1,2,3,4) and f.status in ('Siap','Sandar') $where_voyage";
	    }
	    
        
		$jumlahDataPerHalaman = 10;
		$jumlahData = intval($this->db->query("SELECT count(id) as jum FROM stpk")->row("jum"));
		$jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);
		$halamanAktif = intval($this->input->post("halaktif"));
		$awalData = ($jumlahDataPerHalaman * $halamanAktif) - $jumlahDataPerHalaman;

		$query = $this->db->query("
		  	SELECT a.*, d.nama as dari_b, e.nama as tujuan_b ,b.nama as nama_kapal
		  	, date(a.created_at) as tgl,
		  	concat('https://harapanbaruline.id/download/stpk/',a.id) as download ,
		  	g.nama as kategori_kendaraan, g.id_kategori as idKategori, h.nama_kategori,i.singkatan as nama_ekspedisi
		  	FROM stpk a
		  	LEFT JOIN kapal b ON a.id_kapal = b.id
		  	LEFT JOIN wilayah d ON a.dari = d.id
		  	LEFT JOIN wilayah e ON a.tujuan = e.id
		  	LEFT JOIN voyage f ON a.id_voyage = f.id
		  	LEFT JOIN kat_kendaraan g ON a.id_kategori = g.id
		  	LEFT JOIN kategori h ON g.id_kategori = h.id
		  	LEFT JOIN ekspedisi i on a.id_ekspedisi = i.id
		  	WHERE $where
		  	ORDER BY id DESC
		  	LIMIT $awalData, $jumlahDataPerHalaman
		");

		  $this->response->send(true,$query->num_rows()." data ditemukan",$query->result());
	}

	public function cek_no_stpk(){
		$no = $this->input->post("nomor");
		$cek = $this->db->query("SELECT * FROM stpk WHERE nomor = '$no' ");
		if ($cek->num_rows() > 0){
			$this->response->send(false,"Nomor Stpk sudah digunakan");
		} else {
			$this->response->send(true,"Berhasil");
		}
	}

	public function batal_stpk(){
		$nomor = $this->input->post("nomor");
		$alasan = $this->input->post("alasan");
		 $date = date('Y-m-d H:i:s');
		$before = $this->Stpk_history_model->get_rows_by_nomor($nomor);
		$status = $this->db->query("SELECT status FROM stpk WHERE nomor = '$nomor' ")->row("status");
		$new_status = ($status == "2") ? '6' : '5';
		if ($status == "2"){
			$this->db->query("UPDATE stpk SET status = '6', keterangan = '$alasan', last_user = '$this->id_user', last_update = '$date' WHERE nomor = '$nomor' ");
		} else {
			$this->db->query("UPDATE stpk SET status = '5', keterangan = '$alasan', last_user = '$this->id_user', last_update = '$date'  WHERE nomor = '$nomor' ");
		}
		$this->Stpk_history_model->log_diff_rows($before, ['status' => $new_status, 'keterangan' => $alasan], 'STATUS', 'api/stpk/batal_stpk', $this->id_user, $alasan);
		$this->response->send(true,"Berhasil Membatalkan Unit $nomor");
	}

	

	public function tambah_stpk2(){
        $data = $_POST;
        unset($data["token"]);
    
        $path = FCPATH . "assets/upload/"; 
        if (!is_dir($path)) {
            mkdir($path, 0777, true);
        }
    
        // Nama file utama
        $nameGbr = "IMG_".strtotime("now").rand(100000,999999).".jpg";
        $data["foto"] = $nameGbr;
    
        // Nama file PIC (opsional)
        if (isset($_FILES["pic_foto"]) && $_FILES["pic_foto"]["error"] != 4) {
            $nameGbrPic = "IMG_".strtotime("now")."_PIC.jpg";
            $data["pic_foto"] = $nameGbrPic;
        }
    
        $data["last_user"]  = $this->id_user;
        $data["created_by"] = $this->id_user;
    
        $data["harga"] = $this->Harga_model->resolve_harga(
            $data["id_kategori"],
            isset($data["id_ekspedisi"]) ? $data["id_ekspedisi"] : 0,
            isset($data["dari"]) ? $data["dari"] : 0,
            isset($data["tujuan"]) ? $data["tujuan"] : 0,
            $data["muatan"],
            true
        );
    
        $data["kategori_kendaraan"] = $this->db->query("SELECT nama FROM kat_kendaraan WHERE id = '".$data["id_kategori"]."' ")->row("nama");
    
        // --- Upload file dulu, jangan insert DB dulu ---
        if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $path.$nameGbr)) {
            $this->response->send(false, "Upload foto kendaraan gagal. Cek folder permission.");
            return;
        }
    
        if (isset($_FILES["pic_foto"]) && $_FILES["pic_foto"]["error"] == 0) {
            if (!move_uploaded_file($_FILES["pic_foto"]["tmp_name"], $path.$nameGbrPic)) {
                // Hapus foto pertama biar gak orphan
                @unlink($path.$nameGbr);
                $this->response->send(false, "Upload foto PIC gagal. Cek folder permission.");
                return;
            }
        }
    
        // --- Baru insert ke DB ---
        $this->db->trans_start(); // mulai transaction
        $this->db->insert("stpk",$data);
        $id_stpk = $this->db->insert_id();
    
        $kelengkapan = $this->db->get("kelengkapan_kendaraan");
        foreach ($kelengkapan->result() as $r) {
            $this->db->insert("dk_kendaraan",[
                "id_kelengkapan" => $r->id,
                "id_stpk" => $id_stpk,
                "last_update" => date("Y-m-d H:i:s"),
                "last_user" => $this->id_user
            ]);
        }
        $this->db->trans_complete(); // commit / rollback otomatis
    
        if ($this->db->trans_status() === FALSE) {
            // rollback + hapus file supaya gak nyangkut
            @unlink($path.$nameGbr);
            if (isset($nameGbrPic)) @unlink($path.$nameGbrPic);
    
            $this->response->send(false, "Database error. Data gagal disimpan.");
            return;
        }

        $this->Stpk_history_model->log_create($id_stpk, $data, 'api/stpk/tambah_stpk2', $this->id_user);
        $this->response->send(true,"Stpk Berhasil di tambah");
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
			true
		);
		$data["kategori_kendaraan"] = $this->db->query("SELECT nama FROM kat_kendaraan WHERE id = '".$data["id_kategori"]."' ")->row("nama") ;
		$foto = null;
		$pic_foto = null;

// 		if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] != 4){
// 			$ext = explode(".", $_FILES["foto"]["name"]);
// 			$ext = end($ext);
// 			$nameGbr = "IMG_".strtotime("now").".jpg";
// 			$path = "assets/upload/";

// 			$data["foto"] = $nameGbr;
// 		}

// 		if (isset($_FILES["pic_foto"]) && $_FILES["pic_foto"]["error"] != 4){
// 			$ext = explode(".", $_FILES["pic_foto"]["name"]);
// 			$ext = end($ext);
// 			$nameGbrPic = "IMG_".strtotime("now").".jpg";
// 			$path = "assets/upload/";
// 			$data["pic_foto"] = $nameGbrPic;
// 		}
        
         if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0){
         	$ext2 = explode(".", $_FILES["foto"]["name"]);
			$ext2 = end($ext2);
			$nameGbr2 = "IMG_".strtotime("now").".jpg";
			$path2 = "assets/upload/";
			$data["foto"] = $nameGbr2;
			move_uploaded_file($_FILES["foto"]["tmp_name"], $path2.$nameGbr2);
		}

		if (isset($_FILES["pic_foto"]) && $_FILES["pic_foto"]["error"] == 0){
		    $ext = explode(".", $_FILES["pic_foto"]["name"]);
			$ext = end($ext);
			$nameGbrPic = "IMG_".strtotime("now")."_PIC.jpg";
			$path = "assets/upload/";
			$data["pic_foto"] = $nameGbrPic;
			
			move_uploaded_file($_FILES["pic_foto"]["tmp_name"], $path.$nameGbrPic);
		}
		
		$nomor_stpk = $data["nomor"];
		$before = $this->Stpk_history_model->get_rows_by_nomor($nomor_stpk);
		$this->db->where("nomor",$nomor_stpk);
		unset($data["nomor"]);
        $this->db->update("stpk",$data);
		$this->Stpk_history_model->log_diff_rows($before, $data, 'UPDATE', 'api/stpk/edit_stpk2', $this->id_user);

       

        $this->response->send(true,"Stpk Berhasil di Edit");
	}

	public function det_data_qc(){
		$no_stpk = $this->input->post("no_stpk");
		$data_stpk = $this->db->query("SELECT a.id, a.nomor, a.penanggung_jawab, a.pelayaran, a.service, a.nama_pengirim, a.nama_penerima, a.km, a.bbm, a.nama_jenis, a.merk, a.jum_roda, a.warna, a.kategori_kendaraan, a.no_polisi, a.no_rangka, a.no_mesin, a.foto, b.nama as nm_kapal, d.nama as awal, e.nama as akhir, a.status FROM stpk a
			LEFT JOIN kapal b ON a.id_kapal = b.id 
			LEFT JOIN wilayah d ON a.dari=d.id
			LEFT JOIN wilayah e ON a.tujuan=e.id
			WHERE a.nomor = '$no_stpk'");
		if ($data_stpk->num_rows() > 0){
			$data_stpk = $data_stpk->row();
		} else {
			$this->response->send(false,"Nomor STPK tidak terdaftar");
			die();
		}
		$kelengkapan = $this->db->query("
				SELECT a.id,b.nama,ifnull(a.iya,0) as iya,ifnull(a.tidak, 0) as tidak  FROM dk_kendaraan a 
				LEFT JOIN kelengkapan_kendaraan b ON a.id_kelengkapan = b.id
				LEFT JOIN stpk c ON a.id_stpk=c.id
				WHERE a.id_stpk = '$data_stpk->id'
			")->result();

		$this->response->send(true,"",[
			"data_stpk" => $data_stpk,
			"kelengkapan" => $kelengkapan,
		]);

	}




	// 	public function hapus_stpk(){
// 		$nomor = $this->input->post("nomor");
// 		$file = $this->db->get("stpk",["nomor"=>$nomor])->row("foto");
		
// 		if (file_exists("assets/upload/$file")){
// 			unlink("assets/upload/$file");
// 		}
		
// 		$this->db->where("nomor",$nomor);
// 		$this->db->delete("stpk");
// 		$this->response->send(true,"Stpk Berhasil dihapus");
// 	}
	
	public function hapus_stpk(){
		$nomor = $this->input->post("nomor");
		$alasan = $this->input->post("alasan");
		$before = $this->Stpk_history_model->get_rows_by_nomor($nomor);
		$status = $this->db->query("SELECT status FROM stpk WHERE nomor = '$nomor' ")->row("status");
        $date = date('Y-m-d H:i:s');
        $this->db->query("UPDATE stpk SET status = '10', keterangan = '$alasan', last_user = '$this->id_user', last_update = '$date' WHERE nomor = '$nomor' ");
		$this->Stpk_history_model->log_diff_rows($before, ['status' => '10', 'keterangan' => $alasan], 'DELETE', 'api/stpk/hapus_stpk', $this->id_user, $alasan);
		$this->response->send(true,"Berhasil");
	}

    public function add_additional_img(){
		$data = $_POST;
		unset($data["token"]);
		$ext = explode(".", $_FILES["foto"]["name"]);
		$ext = end($ext);
		$nameGbr = "IMG_".strtotime("now").rand(100000,999999).".jpg";
		$path = "assets/upload/";
        move_uploaded_file($_FILES["foto"]["tmp_name"], $path.$nameGbr);
        unset($data['foto']);
		$data["image"]          = $nameGbr;
		$data["created_by"]     = $this->id_user;
		$data["created_date"]   = date('Y-m-d H:i:s');
        $this->db->insert("det_stpk",$data);
        $this->response->send(true,"Berhasil Menambahkan Gambar..");
	}
	
	public function delete_additional_img(){
		$id = $this->input->post("id");
		$img= $_SERVER['DOCUMENT_ROOT']."/assets/upload/".$this->db->query("select image from det_stpk where id=$id")->row("image");
		$this->db->where("id",$id);
		$this->db->delete("det_stpk");
		if(file_exists($img)){
		    unlink($img);
		}
		
        $this->response->send(true,"Berhasil Menghapus Gambar..");
	}
	
	public function list_additional_img(){
	    $nomor_stpk = $this->input->post("nomor_stpk");
	    $data = [];
		$det_stpk = $this->db->query("
		    select * from det_stpk where nomor_stpk='$nomor_stpk' order by id desc
		");
		if(!$det_stpk){
		    $this->response->send(true,"belum ada gambar",null);
		}else{
		    foreach($det_stpk->result() as $a){
		    $data[] = array(
		        "id"            => $a->id,
		        "nomor_stpk"    => $a->nomor_stpk,
		        "image"         => base_url("assets/upload/").$a->image,
		        "keterangan"    => $a->keterangan
		    );
		}
		$this->response->send(true,"",$data);
		    
		}
		
	}

}