<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengiriman extends CI_Controller {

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

	public function get_nomor(){
		$data = $this->db_model->new_id("pengiriman","nomor","5",date("Ymd"),"where date(created_at) = '".date("Y-m-d")."' ");
		$this->response->send(true,"Berhasil",["nomor"=>$data]);
	}


	public function get_barang(){
		$aksi_pengiriman = $this->input->post("aksi_pengiriman");
		$tabel = "barang_tmp";
		if ($aksi_pengiriman === "EDIT"){
		 $tabel = "barang";
		 $this->db->where("id_pengiriman",$this->input->post("id_pengiriman"));
		} else {
			$this->db->where("last_user",$this->id_user);
		}
		$data = $this->db->select("id,nama,jns_pembungkus,satuan,jumlah")->get($tabel)->result();
		$this->response->send(true,"Berhasil",$data);
	}

	public function simpan_barang(){
		$id = $this->input->post("id");
		$aksi_pengiriman = $this->input->post("aksi_pengiriman");
		$id_pengiriman = $this->input->post("id_pengiriman");
		$nama = $this->input->post("nama");
		$jns_pembungkus = $this->input->post("jns_pembungkus");
		$satuan = $this->input->post("satuan");
		$jumlah = $this->input->post("jumlah");
		$harga = $this->input->post("harga");
		$berat = $this->input->post("berat");
		$tabel = "barang_tmp";

		$data = [
			"id" => $id,
			"nama" => $nama,
			"jns_pembungkus" => $jns_pembungkus,
			"satuan" => $satuan,
			"jumlah" => $jumlah,
			"harga" => $harga,
			"berat" => $berat,
			"last_user" => $this->id_user
		];

		if ($aksi_pengiriman === "EDIT"){
			$tabel = "barang";
			$data["id_pengiriman"] = $id_pengiriman;
		}

		$aksi = "ADD";
		if ($id != ""){
			$aksi = "EDIT";
		}
		$cek = $this->db->query("SELECT id FROM $tabel WHERE nama = '$nama' AND id != '$id' ");
		if ($cek->num_rows() > 0){
			$this->response->send(false,"Barang $nama sudah ada");die();
		}
		$this->db_model->save($tabel,$data,$aksi,"id",$id);
		$this->response->send(true,"Barang $nama berhasil disimpan");
	}

	public function simpan_pengiriman(){
		// Cek barang 
		$aksi_pengiriman = $this->input->post("aksi_pengiriman");
		$tabel = "";
		$id = $this->input->post("id");
		if ($aksi_pengiriman === "ADD"){
			$id = $this->db_model->max_id("id","pengiriman");
			$tabel = "barang_tmp";
			$this->db->where("last_user",$this->id_user);
		} else if ($aksi_pengiriman === "EDIT"){
			$tabel = "barang";
			$this->db->where("id_pengiriman",$this->input->post("id"));
		}
		$dBarang = $this->db->get($tabel);
		if ($dBarang->num_rows() == 0){
			$this->response->send(false,"Data barang harus diisi minimal 1");die();
		}

		// Proses Simpan
		$data_pengiriman = [
			"id" => $id,
			"nomor" => $this->input->post("nomor"),
			"service" => $this->input->post("service"),
			"kota_asal" => $this->input->post("kota_asal"),
			"kota_tujuan" => $this->input->post("kota_tujuan"),
			"nama_pengirim" => $this->input->post("nama_pengirim"),
			"telp_pengirim" => $this->input->post("telp_pengirim"),
			"alamat_pengirim" => $this->input->post("alamat_pengirim"),
			"nama_penerima" => $this->input->post("nama_penerima"),
			"telp_penerima" => $this->input->post("telp_penerima"),
			"alamat_penerima" => $this->input->post("alamat_penerima"),
			"ket" => $this->input->post("keterangan"),
			"last_update" => date("Y-m-d h:i:s"),
			"status" => 2,
			"last_user" => $this->id_user
		];

		if ($aksi_pengiriman === "ADD"){
			$data_pengiriman["created_by"] = $this->id_user;
		}

		$this->db_model->save("pengiriman",$data_pengiriman,$aksi_pengiriman,"id",$data_pengiriman["id"]);

		if ($aksi_pengiriman === "ADD"){
			foreach ($dBarang->result() as $d) {
				$this->db->insert("barang",[
					"nama" => $d->nama,
					"jns_pembungkus" => $d->jns_pembungkus,
					"satuan" => $d->satuan,
					"jumlah" => $d->jumlah,
					"harga" => $d->harga,
					"berat" => $d->berat,
					"id_pengiriman" => $id,
					"last_user" => $this->id_user,
				]);
			}
			$this->db->where("last_user",$this->id_user);
			$this->db->delete("barang_tmp");
		}

		$this->response->send(true,"Data pengiriman berhasil disimpan");
	}

	public function detail_pengiriman(){
		$id = $this->input->post("id");
		$data = $this->db->get_where("pengiriman",["id"=>$id]);
		if ($data->num_rows() == 0){
			$this->response->send(false,"Data pengiriman tidak ditemukan");
			die();
		}
		$data = $data->row();
		$tanggal = explode(' ', $data->created_at)[0];
		$result = [
			"id" => $data->id,
			"nomor" => $data->nomor,
			"tanggal" => $tanggal,
			"kota_asal" => $data->kota_asal,
			"kota_tujuan" => $data->kota_tujuan,
			"dari" => $this->db->get_where("wilayah",["id"=>$data->kota_asal])->row("nama"),
			"tujuan" => $this->db->get_where("wilayah",["id"=>$data->kota_tujuan])->row("nama"),
			"service" => $data->service,
			"nama_pengirim" => $data->nama_pengirim,
			"alamat_pengirim" => $data->alamat_pengirim,
			"telp_pengirim" => $data->telp_pengirim,
			"nama_penerima" => $data->nama_penerima,
			"alamat_penerima" => $data->alamat_penerima,
			"telp_penerima" => $data->telp_penerima,
			"keterangan" => $data->ket,
			"status" => $this->generate->status_pengiriman($data->status),
			"id_status" => $data->status,
			"barang" => $this->db->get_where("barang",["id_pengiriman"=>$data->id])->result()
		];
		$this->response->send(true,"Berhasil",$result);
	}

}

/* End of file Pengiriman.php */
/* Location: ./application/controllers/api/Pengiriman.php */