<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penumpukan extends CI_Controller {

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

	public function jumlah_unit_by_wilayah(){
		$id_wilayah     = $this->input->post("id_wilayah");
		$id_kapal       = $this->input->post("id_kapal");
		$id_voyage      = $this->input->post("id_voyage");
		$data_wilayah   = $this->db->get_where("wilayah",["id"=>$id_wilayah]);
		if ($data_wilayah->num_rows() > 0){
			$id_wilayah = $data_wilayah->row("id");
// 			$data = $this->db_model->get_penumpukan($id);
			
			$data['chart'] =  $this->db->query("
        		SELECT c.singkatan,c.nama_kategori as nama, (sum(a.unit)) as jum FROM stpk a
        		LEFT JOIN kat_kendaraan b ON a.id_kategori = b.id
        		LEFT JOIN kategori c ON b.id_kategori = c.id
        		LEFT JOIN voyage d on a.id_voyage = d.id
        		where a.dari = $id_wilayah and a.id_kapal=$id_kapal and a.id_voyage=$id_voyage and a.status in (1) and d.status in ('Siap','Sandar')
                GROUP by c.id
		    ")->result();
			$data['list'] =  $this->db->query("
    		    SELECT sum(a.unit) as jum_unit, d.singkatan as pengirim, e.nama as tujuan
    			FROM stpk a 
    			LEFT JOIN voyage b ON a.id_voyage=b.id 
    			LEFT JOIN wilayah c ON a.dari = c.id
                LEFT JOIN wilayah e ON a.tujuan = e.id
                LEFT JOIN ekspedisi d ON a.id_ekspedisi = d.id
    			WHERE a.dari = $id_wilayah AND a.id_kapal=$id_kapal and a.id_voyage=$id_voyage and a.status in (1) AND b.status in ('Siap','Sandar')
    			GROUP BY d.id, a.tujuan ORDER BY d.nama_ekspedisi asc
		    ")->result();
			
			$data['total'] = $this->db->query("
        		SELECT sum(a.unit) as jum_unit
    			FROM stpk a 
    			LEFT JOIN voyage b ON a.id_voyage=b.id 
    			WHERE a.dari = $id_wilayah AND a.id_kapal=$id_kapal and a.id_voyage=$id_voyage and a.status in (1) AND b.status in ('Siap','Sandar')
		    ")->result();
			$this->response->send(true,"Berhasil.",$data);
		} else {
			$this->response->send(false,"Kode wilayah tidak ditemukan.");
		}
	}

	public function jumlah_unit_expedisi_by_wilayah(){
		$kode = $this->input->post("kode");
		$data_wilayah = $this->db->get_where("wilayah",["kode"=>$kode]);
		if ($data_wilayah->num_rows() > 0){
			$id = $data_wilayah->row("id");
			$data = $this->db_model->getDataPenumpukan($id);
			$this->response->send(true,"Berhasil.",$data->result());
		} else {
			$this->response->send(false,"Kode wilayah tidak ditemukan.");
		}
	}

}

/* End of file Penumpukan.php */
/* Location: ./application/controllers/api/Penumpukan.php */