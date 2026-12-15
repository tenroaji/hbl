<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Realisasi_harga extends CI_Controller {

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
		$this->load->model('Stpk_history_model');
	}

	public function index()
	{
		$data["title"] 		= $this->appinfo->appname;
		$data["menu"] 		= "Realisasi Harga";
		$data["submenu"] 	= "";
		$data["otoritas"] 	= $this->db_model->get_role_name($this->role);
		$query 				= $this->db->query("select * from otori where id_menu=5 and id_role=$this->role");
		$data["created"] 	= $query->row("created");
		$data["breadcrumb"] = ["Admin",$data["menu"]];
		$this->load->view('admin/realisasi_harga', $data, FALSE);
	}

	public function simpan_realisasi(){
		$id_kapal 		= $this->input->post("id_kapal");
		$voyage 		= $this->input->post("voyage");
		$id_kategori 	= $this->input->post("kategori");
		$id_filter   	= $this->input->post("filter_kategori");
		$keterangan 	= $this->input->post("keterangan");
		$harga 			= $this->input->post("harga");
		$id_dari        = $this->input->post("id_dari");
		$id_tujuan      = $this->input->post("id_tujuan");
		$muatan 		= $this->input->post("muatan");
		$id_ekspedisi 	= $this->input->post("id_ekspedisi");
		date_default_timezone_set('Asia/Makassar');
		$created_date 	= date("Y-m-d H:i:s");
		
        $where_tujuan = "";
        if ($id_tujuan == 8 || $id_tujuan == 9){
            $where_tujuan = "and a.tujuan in (8,9)";    
        }
        else if(!empty($id_tujuan) || $id_tujuan != 0){
            $where_tujuan = "and a.tujuan = $id_tujuan";
        }
        else{
            $where_tujuan = "";
        }
        
        $where_dari = "";
        if ($id_dari == 8 || $id_dari == 9){
            $where_dari = "and a.dari in (8,9)";    
        }
        else if(!empty($id_dari) || $id_dari != 0){
            $where_dari = "and a.dari = $id_dari";
        }
        else{
            $where_dari = "";
        }
		
// 		if($id_kategori==8){
// 		    $this->db->query("
//     			UPDATE stpk a inner join kat_kendaraan b on a.id_kategori=b.id 
//     			inner join kategori c on b.id_kategori=c.id
//     			SET a.realisasi = '$harga'   
//     			WHERE a.id_kapal = $id_kapal AND a.id_voyage = $voyage 
//     			and a.id_kategori in (8,9) and a.id_ekspedisi = $id_ekspedisi AND a.muatan = $muatan
//     			and c.id = $id_filter $where_dari $where_tujuan
//     		");
// 		}
// 		else{
// 		    $this->db->query("
//     			UPDATE stpk a inner join kat_kendaraan b on a.id_kategori=b.id 
//     			inner join kategori c on b.id_kategori=c.id
//     			SET a.realisasi = '$harga'   
//     			WHERE a.id_kapal = $id_kapal AND a.id_voyage = $voyage 
//     			and a.id_kategori = $id_kategori and a.id_ekspedisi = $id_ekspedisi AND a.muatan = $muatan
//     			and c.id = $id_filter $where_dari $where_tujuan
//     		");
// 		}

		$where_kategori = !empty($id_kategori) ? "and a.id_kategori = " . (int)$id_kategori : "";
		$id_kat_kendaraan = !empty($id_kategori) ? (int)$id_kategori : 0;

		$before_stpk = [];
		if ($this->Stpk_history_model->is_ready()){
			$before_stpk = $this->db->query("
				SELECT a.* FROM stpk a
				INNER JOIN kat_kendaraan b ON a.id_kategori = b.id
				WHERE a.id_kapal = $id_kapal AND a.id_voyage = $voyage
				and b.id_kategori = $id_filter $where_kategori and a.id_ekspedisi = $id_ekspedisi AND a.muatan = $muatan
				$where_dari $where_tujuan
			")->result();
		}

		$this->db->trans_start();
		   $this->db->query("
    			UPDATE stpk a
    			INNER JOIN kat_kendaraan b ON a.id_kategori = b.id
    			SET a.realisasi = '$harga', a.last_user = $this->id_user, a.last_update = '$created_date'
    			WHERE a.id_kapal = $id_kapal AND a.id_voyage = $voyage
    			and b.id_kategori = $id_filter $where_kategori and a.id_ekspedisi = $id_ekspedisi AND a.muatan = $muatan
    			$where_dari $where_tujuan
    		");

		$this->db->query("
			insert into histori_realisasi (id_kapal,id_voyage,id_kategori,id_kat_kendaraan,id_ekspedisi,id_dari,id_tujuan,muatan,keterangan,realisasi,created_by,created_date) values
			( $id_kapal, $voyage, $id_filter, $id_kat_kendaraan,$id_ekspedisi,$id_dari,$id_tujuan,$muatan,'$keterangan',$harga,$this->id_user,'$created_date')
		");
		$this->Stpk_history_model->log_diff_rows($before_stpk, ['realisasi' => $harga], 'REALISASI', 'admin/realisasi_harga/simpan_realisasi', $this->id_user, $keterangan);
		$this->db->trans_complete();
		$response = $this->db->trans_status();
        if($response === false){
            echo json_encode([
			"status" => false,
			"msg" => "Harga Relalisasi gagal disimpan"
		]);
        }else {
            echo json_encode([
			"status" => true,
			"msg" => "Harga Relalisasi berhasil disimpan"
		]);
        }
		
	}
    
    public function get_ekspedisi($id_kapal,$id_voyage){
        $list_filter = $this->db->query(" SELECT a.id_ekspedisi,d.nama_ekspedisi FROM stpk a 
            inner join kat_kendaraan b on a.id_kategori = b.id 
            inner join kategori c on b.id_kategori=c.id
            inner join ekspedisi d on a.id_ekspedisi=d.id
            WHERE a.id_kapal=$id_kapal and a.id_voyage = $id_voyage group by a.id_ekspedisi ");
		$html = '<option value=""></option>';
		foreach ($list_filter->result() as $d) {
			$html .= "<option value='$d->id_ekspedisi'>$d->nama_ekspedisi</option>";
		}
		echo $html;
    }
    
    public function get_filter_kategori($id_kapal,$id_voyage,$id_ekspedisi){
        $list_filter = $this->db->query(" SELECT c.id,c.nama_kategori FROM stpk a 
            inner join kat_kendaraan b on a.id_kategori = b.id 
            inner join kategori c on b.id_kategori=c.id
            inner join ekspedisi d on a.id_ekspedisi=d.id
            WHERE a.id_kapal=$id_kapal and a.id_voyage =$id_voyage and a.id_ekspedisi=$id_ekspedisi group by c.id ");
		$html = '<option value=""></option>';
		foreach ($list_filter->result() as $d) {
			$html .= "<option value='$d->id'>$d->nama_kategori</option>";
		}
		echo $html;
    }
    
    public function get_kategori($id_kapal,$id_voyage,$id_ekspedisi,$id_filter){
        $list_filter = $this->db->query(" SELECT b.id,b.nama FROM stpk a 
            inner join kat_kendaraan b on a.id_kategori = b.id 
            inner join kategori c on b.id_kategori=c.id
            inner join ekspedisi d on a.id_ekspedisi=d.id
            WHERE a.id_kapal=$id_kapal and a.id_voyage = $id_voyage and a.id_ekspedisi=$id_ekspedisi and b.id_kategori='$id_filter' group by b.id ");
		$html = '<option value=""></option>';
		foreach ($list_filter->result() as $d) {
			$html .= "<option value='$d->id'>$d->nama</option>";
		}
		echo $html;
    }
    
	public function get_realisasi(){
		$this->load->model('DataTable');

		$query = $this->db->select("a.*,g.nama as nama_dari,h.nama as nama_tujuan,
		    f.nama_ekspedisi,date_format(a.created_date,'%d-%m-%Y %H:%i:%s') as created_date2,
		    b.nama as nama_kapal,c.no as nama_voyage,e.nama_kategori,
		    if(a.muatan=0,ifnull(d.nama,'Semua'),concat(ifnull(d.nama,'Semua'),' (Bermuatan)')) as merk")->from("histori_realisasi a")
		  ->join("kapal b","a.id_kapal = b.id","left")
		  ->join("voyage c","a.id_voyage = c.id","left")
		  ->join("kat_kendaraan d","a.id_kat_kendaraan = d.id","left")
		  ->join("kategori e", "COALESCE(d.id_kategori, a.id_kategori) = e.id","left")
		  ->join("ekspedisi f", "a.id_ekspedisi = f.id","left")
		  ->join("wilayah g", "a.id_dari = g.id","left")
		  ->join("wilayah h", "a.id_tujuan = h.id","left");
		  



	      $column_order = array(null,"b.nama","c.no","e.nama_kategori","d.nama","a.realisasi","a.created_date",null);
	      $column_search = array("b.nama","c.no","e.nama_kategori","d.nama","a.realisasi","a.created_date"); //set column field database for datatable searchable 
	      $order = array('a.created_date' => 'desc'); // default order

	      $list = $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
	      $data = array();
	        $no = $_POST['start'];
	        foreach ($list['result'] as $rowi) {

	            $no++;
	            $row = array();
	            $row[] = $no;
	            $row[] = $rowi->nama_kapal;
	            $row[] = $rowi->nama_voyage;
	            $row[] = $rowi->nama_kategori;
	            $row[] = $rowi->merk;
	            $row[] = $rowi->nama_ekspedisi;
	            $row[] = $rowi->nama_dari;
	            $row[] = $rowi->nama_tujuan;
	            $row[] = $rowi->keterangan;
	            $row[] = number_format($rowi->realisasi,2,'.',',');
	            $row[] = $rowi->created_date2;
	            
	            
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