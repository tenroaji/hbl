<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller {

    
	public function sign_in(){
		$status = false;
		$message = "Maaf, Username atau password salah";
		$result =  null;

		$username = htmlspecialchars($this->input->post("username"));
		$password = $this->input->post("password");
		$password = $this->generate->hash_password($password);
		$data = $this->db->get_where("users",["username"=>$username,"password"=>$password]);
		if ($data->num_rows() == 1){
			if ($data->row("status") == 1){
				
				$status = true;
				$message = "Berhasil";
				$type = $this->db->get_where("role",["id"=>$data->row("id_role")])->row("name");
				$pengguna = $this->db->query("SELECT a.id, ifnull(b.id,'') as id_wilayah, ifnull(b.nama,'') as nama_wilayah,a.nama as nama_user FROM pengguna a LEFT JOIN wilayah b ON a.id_wilayah = b.id WHERE a.id_user = '".$data->row("id")."' ");
				$wilayah = $pengguna->row("id_wilayah");
				$nama_user = $pengguna->row("nama_user");
				$xData = [
					"id" => $data->row("id"),
					"username" => $data->row("username"),
					"id_role" => $data->row("id_role"),
					"wilayah" => $wilayah,
					"time" => date("Y-m-d H:i:s"),
					"foto" => $data->row("foto")
				];
				$token = JWT::encode($xData,$this->config->item("jwt_key"));
				
				$result = [
				    "id" => $data->row("id"),
					"token" => $token,
					"type" => $type,
					"id_wilayah" => $pengguna->row("id_wilayah"),
					"wilayah" => $wilayah,
					"nama" => $nama_user,
					"id_role" => $data->row("id_role"),
					"foto" => ($data->row("foto") == null ? "" : base_url("assets/upload/").$data->row("foto"))
				];
			} else {
				$status = false;
				$message = "Akun tidak aktif";
			}
		} 
		$this->response->send($status,$message,$result);
	}

	public function detail_profil(){
		$dtoken = $this->generate->data_token($this->input->post("token"));
		if ($dtoken === 'gagal'){
			$this->response->send(false,"Token tidak valid.");die();
		}
		$id_user = $dtoken->id;

		$data = $this->db->query("
			SELECT a.nama, a.telp, b.email, b.foto FROM pengguna a 
			LEFT JOIN users b ON a.id_user = b.id
			WHERE id_user = '$id_user'
		")->row();

		if ($data->foto != null && $data->foto != ''){
			$data->foto = base_url("assets/upload/").$data->foto;
		}

		$this->response->send(true,"Berhasil",$data);
	}

	public function edit_profil(){

		$dtoken = $this->generate->data_token($this->input->post("token"));
		if ($dtoken === 'gagal'){
			$this->response->send(false,"Token tidak valid.");die();
		}
		$id_user = $dtoken->id;

		// $nama = $this->input->post("nama");
		// $telp = $this->input->post("telp");
		// $email = $this->input->post("email");

		$data = [
			"foto" => ""
		];

		$foto = null;
		if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] != 4){
			$ext = explode(".", $_FILES["foto"]["name"]);
			$ext = end($ext);
			$nameGbr = "IMG_".strtotime("now").rand(100,999).".jpg";
			$path = "assets/upload/";

			$data["foto"] = $nameGbr;
		}

		$this->db->where("id",$id_user);
		$this->db->update("users",$data);

		if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] != 4){
			move_uploaded_file($_FILES["foto"]["tmp_name"], $path.$nameGbr);
		}

		// $this->db->where("id_user",$id_user);
		// $this->db->update("pengguna",[
		// 	"nama" => $nama,
		// 	"telp" => $telp
		// ]);



		$this->response->send(true,"berhasil di update",[
			"url" => base_url("assets/upload/").$data["foto"]
		]);
	}


	public function cek_token(){
		$token = $this->input->post("token");
		$cek = JWT::decode($token,$this->config->item("jwt_key"));
		$this->response->send(true,"ok",$cek);
	}

}

/* End of file Users.php */
/* Location: ./application/controllers/api/Users.php */