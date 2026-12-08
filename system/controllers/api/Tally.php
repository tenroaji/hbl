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
    }

    public function data_stpk(){
    	$no_stpk = $this->input->post("no_stpk");
    	$data = $this->db->query("SELECT a.keterangan, a.nomor, a.muatan, a.penanggung_jawab, a.pelayaran, a.service, a.nama_pengirim, a.nama_penerima, a.km, a.bbm, a.nama_jenis, a.merk, a.jum_roda, a.warna, f.singkatan as kategori_kendaraan, a.no_polisi, a.no_rangka, a.no_mesin, a.foto, b.nama as nm_kapal, d.nama as awal, e.nama as akhir FROM stpk a
			LEFT JOIN kapal b ON a.id_kapal = b.id 
			LEFT JOIN wilayah d ON a.dari=d.id
			LEFT JOIN wilayah e ON a.tujuan=e.id
			LEFT JOIN kat_kendaraan f ON a.kategori_kendaraan = f.nama
			WHERE a.nomor = '$no_stpk'");
    	if ( $data->num_rows() > 0 ){
    		$this->response->send(true,"Berhasil.",$data->row());
    	} else {
    		$this->response->send(false,"Nomor STPK tidak ditemukan.");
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
			WHERE a.status = '$status' AND c.id = '$id_manifest'
			LIMIT $limit OFFSET $offset
    	")->result();

    	$this->response->send(true,"Berhasil",$data);
    }

    public function get_unit(){
    	$id_kapal = $this->input->post("id_kapal");
    	// $id_manifest = $this->input->post("id_data_kapal");
    	$jenis = $this->input->post("jenis_unit");
    	$limit = $this->input->post("limit");
    	$offset = $this->input->post("offset");

    	if ($jenis == "naik"){
			$status = 1;
		} else if ($jenis == "turun") {
			$status = 2;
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
			WHERE a.status = '$status' AND c.id_kapal = '$id_kapal'
			LIMIT $limit OFFSET $offset
    	")->result();

    	$this->response->send(true,"Berhasil",$data);
    }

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
		  	WHERE (a.nomor = '$nomor' OR a.no_polisi = '$nomor' OR a.no_rangka = '$nomor' OR a.no_mesin = '$nomor') AND id_kapal = '$id_kapal' AND status = 2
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
		}
		$data_kendaraan = $this->db->get_where("stpk",["nomor"=>$no_stpk,"status"=>$status]);

		if ($status == 2){
			$data_det_manifest = $this->db->get_where("det_manifest",["id_stpk"=>$data_kendaraan->row("id"),"status"=>1]);
			if ($data_det_manifest->num_rows() > 0 && $data_det_manifest->num_rows() == 1){
				$this->db->where("id",$data_det_manifest->row("id"));
	    		$this->db->update("det_manifest",["status"=>2,"last_update"=>date("Y-m-d H:i:s")]);

				$this->db->where("id",$data_kendaraan->row("id"));
				$du1 = ["status"=>3,"last_update"=>date("Y-m-d H:i:s")];
				if ($keterangan != null && $keterangan != ''){
		    		$du1["keterangan"] = $keterangan;
				}
	    		$this->db->update("stpk",$du1);

	    		$this->response->send(true,"Berhasil..");
			} else {
				$this->response->send(false,"Nomor tidak ditemukan, mungkin tidak discan saat pengecekan unit naik");
			}
		} else {
			if ($data_kendaraan->num_rows() > 0 && $data_kendaraan->num_rows() == 1 ){

				$cek = $this->db->query("
					SELECT *,a.id as id_m FROM manifest a
					JOIN stpk b ON a.tujuan=b.tujuan and a.dari = b.dari and a.id_kapal = b.id_kapal
					WHERE b.nomor = '$no_stpk' AND a.status = 0
				");

				$id_manifest = '';

				if ($cek->num_rows() == 0){
					// $this->response->send(false,"Tujuan unit tidak sesuai");
					// die();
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

	    		$this->db->where("id",$data_kendaraan->row("id"));
	    		$du1 = ["status"=>2,"last_update"=>date("Y-m-d H:i:s")];
	    		if ($keterangan != null && $keterangan != ''){
		    		$du1["keterangan"] = $keterangan;
	    		}
	    		$this->db->update("stpk",$du1);

	    		$this->response->send(true,"Berhasil..");
	    	} else {
	    		$this->response->send(false,"Nomor tidak ditemukan");
	    	}
			
		}

    	
    }

}

/* End of file Tally.php */
/* Location: ./application/controllers/api/Tally.php */