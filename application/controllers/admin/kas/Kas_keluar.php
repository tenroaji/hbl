<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kas_keluar extends CI_Controller {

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
		$data["submenu"] 	= "Kas Keluar";
		$query 				= $this->db->query("select * from otori where id_menu=29 and id_role=$this->role");
		$data["created"] 	= $query->row("created");
		$data["updated"] 	= $query->row("updated");
		$data["deleted"] 	= $query->row("deleted");
		$data["otoritas"] 	= $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$this->load->view('admin/kas/kas_keluar', $data, FALSE);
    }

	public function form($id = ""){
		$id = $this->input->get('id');
		$data["action"] 	= 'ADD';
		$data["no_ref"] 	= '';
		$data["tgl_kas"] 	= '';
		$data["id_akun"] 	= '';
		$data["dari"]		= '';
		$data["keterangan"] = '';
	
		if ($id != ''){
			$data["action"] = 'EDIT';
			$akun = $this->db->get_where("kas_keluar",["no_ref"=>$id]);
			$data["no_ref"] 	= $akun->row("no_ref");
			$data["tgl_kas"] 	= $akun->row("tgl_kas");
			$data["dari"] 		= $akun->row("dari");
			$data["id_akun"] 	= $akun->row("id_akun");
			$data["keterangan"] = $akun->row("keterangan");
			$data['detail'] 	= $this->db->get_where("kas_keluar_det",["no_ref"=>$id]);
		}
		$this->load->view('admin/form/kas_keluar',$data);
	}

	public function save(){
		$no_ref 		= $this->input->post("no_ref"); 
		$no_ref_edit	= $this->input->post("no_ref_edit"); 
		$tgl_kas		= $this->input->post("tgl_kas");
		$id_akun		= $this->input->post("id_akun");
		$dari			= $this->input->post("dari");
		$ket			= $this->input->post("ket");
		$status			= $this->input->post("status");
		
		$aid_akun_terima	= $this->input->post("id_akun_terima");
		$adept 				= $this->input->post("dept");
		$anilai 			= $this->input->post("nilai");
		$ajob 				= $this->input->post("job");

		$id_akun_terima		= explode('||',$aid_akun_terima);
		$dept 				= explode('||',$adept);
		$nilai				= explode('||',$anilai);
		$job 				= explode('||',$ajob);

		$length = count($id_akun_terima);
		$tot 	= 0;
		for($i=0;$i<$length;$i++){ 
			$detail[]=array(
				"no_ref"	=> $no_ref,
				"id_akun"	=> $id_akun_terima[$i],
				"dept"		=> $dept[$i],
				"nilai"		=> $nilai[$i],
				"job"		=> $job[$i]
			);
			$tot = $tot+$nilai[$i];
		}
		$header = array(
			"no_ref" 	=> $no_ref,
			"tgl_kas"	=> $tgl_kas,
			"id_akun"	=> $id_akun,
			"dari"		=> $dari,
			"nilai"		=> $tot,
			"keterangan"=> $ket
		);

		if($status=='ADD'){
            $this->db->trans_start();
            $this->db->insert("kas_keluar",$header);
            $this->db->insert_batch("kas_keluar_det",$detail);
            $this->db->trans_complete();
            echo json_encode($this->db->trans_status());
        }
        else{
            $this->db->trans_start();
            $this->db->update('kas_keluar', $header, array('no_ref' => $no_ref_edit));
            $this->db->delete('kas_keluar_det', array('no_ref' => $no_ref_edit));
            $this->db->insert_batch("kas_keluar_det",$detail);
            $this->db->trans_complete();
            echo json_encode($this->db->trans_status());
        }

	}
	
	public function get_data(){
		$this->load->model('DataTable');
		$query 			= $this->db->select("a.*,sum(b.nilai) as nilai2")->from('kas_keluar a')->join('kas_keluar_det b','a.no_ref=b.no_ref')->group_by('a.no_ref');
		$updated 		= $this->input->post("updated");
		$deleted 		= $this->input->post("deleted");	
		$column_order 	= array(null, "a.no_ref","a.tgl_kas","a.nilai","a.keterangan",null);
		$column_search 	= array('a.no_ref','a.keterangan'); //set column field database for datatable searchable 
		$order 			= array('a.no_ref' => 'desc'); // default order
	
		$list 			= $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
		$data 			= array();
		$no 			= $_POST['start'];
		foreach ($list['result'] as $rowi) {
			$no++;
			$row = array();
			$row[] = $no;
			$row[] = $rowi->no_ref;
			$row[] = date('d F Y', strtotime($rowi->tgl_kas));
			$row[] = $rowi->nilai2;
			$row[] = $rowi->dari;
			$row[] = $rowi->keterangan;
			if($updated == 1 && $deleted == 1){
				$row[] = '
					<button class="btn btn-xs btn-success" onclick="cetak(\''.$rowi->no_ref.'\')"><i class="fa fa-file"></i> Cetak</button>
					<button class="btn btn-xs btn-info" onclick="edit(\''.$rowi->no_ref.'\')"><i class="fa fa-edit">Edit</i></button>
					<button class="btn btn-xs btn-danger"  onclick="hapus_kas(\''.$rowi->no_ref.'\',)"><i class="fa fa-trash"></i>Delete</button>
				';
			}
			else if($updated == 0 && $deleted == 1){
				$row[] = '
				<button class="btn btn-xs btn-success" onclick="cetak(\''.$rowi->no_ref.'\')"><i class="fa fa-file"></i> Cetak</button>
					<button class="btn btn-xs btn-danger"  onclick="hapus_kas(\''.$rowi->no_ref.'\',)"><i class="fa fa-trash"></i>Delete</button>
				';
			}
			else if($updated == 1 && $deleted == 0){
				$row[] = '
				<button class="btn btn-xs btn-success" onclick="cetak(\''.$rowi->no_ref.'\')"><i class="fa fa-file"></i> Cetak</button>
					<button class="btn btn-xs btn-info" onclick="edit(\''.$rowi->no_ref.'\')"><i class="fa fa-edit"></i>Edit</button>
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

	
	public function get_detail(){
		$this->load->model('DataTable');
		$no_ref			= $this->input->post("no_ref");
		$query 			= $this->db->query("
			select a.*,b.nama from kas_keluar_det a left join akun b on a.id_akun=b.id 
			where no_ref='$no_ref'
		");
		$data 			= array();
		$no 			= 0;
		foreach ($query->result() as $rowi) {
			$no++;
			$row = array();
			$row[] = $rowi->id_akun;
			$row[] = $rowi->nama;
			$row[] = $rowi->dept;
			$row[] = $rowi->nilai;
			$row[] = $rowi->job;
			$data[] = $row;
		}

		$output = array(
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

	public function modal_cetak($id = ""){
		$id = $this->input->get('id');
		
		$data["id"] = $id;

		$data["detail"]      = $this->db->query("select a.*, b.nama, b.nomor from kas_keluar_det a left join akun b on a.id_akun = b.id where a.no_ref='$id'")->result();
		// $data["data"]= $this->db->get_where("kas_keluar",["no_ref"=>$id])->row();
		$data["data"]= $this->db->query("
			select a.*,c.nama from kas_keluar a left join akun b on a.id_akun=b.id 
			left join akun c on b.level2=c.id
			where no_ref='$id'
		")->row();
		$this->load->view('admin/kas/kas_keluar_cetak',$data);
	}

	public function delete(){
		$no_ref = $this->input->post("id");
		$this->db->query("
			delete a,b from kas_keluar a left join kas_keluar_det b on a.no_ref=b.no_ref where a.no_ref='$no_ref'
		");
		if($this->db->affected_rows()<>0){
			$data = array(
				"status" => "1",
				"msg"	=> "Succes Menghapus Data"
			);
		}
		else{
			$data = array(
				"status" => "0",
				"msg"	=> "Gagal Menghapus Data"
			);
		}
		echo json_encode($data);
	}

}

/* End of file Qc.php */
/* Location: ./application/controllers/admin/Qc.php */