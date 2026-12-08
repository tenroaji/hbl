<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH .'third_party/mpdf/vendor/autoload.php';

class Piutang extends CI_Controller {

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
		// $query 				= $this->db->query("select * from otori where id_menu=5 and id_role=$this->role");
		// $data["created"] 	= $query->row("created");
		$data["breadcrumb"] = ["Admin",$data["menu"]];
        $data["ekspedisi"]    = $this->db->query("
            SELECT * FROM ekspedisi
        ");  
		$this->load->view('admin/piutang', $data, FALSE);
	}
    
    public function lap_piutang(){
        $id_ekspedisi     = $this->input->post("id_ekspedisi");
        $tgl_awal     = $this->input->post("tgl_awal");
        $tgl_akhir     = $this->input->post("tgl_akhir");

        if($id_ekspedisi==0){
            $where = "";
            $where2 = "";
        }
        else{
            $where = "and a.id='$id_ekspedisi'";
            $where2 = "and  a.id='$id_ekspedisi'";
        }
        $query = $this->db->query("  
        SELECT id,nama_ekspedisi,SUM(debet) AS debet,SUM(kredit)AS kredit,SUM(debet)-SUM(kredit) AS saldo,sum(term) as term,
        SUM(age1) as age1,SUM(age2) as age2,SUM(age3) as age3,SUM(age4) as age4 FROM( 
            SELECT a.id ,a.nama_ekspedisi, 
            SUM(IF(realisasi IS NOT NULL AND realisasi != '' AND realisasi > 0,unit*realisasi,unit*harga)) AS debet, 
            0 AS kredit,0 as term,0 AS age1,0 AS age2,0 AS age3,0 AS age4
            FROM ekspedisi a 
            LEFT JOIN stpk b ON a.id = b.id_ekspedisi 
            WHERE b.status IN('2','3','4') 
            and (b.created_at between '$tgl_awal' and '$tgl_akhir') 
            $where GROUP BY id_ekspedisi 
            UNION ALL 
            SELECT a.id,a.nama_ekspedisi,0 AS debet,IFNULL(SUM(tot_bayar),0) AS kredit,0 as term,0 AS age1,0 AS age2,0 AS age3,0 AS age4
            FROM ekspedisi a LEFT JOIN invoice b ON a.id = b.id_ekspedisi 
            LEFT JOIN histori_pembayaran c ON b.id=c.id_invoice 
            where (b.created_at between '$tgl_awal' and '$tgl_akhir')
            $where2 GROUP BY a.id 
            UNION ALL 
            
            SELECT id,nama_ekspedisi,debet,kredit,sum(term),SUM(age1) AS age1,SUM(age2) AS age2,SUM(age3) AS age3,SUM(age4)AS age4 
            FROM(
            SELECT a.id,a.nama_ekspedisi,c.tanggal,MIN(b.tgl_berangkat) AS tgl_berangkat,ifnull(term,0) as term,0 AS debet, 0 AS kredit,CASE 
            WHEN c.tanggal >= MIN(b.tgl_berangkat) AND c.tanggal <= DATE_ADD(MIN(b.tgl_berangkat), INTERVAL 30 DAY)
            THEN SUM(c.tot_bayar)
            ELSE 0 END AS  age1 ,
            CASE 
            WHEN c.tanggal >= DATE_ADD(MIN(b.tgl_berangkat), INTERVAL 31 DAY) AND c.tanggal <= DATE_ADD(MIN(b.tgl_berangkat), INTERVAL 60 DAY)
            THEN SUM(c.tot_bayar)
            ELSE 0 END AS  age2 ,
            CASE 
            WHEN c.tanggal >= DATE_ADD(MIN(b.tgl_berangkat), INTERVAL 61 DAY) AND c.tanggal <= DATE_ADD(MIN(b.tgl_berangkat), INTERVAL 90 DAY)
            THEN SUM(c.tot_bayar)
            ELSE 0 END AS  age3,
            CASE 
            WHEN c.tanggal > DATE_ADD(MIN(b.tgl_berangkat), INTERVAL 90 DAY)
            THEN SUM(c.tot_bayar)
            ELSE 0 END AS  age4  
            FROM ekspedisi a LEFT JOIN invoice b ON a.id = b.id_ekspedisi 
            LEFT JOIN histori_pembayaran c ON b.id=c.id_invoice 
            where (b.created_at between '$tgl_awal' and '$tgl_akhir')
            
            $where2  GROUP BY b.id,b.id_ekspedisi  )Y GROUP BY id

        )X GROUP BY id ORDER BY nama_ekspedisi ASC
        ")->result();
        
        $kirim["data"] 			= $query;
        $kirim["role"]			= $this->role;
        $this->load->view('admin/pdf/lap_piutang', $kirim, FALSE);
    
    }
}