<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH .'third_party/mpdf/vendor/autoload.php';

class Report extends CI_Controller {

	private $role = "0";
	private $id_user = "0";

	public function __construct()
	{
		parent::__construct();
		$this->response->cek_token_web();
		$dtoken = $this->generate->data_token();
		$this->role = $dtoken->id_role;
		$this->id_user = $dtoken->id;
	}

	public function cetak(){
		$html = $this->input->post("html",false);
		// $mpdf = new \Mpdf\Mpdf(['format' => 'Legal']);	
		// $mpdf->WriteHTML($html);
		// $mpdf->AddPage('L');
		// $mpdf->Output("hbl-report.pdf",\Mpdf\Output\Destination::DOWNLOAD);
		echo $html;
		echo '
			<script>
				window.print();
			</script>
		';
	}

	public function cetak2(){
		$html = $this->input->post("html",false);
		header("Content-type: application/vnd-ms-excel");
		header("Content-Disposition: attachment; filename=hbl-Report.xls");
		echo $html;
		echo '
			<script>
				window.print();
			</script>
		';
	}

	public function data_stpk(){
		$data["title"] = $this->appinfo->appname;
		$data["menu"] = "Report";
		$data["submenu"] = "Data STPK";
		$data["otoritas"] = $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$data["kapal"] = $this->db->get("kapal");
		$this->load->view('admin/report/data_stpk', $data, FALSE);
	}

	public function data_manifest()
	{
		$data["title"] = $this->appinfo->appname;
		$data["menu"] = "Report";
		$data["submenu"] = "Data Manifest";
		$data["otoritas"] = $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$data["kapal"] = $this->db->get("kapal");
		$this->load->view('admin/report/data_manifest', $data, FALSE);
	}

	// ========================================


