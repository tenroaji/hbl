<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Akun extends CI_Controller {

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
		$data["menu"] 		= "Master data";
		$data["submenu"] 	= "Akun";
		$query 				= $this->db->query("select * from otori where id_menu=19 and id_role=$this->role");
		$data["created"] 	= $query->row("created");
		$data["updated"] 	= $query->row("updated");
		$data["deleted"] 	= $query->row("deleted");
		$data["otoritas"] 	= $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$this->load->view('admin/keuangan/akun', $data, FALSE);
    }

	public function form($id = ""){
		$data["id"] = $id;
		$data["action"] = 'ADD';
		$data["nomor"] = '';
		$data["nama"] = '';
		$data["level1"] = '';
		$data["level2"] = '';
	
		if ($id != ''){
			$data["action"] = 'EDIT';
			$akun = $this->db->get_where("akun",["id"=>$id]);
			$data["nomor"] = $akun->row("nomor");
			$data["nama"] = $akun->row("nama");
			$data["level1"] = $akun->row("level1");
			$data["level2"] = $akun->row("level2");
		}
		$this->load->view('admin/form/akun',$data);
	}

	public function save(){
		$action	= $this->input->post("action");
		$nomor	= $this->input->post("nomor");
		$nama		= $this->input->post("nama");
		$level1		= $this->input->post("level1");
		$level2		= $this->input->post("level2");
		
		$header = array(
			"nomor"	=> $nomor,
			"nama"		=> $nama,
			"level1"	=> $level1,
			"level2"	=> $level2,
		);

		if($action=='ADD'){
            $this->db->trans_start();
            $this->db->insert("akun",$header);
            $this->db->trans_complete();
			echo json_encode(["status"=>$this->db->trans_status(),"msg"=>"Berhasil disimpan"]);
        }
        else{
			$id =$this->input->post("id");
            $this->db->trans_start();
            $this->db->update('akun', $header, array('id' => $id));
            $this->db->trans_complete();
            echo json_encode(["status"=>$this->db->trans_status(),"msg"=>"Berhasil diupdate"]);
        }

	}
	
	public function get_data(){
		$this->load->model('DataTable');
		$query 			= $this->db->select("a.*,b.nama as lvl1,c.nama as lvl2")
		->from('akun a')
		->join('akun b', 'a.level1 = b.id','left')
		->join('akun c', 'a.level2 = c.id','left');
		$updated 		= $this->input->post("updated");
		$deleted 		= $this->input->post("deleted");	
		$column_order 	= array(null, "a.nomor","a.nama","b.nama","c.nama",null);
		$column_search 	= array('a.nomor','a.nama','b.nama','c.nama'); //set column field database for datatable searchable 
		$order 			= array('a.id' => 'desc'); // default order
	
		$list 			= $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
		$data 			= array();
		$no 			= $_POST['start'];
		foreach ($list['result'] as $rowi) {
			$no++;
			$row = array();
			$row[] = $no;
			$row[] = $rowi->nomor;
			$row[] = $rowi->nama;
			$row[] = $rowi->lvl1;
			$row[] = $rowi->lvl2;
			if($updated == 1 && $deleted == 1){
				$row[] = '
					<button class="btn btn-xs btn-info" onclick="edit(\''.$rowi->id.'\')"><i class="fa fa-edit"></i></button>
					<button class="btn btn-xs btn-danger"  onclick="hapus(\'akun\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
				';
			}
			else if($updated == 0 && $deleted == 1){
				$row[] = '
					<button class="btn btn-xs btn-danger"  onclick="hapus(\'akun\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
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
	
	public function get_level1(){
		$sql 	= "select * from akun where level1 = 0 && level2 = 0 order by nama asc";
		$query 	= $this->db->query($sql);
		$html 	= "<option value='0'>Parent</option>";
		foreach($query->result() as $a ){
			$html .= "<option value='$a->id'>$a->nama</option>";
		}
		echo $html;
	}
	public function get_level2($level1){
		$sql 	= "select * from akun where level1 = $level1 && level2 = 0 order by nama asc";
		$query 	= $this->db->query($sql);
		$html 	= "<option value='0'>Parent</option>";
		foreach($query->result() as $a ){
			$html .= "<option value='$a->id'>$a->nama</option>";
		}
		echo $html;
	}
	

}

/* End of file Qc.php */
/* Location: ./application/controllers/admin/Qc.php */