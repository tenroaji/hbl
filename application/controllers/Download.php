<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH .'third_party/mpdf/vendor/autoload.php';

class Download extends CI_Controller {

	public function stpk($id='0'){
		$data = $this->db->query("
			SELECT a.*, b.nama as nm_kapal, d.nama as awal, e.nama as akhir,h.nama_kategori,
			lpad(day(a.created_at),2,0) as hari, lpad(month(a.created_at),2,0) as bulan,
			year(a.created_at) as tahun,DATE_FORMAT(a.created_at, '%d-%m-%Y') as tgl, g.nama as merk_type  FROM stpk a
			LEFT JOIN kapal b ON a.id_kapal = b.id 
			LEFT JOIN wilayah d ON a.dari=d.id
			LEFT JOIN wilayah e ON a.tujuan=e.id
			LEFT JOIN kat_kendaraan g ON a.id_kategori=g.id
			left join kategori h on g.id_kategori=h.id
			WHERE a.id = '$id'
		");
		if ($data->num_rows() > 0){
			$kirim["data"] = $data->row();;
			$html = $this->load->view('admin/html/data_stpk', $kirim, TRUE);
			$mpdf = new \Mpdf\Mpdf();	
			$mpdf->WriteHTML($html);
			$mpdf->Output("stpk.pdf",\Mpdf\Output\Destination::DOWNLOAD);
            // $mpdf->Output();
		}
	}

}

/* End of file Download.php */
/* Location: ./application/controllers/Download.php */