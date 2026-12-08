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

		$iya = json_decode($this->input->post("status"));
		$id = json_decode($this->input->post("id"));
		$skrg = date("Y-m-d H:i:s");
		for($i = 0; $i < count($id); $i++){

			// $cekQc = $this->db->query("
			// 	SELECT a.* FROM log_scan a
			// 	JOIN dk_kendaraan b ON a.id_stpk = b.id_stpk
			// 	JOIN stpk c ON a.id_stpk = c.id AND a.status = c.status
			// 	WHERE b.id = '$id[$i]'
			// ");

			// if ($cekQc->num_rows() == 0){
			// 	$data_stpk = $this->db->query("
			// 		SELECT a.* FROM stpk a JOIN dk_kendaraan b ON a.id=b.id_stpk WHERE b.id = '$id[$i]' ")->row();

			// 	$this->db->query("
			// 		INSERT INTO log_scan (id_stpk,id_user,status,created_at) VALUES('$data_stpk->id','$this->id_user','$data_stpk->status','$skrg')
			// 	");
			// }

			$this->db->where("id",$id[$i]);
			$this->db->update("dk_kendaraan",["iya"=>$iya[$i]]);

		}
		echo json_encode(["status"=>true]);
	}
// 	function update_tidak(){
// 		$tidak = $this->input->post("status");
// 		$id = $this->input->post("id");
// 		$skrg = date("Y-m-d H:i:s");

// 		$cekQc = $this->db->query("
// 			SELECT a.* FROM log_scan a
// 			JOIN dk_kendaraan b ON a.id_stpk = b.id_stpk
// 			JOIN stpk c ON a.id_stpk = c.id AND a.status = c.status
// 			WHERE b.id = '$id'
// 		");
// 		if ($cekQc->num_rows() == 0){
// 			$data_stpk = $this->db->query("SELECT a.* FROM stpk a JOIN dk_kendaraan b ON a.id=b.id_stpk WHERE b.id = '$id' ")->row();

// 			$this->db->query("
// 				INSERT INTO log_scan (id_stpk,id_user,status,created_at) VALUES('$data_stpk->id','$this->id_user','$data_stpk->status','$skrg')
// 			");
// 		}

