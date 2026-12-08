<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Invoice extends CI_Controller {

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

	public function index()
	{
		$data["title"] 		= $this->appinfo->appname;
		$data["menu"] 		= "Keuangan";
		$data["submenu"] 	= "";
		$data["otoritas"] 	= $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"]];
		$query 				= $this->db->query("select * from otori where id_menu=6 and id_role=$this->role");
		$data["created"] 	= $query->row("created");
		$data["updated"] 	= $query->row("updated");
		$data["deleted"] 	= $query->row("deleted");
		$this->load->view('admin/invoice', $data, FALSE);
	}

    public function modal_cetak_invoice($id = ''){
		$data["id"] = $id;
		$this->load->view('admin/form/modal_cetak_invoice',$data);
		
	}

	public function simpan_invoice(){
		$action = $this->input->post("action");
		$id = $this->input->post("id");
		$data = $this->input->post();
		unset($data["action"]);
		$data["last_update"] = date("Y-m-d h:i:s");
		$data["tgl_berangkat"] = $this->db->query("SELECT tanggal2 FROM voyage WHERE id = '$data[id_voyage]' ")->row("tanggal2");
		$this->db_model->save("invoice",$data,$action,"id",$id);
		echo json_encode(["status"=>true,"msg"=>"Berhasil disimpan"]);
	}

	public function get_ekspedisi($id_voyage){
		$edit_ekspedisi = $this->input->get("edit_ekspedisi");
		$list_ekspedisi = $this->db->query("SELECT a.id_ekspedisi,b.nama_ekspedisi FROM stpk a 
			inner join ekspedisi b on a.id_ekspedisi=b.id  
			WHERE a.id_voyage = '$id_voyage'
			group by a.id_ekspedisi ORDER BY a.id_ekspedisi DESC ");
		$html = '<option value="">Pilih</option>';
		foreach ($list_ekspedisi->result() as $d) {
			$html .= "<option value='".$d->id_ekspedisi."' ".($d->id_ekspedisi == $edit_ekspedisi ? 'selected:selected': '') ."> $d->nama_ekspedisi</option>";
		}
		echo $html;
	}

	public function get_dari($id_ekspedisi,$id_voyage){
		$edit_dari = $this->input->get("edit_dari");
		$list_dari = $this->db->query("SELECT a.dari,b.nama FROM stpk a 
			inner join wilayah b on a.dari=b.id  
			WHERE a.id_ekspedisi = $id_ekspedisi and id_voyage=$id_voyage
			group by a.dari ORDER BY a.dari asc ");
		$html = '<option value="">Pilih</option>';
		$html .= '<option value="0">Untuk Semua Wilayah</option>';
		foreach ($list_dari->result() as $d) {
			$html .= "<option value='".$d->dari."' ".($d->dari == $edit_dari ? 'selected': '') ."> $d->nama</option>";
		}
		echo $html;
	}

	public function get_tujuan($id_ekspedisi,$id_voyage,$dari){
		if($dari=='0'){
			$list_dari = $this->db->query("SELECT a.tujuan,b.nama FROM stpk a 
				inner join wilayah b on a.tujuan=b.id  
				WHERE a.id_ekspedisi = $id_ekspedisi and a.id_voyage=$id_voyage
				group by a.tujuan ORDER BY a.tujuan asc 
			");
		}
		else{
			$list_dari = $this->db->query("SELECT a.tujuan,b.nama FROM stpk a 
				inner join wilayah b on a.tujuan=b.id  
				WHERE a.id_ekspedisi = $id_ekspedisi and a.id_voyage=$id_voyage and a.dari=$dari
				group by a.tujuan ORDER BY a.tujuan asc 
			");
		}
		$html = '<option value="">Pilih</option>';
		$html .= '<option value="0">Untuk Semua Wilayah</option>';
		foreach ($list_dari->result() as $d) {
			$html .= "<option value='$d->tujuan'> $d->nama</option>";
		}
		echo $html;
	}

	public function form_invoice($id = ''){
		$xx = $this->db->query("SELECT nomor FROM invoice ORDER BY id DESC");
		$no = 1;
		if ($xx->num_rows() > 0){
			$no = intval($xx->row("nomor")) + 1 ;
		}
		$data["id"] = $id;
		$data["action"] = 'ADD';
		$data["nomor"] = $no;
		$data["id_kapal"] = '';
		$data["id_ekspedisi"] = '';
		$data["id_dari"] = '';
		$data["id_tujuan"] = '';
		$data["id_voyage"] = '';
		$data["nama_pengirim"] = '';
		$data["alamat"] = '';
		$data["pajak"] = '';
		$data["pic"] = '';
		$data["keuangan"] = '';
		$data["term"] = '';
		if ($id != ''){
			$invoice = $this->db->get_where("invoice",["id"=>$id]);
			$data["action"] = 'EDIT';
			$data["nomor"] = $invoice->row("nomor");
			$data["id_kapal"] = $invoice->row("id_kapal");
			$data["id_ekspedisi"] = $invoice->row("id_ekspedisi");
			$data["id_dari"] = $invoice->row("id_dari");
			$data["id_tujuan"] = $invoice->row("id_tujuan");
			$data["id_voyage"] = $invoice->row("id_voyage");
			$data["nama_pengirim"] = $invoice->row("nama_pengirim");
			$data["alamat"] = $invoice->row("alamat");
			$data["pajak"] = $invoice->row("pajak");
			$data["pic"] = $invoice->row("pic");
			$data["keuangan"] = $invoice->row("keuangan");
			$data["term"] = $invoice->row("term");
		}
		$this->load->view('admin/form/invoice',$data);
	}


	public function cetak($id,$ttd1,$ttd2){
		$data["ttd_1"]      = $this->db->get_where("rekening",["id"=>$ttd1])->result();
		$data["ttd_2"]      = $this->db->get_where("rekening",["id"=>$ttd2])->result();
		$invoice            = $this->db->query("select a.*,b.nama_ekspedisi,
		    date_format(tgl_berangkat,'%d-%m-%Y') as tgl_berangkat2,
		    date_format(created_at,'%d-%m-%Y') as created_at2 
		    from invoice a inner join ekspedisi b on a.id_ekspedisi=b.id 
		    where a.id='$id'
	    ")->row();
		$data["invoice"]    = $invoice;
		
		if($invoice->id_dari==8 || $invoice->id_dari==9){
		    $where_dari = "and a.dari in(8,9)";
		}
		else if($invoice->id_dari==0){
		    $where_dari = "";
		}
		else{
		    $where_dari = "and a.dari=$invoice->id_dari";
		}
		
		if($invoice->id_tujuan==8 || $invoice->id_tujuan==9){
		    $where_tujuan = "and a.tujuan in(8,9)";
		}
		else if($invoice->id_tujuan==0){
		    $where_tujuan = "";
		}
		else{
		    $where_tujuan = "and a.tujuan=$invoice->id_tujuan";
		}
		
		$data["stpk"] = $this->db->query("
			SELECT nama_ekspedisi,merk,SUM(jum) as jum,no_polisi,harga,SUM(sub_total) AS sub_total
            FROM( 
            	SELECT
            	b.nama_ekspedisi,
            	IF(a.merk='',CONCAT(c.nama,' ',IF(a.muatan=1,'(Bermuatan)','')),
            	CONCAT(IF(c.nama='Lainnya',CONCAT('(',a.merk,')'),a.merk),' ',IF(a.muatan=1,'(Bermuatan)',''))) AS merk, 
            	a.unit AS jum, if(a.unit>1,'PROFIT',a.no_polisi) as no_polisi,
            	IF(realisasi IS NOT NULL, a.realisasi,a.harga) AS harga,
            	IF(realisasi IS NOT NULL, a.unit*a.realisasi,a.harga) AS sub_total
            	FROM stpk a 
            	LEFT JOIN ekspedisi b ON a.id_ekspedisi= b.id
            	LEFT JOIN kat_kendaraan c ON a.id_kategori=c.id
            	WHERE a.status IN (2,3,4) and a.id_kapal = $invoice->id_kapal AND a.id_voyage = $invoice->id_voyage $where_dari $where_tujuan AND a.id_ekspedisi = $invoice->id_ekspedisi
            	
            )X GROUP BY merk,no_polisi
		")->result();
		$this->load->view('admin/html/invoice',$data);
	}

	public function get_invoice(){
	  	$this->load->model('DataTable');
		
		$updated	= $this->input->post("updated");
		$deleted	= $this->input->post("deleted");
	  	$query = $this->db->select("a.*,b.nama_ekspedisi,date_format(tgl_berangkat,'%d-%M-%Y') as tgl_berangkat2")->from('invoice a')
		  ->join("ekspedisi b","a.id_ekspedisi = b.id","left");
      	$column_order = array(null, "a.nomor","a.id_kapal","a.id_voyage","b.nama_ekspedisi","tgl_berangkat2",null);
      	$column_search = array('a.nomor','b.nama_ekspedisi'); //set column field database for datatable searchable 
      	$order = array('a.id' => 'desc'); // default order

      	$list = $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
      	$data = array();
        $no = $_POST['start'];
        foreach ($list['result'] as $rowi) {
        	$kapal = $this->db->get_where("kapal",["id"=>$rowi->id_kapal])->row("nama");
        	$tujuan = $this->db->get_where("wilayah",["id"=>$rowi->id_tujuan])->row("nama");
        	$vnomor = $this->db->get_where("voyage",["id"=>$rowi->id_voyage])->row("no");
        	$dc = explode(" ", $rowi->created_at)[0];
        	$dt = explode("-", $dc);
        	$bulan = $dt[1];
        	$thn = substr($dt[0], 2);

            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $rowi->nomor."/$kapal-$tujuan/V$vnomor/$bulan/$thn";
            $row[] = $kapal;
            $row[] = "V".$vnomor;
            $row[] = $rowi->nama_ekspedisi;
            $row[] = $rowi->tgl_berangkat2;
			if($updated == 1 && $deleted == 1){
				$row[] = '
	        		<button class="btn btn-xs btn-success" onclick="cetak(\''.$rowi->id.'\')"><i class="fa fa-file"></i> Invoice</button>
	        		<button class="btn btn-xs btn-info" onclick="edit(\''.$rowi->id.'\')"><i class="fa fa-edit"></i> Edit</button>
	        		<button class="btn btn-xs btn-danger"  onclick="hapus(\'invoice\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i> Hapus</button>
	            ';
			}
			if($updated == 1 && $deleted == 0){
				$row[] = '
	        		<button class="btn btn-xs btn-success" onclick="cetak(\''.$rowi->id.'\')"><i class="fa fa-file"></i> Invoice</button>
	        		<button class="btn btn-xs btn-info" onclick="edit(\''.$rowi->id.'\')"><i class="fa fa-edit"></i> Edit</button>
	            ';
			}
			if($updated == 0 && $deleted == 1){
				$row[] = '
	        		<button class="btn btn-xs btn-success" onclick="cetak(\''.$rowi->id.'\')"><i class="fa fa-file"></i> Invoice</button>
	        		<button class="btn btn-xs btn-danger"  onclick="hapus(\'invoice\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i> Hapus</button>
	            ';
			}
			else{
				$row[] = '
	        		<button class="btn btn-xs btn-success" onclick="cetak(\''.$rowi->id.'\')"><i class="fa fa-file"></i> Invoice</button>
	            ';
			}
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

/* End of file Invoice.php */
/* Location: ./application/controllers/admin/Invoice.php */