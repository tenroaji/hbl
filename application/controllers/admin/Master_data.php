<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master_data extends CI_Controller {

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

	/* ----------------- OTORITAS AKUN ----------------- */

	public function harga()
	{
		$data["title"] 		= $this->appinfo->appname;
		$data["menu"] 		= "Master Data";
		$data["submenu"] 	= "Master Harga";
		$data["otoritas"] 	= $this->db_model->get_role_name($this->role);
		$query 				= $this->db->query("select * from otori where id_menu=38 and id_role=$this->role");
		$data["created"] 	= $query->row("created");
		$data["updated"] 	= $query->row("updated");
		$data["deleted"] 	= $query->row("deleted");
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$data["wilayah"] = $this->db->get("wilayah");
		$this->load->view('admin/master/harga', $data, FALSE);
	}


	public function kategori()
	{
		$data["title"] 		= $this->appinfo->appname;
		$data["menu"] 		= "Master data";
		$data["submenu"] 	= "Master Kategori";
		$data["otoritas"] 	= $this->db_model->get_role_name($this->role);
		$query 				= $this->db->query("select * from otori where id_menu=17 and id_role=$this->role");
		$data["created"] 	= $query->row("created");
		$data["updated"] 	= $query->row("updated");
		$data["deleted"] 	= $query->row("deleted");
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$data["wilayah"] = $this->db->get("wilayah");
		$this->load->view('admin/master/kategori', $data, FALSE);
	}

	public function filter_kategori()
	{
		$data["title"] 		= $this->appinfo->appname;
		$data["menu"] 		= "Master data";
		$data["submenu"] 	= "filter Kategori";
		$data["otoritas"] 	= $this->db_model->get_role_name($this->role);
		$query 				= $this->db->query("select * from otori where id_menu=18 and id_role=$this->role");
		$data["created"] 	= $query->row("created");
		$data["updated"] 	= $query->row("updated");
		$data["deleted"] 	= $query->row("deleted");
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$this->load->view('admin/master/filter_kategori', $data, FALSE);
	}
	
	public function ekspedisi()
	{
		$data["title"] 		= $this->appinfo->appname;
		$data["menu"] 		= "Master data";
		$data["submenu"] 	= "Ekspedisi";
		$data["otoritas"] 	= $this->db_model->get_role_name($this->role);
		$query 				= $this->db->query("select * from otori where id_menu=22 and id_role=$this->role");
		$data["created"] 	= $query->row("created");
		$data["updated"] 	= $query->row("updated");
		$data["deleted"] 	= $query->row("deleted");
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$this->load->view('admin/master/ekspedisi', $data, FALSE);
	}

	public function otoritas_menu()
	{
		$data["title"] 		= $this->appinfo->appname;
		$data["menu"] 		= " Master data";
		$data["submenu"] 	= "Otoritas Menu";
		$data["otoritas"] 	= $this->db_model->get_role_name($this->role);
		$query 				= $this->db->query("select * from otori where id_menu=21 and id_role=$this->role");
		$data["created"] 	= $query->row("created");
		$data["updated"] 	= $query->row("updated");
		$data["deleted"] 	= $query->row("deleted");
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$this->load->view('admin/master/otoritas_menu', $data, FALSE);
	}

	public function otoritas()
	{
		$data["title"] 		= $this->appinfo->appname;
		$data["menu"] 		= "Master data";
		$data["submenu"] 	= "Otoritas Akun";
		$data["otoritas"] 	= $this->db_model->get_role_name($this->role);
		$query 				= $this->db->query("select * from otori where id_menu=15 and id_role=$this->role");
		$data["created"] 	= $query->row("created");
		$data["updated"] 	= $query->row("updated");
		$data["deleted"] 	= $query->row("deleted");
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$this->load->view('admin/master/otoritas', $data, FALSE);
	}

	public function get_otoritas(){
	  	$this->load->model('DataTable');
		
		$updated 		= $this->input->post("updated");
	  	$deleted 		= $this->input->post("deleted");
	  	$query 			= $this->db->select("a.not_del,a.id, c.name as jenis,b.nama,a.email,b.telp,b.telp_wa,a.status")->from('users a')
							->join("pengguna b","a.id=b.id_user","left")
							->join("role c","a.id_role=c.id");
      	$column_order 	= array(null, "c.name", "b.nama", "a.email",null,null,null);
      	$column_search 	= array('c.name',"b.nama"); //set column field database for datatable searchable 
      	$order 			= array('a.id' => 'desc'); // default order

      	$list 			= $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
      	$data 			= array();
        $no 			= $_POST['start'];
        foreach ($list['result'] as $rowi) {
            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $rowi->jenis;
            $row[] = $rowi->nama;
            $row[] = $rowi->email;
            $row[] = ($rowi->telp == $rowi->telp_wa ? $rowi->telp : $rowi->telp."/".$rowi->telp_wa );
            $status = '';
			if($updated == 1){
				if ($rowi->status == 1){
					$status = '<i class="fa fa-circle text-success" '. ($rowi->not_del != '1' ? 'style="cursor:pointer" onclick="realupdate(\'users\',\'status\',\'0\',\'id\',\''.$rowi->id.'\',\'#mTable\')"' : '') .'></i>';
				} else {
					$status = '<i class="fa fa-circle text-danger" '. ($rowi->not_del != "1" ? 'style="cursor:pointer" onclick="realupdate(\'users\',\'status\',\'1\',\'id\',\''.$rowi->id.'\',\'#mTable\')"': '') .'></i>';
				}
			}
			else{
				$status = '';
			}
            
            $row[] = $status;
			
			if($updated == 1 && $deleted == 1){
				$row[] = '
					<button class="btn btn-xs btn-info" '. ($rowi->not_del != '1' ? '':'disabled') .' onclick="edit(\''.$rowi->id.'\')"><i class="fa fa-edit"></i></button>
					'.($rowi->not_del != '1' ? '<button class="btn btn-xs btn-danger" onclick="hapus(\'users\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>' : '');
			
			}
			else if($updated == 1 && $deleted == 0){
				$row[] = '
					<button class="btn btn-xs btn-info" '. ($rowi->not_del != '1' ? '':'disabled') .' onclick="edit(\''.$rowi->id.'\')"><i class="fa fa-edit"></i></button>
					';
			}
			if($updated == 0 && $deleted == 1){
				$row[] =
					($rowi->not_del != '1' ? '<button class="btn btn-xs btn-danger" onclick="hapus(\'users\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>' : '')
					;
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

	public function get_role(){
		$list_voyage = $this->db->query("SELECT * FROM role");
		$html = '<option value="">Pilih Role Yang Ingin Ditampilkan</option>';
		foreach ($list_voyage->result() as $d) {
			$html .= "<option value='$d->id'>$d->name</option>";
		}
		echo $html;
	}

	public function get_otoritas_menu(){
		$this->load->model('DataTable');
		$id_role = $this->input->post('id_role');
		if(!empty($id_role)){
			
			$query = $this->db->select("a.id,a.id_menu,b.nama_menu,a.status,a.id_role,a.created,a.updated,a.deleted,c.name as nama_role")->from("otori a")
				->join("menu b","a.id_menu = b.id","inner")
				->join("role c","a.id_role = c.id","inner")
				->where("id_role = $id_role");
		}
		else{
			$query = $this->db->select("a.id,a.id_menu,b.nama_menu,a.status,a.id_role,a.created,a.updated,a.deleted,c.name as nama_role")->from("otori a")
				->join("menu b","a.id_menu = b.id","inner")
				->join("role c","a.id_role = c.id","inner");
		}
	      $column_order = array(null,"c.name","b.nama_menu","a.status",null);
	      $column_search = array("c.name","b.nama_menu"); //set column field database for datatable searchable 
	      $order = array('a.id' => 'desc'); // default order

	      $list = $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
	      $data = array();
	        $no = $_POST['start'];
	        foreach ($list['result'] as $rowi) {

	            $no++;
	            $row = array();
	            $row[] = $no;
	            $row[] = $rowi->nama_role;
	            $row[] = $rowi->nama_menu;
	            $row[] = $rowi->status == 0 ? 'Non-Aktif':'Aktif';
	            $row[] = $rowi->created == 0 ? 'Non-Aktif':'Aktif';
	            $row[] = $rowi->updated == 0 ? 'Non-Aktif':'Aktif';
	            $row[] = $rowi->deleted == 0 ? 'Non-Aktif':'Aktif';
				$row[] = "<button class='btn btn-xs btn-primary' onclick='edit($rowi->id)'><i class='fa fa-pen'></i> Edit</button>";
	            
	            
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

	public function form_harga($id = ''){
		$data["id"] = $id;
		if ($id != ''){
// 			$d = $this->db->get_where("kat_kendaraan",["id"=>$id]);
			$d = $this->db->select("a.id,a.id_kat_kendaraan,a.id_ekspedisi,a.harga,ifnull(a.harga_muatan,0) as harga_muatan, a.dari, a.tujuan")
				->from('harga a')
				->join("wilayah c","a.dari=c.id","left")
				->join("wilayah d","a.tujuan=d.id","left")
				->where("a.id",$id)
				->get()
				->first_row();
							 
			$data["action"] = "EDIT";
			$data["id_kat_kendaraan"] = $d->id_kat_kendaraan;
			$data["id_ekspedisi"] = $d->id_ekspedisi;
			$data["harga"] = $d->harga;
			$data["harga_muatan"] =$d->harga_muatan;
			$data["dari"] = $d->dari;
			$data["tujuan"] = $d->tujuan;
			$data["wilayah"] = $this->db->get("wilayah");
		} else {
			$data["action"] = "ADD";
			$data["id_kat_kendaraan"] = "";
			$data["id_ekspedisi"] = "";
			$data["harga"] = "";
			$data["harga_muatan"] = "";
			$data["dari"] = "";
			$data["tujuan"] = "";
			$data["wilayah"] = $this->db->get("wilayah");
		}
		$this->load->view('admin/form/harga',$data);

	}

	public function form_kategori($id = ''){
		$data["id"] = $id;
		if ($id != ''){
			$d = $this->db->get_where("kat_kendaraan",["id"=>$id]);
			$data["action"] = "EDIT";
			$data["nama"] = $d->row("nama");
			$data["singkatan"] = $d->row("singkatan");
			$data["id_kategori"] = $d->row("id_kategori");
			$data["harga"] = $d->row("harga");
			$data["harga_muatan"] = $d->row("harga_muatan");
			$data["dari"] = $d->row("darix");
			$data["tujuan"] = $d->row("tujuanx");
		} else {
			$data["action"] = "ADD";
			$data["nama"] = "";
			$data["singkatan"] = "";
			$data["id_kategori"] = "";
			$data["harga"] = "";
			$data["harga_muatan"] = "";
			$data["dari"] = "";
			$data["tujuan"] = "";
			$data["wilayah"] = $this->db->get("wilayah");
		}
		$this->load->view('admin/form/kategori',$data);

	}

	public function form_filter_kategori($id = ''){
		$data["id"] = $id;
		if ($id != ''){
			$d = $this->db->get_where("kategori",["id"=>$id]);
			$data["action"] = "EDIT";
			$data["nama_kategori"] = $d->row("nama_kategori");
			$data["singkatan"] = $d->row("singkatan");
			$data["id_user"] = $this->id_user;
		} 
		else {
			$data["action"] = "ADD";
			$data["nama_kategori"] = "";
			$data["singkatan"] = "";
			$data["id_user"] = $this->id_user;
		}
		$this->load->view('admin/form/filter_kategori',$data);

	}
	
	public function form_ekspedisi($id = ''){
		$data["id"] = $id;
		if ($id != ''){
			$d = $this->db->get_where("ekspedisi",["id"=>$id]);
			$data["action"] = "EDIT";
			$data["nama_ekspedisi"] = $d->row("nama_ekspedisi");
			$data["singkatan"] = $d->row("singkatan");
			$data["id_user"] = $this->id_user;
		} 
		else {
			$data["action"] = "ADD";
			$data["nama_ekspedisi"] = "";
			$data["singkatan"] = "";
			$data["id_user"] = $this->id_user;
		}
		$this->load->view('admin/form/ekspedisi',$data);

	}

	public function form_otoritas_menu($id = ''){
		$data["id"] = $id;
		if ($id != ''){
			$d = $this->db->query("select a.*,b.nama_menu,c.name as nama_role from otori a inner join menu b on a.id_menu=b.id  
									inner join role c on a.id_role=c.id  where a.id=$id");
			$data["action"] 	= "EDIT";
			$data["nama_menu"] 	= $d->row("nama_menu");
			$data["nama_role"] 	= $d->row("nama_role");
			$data["status"] 	= $d->row("status");
			$data["created"] 	= $d->row("created");
			$data["updated"] 	= $d->row("updated");
			$data["deleted"] 	= $d->row("deleted");
		} 
		else {
			$data["action"] = "ADD";
			$data["nama_kategori"] = "";
		}
		$this->load->view('admin/form/otoritas_menu',$data);

	}
	public function form_otoritas($id = ''){
		$data["roles"] = $this->db->get("role");
		$data["wilayah"] = $this->db->get("wilayah");
		$data["kapal"] = $this->db->get("kapal");
		$data["id"] = $id;
		if ($id != ''){
			$u = $this->db_model->get_user($id);
			$data["action"] = "EDIT";
			$data["jenis"] = $u->row("id_role");
			$data["id_wilayah"] = $u->row("id_wilayah");
			$data["nama"] = $u->row("nama");
			$data["email"] = $u->row("email");
			$data["telp"] = $u->row("telp");
			$data["telp_wa"] = $u->row("telp_wa");
			$data["id_kapal"] = $u->row("id_kapal");
			$data["alamat"] = $u->row("alamat");
			$data["username"] = $u->row("username");
// 			$data["password"] = $u->row("password");

		} else {
			$data["action"] = "ADD";
			$data["jenis"] = '';
			$data["id_wilayah"] = '';
			$data["nama"] = '';
			$data["email"] = '';
			$data["telp"] = '';
			$data["telp_wa"] = '';
			$data["id_kapal"] = '';
			$data["alamat"] = '';
			$data["username"] = '';
		}
		$this->load->view('admin/form/otoritas',$data);
	}

	public function simpan_otoritas(){
		$id = $this->input->post("id");
		if ($id == ''){
			$id = $this->db_model->max_id("id","users");
		}
		$username = $this->input->post("username");
		$email = $this->input->post("email");
		$cek_email = $this->db->where("email = '$email' and id != '$id' ")->get("users")->num_rows();
		$cek_username = $this->db->where("username = '$username' and id != '$id' ")->get("users")->num_rows();
		if ($cek_email > 0){
			echo json_encode(["status"=>false,"msg"=>"Email sudah ada"]);die();
		}
		if ($cek_username > 0){
			echo json_encode(["status"=>false,"msg"=>"Username sudah ada"]);die();
		}
		$action = $this->input->post("action");
		$password = $this->generate->hash_password($this->input->post("password"));
		
		$data_user = [
			"id" => $id,
			"username" => $username,
			"password" => $password,
			"email" => $this->input->post("email"),
			"id_role" => $this->input->post("id_role"),
			"id_kapal" => $this->input->post("id_kapal"),
			"last_update" => date("Y-m-d h:i:s")
		];

		$data_pengguna = [
			"nama" => $this->input->post("nama"),
			"telp" => $this->input->post("telp"),
			"telp_wa" => $this->input->post("telp_wa"),
			"alamat" => $this->input->post("alamat"),
			"id_wilayah" => $this->input->post("id_wilayah"),
			"id_user" => $id,
			"last_user" => $this->id_user,
			"last_update" => date("Y-m-d h:i:s")
		];

		if ($action === "EDIT" && $this->input->post("password") == ''){
			unset($data_user["password"]);
		}

		$this->db_model->save("users",$data_user,$action,"id",$id);
		$this->db_model->save("pengguna",$data_pengguna,$action,"id_user",$id);
		echo json_encode(["status"=>true,"msg"=>"Berhasil disimpan"]);
	}

	/* ----------------- END OTORITAS AKUN ----------------- */



	/* ----------------- WILAYAH ----------------- */

	public function wilayah()
	{
		$data["title"] 		= $this->appinfo->appname;
		$data["menu"] 		= "Master data";
		$data["submenu"] 	= "Wilayah";
		$data["otoritas"] 	= $this->db_model->get_role_name($this->role);
		$query 				= $this->db->query("select * from otori where id_menu=16 and id_role=$this->role");
		$data["created"] 	= $query->row("created");
		$data["updated"] 	= $query->row("updated");
		$data["deleted"] 	= $query->row("deleted");
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$this->load->view('admin/master/wilayah', $data, FALSE);
	}

	public function get_wilayah(){
	  	$this->load->model('DataTable');

	  
		$updated 		= $this->input->post("updated");
		$deleted 		= $this->input->post("deleted");
	 	$query 			= $this->db->select("*")->from('wilayah');
     	$column_order 	= array(null, "kode", "jenis", "nama", "singkatan",null);
     	$column_search 	= array('kode',"jenis","nama","singkatan"); //set column field database for datatable searchable 
     	$order 			= array('id' => 'desc'); // default order
     	$list 			= $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
     	$data 			= array();
        $no 			= $_POST['start'];
        foreach ($list['result'] as $rowi) {
            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $rowi->kode;
            $row[] = $rowi->jenis;
            $row[] = $rowi->nama;
            $row[] = $rowi->singkatan;
			if($updated == 1 && $deleted == 1){
				$row[] = '
            		<button class="btn btn-xs btn-info" onclick="edit(\''.$rowi->id.'\')"><i class="fa fa-edit"></i></button> 
            		<button class="btn btn-xs btn-danger" '. ($this->db->get_where("pengguna",["id_wilayah"=>$rowi->id])->num_rows() > 0 ? 'disabled' : '') .'  onclick="hapus(\'wilayah\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
	            ';	
			}
			if($updated == 1 && $deleted == 0){
				$row[] = '
            		<button class="btn btn-xs btn-info" onclick="edit(\''.$rowi->id.'\')"><i class="fa fa-edit"></i></button> 
	            ';
			}
			if($updated == 0 && $deleted == 1){
				$row[] = '
            		<button class="btn btn-xs btn-danger" '. ($this->db->get_where("pengguna",["id_wilayah"=>$rowi->id])->num_rows() > 0 ? 'disabled' : '') .'  onclick="hapus(\'wilayah\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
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

	public function form_wilayah($id = ''){
		$data["citys"] = $this->db_model->get_citys();
		if ($id != ''){
			$wilayah = $this->db->get_where("wilayah",["id"=>$id]);
			$data["kode"] = $wilayah->row("kode");
			$data["id"] = $wilayah->row("id");
			$data["jenis"] = $wilayah->row("jenis");
			$data["nama"] = $wilayah->row("nama");
			$data["singkatan"] = $wilayah->row("singkatan");
			$data["action"] = "EDIT";
		} else {
			$data["kode"] = $this->db_model->new_id("wilayah","kode",5,"WHBL");
			$data["id"] = '';
			$data["jenis"] = '';
			$data["nama"] = '';
			$data["singkatan"] = '';
			$data["action"] = "ADD";
		}
		$this->load->view('admin/form/wilayah',$data);
	}

	public function simpan_kategori(){
		$action = $this->input->post("action");
		$id = $this->input->post("id");
		$data = $this->input->post();
		unset($data["action"]);
		$this->db_model->save("kat_kendaraan",$data,$action,"id",$id);
		echo json_encode(["status"=>true,"msg"=>"Berhasil disimpan"]);
	}

	public function simpan_harga(){
		$action = $this->input->post("action");
		$id = $this->input->post("id");
		$data = $this->input->post();
		unset($data["action"]);
		$this->db_model->save("harga",$data,$action,"id",$id);
		echo json_encode(["status"=>true,"msg"=>"Berhasil disimpan"]);
	}

	public function simpan_filter_kategori(){
		$action = $this->input->post("action");
		$id = $this->input->post("id");
		$data = $this->input->post();
		if($action== "EDIT"){
		    $data["update_by"] = $this->id_user;
		    $data["update_date"] = date("Y-m-d h:i:s");
		}
		else{
		    $data["created_by"] = $this->id_user;
		    $data["created_date"] = date("Y-m-d h:i:s");
		}
		unset($data["action"]);
		$this->db_model->save("kategori",$data,$action,"id",$id);
		echo json_encode(["status"=>true,"msg"=>"Berhasil disimpan"]);
	}
	
	public function simpan_ekspedisi(){
		$action = $this->input->post("action");
		$id = $this->input->post("id");
		$data = $this->input->post();
		if($action== "EDIT"){
		    $data["update_by"] = $this->id_user;
		    $data["update_date"] = date("Y-m-d h:i:s");
		}
		else{
		    $data["created_by"] = $this->id_user;
		    $data["created_date"] = date("Y-m-d h:i:s");
		}
		unset($data["action"]);
		$this->db_model->save("ekspedisi",$data,$action,"id",$id);
		echo json_encode(["status"=>true,"msg"=>"Berhasil disimpan"]);
	}
	
	public function simpan_otoritas_menu(){
		$action = $this->input->post("action");
		$id = $this->input->post("id");
		$data = $this->input->post();
		unset($data["action"]);
		$this->db_model->save("otori",$data,$action,"id",$id);
		echo json_encode(["status"=>true,"msg"=>"Berhasil disimpan"]);
	}

	public function simpan_wilayah(){
		$action = $this->input->post("action");
		$id = $this->input->post("id");
		$jenis = $this->input->post("jenis");
		$nama = $this->input->post("nama");
		$cek = $this->db->where("nama = '$nama' and jenis = '$jenis' and id != '$id' ")->get("wilayah")->num_rows();
		if ($cek > 0){
			echo json_encode(["status"=>false,"msg"=>"Wilayah ".strtolower($jenis)." ".strtolower($nama)." sudah ada"]);
			die();
		}
		$data = $this->input->post();
		unset($data["action"]);
		$data["last_user"] = $this->id_user;
		$data["created_by"] = $this->id_user;
		$data["last_update"] = date("Y-m-d h:i:s");
		$this->db_model->save("wilayah",$data,$action,"id",$id);
		echo json_encode(["status"=>true,"msg"=>"Berhasil disimpan"]);
	}

	/* ----------------- END WILAYAH ----------------- */




	/* ----------------- JENIS KENDARAAN ----------------- */

	public function form_kendaraan($id = ''){
		$data["id"] = $id;
		$data["action"] = 'ADD';
		$data["nama_jenis"] = '';
		$data["merk"] = '';
		$data["kategori"] = '';
		$data["warna"] = '';
		$data["jumlah_roda"] = '';
		$data["kode"] = '';
		$data["no_rangka"] = '';
		$data["no_mesin"] = '';
		$data["foto"] = '';
		if ($id != ''){
			$data["action"] = 'EDIT';
			$kendaraan = $this->db->get_where("kendaraan",["id"=>$id]);
			$data["nama_jenis"] = $kendaraan->row("nama_jenis");
			$data["merk"] = $kendaraan->row("merk");
			$data["kategori"] = $kendaraan->row("kategori");
			$data["warna"] = $kendaraan->row("warna");
			$data["jumlah_roda"] = $kendaraan->row("jumlah_roda");
			$data["kode"] = $kendaraan->row("kode");
			$data["no_rangka"] = $kendaraan->row("no_rangka");
			$data["no_mesin"] = $kendaraan->row("no_mesin");
			$data["foto"] = $kendaraan->row("foto");
		} else {
			$data["kode"] = $this->db_model->new_id("kendaraan","kode",5,"KHBL");
		}
		$this->load->view('admin/form/kendaraan',$data);
	}

	public function simpan_kendaraan(){
		$no_rangka = $this->input->post("no_rangka");
		$no_mesin = $this->input->post("no_mesin");
		$action = $this->input->post("action");
		$id = $this->input->post("id");
		$base64_foto = $this->input->post("base64_foto",false);
		$cek = $this->db->where("id != '$id' and no_rangka = '$no_rangka' and no_mesin = '$no_mesin' ")->get("kendaraan");
		if ($cek->num_rows() > 0){
			echo json_encode(["status"=>false,"msg"=>"No rangka & No Mesin sudah ada","cek"=>$cek->row()]);die();
		}
		$data = $this->input->post();
		unset($data["action"]);
		$data["last_user"] = $this->id_user;
		$data["created_by"] = $this->id_user;
		$data["last_update"] = date("Y-m-d h:i:s");
		if ($base64_foto != ""){
			if($action === "EDIT"){
				unlink("assets/upload/".$this->input->post("foto"));
			}
			$this->load->library('lupload');
			$data["foto"] = $this->lupload->base64($base64_foto);
		}
		unset($data["base64_foto"]);
		$this->db_model->save("kendaraan",$data,$action,"id",$id);
		echo json_encode(["status"=>true,"msg"=>"Berhasil disimpan","data"=>$data]);
	}

	public function kendaraan()
	{
		$data["title"] 		= $this->appinfo->appname;
		$data["menu"] 		= "Master data";
		$data["submenu"] 	= "Kendaraan";
		$query 				= $this->db->query("select * from otori where id_menu=15 and id_role=$this->role");
		$data["created"] 	= $query->row("created");
		$data["updated"] 	= $query->row("updated");
		$data["deleted"] 	= $query->row("deleted");
		$data["otoritas"] 	= $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$this->load->view('admin/master/jenis_kendaraan', $data, FALSE);
	}

	public function get_kendaraan(){
	  $this->load->model('DataTable');
	  $query = $this->db->select("*")->from('kendaraan');

      $column_order = array(null, "kode", "nama_jenis", "merk","warna","kategori",null);
      $column_search = array('kode',"nama_jenis","merk","kategori"); //set column field database for datatable searchable 
      $order = array('id' => 'desc'); // default order

      $list = $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
      $data = array();
        $no = $_POST['start'];
        foreach ($list['result'] as $rowi) {
            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $rowi->kode;
            $row[] = $rowi->nama_jenis;
            $row[] = $rowi->merk;
            $row[] = $rowi->warna;
            $row[] = $rowi->kategori;
	        $row[] = '
	        		<button class="btn btn-xs btn-info" onclick="edit(\''.$rowi->id.'\')"><i class="fa fa-edit"></i></button>
	        		<button class="btn btn-xs btn-danger"  onclick="hapus(\'kendaraan\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
	            ';
            
            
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

	/* ----------------- END JENIS KENDARAAN ----------------- */

	public function rekening()
	{
		$data["title"] 		= $this->appinfo->appname;
		$data["menu"] 		= "Master data";
		$data["submenu"] 	= "Rekening";
		$query 				= $this->db->query("select * from otori where id_menu=19 and id_role=$this->role");
		$data["created"] 	= $query->row("created");
		$data["updated"] 	= $query->row("updated");
		$data["deleted"] 	= $query->row("deleted");
		$data["otoritas"] 	= $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$this->load->view('admin/master/rekening', $data, FALSE);
	}

	/* ----------------- KAPAL ----------------- */

	public function kapal()
	{
		$data["title"] 		= $this->appinfo->appname;
		$data["menu"]	 	= "Master data";
		$data["submenu"] 	= "Kapal";
		$query 				= $this->db->query("select * from otori where id_menu=20 and id_role=$this->role");
		$data["created"] 	= $query->row("created");
		$data["updated"] 	= $query->row("updated");
		$data["deleted"] 	= $query->row("deleted");
		$data["otoritas"] 	= $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$this->load->view('admin/master/kapal', $data, FALSE);
	}

	public function simpan_rekening(){
		$action = $this->input->post("action");
		$id = $this->input->post("id");
		$nama_bank = $this->input->post("nama_bank");
		$nama_rekening = $this->input->post("nama_rekening");
		$no_rekening = $this->input->post("no_rekening");
		$x = '';
		if ($action === "EDIT"){
			$x = "and id != '$id'";
		}
		$cek = $this->db->query("select * from rekening where nama_rekening = '$nama_rekening' and nama_bank = '$nama_bank' $x ")->num_rows();
		if ($cek > 0){
			echo json_encode(["status"=>false,"msg"=>"Bank ".strtolower($nama_bank)." a/n ".strtolower($nama_rekening)." sudah ada"]);
			die();
		}
		$data = $this->input->post();
		unset($data["action"]);
		$data["last_update"] = date("Y-m-d h:i:s");
		$this->db_model->save("rekening",$data,$action,"id",$id);
		echo json_encode(["status"=>true,"msg"=>"Berhasil disimpan"]);
	}

	public function simpan_kapal(){
		$action = $this->input->post("action");
		$id = $this->input->post("id");
		$nama = $this->input->post("nama");
		$warna = $this->input->post("warna");
		$x = '';
		if ($action === "EDIT"){
			$x = "and id != '$id'";
		}
		$cek = $this->db->query("select * from kapal where nama = '$nama' and warna = '$warna' $x ")->num_rows();
		if ($cek > 0){
			echo json_encode(["status"=>false,"msg"=>"Kapal ".strtolower($nama)." Warna ".strtolower($warna)." sudah ada"]);
			die();
		}
		$data = $this->input->post();
		unset($data["action"]);
		$data["last_user"] = $this->id_user;
		$data["created_by"] = $this->id_user;
		$data["last_update"] = date("Y-m-d h:i:s");
		$this->db_model->save("kapal",$data,$action,"id",$id);
		echo json_encode(["status"=>true,"msg"=>"Berhasil disimpan"]);
	}

	public function form_rekening($id = ""){
		$data["id"] = $id;
		$data["action"] = 'ADD';
		$data["nama_bank"] = '';
		$data["nama_rekening"] = '';
		$data["no_rekening"] = '';
		if ($id != ''){
			$data["action"] = 'EDIT';
			$rekening = $this->db->get_where("rekening",["id"=>$id]);
			$data["nama_bank"] = $rekening->row("nama_bank");
			$data["nama_rekening"] = $rekening->row("nama_rekening");
			$data["no_rekening"] = $rekening->row("no_rekening");
		}
		$this->load->view('admin/form/rekening',$data);
	}

	public function form_kapal($id = ""){
		$data["id"] = $id;
		$data["action"] = 'ADD';
		$data["warna"] = '';
		$data["nama"] = '';
		if ($id != ''){
			$data["action"] = 'EDIT';
			$kapal = $this->db->get_where("kapal",["id"=>$id]);
			$data["nama"] = $kapal->row("nama");
			$data["warna"] = $kapal->row("warna");
		}
		$this->load->view('admin/form/kapal',$data);
	}

	public function get_rekening(){
		$this->load->model('DataTable');
		$query 			= $this->db->select("*")->from('rekening');
		$updated 		= $this->input->post("updated");
		$deleted 		= $this->input->post("deleted");	
		$column_order 	= array(null, "nama_bank","no_rekening","nama_rekening",null);
		$column_search 	= array('nama_bank','no_rekening','nama_rekening'); //set column field database for datatable searchable 
		$order 			= array('id' => 'desc'); // default order
	
		$list 			= $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
		$data 			= array();
		$no 			= $_POST['start'];
		foreach ($list['result'] as $rowi) {
			$no++;
			$row = array();
			$row[] = $no;
			$row[] = $rowi->nama_bank;
			$row[] = $rowi->no_rekening;
			$row[] = $rowi->nama_rekening;
			if($updated == 1 && $deleted == 1){
				$row[] = '
					<button class="btn btn-xs btn-info" onclick="edit(\''.$rowi->id.'\')"><i class="fa fa-edit"></i></button>
					<button class="btn btn-xs btn-danger"  onclick="hapus(\'rekening\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
				';
			}
			else if($updated == 0 && $deleted == 1){
				$row[] = '
					<button class="btn btn-xs btn-danger"  onclick="hapus(\'rekening\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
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

	public function get_harga(){
		$this->load->model('DataTable');
		$query 			= $this->db->select("a.id,f.nama_ekspedisi as ekspedisi,e.nama,e.singkatan,a.harga,ifnull(a.harga_muatan,0) as harga_muatan,b.nama_kategori, c.nama as dari, d.nama as tujuan")->from('harga a')
							->join("ekspedisi f","a.id_ekspedisi=f.id","left")
							->join("kat_kendaraan e","a.id_kat_kendaraan=e.id","left")
							->join("kategori b","e.id_kategori=b.id","left")
							->join("wilayah c","a.dari=c.id","left")
							->join("wilayah d","a.tujuan=d.id","left");
		$updated 		= $this->input->post("updated");
		$deleted 		= $this->input->post("deleted");	
		$column_order 	= array(null, "e.nama","e.singkatan",'f.nama_ekspedisi','a.dari','a.tujuan',"a.harga","a.harga_muatan",null);
		$column_search 	= array('e.nama','e.singkatan','f.nama_ekspedisi','a.dari','a.tujuan','b.nama_kategori',"a.harga","a.harga_muatan"); //set column field database for datatable searchable 
		$order 			= array('id' => 'desc'); // default order
	
		$list 			= $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
		$data 			= array();
		$no 			= $_POST['start'];
		foreach ($list['result'] as $rowi) {
			$no++;
			$row = array();
			$row[] = $no;
			$row[] = $rowi->nama;
			$row[] = $rowi->singkatan;
			$row[] = $rowi->ekspedisi;
			$row[] = $rowi->dari;
			$row[] = $rowi->tujuan;
			$harga = $rowi->harga;
			$harga_muatan = ($rowi->harga_muatan);
			$row[] = number_format($harga,0,',','.');
			$row[] = number_format($harga_muatan,0,',','.');
			if($updated == 1 && $deleted == 1){
				$row[] = '
					<button class="btn btn-xs btn-info" onclick="edit(\''.$rowi->id.'\')"><i class="fa fa-edit"></i></button>
					<button class="btn btn-xs btn-danger"  onclick="hapus(\'harga\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
				';
			}
			else if($updated == 0 && $deleted == 1){
				$row[] = '
					<button class="btn btn-xs btn-danger"  onclick="hapus(\'harga\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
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

	public function get_kategori(){
	    
		$this->load->model('DataTable');
		$query 			= $this->db->select("a.id,a.nama,a.singkatan,a.harga,ifnull(a.harga_muatan,0) as harga_muatan,b.nama_kategori")->from('kat_kendaraan a')
							->join("kategori b","a.id_kategori=b.id","left");
		$updated 		= $this->input->post("updated");
		$deleted 		= $this->input->post("deleted");	
		$column_order 	= array(null,"nama_kategori", "nama","a.singkatan" ,"a.harga",null);
		$column_search 	= array('a.nama','a.singkatan','b.nama_kategori'); //set column field database for datatable searchable 
		$order 			= array('id' => 'desc'); // default order
	
		$list 			= $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
		$data 			= array();
		$no 			= $_POST['start'];
		foreach ($list['result'] as $rowi) {
			$no++;
			$row = array();
			$row[] = $no;
			$row[] = $rowi->nama_kategori;
			$row[] = $rowi->nama;
			$row[] = $rowi->singkatan;
			$harga = $rowi->harga;
			$harga_muatan = ($rowi->harga_muatan);
			$row[] = number_format($harga,0,',','.');
			$row[] = number_format($harga_muatan,0,',','.');
			if($updated == 1 && $deleted == 1){
				$row[] = '
					<button class="btn btn-xs btn-info" onclick="edit(\''.$rowi->id.'\')"><i class="fa fa-edit"></i></button>
					<button class="btn btn-xs btn-danger"  onclick="hapus(\'kat_kendaraan\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
				';
			}
			else if($updated == 0 && $deleted == 1){
				$row[] = '
					<button class="btn btn-xs btn-danger"  onclick="hapus(\'kat_kendaraan\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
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

	public function get_filter_kategori(){
		$this->load->model('DataTable');
		$query 			= $this->db->select("*")->from('kategori');
		$updated 		= $this->input->post("updated");
		$deleted 		= $this->input->post("deleted");	
		$column_order 	= array(null, "nama_kategori","singkatan",null);
		$column_search 	= array('nama_kategori','singkatan'); //set column field database for datatable searchable 
		$order 			= array('id' => 'desc'); // default order
	
		$list 			= $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
		$data 			= array();
		$no 			= $_POST['start'];
		foreach ($list['result'] as $rowi) {
			$no++;
			$row = array();
			$row[] = $no;
			$row[] = $rowi->nama_kategori;
			$row[] = $rowi->singkatan;
			if($updated == 1 && $deleted == 1){
				$row[] = '
					<button class="btn btn-xs btn-info" onclick="edit(\''.$rowi->id.'\')"><i class="fa fa-edit"></i></button>
					<button class="btn btn-xs btn-danger"  onclick="hapus(\'kategori\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
				';
			}
			else if($updated == 0 && $deleted == 1){
				$row[] = '
					<button class="btn btn-xs btn-danger"  onclick="hapus(\'kategori\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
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

	public function get_ekspedisi(){
		$this->load->model('DataTable');
		$query 			= $this->db->select("*")->from('ekspedisi');
		$updated 		= $this->input->post("updated");
		$deleted 		= $this->input->post("deleted");	
		$column_order 	= array(null, "nama_ekspedisi","singkatan",null);
		$column_search 	= array('nama_ekspedisi','singkatan'); //set column field database for datatable searchable 
		$order 			= array('id' => 'desc'); // default order
	
		$list 			= $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
		$data 			= array();
		$no 			= $_POST['start'];
		foreach ($list['result'] as $rowi) {
			$no++;
			$row = array();
			$row[] = $no;
			$row[] = $rowi->nama_ekspedisi;
			$row[] = $rowi->singkatan;
			if($updated == 1 && $deleted == 1){
				$row[] = '
					<button class="btn btn-xs btn-info" onclick="edit(\''.$rowi->id.'\')"><i class="fa fa-edit"></i></button>
					<button class="btn btn-xs btn-danger"  onclick="hapus(\'ekspedisi\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
				';
			}
			else if($updated == 0 && $deleted == 1){
				$row[] = '
					<button class="btn btn-xs btn-danger"  onclick="hapus(\'ekspedisi\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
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

	public function get_kapal(){
	  	$this->load->model('DataTable');

	  	$query 			= $this->db->select("*")->from('kapal');
	  	$updated 		= $this->input->post("updated");
	  	$deleted 		= $this->input->post("deleted");	
      	$column_order 	= array(null, "nama","warna",null);
      	$column_search 	= array('nama'); //set column field database for datatable searchable 
      	$order 			= array('id' => 'desc'); // default order

      	$list 			= $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
      	$data 			= array();
        $no 			= $_POST['start'];
        foreach ($list['result'] as $rowi) {
            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $rowi->nama;
            $row[] = $rowi->warna;
			if($updated == 1 && $deleted == 1){
				$row[] = '
					<button class="btn btn-xs btn-info" onclick="edit(\''.$rowi->id.'\')"><i class="fa fa-edit"></i></button>
					<button class="btn btn-xs btn-danger"  onclick="hapus(\'kapal\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
				';
			}
			if($updated == 0 && $deleted == 1){
				$row[] = '
					<button class="btn btn-xs btn-danger"  onclick="hapus(\'kapal\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
				';
			}
			if($updated == 1 && $deleted == 0){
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

	/* ----------------- END JENIS KENDARAAN ----------------- */

}

/* End of file Master_data.php */
/* Location: ./application/controllers/admin/Master_data.php */