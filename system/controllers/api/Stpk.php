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
		$this->id_user = $dtoken->id;
    }


    public function edit_stpk(){
		$data = $_POST;
		$data["last_user"] = $this->id_user;
		$data["created_by"] = $this->id_user;
		$data["harga"] = implode("", explode(".", $data["harga"]));
		$foto = $data["foto"];
		if ($foto != ""){
			$this->load->library('lupload');
			$data["foto"] = $this->lupload->base64($foto);
		} else {
			unset($data["foto"]);
		}
		$this->db->where("id",$data["id"]);
        $this->db->update("stpk",$data);
        $this->response->send(true,"Stpk Berhasil di edit");
	}


	public function tambah_stpk(){
		$data = $_POST;
		$data["last_user"] = $this->id_user;
		$data["created_by"] = $this->id_user;
		$data["harga"] = implode("", explode(".", $data["harga"]));
		$data["nomor"] = date("Ymd").rand(10000,99999);
		$foto = $data["foto"];
		if ($foto != ""){
			$this->load->library('lupload');
			$data["foto"] = $this->lupload->base64($foto);
		}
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

        $this->response->send(true,"Stpk Berhasil di tambah");
	}

	public function total_stpk(){
		$total = $this->db->query("SELECT count(id) as jum FROM stpk WHERE last_user = '$this->id_user' AND status < 4 ")->row("jum");
		$this->response->send(true,"",[
			"user" => $total,
			"total" => $this->db->query("SELECT count(id) as jum FROM stpk WHERE status < 4 ")->row("jum")
		]);
	}

	public function list_data_stpk(){

		$jumlahDataPerHalaman = 10;
		$jumlahData = intval($this->db->query("SELECT count(id) as jum FROM stpk")->row("jum"));
		$jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);
		$halamanAktif = intval($this->input->post("halaktif"));
		$awalData = ($jumlahDataPerHalaman * $halamanAktif) - $jumlahDataPerHalaman;

		$query = $this->db->query("
		  	SELECT a.*, d.nama as dari_b, e.nama as tujuan_b ,concat(b.nama,' (', b.warna ,') ') as nama_kapal
		  	, date(a.created_at) as tgl,
		  	concat('https://harapanbaruline.id/download/stpk/',a.id) as download 
		  	FROM stpk a
		  	LEFT JOIN kapal b ON a.id_kapal = b.id
		  	LEFT JOIN wilayah d ON a.dari = d.id
		  	LEFT JOIN wilayah e ON a.tujuan = e.id
		  	WHERE a.last_user = '$this->id_user' AND status < 3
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
		$this->db->query("UPDATE stpk SET status = '5' WHERE nomor = '$nomor' ");
		$this->response->send(true,"Berhasil");
	}

	

	public function tambah_stpk2(){
		$data = $_POST;
		unset($data["token"]);

		// $cek2 = $this->db->query("SELECT * FROM stpk WHERE nomor = '$data[nomor]' ");
		// if ($cek2->num_rows() > 0){
		// 	$this->response->send(false,"Nomor Stpk sudah digunakan");
		// 	die();
		// }

		$data["last_user"] = $this->id_user;
		$data["created_by"] = $this->id_user;
		$data["harga"] = implode("", explode(".", $data["harga"]));
		
			$ext = explode(".", $_FILES["foto"]["name"]);
			$ext = end($ext);
			$nameGbr = "IMG_".strtotime("now").rand(100000,999999).".jpg";
			$path = "assets/upload/";

			$data["foto"] = $nameGbr;

        $this->db->insert("stpk",$data);
		$id_stpk = $this->db->insert_id();

			move_uploaded_file($_FILES["foto"]["tmp_name"], $path.$nameGbr);

        $kelengkapan = $this->db->get("kelengkapan_kendaraan");
        foreach ($kelengkapan->result() as $r) {
        	$this->db->insert("dk_kendaraan",[
        		"id_kelengkapan" => $r->id,
        		"id_stpk" => $id_stpk,
        		"last_update" => date("Y-m-d H:i:s"),
        		"last_user" => $this->id_user
        	]);
        }

        $this->response->send(true,"Stpk Berhasil di tambah");
	}


	public function edit_stpk2(){
		$data = $_POST;
		unset($data["token"]);
		$data["last_user"] = $this->id_user;
		$data["harga"] = implode("", explode(".", $data["harga"]));
		
		$foto = null;

		if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] != 4){
			$ext = explode(".", $_FILES["foto"]["name"]);
			$ext = end($ext);
			$nameGbr = "IMG_".strtotime("now").".jpg";
			$path = "assets/upload/";

			$data["foto"] = $nameGbr;
		}


		$this->db->where("nomor",$data["nomor"]);
		unset($data["nomor"]);
        $this->db->update("stpk",$data);

        if ($_FILES["foto"]["error"] == 0){
			move_uploaded_file($_FILES["foto"]["tmp_name"], $path.$nameGbr);
		}

        $this->response->send(true,"Stpk Berhasil di Edit");
	}

	public function hapus_stpk(){
		$nomor = $this->input->post("nomor");
		$this->db->where("nomor",$nomor);
		$this->db->delete("stpk");
		$this->response->send(true,"Stpk Berhasil dihapus");
	}

	public function cari_stpk(){
		$nomor = $this->input->post("nomor");
		$query = $this->db->query("
		  	SELECT a.*, d.nama as dari_b, e.nama as tujuan_b ,concat(b.nama,' (', b.warna ,') ') as nama_kapal
		  	, date(a.created_at) as tgl
		  	FROM stpk a
		  	LEFT JOIN kapal b ON a.id_kapal = b.id
		  	LEFT JOIN wilayah d ON a.dari = d.id
		  	LEFT JOIN wilayah e ON a.tujuan = e.id
		  	WHERE a.nomor = '$nomor' OR a.no_rangka = '$nomor' OR a.no_mesin = '$nomor'
		");
		$this->response->send(true,$query->num_rows()." data ditemukan", $query->result());
	}
    
}