// 		$this->db->where("id",$id);
// 		$this->db->update("dk_kendaraan",["tidak"=>$tidak]);
// 		echo json_encode(["status"=>true]);
// 	}


	public function kirim_keterangan(){
		$id_stpk = $this->input->post("id_stpk");
		$keterangan = $this->input->post("keterangan");

		$cekQc = $this->db->query("
			SELECT a.status as status_stpk,b.* FROM stpk a
        	LEFT JOIN log_scan b ON a.id = b.id_stpk AND a.status=b.status
        	WHERE a.id = '$id_stpk' 
		");
			
		$statusx =$cekQc->row('status_stpk');

			if (empty($cekQc->row('id_stpk'))){
				$this->db->query("
					INSERT INTO log_scan (id_stpk,id_user,status,created_at)
					VALUES('$id_stpk','$this->id_user','$statusx','".date("Y-m-d H:i:s")."')
				");
			}


		$this->db->query("UPDATE log_scan SET keterangan = '$keterangan' WHERE id_stpk = '$id_stpk' ");
		$this->response->send(true,"Berhasil disimpan");
	}

	public function det_data(){
		$no_stpk = $this->input->post("no_stpk");
		$data_stpk = $this->db->query("
		    SELECT a.id,i.nama_ekspedisi as namaEkspedisi, a.nomor, a.penanggung_jawab, a.pelayaran, a.service, a.nama_pengirim, a.nama_penerima, a.km, a.bbm, a.nama_jenis, 
		    a.merk, a.jum_roda, a.warna, a.kategori_kendaraan, a.no_polisi, a.no_rangka, a.no_mesin, a.foto, b.nama as nm_kapal, d.nama as awal, 
		    e.nama as akhir, a.status,f.keterangan, a.muatan, h.nama_kategori 
		    FROM stpk a
			LEFT JOIN kapal b ON a.id_kapal = b.id 
			LEFT JOIN wilayah d ON a.dari=d.id
			LEFT JOIN wilayah e ON a.tujuan=e.id
			LEFT JOIN log_scan f ON a.id = f.id_stpk
			LEFT JOIN kat_kendaraan g ON a.id_kategori = g.id
			LEFT JOIN kategori h ON g.id_kategori = h.id
			LEFT JOIN ekspedisi i ON a.id_ekspedisi = i.id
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
	    $key        = $this->input->post("key");
	    $status     = $this->input->post("status");
	    $id_kapal   = $this->input->post("id_kapal"); 
	    $id_voyage  = $this->input->post("id_voyage"); 
	    $where = "";
	    if($status=='0' && $key == "-1"){
	         $where = "WHERE a.id_user='$this->id_user' and f.status in ('Siap','Sandar','Jalan') and b.id_kapal=$id_kapal and b.id_voyage=$id_voyage";
	    }
	    else if ($status == 0 && $key != "-1") {
	        $where = "WHERE a.id_user='$this->id_user' and ( b.nomor = '$key' OR b.no_mesin = '$key' OR b.no_polisi = '$key' OR b.no_rangka = '$key' ) and f.status in ('Siap','Sandar','Jalan') and b.id_kapal=$id_kapal and b.id_voyage=$id_voyage";
	    }else if ($status != 0 && $key == "-1") {
	        $where = "WHERE a.status='$status' and a.id_user='$this->id_user' and f.status in ('Siap','Sandar','Jalan')";
	    }
	    else if ($status != 0 && $key != "-1") {
	        $where = "WHERE a.id_user='$this->id_user' and a.status='$status' and ( b.nomor = '$key' OR b.no_mesin = '$key' OR b.no_polisi = '$key' OR b.no_rangka = '$key' ) and f.status in ('Siap','Sandar','Jalan') and b.id_kapal=$id_kapal and b.id_voyage=$id_voyage";
	    }
	    
		$jumlahDataPerHalaman = 10;
		$jumlahData = intval($this->db->query("
			SELECT count(a.id) as jum FROM log_scan a
			LEFT JOIN stpk b ON a.id_stpk=b.id
			LEFT join voyage f on b.id_voyage=f.id
			$where
		")->row("jum"));
		$jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);
		$halamanAktif = intval($this->input->post("halaktif"));
		$awalData = ($jumlahDataPerHalaman * $halamanAktif) - $jumlahDataPerHalaman;

		$data =  $this->db->query("
			SELECT b.*,a.status as status_scan,d.nama_kategori,e.nama_ekspedisi as namaEkspedisi FROM log_scan a
			LEFT JOIN stpk b ON a.id_stpk=b.id
			left join kat_kendaraan c on b.id_kategori=c.id
			left join kategori d on c.id_kategori=d.id
			left join ekspedisi e on b.id_ekspedisi=e.id
			left join voyage f on b.id_voyage=f.id
			$where
			ORDER BY a.id DESC
			LIMIT $awalData, $jumlahDataPerHalaman
		")->result();
		$this->response->send(true,"",$data);
	}

	public function cari_list_stpk(){
	    $key = $this->input->post("key");
	   	$data =  $this->db->query("
			SELECT b.*,a.status as status_scan,d.nama_kategori,e.nama_ekspedisi as namaEkspedisi FROM log_scan a
			LEFT JOIN stpk b ON a.id_stpk=b.id
			LEFT JOIN kat_kendaraan c ON b.id_kategori=c.id
			LEFT JOIN kategori d ON c.id_kategori=d.id
			LEFT JOIN ekspedisi e ON b.id_ekspedisi=e.id
			WHERE a.id_user='$this->id_user' AND ( b.nomor = '$key' OR b.no_mesin = $key OR b.no_polisi = '$key' OR b.no_rangka = $key )
		")->result();
		$this->response->send(true,"",$data);
	}

	public function get_jenis_total(){
	    $status     = $this->input->post("status");
	    $id_kapal   = $this->input->post("id_kapal");
	    $id_voyage  = $this->input->post("id_voyage");
	    if($status=='0'){
	        $where_status = "";
	    }
	    else{
	        $where_status = "and e.status='$status'";
	    }
		$by_kategori = $this->db->query("
		SELECT
			c.singkatan as kategori,
			count(e.id) as jumlah
			FROM stpk a
			JOIN log_scan e ON a.id=e.id_stpk
			LEFT JOIN kat_kendaraan b ON a.id_kategori = b.id
			LEFT JOIN kategori c ON b.id_kategori = c.id
			LEFT JOIN voyage d ON a.id_voyage = d.id
            WHERE d.status in ('Siap','Sandar','Jalan') and a.id_kapal=$id_kapal and a.id_voyage=$id_voyage $where_status
			GROUP BY b.id_kategori
		")->result();
		
		
		$this->response->send(true,"Berhasil",$by_kategori);
	}

	public function get_total_scan_qc()
	{
	   $id_kapal   = $this->input->post("id_kapal");
	   $id_voyage = $this->input->post("id_voyage");
		$data = $this->db->query("
			SELECT count(a.id) as jum FROM log_scan a
			JOIN stpk b ON a.id_stpk = b.id
			JOIN voyage c ON b.id_voyage = c.id
			WHERE a.id_user = '$this->id_user' and c.status in ('Siap','Sandar','Jalan') and b.id_kapal = $id_kapal and b.id_voyage = $id_voyage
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

		$cekQc = $this->db->query("
			SELECT a.* FROM stpk a JOIN log_scan b ON a.id=b.id_stpk AND a.status=b.status
			WHERE a.id = '$id_stpk'
		");
		if ($cekQc->num_rows() == 0){
			$data_stpk = $this->db->query("SELECT * FROM stpk WHERE id = '$id_stpk' ")->row();
			$skrg = date("Y-m-d H:i:s");
			$this->db->query("
				INSERT INTO log_scan (id_stpk,id_user,status,created_at) VALUES('$data_stpk->id','$this->id_user','$data_stpk->status','$skrg')
			");
		}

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