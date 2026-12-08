<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pajak extends CI_Controller {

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
		$data["submenu"] 	= "Pajak";
		$query 				= $this->db->query("select * from otori where id_menu=19 and id_role=$this->role");
		$data["created"] 	= $query->row("created");
		$data["updated"] 	= $query->row("updated");
		$data["deleted"] 	= $query->row("deleted");
		$data["otoritas"] 	= $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$this->load->view('admin/keuangan/pajak', $data, FALSE);
    }

	public function form($id = ""){
		$data["id"] = $id;
		$data["action"] = 'ADD';
		$data["nm_pajak"] = '';
		$data["persen"] = 0;
	
		if ($id != ""){
			$data["action"] = 'EDIT';
			$datax = $this->db->get_where("master_pajak",["id"=>$id]);
			$data["nm_pajak"] = $datax->row("nm_pajak");
			$data["persen"] = $datax->row("persen");
		}
		$this->load->view('admin/form/pajak',$data);
	}

	public function save(){
		$action	= $this->input->post("action");
		$nm_pajak		= $this->input->post("nm_pajak");
		$persen		= $this->input->post("persen");
		
		$header = array(
			"nm_pajak"		=> $nm_pajak,
			"persen"	=> $persen
		);

		if($action=='ADD'){
            $this->db->trans_start();
            $this->db->insert("master_pajak",$header);
            $this->db->trans_complete();
			echo json_encode(["status"=>$this->db->trans_status(),"msg"=>"Berhasil Disimpan"]);
        }
        else{
			$id =$this->input->post("id");
            $this->db->trans_start();
            $this->db->update('master_pajak', $header, array('id' => $id));
            $this->db->trans_complete();
            echo json_encode(["status"=>$this->db->trans_status(),"msg"=>"Berhasil Diupdate"]);
        }

	}
	
	public function get_data(){
		$this->load->model('DataTable');
		$query 			= $this->db->select("*")
							->from('master_pajak');
		$updated 		= $this->input->post("updated");
		$deleted 		= $this->input->post("deleted");	
		$column_order 	= array(null, "nm_pajak","persen",null);
		$column_search 	= array('nm_pajak','persen'); //set column field database for datatable searchable 
		$order 			= array('id' => 'desc'); // default order
	
		$list 			= $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
		$data 			= array();
		$no 			= $_POST['start'];
		foreach ($list['result'] as $rowi) {
			$no++;
			$row = array();
			$row[] = $no;
			$row[] = $rowi->nm_pajak;
			$row[] = $rowi->persen;
			if($updated == 1 && $deleted == 1){
				$row[] = '
					<button class="btn btn-xs btn-info" onclick="edit(\''.$rowi->id.'\')"><i class="fa fa-edit"></i></button>
					<button class="btn btn-xs btn-danger"  onclick="hapus(\'master_pajak\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
				';
			}
			else if($updated == 0 && $deleted == 1){
				$row[] = '
					<button class="btn btn-xs btn-danger"  onclick="hapus(\'master_pajak\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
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

