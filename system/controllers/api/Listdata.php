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

	public function wilayah(){
		$data = $this->db->select("kode,nama,id")->get("wilayah")->result();
		$this->response->send(true,"Berhasil",$data);
	}

	public function kapal(){
		$data = $this->db->select("id,nama,warna")->get("kapal")->result();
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
		$data["unit_tiba"] = ''.$this->db->query("SELECT id FROM stpk WHERE status = '3' AND MONTH(last_update) = '$bulan' ")->num_rows();
		$data["penumpukan"] = ''.$this->db->query("SELECT count(id) as jum FROM stpk WHERE status = '1' OR status = '3' ")->row("jum");
		$data["kiriman"] = ''.$this->db->query("SELECT count(id) as jum FROM stpk WHERE MONTH(created_at) = '$bulan' ")->row("jum");
		$data["pemasukan_bulan_ini"] = number_format($pemasukan2,0,'.','.');
		$data["tgl"] = $tgl;
		$data["bln"] = $bulan;
		$this->response->send(true,"Berhasil",$data);
	}

	public function get_list_kategori(){
		$kirim["list"] = $this->db->get("kat_kendaraan")->result();
		$this->response->send(true,"Berhasil",$kirim);
	}

	public function get_jenis_total_by_id_kapal(){
		$id_kapal = $this->input->post("id_kapal");
		$by_kategori = $this->db->query("
			SELECT
			b.singkatan as kategori,
			count(a.id) as jumlah
			FROM stpk a
			LEFT JOIN kat_kendaraan b ON a.kategori_kendaraan = b.nama
			WHERE a.status < 3 and id_kapal = '$id_kapal'
			GROUP BY kategori_kendaraan
		")->result();
		$this->response->send(true,"Berhasil",$by_kategori);
	}

	public function get_info_kapal_by_jenis(){
		$id_kapal = $this->input->post("id_kapal");
		$jenis = $this->input->post("jenis");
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
			WHERE a.id_kapal = '$id_kapal' AND a.status = '0' and b.status = '$status'
		")->row("total_unit");
		$data["jenis_total"] = $this->db->query("
			SELECT a.singkatan,a.nama, ifnull(b.jum,0) as jum FROM kat_kendaraan a 
				LEFT JOIN (
					SELECT count(c.id) as jum, kategori_kendaraan as kategori
					FROM manifest a
					LEFT JOIN det_manifest b ON a.id = b.id_manifest
					LEFT JOIN stpk c ON b.id_stpk = c.id
					WHERE a.id_kapal = '$id_kapal' AND a.status = '0' and b.status = '$status'
					GROUP BY c.kategori_kendaraan 
			)b ON a.nama=b.kategori ORDER BY jum DESC
		")->result();
		$data["tujuan_total"] = $this->db->query("
			SELECT count(c.id) as jum, d.nama as tujuan, a.id
			FROM manifest a
			LEFT JOIN det_manifest b ON a.id = b.id_manifest
			LEFT JOIN stpk c ON b.id_stpk = c.id
			LEFT JOIN wilayah d ON a.tujuan = d.id
			WHERE a.id_kapal = '$id_kapal' AND a.status = '0' and b.status = '$status'
			GROUP BY a.tujuan;
		")->result();
		$this->response->send(true,"Berhasil",$data);
	}

	public function get_manifest_kapal(){
		$id_kapal = $this->input->post("id_kapal");
		$data["total_unit"] = $this->db->query("SELECT
			count(b.id) as total_unit
			FROM manifest a
			LEFT JOIN det_manifest b ON a.id=b.id_manifest
			WHERE a.id_kapal = '$id_kapal' AND a.status = '0'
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
	}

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