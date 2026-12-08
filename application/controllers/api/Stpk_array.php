<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stpk_array extends CI_Controller {

	public function tambah(){
		print_r($_POST);
		echo "<br><br><br>";
		print_r($_FILES);
	}

	public function list(){
		echo '
			<form action="'.base_url("api/stpk_array/tambah").'" method="post" enctype="multipart/form-data" accept-charset="utf-8">
			<input type="file" name="foto[]"><br>
			<input type="text" name="nama[]" placeholder="nama"><br>
			<input type="text" name="email[]" placeholder="email">
			<hr>
			<input type="file" name="foto[]"><br>
			<input type="text" name="nama[]" placeholder="nama"><br>
			<input type="text" name="email[]" placeholder="email">
			<hr>
			<input type="file" name="foto[]"><br>
			<input type="text" name="nama[]" placeholder="nama"><br>
			<input type="text" name="email[]" placeholder="email">
			<hr>
			<input type="file" name="foto[]"><br>
			<input type="text" name="nama[]" placeholder="nama"><br>
			<input type="text" name="email[]" placeholder="email">
			<hr>
			<button type="submit">send</button>
			</form>
		';
	}

}

/* End of file Stpk_array.php */
/* Location: ./application/controllers/api/Stpk_array.php */