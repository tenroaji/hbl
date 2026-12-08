<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Qc extends CI_Controller {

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

	function update_iya(){
		$iya = $this->input->post("status");
		$id = $this->input->post("id");
		$this->db->where("id",$id);
		$this->db->update("dk_kendaraan",["iya"=>$iya]);
		echo json_encode(["status"=>true]);
	}
	function update_tidak(){
		$tidak = $this->input->post("status");
		$id = $this->input->post("id");
		$this->db->where("id",$id);
		$this->db->update("dk_kendaraan",["tidak"=>$tidak]);
		echo json_encode(["status"=>true]);
	}

	public function det_data(){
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
		$kondisi = $this->db->query("SELECT id,nama,keterangan,ifnull(foto,'') as foto FROM kondisi_kendaraan WHERE id_stpk = '$data_stpk->id' ")->result();

		$skrg = date("Y-m-d H:i:s");
		// $cekQc = $this->db->query("SELECT * FROM log_scan WHERE id_user = '$this->id_user' AND id_stpk = '$data_stpk->id' ");
		$cekQc = $this->db->query("SELECT * FROM log_scan WHERE id_stpk = '$data_stpk->id' AND status = '$data_stpk->status' ");
		$status = true;
		if ($cekQc->num_rows() > 0){
			if ($cekQc->row("id_user") == $this->id_user){
				$status = true;
			} else {
				$status = false;
			}
		} else {
			$this->db->query("
				INSERT INTO log_scan (id_stpk,id_user,status,created_at) VALUES('$data_stpk->id','$this->id_user','$data_stpk->status','$skrg')
			");
		}

		$this->response->send(true,"",[
			"data_stpk" => $data_stpk,
			"kelengkapan" => $kelengkapan,
			"kondisi" => $kondisi,
			"status" => $status
		]);

	}

	public function list_stpk_scan()
	{
		$jumlahDataPerHalaman = 10;
		$jumlahData = intval($this->db->query("
			SELECT count(a.id) as jum FROM log_scan a
			LEFT JOIN stpk b ON a.id_stpk=b.id
			WHERE a.id_user='$this->id_user'
		")->row("jum"));
		$jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);
		$halamanAktif = intval($this->input->post("halaktif"));
		$awalData = ($jumlahDataPerHalaman * $halamanAktif) - $jumlahDataPerHalaman;

		$data =  $this->db->query("
			SELECT b.* FROM log_scan a
			LEFT JOIN stpk b ON a.id_stpk=b.id
			WHERE a.id_user='$this->id_user'
			LIMIT $awalData, $jumlahDataPerHalaman
		")->result();
		$this->response->send(true,"",$data);
	}

	public function cari_list_stpk(){
	    $key = $this->input->post("key");
	   	$data =  $this->db->query("
			SELECT b.* FROM log_scan a
			LEFT JOIN stpk b ON a.id_stpk=b.id
			WHERE a.id_user='$this->id_user' AND ( b.nomor = '$key' OR b.no_mesin = '$key' OR b.no_polisi = '$key' OR b.no_mesin = '$key' )
		")->result();
		$this->response->send(true,"",$data);
	}

	public function get_jenis_total(){
		$by_kategori = $this->db->query("
			SELECT
			b.singkatan as kategori,
			count(a.id) as jumlah
			FROM stpk a
			JOIN log_scan c ON a.id=c.id_stpk
			LEFT JOIN kat_kendaraan b ON a.kategori_kendaraan = b.nama
			WHERE c.id_user = '$this->id_user'
			GROUP BY kategori_kendaraan
		")->result();
		$this->response->send(true,"Berhasil",$by_kategori);
	}

	public function get_total_scan_qc()
	{
		$data = $this->db->query("
			SELECT count(id) as jum FROM log_scan WHERE id_user = '$this->id_user'
		")->row("jum");
		$this->response->send(true,"",$data);
	}

	public function input_kerusakan()
	{
		$id_stpk = $this->input->post("id_stpk");
		$nama = $this->input->post("nama");
		$foto = $this->input->post("foto");
		$keterangan = $this->input->post("keterangan");
		$ddd = [
			"nama" => htmlspecialchars($nama),
			"keterangan" => htmlspecialchars($keterangan),
			"last_update" => date("Y-m-d H:i:s"),
			"id_stpk" => $id_stpk,
			"last_user" => $this->id_user
		];

		if ($foto != ""){
			$this->load->library('lupload');
			$ddd["foto"] = $this->lupload->base64($foto);
		}

		$this->db->insert("kondisi_kendaraan",$ddd);
		$this->response->send(true,"Berhasil disimpan");
	}

	public function input_kerusakan2()
	{	
		$foto = $_FILES["foto"];
		$ext = explode(".", $_FILES["foto"]["name"]);
		$ext = end($ext);
		$nameGbr = "IMG_".date("Ymdhis").".".$ext;
		$path = "assets/upload/";
		$id_stpk = $this->input->post("id_stpk");
		$nama = $this->input->post("nama");
		$keterangan = $this->input->post("keterangan");
		$ddd = [
			"nama" => htmlspecialchars($nama),
			"keterangan" => htmlspecialchars($keterangan),
			"last_update" => date("Y-m-d H:i:s"),
			"id_stpk" => $id_stpk,
			"foto" => $nameGbr,
			"last_user" => $this->id_user
		];

		$this->db->insert("kondisi_kendaraan",$ddd);
		move_uploaded_file($_FILES["foto"]["tmp_name"], $path.$nameGbr);
		$this->response->send(true,"Berhasil disimpan");
	}

	public function hapus_kondisi_kendaraan(){
		$id = $this->input->post("id");
		$this->db_model->hapus("kondisi_kendaraan","id",$id);
		$this->response->send(true,"Berhasil dihapus");
	}

	public function update_kerusakan2()
	{	
		$foto = null;

		if ( isset($_FILES["foto"]) && $_FILES["foto"]["error"] != 4 ){
			$foto = $_FILES["foto"];
			$ext = explode(".", $_FILES["foto"]["name"]);
			$ext = end($ext);
			$nameGbr = "IMG_".date("Ymdhis").".".$ext;
			$path = "assets/upload/";
		}

		$id = $this->input->post("id");
		$nama = $this->input->post("nama");
		$keterangan = $this->input->post("keterangan");
		$ddd = [
			"nama" => htmlspecialchars($nama),
			"keterangan" => htmlspecialchars($keterangan),
			"last_update" => date("Y-m-d H:i:s"),
			"last_user" => $this->id_user
		];

		if ( isset($_FILES["foto"]) && $_FILES["foto"]["error"] != 4 ){
			$ddd["foto"] = $nameGbr;
		}

		$this->db->where("id",$id);
		$this->db->update("kondisi_kendaraan",$ddd);
		if ( isset($_FILES["foto"]) && $_FILES["foto"]["error"] != 4 ){
			move_uploaded_file($_FILES["foto"]["tmp_name"], $path.$nameGbr);
		}
		$this->response->send(true,"Berhasil disimpan");
	}

	

	public function update_kerusakan()
	{
		$id = $this->input->post("id");
		$nama = $this->input->post("nama");
		$foto = $this->input->post("foto");
		$keterangan = $this->input->post("keterangan");
		$this->db->where("id",$id);

		$dd = [
			"nama" => htmlspecialchars($nama),
			"keterangan" => htmlspecialchars($keterangan),
			"last_update" => date("Y-m-d H:i:s"),
			"last_user" => $this->id_user
		];

		if ($foto != ""){
			$this->load->library('lupload');
			$dd["foto"] = $this->lupload->base64($foto);
		}

		$this->db->update("kondisi_kendaraan",$dd);
		$this->response->send(true,"Berhasil diubah");
	}

}

/* End of file Qc.php */
/* Location: ./application/controllers/api/Qc.php */