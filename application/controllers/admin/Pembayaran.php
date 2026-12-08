<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran extends CI_Controller {

	private $role = "0";
	private $id_user = "0";

	public function __construct()
	{
		parent::__construct();
		$this->response->cek_token_web();
		$dtoken = $this->generate->data_token();
		$this->role = $dtoken->id_role;
		$this->id_user = $dtoken->id;
		$this->load->model('DataTable');
	}

	public function index()
	{
		$data["title"] 		= $this->appinfo->appname;
		$data["menu"] 		= "Keuangan";
		$data["submenu"] 	= "";
		$data["otoritas"] 	= $this->db_model->get_role_name($this->role);
		$query 				= $this->db->query("select * from otori where id_menu=5 and id_role=$this->role");
		$data["created"] 	= $query->row("created");
		$data["breadcrumb"] = ["Admin",$data["menu"]];
		$this->load->view('admin/pembayaran', $data, FALSE);
	}
	
	public function get_invoice($id_ekspedisi){
        $list_kategori = $this->db->query("SELECT CONCAT(a.nomor,'/',b.nama,'-',c.nama,'/V',d.no,'/',MONTH(a.created_at),'/',YEAR(a.created_at)) AS no_invoice,a.id
                                    FROM invoice a INNER JOIN kapal b ON a.id_kapal=b.id
                                    INNER JOIN wilayah c ON a.id_tujuan=c.id
                                    INNER JOIN voyage d ON a.id_voyage=d.id
                                    where a.id_ekspedisi=$id_ekspedisi order by YEAR(a.created_at) desc");
		$html = '<option value=""></option>';
		foreach ($list_kategori->result() as $d) {
			
		    $html .= "<option value='$d->id'>$d->no_invoice</option>";
		
		}
		echo $html;
    }

	public function simpan_pembayaran(){
		$id_invoice 		= $this->input->post("id_invoice");
		$keterangan 		= $this->input->post("keterangan");
		$tot_bayar 			= $this->input->post("nilai_bayar");
		$id_rekening        = $this->input->post("id_rekening");
		$tanggal            = $this->input->post("tanggal");
		
		date_default_timezone_set('Asia/Makassar');
		$created_date 	= date("Y-m-d H:i:s");;
		
		$this->db->query("
			insert into histori_pembayaran (id_invoice,keterangan,tot_bayar,id_rekening,tanggal,created_by,created_date) values
			($id_invoice,'$keterangan',$tot_bayar,$id_rekening,'$tanggal',$this->id_user,'$created_date')
		");
		echo json_encode([
			"status" => true,
			"msg" => "Pembayaran berhasil disimpan"
		]);
	}
	public function sisa_pembayaran(){
		$id_invoice = $this->input->post('id_invoice');
		$invoice    = $this->db->query("select * from invoice where id=$id_invoice")->row();
		$where_dari = "";
		if($invoice->id_dari==8 || $invoice->id_dari==9){
		    $where_dari = "and a.dari in (8,9)";
		}
		else if($invoice->id_dari==0){
		    $where_dari = "";
		}
		else{
		    $where_dari = "and a.dari = $invoice->id_dari";
		}
		
		$where_tujuan = "";
		if($invoice->id_tujuan==8 || $invoice->id_tujuan==9){
		    $where_tujuan = "and a.tujuan in (8,9)";
		}
		else if($invoice->id_tujuan==0){
		    $where_tujuan = "";
		}
		else{
		    $where_tujuan = "and a.tujuan = $invoice->id_tujuan";
		}
		
		$data = $this->db->query("
			SELECT SUM(nilai) AS nilai FROM(
				SELECT (SUM(tot_bayar))*-1 AS nilai FROM histori_pembayaran WHERE id_invoice='$id_invoice'
				UNION ALL 
				SELECT SUM(IF(realisasi IS NOT NULL AND realisasi != '' AND realisasi > 0,realisasi*unit,harga*unit))+10000 AS nilai
				FROM stpk a
				WHERE a.status in (3,4) and a.id_kapal = $invoice->id_kapal AND a.id_voyage = $invoice->id_voyage  AND a.id_ekspedisi = $invoice->id_ekspedisi 
			    $where_dari $where_tujuan	
			)a
		")->row("nilai");
		$nilaix = array(
			"nilai" => number_format($data,0,',','.')
		);
		echo json_encode($nilaix);
	}
	public function get_pembayaran(){
		$this->load->model('DataTable');
		$id_invoice = $this->input->post('id_invoice');
		
		if(!isset($id_invoice)){
		  $query = 
    		$this->db->select("
    		    CONCAT(b.nomor,'/',c.nama,'-',d.nama,'/V',e.no,'/',MONTH(b.created_at),
    		    '/',YEAR(b.created_at)) AS no_invoice,a.tot_bayar,
    		    date_format(a.tanggal,'%d-%m-%Y') as tgl,a.keterangan,
    		    concat(f.nama_bank,' A/N ',f.nama_rekening,'(',f.no_rekening,')') as rekening
            ")
            ->from("histori_pembayaran a")
    		->join("invoice b","a.id_invoice = b.id","inner")
    		->join("kapal c","b.id_kapal = c.id","inner")
    		->join("wilayah d","b.id_tujuan = d.id","inner")
    		->join("voyage e","b.id_voyage = e.id","inner")
    		->join("rekening f","a.id_rekening=f.id");
		}
		else{
		    $query = 
    		$this->db->select("
    		    CONCAT(b.nomor,'/',c.nama,'-',d.nama,'/V',e.no,'/',MONTH(b.created_at),
    		    '/',YEAR(b.created_at)) AS no_invoice,a.tot_bayar,
    		    date_format(a.tanggal,'%d-%m-%Y') as tgl,a.keterangan,
    		    concat(f.nama_bank,' A/N ',f.nama_rekening,'(',f.no_rekening,')') as rekening
            ")
            ->from("histori_pembayaran a")
    		->join("invoice b","a.id_invoice = b.id","inner")
    		->join("kapal c","b.id_kapal = c.id","inner")
    		->join("wilayah d","b.id_tujuan = d.id","inner")
    		->join("voyage e","b.id_voyage = e.id","inner")
    		->join("rekening f","a.id_rekening=f.id")
    		->where("a.id_invoice=$id_invoice");
		}
		
			
	
	      $column_order = array(null,"no_invocie","a.tot_bayar","tgl","a.keterangan");
	      $column_search = array("a.keterangan","a.tot_bayar"); //set column field database for datatable searchable 
	      $order = array('a.id' => 'desc'); // default order

	      $list = $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
	      $data = array();
	        $no = $_POST['start'];
	        foreach ($list['result'] as $rowi) {

	            $no++;
	            $row = array();
	            $row[] = $no;
	            $row[] = $rowi->no_invoice;
	            $row[] = number_format($rowi->tot_bayar,0,',','.');
	            $row[] = $rowi->rekening;
	            $row[] = $rowi->tgl;
	            $row[] = $rowi->keterangan;
	            
	            
	            $data[] = $row;
	        }

	      $output = array(
	        "draw" => $_POST['draw'],
	        "recordsTotal" => $this->DataTable->count_all($query),
	        "recordsFiltered" => $list['count_filtered'],
	        "data" => $data
	      );
	      echo json_encode($output);
	}


}

/* End of file Realisasi_harga.php */
/* Location: ./application/controllers/admin/Realisasi_harga.php */