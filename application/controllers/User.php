<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

	public function sign_in(){
        if ($this->session->has_userdata('token')){
			redirect(base_url('admin/dashboard'));
		}
        $data["title"] = $this->appinfo->appname;
        $this->load->view('users/sign_in',$data,FALSE);
    }

    public function set_token(){
        $token = $this->input->post("token");
    	$nama = $this->input->post("nama");
    	if ($token){
            $this->session->set_userdata('token',$token);
    		$this->session->set_userdata('nama',$nama);
    		$this->response->send(true,"Berhasil");
    	}
    }

    public function sign_out(){
    	$this->session->unset_userdata('token');
    	redirect(base_url());
	}
	
	public function index(){
		$data["title"] = $this->appinfo->appname;
		$this->load->view('home',$data);
		
	}
}