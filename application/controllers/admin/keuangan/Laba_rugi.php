<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laba_rugi extends CI_Controller {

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
		$data["submenu"] 	= "Laba Rugi";
		$query 				= $this->db->query("select * from otori where id_menu=19 and id_role=$this->role");
		$data["created"] 	= $query->row("created");
		$data["updated"] 	= $query->row("updated");
		$data["deleted"] 	= $query->row("deleted");
		$data["otoritas"] 	= $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$this->load->view('admin/keuangan/laba_rugi', $data, FALSE);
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
		$periode   	= $this->input->post("periode");
        $query = "
            SELECT a.*,IFNULL(SUM(b.saldo),0) as saldo,
            CASE 
                WHEN a.level1 = 0 AND a.level2 = 0 THEN b.level1
                WHEN a.level1 <> 0 AND a.level2 = 0 THEN b.level2
                ELSE
                b.id_akun 
            END AS idd 
            FROM(
            	SELECT * FROM(
            	SELECT a.id,a.nomor AS nomor_akun,a.nama,a.level1,b.nama AS nm_level1,a.level2,c.nama AS nm_level2,
            	CASE 
            		WHEN a.level1 = 0 AND a.level2 = 0 THEN CONCAT(a.nomor,'000000')
            		WHEN a.level1 <> 0 AND a.level2 = 0 THEN CONCAT(b.nomor,a.nomor,'000')
            		ELSE CONCAT(b.nomor,c.nomor,a.nomor)
            	END AS urut ,
            	CASE 
            	WHEN a.level1=0 THEN 1
            	WHEN a.level1<>'' AND a.level2=0 THEN 2
            	ELSE 3
            	END AS status
            	FROM akun a
            	LEFT JOIN akun b ON a.level1 = b.id
            	LEFT JOIN akun c ON a.level2 = c.id
            	)X 
            
            	WHERE LEFT(nomor_akun,1) IN ('4','5','6','7','8','9') 
            )a 
            LEFT JOIN(
            	SELECT a.id_akun,b.level1,b.level2,IFNULL(SUM(a.debet),0)-IFNULL(SUM(a.kredit),0) AS saldo FROM( 
            	SELECT b.no_ref,b.tgl_kas,b.id_akun,b.keterangan AS ket,0 AS debet,SUM(a.nilai) AS kredit ,'KK' AS tbl
            		FROM kas_keluar_det a 
            		INNER JOIN kas_keluar b ON a.no_ref=b.no_ref 
            		WHERE year(b.tgl_kas)='$periode'
            		GROUP BY a.no_ref  
            		UNION ALL
            		SELECT b.no_ref,b.tgl_kas,a.id_akun,b.keterangan AS ket,SUM(a.nilai) AS debet,0 AS kredit , 'KK' AS tbl
            		FROM kas_keluar_det a 
            		INNER JOIN kas_keluar b ON a.no_ref=b.no_ref 
            		WHERE YEAR(b.tgl_kas)='$periode'
            		GROUP BY a.no_ref,b.id_akun 
            		UNION ALL
            		SELECT b.no_ref,b.tgl_kas,b.id_akun,b.keterangan AS ket,0 AS debet,SUM(a.nilai) AS kredit , 'KM' AS tbl
            		FROM kas_masuk_det a 
            		INNER JOIN kas_masuk b ON a.no_ref=b.no_ref 
            		WHERE YEAR(b.tgl_kas)='$periode'
            		GROUP BY a.no_ref  
            		UNION ALL
            		SELECT b.no_ref,b.tgl_kas,a.id_akun,b.keterangan AS ket,SUM(a.nilai) AS debet,0 AS kredit , 'KM' AS tbl
            		FROM kas_masuk_det a 
            		INNER JOIN kas_masuk b ON a.no_ref=b.no_ref 
            		WHERE YEAR(b.tgl_kas)='$periode'
            		GROUP BY a.no_ref,b.id_akun 
            		UNION ALL
            		SELECT a.id_invoice AS no_ref, a.tanggal AS tgl_kas,c.id AS id_akun,a.keterangan AS ket,a.tot_bayar AS debet,0 AS kredit , 'P' AS tbl
            		FROM histori_pembayaran a 
            		INNER JOIN rekening b ON a.id_rekening=b.id
            		LEFT JOIN akun c ON b.id_akun=c.id
            		WHERE YEAR(a.tanggal)='$periode'
            		UNION ALL
            		SELECT * FROM(
            			SELECT nomor AS no_ref,tgl_berangkat AS tgl_kas,'903' AS id_akun,CONCAT('Terbit Invoice No.',nomor) AS keterangan,SUM(harga) AS debet,0 AS kredit,'INV' AS tbl FROM(
            				SELECT a.nomor,a.tgl_berangkat,IF(b.realisasi IS NOT NULL, b.unit*b.realisasi,b.harga) AS harga FROM invoice a 
            				INNER JOIN stpk b ON a.id_voyage=b.id_voyage AND 
            				a.id_kapal= b.id_kapal AND 
            				IF(a.id_dari='8' OR a.id_dari='9',b.dari IN('8','9'),a.id_dari = b.dari) AND IF(a.id_tujuan='8' OR a.id_tujuan='9',b.tujuan IN ('8','9'),a.id_tujuan=b.tujuan) AND 
            				a.id_ekspedisi=b.id_ekspedisi 
            				WHERE YEAR(a.tgl_berangkat)='$periode'
            			)X
            		)Y 
            		UNION ALL
            		SELECT * FROM(
            			SELECT id AS no_ref,tanggal AS tgl_kas,'903' AS id_akun,keterangan,0 AS debet, SUM(tot_bayar) AS kredit, 'P INV' AS tbl
            			FROM histori_pembayaran 
            		    WHERE YEAR(tanggal)='$periode'	
            		)X
            		UNION ALL
            			SELECT '' AS no_ref,'' AS tgl_kas,id_akun,'' AS keterangan,saldo AS debet,0 AS kredit,'sawal' AS tbl 
            			FROM saldo
            		UNION ALL
            		SELECT a.id AS no_ref,a.tanggal AS tgl_kas,e.id_akun,a.keterangan,a.tot_bayar AS debet,0 AS kredit, 'PK' AS tbl FROM histori_pembayaran a
            		INNER JOIN invoice b ON a.id_invoice=b.id
            		INNER JOIN stpk c ON b.id_voyage=c.id_voyage AND 
            		b.id_kapal= c.id_kapal AND 
            		IF(b.id_dari='8' OR b.id_dari='9',c.dari IN('8','9'),b.id_dari = c.dari) AND IF(b.id_tujuan='8' OR b.id_tujuan='9',c.tujuan IN ('8','9'),b.id_tujuan=c.tujuan) AND 
            		b.id_ekspedisi=c.id_ekspedisi 
            		LEFT JOIN kat_kendaraan d ON c.id_kategori=d.id
            		LEFT JOIN kategori e ON d.id_kategori=e.id
            		WHERE YEAR(a.tanggal)='$periode'
            	)a  LEFT JOIN akun b ON a.id_akun = b.id  GROUP BY id_akun
            )b ON 	
            a.id=
            CASE 
            WHEN a.level1 = 0 AND a.level2 = 0 THEN b.level1
            WHEN a.level1 <> 0 AND a.level2 = 0 THEN b.level2
            ELSE
            b.id_akun
            END 
            WHERE saldo<>0
            GROUP BY a.nomor_akun
            ORDER BY a.urut

        ";
        
        $header = $this->db->query($query)->result();
        $data['header']     = $header;
        $data['periode']    = $periode;
		$this->load->view('admin/pdf/laba_rugi', $data, FALSE);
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