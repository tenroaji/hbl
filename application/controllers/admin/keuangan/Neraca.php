<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Neraca extends CI_Controller {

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

	public function index(){
		$data["title"] 		= $this->appinfo->appname;
		$data["menu"] 		= "Keuangan";
		$data["submenu"] 	= "Neraca";
		$query 				= $this->db->query("select * from otori where id_menu=19 and id_role=$this->role");
		$data["created"] 	= $query->row("created");
		$data["updated"] 	= $query->row("updated");
		$data["deleted"] 	= $query->row("deleted");
		$data["otoritas"] 	= $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$this->load->view('admin/keuangan/neraca', $data, FALSE);
    }

	public function form($id = ""){
		$data["id"] = $id;
		$data["action"] = 'ADD';
		$data["id_akun"] = '';
		$data["saldo"] = 0;
		$data["tanggal"] = '';
	
		if ($id != ''){
			$data["action"] = 'EDIT';
			$datax = $this->db->get_where("saldo",["id"=>$id]);
			$data["id_akun"] = $datax->row("id_akun");
			$data["saldo"] = $datax->row("saldo");
			$data["tanggal"] = $datax->row("tanggal");
		}
		$this->load->view('admin/form/saldo',$data);
	}

	public function simpan(){
		$action	= $this->input->post("action");
		$id_akun	= $this->input->post("id_akun");
		$saldo		= $this->input->post("saldo");
		$tanggal		= $this->input->post("tanggal");
		
		$header = array(
			"id_akun"	=> $id_akun,
			"saldo"		=> $saldo,
			"tanggal"	=> $tanggal
		);

		if($action=='ADD'){
            $this->db->trans_start();
            $this->db->insert("saldo",$header);
            $this->db->trans_complete();
			echo json_encode(["status"=>$this->db->trans_status(),"msg"=>"Berhasil disimpan"]);
        }
        else{
			$id =$this->input->post("id");
            $this->db->trans_start();
            $this->db->update('saldo', $header, array('id' => $id));
            $this->db->trans_complete();
            echo json_encode(["status"=>$this->db->trans_status(),"msg"=>"Berhasil diupdate"]);
        }

	}
	
	public function cetak(){
		$id_akun   	= $this->input->post("id_akun");
		$tgl_awal   = $this->input->post("tgl_awal");
		$tgl_akhir  	= $this->input->post("tgl_akhir");
		
		$where_id_akun = "";
        if (!empty($id_akun) || $id_akun != 0){
            $where_id_akun_a = "and a.id_akun = '$id_akun'";
            $where_id_akun_b = "and b.id_akun = '$id_akun'";
        }else {
            $where_id_akun_a = "";
            $where_id_akun_b = "";
        }
        
        $query_count = "
            SELECT id_akun,z.nama FROM(
            	SELECT b.no_ref,b.tgl_kas,b.id_akun,b.keterangan AS ket,0 AS debet,SUM(a.nilai) AS kredit ,'kas keluar' AS tbl
            	FROM kas_keluar_det a 
            	INNER JOIN kas_keluar b ON a.no_ref=b.no_ref 
				
            	WHERE b.tgl_kas BETWEEN '$tgl_awal' AND '$tgl_akhir' $where_id_akun_b
            	GROUP BY a.no_ref  
            	UNION ALL
            	SELECT b.no_ref,b.tgl_kas,a.id_akun,b.keterangan AS ket,SUM(a.nilai) AS debet,0 AS kredit , 'kas keluar' AS tbl
            	FROM kas_keluar_det a 
            	INNER JOIN kas_keluar b ON a.no_ref=b.no_ref 
            	WHERE b.tgl_kas BETWEEN '$tgl_awal' AND '$tgl_akhir' $where_id_akun_a
            	GROUP BY a.no_ref,b.id_akun 
            	UNION ALL
            	SELECT b.no_ref,b.tgl_kas,b.id_akun,b.keterangan AS ket,0 AS debet,SUM(a.nilai) AS kredit , 'kas masuk' AS tbl
            	FROM kas_masuk_det a 
            	INNER JOIN kas_keluar b ON a.no_ref=b.no_ref 
            	WHERE b.tgl_kas BETWEEN '$tgl_awal' AND '$tgl_akhir' $where_id_akun_b
            	GROUP BY a.no_ref  
            	UNION ALL
            	SELECT b.no_ref,b.tgl_kas,a.id_akun,b.keterangan AS ket,SUM(a.nilai) AS debet,0 AS kredit , 'kas masuk' AS tbl
            	FROM kas_masuk_det a 
            	INNER JOIN kas_keluar b ON a.no_ref=b.no_ref 
            	WHERE b.tgl_kas BETWEEN '$tgl_awal' AND '$tgl_akhir' $where_id_akun_a
            	GROUP BY a.no_ref,b.id_akun 
            	UNION ALL
            	SELECT a.id_invoice AS no_ref, a.tanggal AS tgl_kas,c.id AS id_akun,a.keterangan AS ket,a.tot_bayar AS debet,0 AS kredit , 'histori_pembayaran' AS tbl
            	FROM histori_pembayaran a 
            	INNER JOIN rekening b ON a.id_rekening=b.id
            	LEFT JOIN akun c ON b.id_akun=c.id
            	WHERE a.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir' $where_id_akun_a
            	
            )x
            LEFT JOIN akun z ON x.id_akun=z.id
            group by x.id_akun
            ORDER BY x.id_akun
        ";
        
        $header = $this->db->query($query_count);
        foreach($header->result() as $a){
            $sawal = "
                SELECT (sum(debet)-sum(kredit)) as saldo FROM(
                	SELECT b.no_ref,b.tgl_kas,b.id_akun,b.keterangan AS ket,0 AS debet,SUM(a.nilai) AS kredit ,'kas keluar' AS tbl
                	FROM kas_keluar_det a 
                	INNER JOIN kas_keluar b ON a.no_ref=b.no_ref 
                	WHERE b.tgl_kas < '$tgl_awal' and b.id_akun='$a->id_akun'
                	GROUP BY a.no_ref  
                	UNION ALL
                	SELECT b.no_ref,b.tgl_kas,a.id_akun,b.keterangan AS ket,SUM(a.nilai) AS debet,0 AS kredit , 'kas keluar' AS tbl
                	FROM kas_keluar_det a 
                	INNER JOIN kas_keluar b ON a.no_ref=b.no_ref 
                	WHERE b.tgl_kas < '$tgl_awal' and a.id_akun='$a->id_akun'
                	GROUP BY a.no_ref,b.id_akun 
                	UNION ALL
                	SELECT b.no_ref,b.tgl_kas,b.id_akun,b.keterangan AS ket,0 AS debet,SUM(a.nilai) AS kredit , 'kas masuk' AS tbl
                	FROM kas_masuk_det a 
                	INNER JOIN kas_keluar b ON a.no_ref=b.no_ref 
                	WHERE b.tgl_kas < '$tgl_awal' and b.id_akun='$a->id_akun'
                	GROUP BY a.no_ref  
                	UNION ALL
                	SELECT b.no_ref,b.tgl_kas,a.id_akun,b.keterangan AS ket,SUM(a.nilai) AS debet,0 AS kredit , 'kas masuk' AS tbl
                	FROM kas_masuk_det a 
                	INNER JOIN kas_keluar b ON a.no_ref=b.no_ref 
                	WHERE b.tgl_kas < '$tgl_awal' and a.id_akun='$a->id_akun'
                	GROUP BY a.no_ref,b.id_akun 
                	UNION ALL
                	SELECT a.id_invoice AS no_ref, a.tanggal AS tgl_kas,c.id AS id_akun,a.keterangan AS ket,a.tot_bayar AS debet,0 AS kredit , 'histori_pembayaran' AS tbl
                	FROM histori_pembayaran a 
                	INNER JOIN rekening b ON a.id_rekening=b.id
                	LEFT JOIN akun c ON b.id_akun=c.id
                	WHERE a.tanggal < '$tgl_awal' and c.id='$a->id_akun'
                	
                )x
                LEFT JOIN akun z ON x.id_akun=z.id
                group by x.id_akun
            ";
            $query = "
                SELECT x.no_ref,date_format(x.tgl_kas, '%d/%m/%Y') as tgl_kas,id_akun,z.nama,x.ket,debet,kredit,tbl FROM(
                	SELECT b.no_ref,b.tgl_kas,b.id_akun,b.keterangan AS ket,0 AS debet,SUM(a.nilai) AS kredit ,'kas keluar' AS tbl
                	FROM kas_keluar_det a 
                	INNER JOIN kas_keluar b ON a.no_ref=b.no_ref 
                	WHERE b.tgl_kas BETWEEN '$tgl_awal' AND '$tgl_akhir' and b.id_akun='$a->id_akun'
                	GROUP BY a.no_ref  
                	UNION ALL
                	SELECT b.no_ref,b.tgl_kas,a.id_akun,b.keterangan AS ket,SUM(a.nilai) AS debet,0 AS kredit , 'kas keluar' AS tbl
                	FROM kas_keluar_det a 
                	INNER JOIN kas_keluar b ON a.no_ref=b.no_ref 
                	WHERE b.tgl_kas BETWEEN '$tgl_awal' AND '$tgl_akhir' and a.id_akun='$a->id_akun'
                	GROUP BY a.no_ref,b.id_akun 
                	UNION ALL
                	SELECT b.no_ref,b.tgl_kas,b.id_akun,b.keterangan AS ket,0 AS debet,SUM(a.nilai) AS kredit , 'kas masuk' AS tbl
                	FROM kas_masuk_det a 
                	INNER JOIN kas_keluar b ON a.no_ref=b.no_ref 
                	WHERE b.tgl_kas BETWEEN '$tgl_awal' AND '$tgl_akhir' and b.id_akun='$a->id_akun'
                	GROUP BY a.no_ref  
                	UNION ALL
                	SELECT b.no_ref,b.tgl_kas,a.id_akun,b.keterangan AS ket,SUM(a.nilai) AS debet,0 AS kredit , 'kas masuk' AS tbl
                	FROM kas_masuk_det a 
                	INNER JOIN kas_keluar b ON a.no_ref=b.no_ref 
                	WHERE b.tgl_kas BETWEEN '$tgl_awal' AND '$tgl_akhir' and a.id_akun='$a->id_akun'
                	GROUP BY a.no_ref,b.id_akun 
                	UNION ALL
                	SELECT a.id_invoice AS no_ref, a.tanggal AS tgl_kas,c.id AS id_akun,a.keterangan AS ket,a.tot_bayar AS debet,0 AS kredit , 'histori_pembayaran' AS tbl
                	FROM histori_pembayaran a 
                	INNER JOIN rekening b ON a.id_rekening=b.id
                	LEFT JOIN akun c ON b.id_akun=c.id
                	WHERE a.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir' and c.id='$a->id_akun'
                	
                )x
                LEFT JOIN akun z ON x.id_akun=z.id
                ORDER BY x.id_akun,x.tgl_kas
            ";
            $saldo_lalu = $this->db->query($sawal)->row("saldo");
            $saldo_tahun_lalu = $this->db->query("select saldo from saldo where id_akun='$a->id_akun'")->row("saldo");
            $saldo_awal = $saldo_lalu + $saldo_tahun_lalu;
            $detail = $this->db->query($query)->result();
            $headerx[] = array(
                "id_akun"   => $a->id_akun,
                "nama_akun" => $a->nama,
                "detail"    => $detail,
                "saldo_awal"=> $saldo_awal
            );
            
        }
        
        $data['header']     = $headerx ;
        $data['tgl_awal']   = $tgl_awal;
        $data['tgl_akhir']  = $tgl_akhir;
		$this->load->view('admin/pdf/buku_besar', $data, FALSE);
	}
	
	public function get_data(){
		$this->load->model('DataTable');
		$query 			= $this->db->select("a.*, b.nama")
		->from('saldo a')
		->join('akun b', 'a.id_akun = b.id','left');
		$updated 		= $this->input->post("updated");
		$deleted 		= $this->input->post("deleted");	
		$column_order 	= array(null, "b.nama","saldo","tanggal",null);
		$column_search 	= array('b.nama','saldo','tanggal'); //set column field database for datatable searchable 
		$order 			= array('a.id' => 'desc'); // default order
	
		$list 			= $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
		$data 			= array();
		$no 			= $_POST['start'];
		foreach ($list['result'] as $rowi) {
			$no++;
			$row = array();
			$row[] = $no;
			$row[] = $rowi->nama;
			$row[] = $rowi->saldo;
			$row[] = $rowi->tanggal;
			if($updated == 1 && $deleted == 1){
				$row[] = '
					<button class="btn btn-xs btn-info" onclick="edit(\''.$rowi->id.'\')"><i class="fa fa-edit"></i></button>
					<button class="btn btn-xs btn-danger"  onclick="hapus(\'saldo\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
				';
			}
			else if($updated == 0 && $deleted == 1){
				$row[] = '
					<button class="btn btn-xs btn-danger"  onclick="hapus(\'saldo\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
				';
			}
			else if($updated == 1 && $deleted == 0){
				$row[] = '
					<button class="btn btn-xs btn-info" onclick="edit(\''.$rowi->id.'\')"><i class="fa fa-edit"></i></button>
				';
			}
			else{
				$row[] = '';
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

/* End of file Qc.php */
/* Location: ./application/controllers/admin/Qc.php */