<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Saldo extends CI_Controller {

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
		$data["submenu"] 	= "Saldo Awal";
		$query 				= $this->db->query("select * from otori where id_menu=19 and id_role=$this->role");
		$data["created"] 	= $query->row("created");
		$data["updated"] 	= $query->row("updated");
		$data["deleted"] 	= $query->row("deleted");
		$data["otoritas"] 	= $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$this->load->view('admin/keuangan/saldo', $data, FALSE);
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