	function html_list_manifest($id_kapal){
		$data = $this->db->query("
			SELECT a.id, b.nama as kapal, c.nama as dari, d.nama as tujuan FROM manifest a
			LEFT JOIN kapal b ON a.id_kapal=b.id
			LEFT JOIN wilayah c ON a.dari = c.id
			LEFT JOIN wilayah d ON a.tujuan = d.id
			WHERE a.id_kapal = '$id_kapal'
		");
		$html = '';
		foreach ($data->result() as $d) {
			$html .= '<option value="'.$d->id.'"> dari '. $d->dari.' ke ' . $d->tujuan .'</option>';
		}
		echo $html;
	}

	// ========================================

	function lap_manifest(){
		$id_manifest = $this->input->post("id_manifest");
		$jenis = $this->input->post("jenis");
		$data = $this->db->query("
			SELECT a.id, b.nama as kapal, c.nama as dari, d.nama as tujuan, a.w_sandar FROM manifest a
			LEFT JOIN kapal b ON a.id_kapal=b.id
			LEFT JOIN wilayah c ON a.dari = c.id
			LEFT JOIN wilayah d ON a.tujuan = d.id
			WHERE a.id = '$id_manifest'
		")->result()[0];
		$kirim["title"] = "DATA MANIFEST KAPAL ". strtoupper($data->kapal) . " <br> DARI ". strtoupper($data->dari) . " TUJUAN " . strtoupper($data->tujuan) . " <br> SANDAR  ". str_replace("T", " ", $data->w_sandar);
		$kirim["data"] = $this->db->query("
			SELECT a.id, b.nama_pengirim,b.nomor, ifnull(b.no_polisi,'-') as no_polisi ,concat(b.nama_jenis,' ',b.merk) as merk_type, d.singkatan as kategori_kendaraan, b.no_rangka,
				nama_penerima, b.warna, b.no_mesin
			FROM det_manifest a
			LEFT JOIN stpk b ON a.id_stpk = b.id
			LEFT JOIN kat_kendaraan d ON b.kategori_kendaraan = d.nama
			LEFT JOIN manifest c ON  a.id_manifest = c.id
			WHERE a.status = '$jenis' AND c.id = '$id_manifest'
		")->result();
		$this->load->view('admin/pdf/manifest', $kirim, FALSE);
	}


	function lap_stpk(){
		$jns = $this->input->post("jns_lap");
		$id_kapal = $this->input->post("id_kapal");
		$tgl_awal = $this->input->post("tgl_awal");
		$tgl_akhir = $this->input->post("tgl_akhir");

		$statusnya = "status < 5";
		if (isset($_POST["cancel"]) && $_POST["cancel"] == "on"){
			$statusnya = "status = 5";
		}

		$ship = "";
		$where_kapal = "";
		if ($id_kapal != '0'){
			$where_kapal = "and id_kapal = '$id_kapal' ";
			$ship .= $this->db->get_where("kapal",["id"=>$id_kapal])->row("nama");
		} else {
			$x_ship = $this->db->get("kapal");
			foreach ($x_ship->result() as $s) {
				if ($ship != ""){
					$ship .= ", ";
				}
				$ship .= $s->nama;
			}
		}

		$kirim["ship"] = $ship;

		if ($jns == "detail"){

			$query = $this->db->query("
				SELECT 
					a.nomor, a.nama_pengirim, a.nama_penerima,
					b.singkatan as kategori, a.warna, a.no_mesin,
					a.no_rangka, a.merk, a.no_polisi, a.keterangan
				FROM stpk a
				LEFT JOIN kat_kendaraan b ON a.kategori_kendaraan = b.nama
				WHERE $statusnya and date(a.created_at) >= '$tgl_awal' and date(a.created_at) <= '$tgl_akhir' $where_kapal 
			")->result();
			$kirim["data"] = $query;
			$kirim["awal"] = $tgl_awal;
			$kirim["akhir"] = $tgl_akhir;
			$this->load->view('admin/pdf/lap_detail_stpk', $kirim, FALSE);
		} else if ($jns == "rekap") {
			$by_kategori = $this->db->query("
				SELECT
				b.singkatan as kategori,
				count(a.id) as jumlah,
				format(sum(a.harga),0) as harga
				FROM stpk a
				LEFT JOIN kat_kendaraan b ON a.kategori_kendaraan = b.nama
				WHERE a.$statusnya and date(a.created_at) >= '$tgl_awal' and date(a.created_at) <= '$tgl_akhir' $where_kapal
				GROUP BY kategori_kendaraan
				UNION ALL
				SELECT 'TOTAL' as kategori, count(id) as jumlah, format(sum(harga),0) as harga
				FROM stpk WHERE $statusnya and date(created_at) >= '$tgl_awal' and date(created_at) <= '$tgl_akhir' $where_kapal
			")->result();

			$by_service = $this->db->query("
				SELECT
				service,
				count(id) as jumlah,
				format(sum(harga),0) as harga
				FROM stpk 
				WHERE $statusnya and date(created_at) >= '$tgl_awal' and date(created_at) <= '$tgl_akhir' $where_kapal
				GROUP BY service
				UNION ALL
				SELECT 'TOTAL' as service, count(id) as jumlah, format(sum(harga),0) as harga
				FROM stpk WHERE $statusnya and date(created_at) >= '$tgl_awal' and date(created_at) <= '$tgl_akhir' $where_kapal
			")->result();

			$kirim["total"] = $this->db->query("SELECT id FROM stpk WHERE $statusnya and date(created_at) >= '$tgl_awal' and date(created_at) <= '$tgl_akhir' $where_kapal")->num_rows();
			$kirim["by_kategori"] = $by_kategori;
			$kirim["by_service"] = $by_service;
			$kirim["awal"] = $tgl_awal;
			$kirim["akhir"] = $tgl_akhir;
			$this->load->view('admin/pdf/lap_rekap_stpk', $kirim, FALSE);
		}
	}




}

/* End of file Report.php */
/* Location: ./application/controllers/admin/Report.php */