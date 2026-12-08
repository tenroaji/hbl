<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Voyage extends CI_Controller {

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
		$data["menu"] 		= "Voyage";
		$data["submenu"] 	= "";
		$data["otoritas"] 	= $this->db_model->get_role_name($this->role);
		$query 				= $this->db->query("select * from otori where id_menu=3 and id_role=$this->role");
		$data["created"] 	= $query->row("created");
		$data["updated"] 	= $query->row("updated");
		$data["deleted"] 	= $query->row("deleted");
		$data["breadcrumb"] = ["Admin",$data["menu"]];

		$this->load->view('admin/voyage', $data, FALSE);
	}

	public function get_voyage_by_id_kapal($id_kapal){
// 		$list_voyage = $this->db->query("SELECT * FROM voyage WHERE id_kapal = '$id_kapal' AND YEAR(created_at) = '".date('Y')."' ORDER BY id DESC ");
$list_voyage = $this->db->query("SELECT *, YEAR(created_at) as tahun FROM voyage WHERE id_kapal = '$id_kapal' ORDER BY id DESC ");
		$html = '<option value="">Pilih</option>';
		foreach ($list_voyage->result() as $d) {
			if (isset($_GET["id_voyage"])){
				$html .= "<option value='$d->id' ". ($_GET["id_voyage"] == $d->id ? "selected":"") .">No $d->no - $d->tahun</option>";
			} else {
				$html .= "<option value='$d->id'>No $d->no - $d->tahun</option>";
			}
		}
		echo $html;
	}

	public function get_data(){
	  	$this->load->model('DataTable');

	  	$updated 		= $this->input->post("updated");
	  	$deleted 		= $this->input->post("deleted");
	  	$query 			= $this->db->select("*")->from('voyage');
      	$column_order 	= array(null, "nama_kapal", "no","tujuan","tanggal","status",null);
      	$column_search 	= array('tanggal',"nama_kapal","no","tujuan"); //set column field database for datatable searchable 
      	$order 			= array('id' => 'desc'); // default order
      	$list 			= $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
		
	  	$data = array();
        $no = $_POST['start'];
        foreach ($list['result'] as $rowi) {
            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $rowi->nama_kapal;
            $row[] = $rowi->no;
            $row[] = $rowi->tujuan;
            $row[] = $rowi->tanggal;
            $row[] = $rowi->status;
            if($updated == 1 && $deleted == 1){
				$row[] = '
            		<button class="btn btn-xs btn-info" onclick="edit(\''.$rowi->id.'\')"><i class="fa fa-edit"></i></button>
            		<button class="btn btn-xs btn-danger" onclick="hapus(\'voyage\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
	            ';
			}
			else if($updated == 0 && $deleted == 1){
				$row[] = '
            		<button class="btn btn-xs btn-danger" onclick="hapus(\'voyage\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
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

	public function simpan_voyage(){
		$action = $this->input->post("action");
		$id = $this->input->post("id");
		$id_kapal = $this->input->post("id_kapal");
		$no = $this->input->post("no");
		$data = $this->input->post();
		unset($data["action"]);
		$data["nama_kapal"] = $this->db->get_where("kapal",["id"=>$id_kapal])->row("nama");
		$data["last_user"] = $this->id_user;
		$data["last_update"] = date("Y-m-d h:i:s");
		$this->db_model->save("voyage",$data,$action,"id",$id);
		echo json_encode(["status"=>true,"msg"=>"Berhasil disimpan"]);
	}
    
    public function get_no_voyage($id_kapal){
        $no = $this->db->query("select ifnull(max(no)+1,1) as no from voyage where id_kapal='$id_kapal' and year(tanggal)=year(curdate())")->row('no');
        echo $no;
    }
	public function form($id = ''){
		if ($id != ''){
			$wilayah = $this->db->get_where("voyage",["id"=>$id]);
			$data["id"] = $wilayah->row("id");
			$data["no"] = $wilayah->row("no");
			$data["id_kapal"] = $wilayah->row("id_kapal");
			$data["tujuan"] = $wilayah->row("tujuan");
			$data["tanggal"] = $wilayah->row("tanggal");
			$data["tanggal2"] = $wilayah->row("tanggal2");
			$data["catatan"] = $wilayah->row("catatan");
			$data["status"] = $wilayah->row("status");
			$data["action"] = "EDIT";
		} else {
			$data["kode"] = $this->db_model->new_id("wilayah","kode",5,"WHBL");
			$data["id"] = '';
			$data["no"] = $this->db->query("select max(no)+1 as no from voyage ")->row('no');
			$data["id_kapal"] = ''; 
			$data["tujuan"] = '';
			$data["tanggal"] = date("Y-m-d"); 
			$data["tanggal2"] = date("Y-m-d"); 
			$data["catatan"] = '';
			$data["status"] = ''; 
			$data["action"] = "ADD";
		}
		$this->load->view('admin/form/voyage',$data);
	}

}

/* End of file Voyage.php */
/* Location: ./application/controllers/admin/Voyage.php */