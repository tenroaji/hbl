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

	public function otoritas()
	{
		$data["title"] = $this->appinfo->appname;
		$data["menu"] = "Master data";
		$data["submenu"] = "Otoritas Akun";
		$data["otoritas"] = $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$this->load->view('admin/master/otoritas', $data, FALSE);
	}

	public function get_otoritas(){
	  $this->load->model('DataTable');
	  $query = $this->db->select("a.not_del,a.id, c.name as jenis,b.nama,a.email,b.telp,b.telp_wa,a.status")->from('users a')
	  ->join("pengguna b","a.id=b.id_user","left")
	  ->join("role c","a.id_role=c.id");

      $column_order = array(null, "c.name", "b.nama", "a.email",null,null,null);
      $column_search = array('c.name',"b.nama"); //set column field database for datatable searchable 
      $order = array('a.id' => 'desc'); // default order

      $list = $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
      $data = array();
        $no = $_POST['start'];
        foreach ($list['result'] as $rowi) {
            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $rowi->jenis;
            $row[] = $rowi->nama;
            $row[] = $rowi->email;
            $row[] = ($rowi->telp == $rowi->telp_wa ? $rowi->telp : $rowi->telp."/".$rowi->telp_wa );
            $status = '';
            if ($rowi->status == 1){
            	$status = '<i class="fa fa-circle text-success" '. ($rowi->not_del != '1' ? 'style="cursor:pointer" onclick="realupdate(\'users\',\'status\',\'0\',\'id\',\''.$rowi->id.'\',\'#mTable\')"' : '') .'></i>';
            } else {
            	$status = '<i class="fa fa-circle text-danger" '. ($rowi->not_del != "1" ? 'style="cursor:pointer" onclick="realupdate(\'users\',\'status\',\'1\',\'id\',\''.$rowi->id.'\',\'#mTable\')"': '') .'></i>';
            }
            $row[] = $status;
            $row[] = '
            		<button class="btn btn-xs btn-info" '. ($rowi->not_del != '1' ? '':'disabled') .' onclick="edit(\''.$rowi->id.'\')"><i class="fa fa-edit"></i></button>
	            '.($rowi->not_del != '1' ? '<button class="btn btn-xs btn-danger" onclick="hapus(\'users\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>' : '');
            
            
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

		if ($action === "EDIT"){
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
		$data["title"] = $this->appinfo->appname;
		$data["menu"] = "Master data";
		$data["submenu"] = "Wilayah";
		$data["otoritas"] = $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$this->load->view('admin/master/wilayah', $data, FALSE);
	}

	public function get_wilayah(){
	  $this->load->model('DataTable');
	  $query = $this->db->select("*")->from('wilayah');

      $column_order = array(null, "kode", "jenis", "nama",null);
      $column_search = array('kode',"jenis","nama"); //set column field database for datatable searchable 
      $order = array('id' => 'desc'); // default order

      $list = $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
      $data = array();
        $no = $_POST['start'];
        foreach ($list['result'] as $rowi) {
            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $rowi->kode;
            $row[] = $rowi->jenis;
            $row[] = $rowi->nama;
            $row[] = '
            		<button class="btn btn-xs btn-info" onclick="edit(\''.$rowi->id.'\')"><i class="fa fa-edit"></i></button>
            		<button class="btn btn-xs btn-danger" '. ($this->db->get_where("pengguna",["id_wilayah"=>$rowi->id])->num_rows() > 0 ? 'disabled' : '') .'  onclick="hapus(\'wilayah\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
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

	public function form_wilayah($id = ''){
		$data["citys"] = $this->db_model->get_citys();
		if ($id != ''){
			$wilayah = $this->db->get_where("wilayah",["id"=>$id]);
			$data["kode"] = $wilayah->row("kode");
			$data["id"] = $wilayah->row("id");
			$data["jenis"] = $wilayah->row("jenis");
			$data["nama"] = $wilayah->row("nama");
			$data["action"] = "EDIT";
		} else {
			$data["kode"] = $this->db_model->new_id("wilayah","kode",5,"WHBL");
			$data["id"] = '';
			$data["jenis"] = '';
			$data["nama"] = '';
			$data["action"] = "ADD";
		}
		$this->load->view('admin/form/wilayah',$data);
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
		$data["title"] = $this->appinfo->appname;
		$data["menu"] = "Master data";
		$data["submenu"] = "Kendaraan";
		$data["otoritas"] = $this->db_model->get_role_name($this->role);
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


	/* ----------------- KAPAL ----------------- */

	public function kapal()
	{
		$data["title"] = $this->appinfo->appname;
		$data["menu"] = "Master data";
		$data["submenu"] = "Kapal";
		$data["otoritas"] = $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$this->load->view('admin/master/kapal', $data, FALSE);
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

	public function get_kapal(){
	  $this->load->model('DataTable');
	  $query = $this->db->select("*")->from('kapal');

      $column_order = array(null, "nama","warna",null);
      $column_search = array('nama'); //set column field database for datatable searchable 
      $order = array('id' => 'desc'); // default order

      $list = $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
      $data = array();
        $no = $_POST['start'];
        foreach ($list['result'] as $rowi) {
            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $rowi->nama;
            $row[] = $rowi->warna;
	        $row[] = '
	        		<button class="btn btn-xs btn-info" onclick="edit(\''.$rowi->id.'\')"><i class="fa fa-edit"></i></button>
	        		<button class="btn btn-xs btn-danger"  onclick="hapus(\'kapal\',\'id\',\''.$rowi->id.'\',\'#mTable\')"><i class="fa fa-trash"></i></button>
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

}

/* End of file Master_data.php */
/* Location: ./application/controllers/admin/Master_data.php */