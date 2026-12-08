<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku_besar extends CI_Controller {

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
		$data["submenu"] 	= "Buku Besar";
		$query 				= $this->db->query("select * from otori where id_menu=19 and id_role=$this->role");
		$data["created"] 	= $query->row("created");
		$data["updated"] 	= $query->row("updated");
		$data["deleted"] 	= $query->row("deleted");
		$data["otoritas"] 	= $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$this->load->view('admin/keuangan/buku_besar', $data, FALSE);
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
            $where_id_akun_c = "and c.id = '$id_akun'";
            $where_id_akun_d = "where id_akun = '$id_akun'";
        }else {
            $where_id_akun_a = "";
            $where_id_akun_b = "";
            $where_id_akun_c = "";
            $where_id_akun_d = "";
        }
        
        $query_count = "
            SELECT id_akun,z.nomor as id_akun2,z.nama FROM(
            	SELECT b.no_ref,b.tgl_kas,b.id_akun,b.keterangan AS ket,0 AS debet,SUM(a.nilai) AS kredit ,'KK' AS tbl
            	FROM kas_keluar_det a 
            	INNER JOIN kas_keluar b ON a.no_ref=b.no_ref 
            	WHERE b.tgl_kas BETWEEN '$tgl_awal' AND '$tgl_akhir' $where_id_akun_b
            	GROUP BY a.no_ref  
            	UNION ALL
            	SELECT b.no_ref,b.tgl_kas,a.id_akun,b.keterangan AS ket,SUM(a.nilai) AS debet,0 AS kredit , 'KK' AS tbl
            	FROM kas_keluar_det a 
            	INNER JOIN kas_keluar b ON a.no_ref=b.no_ref 
            	WHERE b.tgl_kas BETWEEN '$tgl_awal' AND '$tgl_akhir' $where_id_akun_a
            	GROUP BY a.no_ref,b.id_akun 
            	UNION ALL
            	SELECT b.no_ref,b.tgl_kas,b.id_akun,b.keterangan AS ket,0 AS debet,SUM(a.nilai) AS kredit , 'KM' AS tbl
            	FROM kas_masuk_det a 
            	INNER JOIN kas_masuk b ON a.no_ref=b.no_ref 
            	WHERE b.tgl_kas BETWEEN '$tgl_awal' AND '$tgl_akhir' $where_id_akun_b
            	GROUP BY a.no_ref  
            	UNION ALL
            	SELECT b.no_ref,b.tgl_kas,a.id_akun,b.keterangan AS ket,SUM(a.nilai) AS debet,0 AS kredit , 'KM' AS tbl
            	FROM kas_masuk_det a 
            	INNER JOIN kas_masuk b ON a.no_ref=b.no_ref 
            	WHERE b.tgl_kas BETWEEN '$tgl_awal' AND '$tgl_akhir' $where_id_akun_a
            	GROUP BY a.no_ref,b.id_akun 
            	UNION ALL
            	SELECT a.id_invoice AS no_ref, a.tanggal AS tgl_kas,c.id AS id_akun,a.keterangan AS ket,a.tot_bayar AS debet,0 AS kredit , 'P' AS tbl
            	FROM histori_pembayaran a 
            	INNER JOIN rekening b ON a.id_rekening=b.id
            	LEFT JOIN akun c ON b.id_akun=c.id
            	WHERE a.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir' $where_id_akun_c
            	UNION ALL
            	SELECT * FROM(
                	SELECT nomor AS no_ref,tgl_berangkat AS tgl_kas,'903' AS id_akun,CONCAT('Terbit Invoice No.',nomor) AS keterangan,SUM(harga) AS debet,0 AS kredit,'INV' as tbl FROM(
                		SELECT a.nomor,a.tgl_berangkat,IF(b.realisasi IS NOT NULL, b.unit*b.realisasi,b.harga) AS harga FROM invoice a 
                		INNER JOIN stpk b ON a.id_voyage=b.id_voyage AND 
                		a.id_kapal= b.id_kapal AND 
                		IF(a.id_dari='8' OR a.id_dari='9',b.dari IN('8','9'),a.id_dari = b.dari) AND IF(a.id_tujuan='8' OR a.id_tujuan='9',b.tujuan IN ('8','9'),a.id_tujuan=b.tujuan) AND 
                		a.id_ekspedisi=b.id_ekspedisi  
                		WHERE a.tgl_berangkat BETWEEN '$tgl_awal' AND '$tgl_akhir'
                	)X
                )y $where_id_akun_d
                UNION ALL
            	SELECT * FROM(
                	SELECT id AS no_ref,tanggal AS tgl_kas,'903' AS id_akun,keterangan,0 AS debet, sum(tot_bayar) AS kredit, 'P INV' as tbl
                	FROM histori_pembayaran 
                	WHERE tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'
            	)x $where_id_akun_d
            	UNION ALL       	
                SELECT a.id AS no_ref,a.tanggal AS tgl_kas,e.id_akun,a.keterangan AS ket,a.tot_bayar AS debet,0 AS kredit, 'PK' AS tbl FROM histori_pembayaran a
            	INNER JOIN invoice b ON a.id_invoice=b.id
            	INNER JOIN stpk c ON b.id_voyage=c.id_voyage AND 
            	b.id_kapal= c.id_kapal AND 
            	IF(b.id_dari='8' OR b.id_dari='9',c.dari IN('8','9'),b.id_dari = c.dari) AND IF(b.id_tujuan='8' OR b.id_tujuan='9',c.tujuan IN ('8','9'),b.id_tujuan=c.tujuan) AND 
            	b.id_ekspedisi=c.id_ekspedisi 
            	LEFT JOIN kat_kendaraan d ON c.id_kategori=d.id
            	LEFT JOIN kategori e ON d.id_kategori=e.id
            	WHERE a.tanggal BETWEEN '$tgl_awal' and '$tgl_akhir' GROUP BY e.id_akun
            )x
            LEFT JOIN akun z ON x.id_akun=z.id
            group by x.id_akun
            ORDER BY z.nomor
        ";
        
        $header = $this->db->query($query_count);
        $headerx = array();
        foreach($header->result() as $a){
            $sawal = "
                SELECT (sum(debet)-sum(kredit)) as saldo FROM(
                	SELECT b.no_ref,b.tgl_kas,b.id_akun,b.keterangan AS ket,0 AS debet,SUM(a.nilai) AS kredit ,'KK' AS tbl
                	FROM kas_keluar_det a 
                	INNER JOIN kas_keluar b ON a.no_ref=b.no_ref 
                	WHERE b.tgl_kas < '$tgl_awal' and b.id_akun='$a->id_akun'
                	GROUP BY a.no_ref  
                	UNION ALL
                	SELECT b.no_ref,b.tgl_kas,a.id_akun,b.keterangan AS ket,SUM(a.nilai) AS debet,0 AS kredit , 'KK' AS tbl
                	FROM kas_keluar_det a 
                	INNER JOIN kas_keluar b ON a.no_ref=b.no_ref 
                	WHERE b.tgl_kas < '$tgl_awal' and a.id_akun='$a->id_akun'
                	GROUP BY a.no_ref,b.id_akun 
                	UNION ALL
                	SELECT b.no_ref,b.tgl_kas,b.id_akun,b.keterangan AS ket,SUM(a.nilai) AS debet,0 AS kredit , 'KM' AS tbl
                	FROM kas_masuk_det a 
                	INNER JOIN kas_masuk b ON a.no_ref=b.no_ref 
                	WHERE b.tgl_kas < '$tgl_awal' and b.id_akun='$a->id_akun'
                	GROUP BY a.no_ref  
                	UNION ALL
                	SELECT b.no_ref,b.tgl_kas,a.id_akun,b.keterangan AS ket,0 AS debet,SUM(a.nilai) AS kredit , 'KM' AS tbl
                	FROM kas_masuk_det a 
                	INNER JOIN kas_masuk b ON a.no_ref=b.no_ref 
                	WHERE b.tgl_kas < '$tgl_awal' and a.id_akun='$a->id_akun'
                	GROUP BY a.no_ref,b.id_akun 
                	UNION ALL
                	SELECT a.id_invoice AS no_ref, a.tanggal AS tgl_kas,c.id AS id_akun,a.keterangan AS ket,sum(a.tot_bayar) AS debet,0 AS kredit , 'P' AS tbl
                	FROM histori_pembayaran a 
                	INNER JOIN rekening b ON a.id_rekening=b.id
                	LEFT JOIN akun c ON b.id_akun=c.id
                	WHERE a.tanggal < '$tgl_awal' and c.id='$a->id_akun'
                	UNION ALL 
                	SELECT nomor AS no_ref,tgl_berangkat AS tgl_kas,id_akun,CONCAT('Terbit Invoice No.',nomor) AS keterangan,SUM(harga) AS debet,0 AS kredit,'INV' as tbl FROM(
                		SELECT a.nomor,a.tgl_berangkat,'903' AS id_akun,IF(b.realisasi IS NOT NULL, b.unit*b.realisasi,b.harga) AS harga FROM invoice a 
                		INNER JOIN stpk b ON a.id_voyage=b.id_voyage AND 
                		a.id_kapal= b.id_kapal AND 
                		IF(a.id_dari='8' OR a.id_dari='9',b.dari IN('8','9'),a.id_dari = b.dari) AND IF(a.id_tujuan='8' OR a.id_tujuan='9',b.tujuan IN ('8','9'),a.id_tujuan=b.tujuan) AND 
                		a.id_ekspedisi=b.id_ekspedisi  
                		WHERE a.tgl_berangkat < '$tgl_awal'
                	)X where id_akun = '$a->id_akun'
                	UNION ALL
                	SELECT * FROM(
                    	SELECT id AS no_ref,tanggal AS tgl_kas,'903' AS id_akun,keterangan,0 AS debet, tot_bayar AS kredit,'P INV' as tbl
                    	FROM histori_pembayaran 
                    	WHERE tanggal < '$tgl_awal' 
                	)x where id_akun='$a->id_akun'
                	UNION ALL       	
                    SELECT a.id AS no_ref,a.tanggal AS tgl_kas,e.id_akun,a.keterangan AS ket,a.tot_bayar AS debet,0 AS kredit, 'PK' AS tbl FROM histori_pembayaran a
                	INNER JOIN invoice b ON a.id_invoice=b.id
                	INNER JOIN stpk c ON b.id_voyage=c.id_voyage AND 
                	b.id_kapal= c.id_kapal AND 
                	IF(b.id_dari='8' OR b.id_dari='9',c.dari IN('8','9'),b.id_dari = c.dari) AND IF(b.id_tujuan='8' OR b.id_tujuan='9',c.tujuan IN ('8','9'),b.id_tujuan=c.tujuan) AND 
                	b.id_ekspedisi=c.id_ekspedisi 
                	LEFT JOIN kat_kendaraan d ON c.id_kategori=d.id
                	LEFT JOIN kategori e ON d.id_kategori=e.id
                	WHERE a.tanggal < '$tgl_awal' and e.id_akun='$a->id_akun'
                )x
                LEFT JOIN akun z ON x.id_akun=z.id
                group by x.id_akun
            ";
            $query = "
                SELECT x.no_ref,date_format(x.tgl_kas, '%d/%m/%Y') as tgl_kas,id_akun,z.nama,x.ket,debet,kredit,tbl FROM(
                	SELECT b.no_ref,b.tgl_kas,b.id_akun,b.keterangan AS ket,0 AS debet,SUM(a.nilai) AS kredit ,'KK' AS tbl
                	FROM kas_keluar_det a 
                	INNER JOIN kas_keluar b ON a.no_ref=b.no_ref 
                	WHERE b.tgl_kas BETWEEN '$tgl_awal' AND '$tgl_akhir' and b.id_akun='$a->id_akun'
                	GROUP BY a.no_ref  
                	UNION ALL
                	SELECT b.no_ref,b.tgl_kas,a.id_akun,b.keterangan AS ket,SUM(a.nilai) AS debet,0 AS kredit , 'KK' AS tbl
                	FROM kas_keluar_det a 
                	INNER JOIN kas_keluar b ON a.no_ref=b.no_ref 
                	WHERE b.tgl_kas BETWEEN '$tgl_awal' AND '$tgl_akhir' and a.id_akun='$a->id_akun'
                	GROUP BY a.no_ref,b.id_akun 
                	UNION ALL
                	SELECT b.no_ref,b.tgl_kas,b.id_akun,b.keterangan AS ket,SUM(a.nilai) AS debet,0 AS kredit , 'KM' AS tbl
                	FROM kas_masuk_det a 
                	INNER JOIN kas_masuk b ON a.no_ref=b.no_ref 
                	WHERE b.tgl_kas BETWEEN '$tgl_awal' AND '$tgl_akhir' and b.id_akun='$a->id_akun'
                	GROUP BY a.no_ref  
                	UNION ALL
                	SELECT b.no_ref,b.tgl_kas,a.id_akun,b.keterangan AS ket,0 AS debet,SUM(a.nilai) AS kredit , 'KM' AS tbl
                	FROM kas_masuk_det a 
                	INNER JOIN kas_masuk b ON a.no_ref=b.no_ref 
                	WHERE b.tgl_kas BETWEEN '$tgl_awal' AND '$tgl_akhir' and a.id_akun='$a->id_akun'
                	GROUP BY a.no_ref,b.id_akun 
                	UNION ALL
                	SELECT a.id_invoice AS no_ref, a.tanggal AS tgl_kas,c.id AS id_akun,a.keterangan AS ket,a.tot_bayar AS debet,0 AS kredit , 'P' AS tbl
                	FROM histori_pembayaran a 
                	INNER JOIN rekening b ON a.id_rekening=b.id
                	LEFT JOIN akun c ON b.id_akun=c.id
                	WHERE a.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir' and c.id='$a->id_akun'
                	UNION ALL
                	SELECT * FROM (
                    	SELECT nomor AS no_ref,tgl_berangkat AS tgl_kas,'903' AS id_akun,CONCAT('Terbit Invoice No.',nomor) AS keterangan,SUM(harga) AS debet,0 AS kredit,'INV' as tbl FROM(
                    		SELECT a.nomor,a.tgl_berangkat,IF(b.realisasi IS NOT NULL, b.unit*b.realisasi,b.harga) AS harga FROM invoice a 
                    		INNER JOIN stpk b ON a.id_voyage=b.id_voyage AND 
                    		a.id_kapal= b.id_kapal AND 
                    		IF(a.id_dari='8' OR a.id_dari='9',b.dari IN('8','9'),a.id_dari = b.dari) AND IF(a.id_tujuan='8' OR a.id_tujuan='9',b.tujuan IN ('8','9'),a.id_tujuan=b.tujuan) AND 
                    		a.id_ekspedisi=b.id_ekspedisi  
                    		WHERE a.tgl_berangkat BETWEEN '$tgl_awal' AND '$tgl_akhir' 
                    	)X GROUP BY nomor
                	)y where id_akun = '$a->id_akun'
                	UNION ALL
                	SELECT * FROM(
                    	SELECT id AS no_ref,tanggal AS tgl_kas,'903' AS id_akun,keterangan,0 AS debet, tot_bayar AS kredit,'P INV' as tbl
                    	FROM histori_pembayaran 
                    	WHERE tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir' 
                	)x where id_akun='$a->id_akun'
                	UNION ALL       	
                    SELECT a.id AS no_ref,a.tanggal AS tgl_kas,e.id_akun,a.keterangan AS ket,a.tot_bayar AS debet,0 AS kredit, 'PK' AS tbl FROM histori_pembayaran a
                	INNER JOIN invoice b ON a.id_invoice=b.id
                	INNER JOIN stpk c ON b.id_voyage=c.id_voyage AND 
                	b.id_kapal= c.id_kapal AND 
                	IF(b.id_dari='8' OR b.id_dari='9',c.dari IN('8','9'),b.id_dari = c.dari) AND IF(b.id_tujuan='8' OR b.id_tujuan='9',c.tujuan IN ('8','9'),b.id_tujuan=c.tujuan) AND 
                	b.id_ekspedisi=c.id_ekspedisi 
                	LEFT JOIN kat_kendaraan d ON c.id_kategori=d.id
                	LEFT JOIN kategori e ON d.id_kategori=e.id
                	WHERE a.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir' and e.id_akun='$a->id_akun'
                )x
                LEFT JOIN akun z ON x.id_akun=z.id
                ORDER BY z.nomor,x.tgl_kas
            ";
            $saldo_lalu = $this->db->query($sawal)->row("saldo");
            $saldo_tahun_lalu = $this->db->query("select saldo from saldo where id_akun='$a->id_akun'")->row("saldo");
            $saldo_awal = $saldo_lalu + $saldo_tahun_lalu;
            $detail = $this->db->query($query)->result();
            $headerx[] = array(
                "id_akun"   => $a->id_akun,
                "id_akun2"  => $a->id_akun2,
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
	
	public function get_akun(){
		$sql 	= "select * from akun where level1 != 0 && level2 != 0 order by nama asc";
		$query 	= $this->db->query($sql);
		// $html 	= "<option value='0'>Parent</option>";
		$html = "";
		foreach($query->result() as $a ){
			$html .= "<option value='$a->id'>$a->nama</option>";
		}
		echo $html;
	}

}

/* End of file Qc.php */
/* Location: ./application/controllers/admin/Qc.php */