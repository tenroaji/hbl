<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lupload
{
	protected $ci;

	public function __construct()
	{
        $this->ci =& get_instance();
	}

	public function arr_to_str($arr) {
		$str = "";
		$i=0;
		while ( $i < count($arr)) { 
			if ($arr[$i] != ""){

				$str .= $arr[$i];
				 $i++;
				if ($i < count($arr)){
					$str .= ",";
				}
			} else {
				$i++;
			}
		}
		return $str;
	}

	public function base64($gambar){
		$arrGbr = [];
		if ($gambar){
		 $img = explode('|', $gambar);
		    for ($i = 0; $i < count($img) - 1; $i++) {
		     if (strpos($img[$i], 'data:image/jpeg;base64,') === 0) {
		     $img[$i] = str_replace('data:image/jpeg;base64,', '', $img[$i]);  
		     $ext = '.jpg';
		     }
		     if (strpos($img[$i], 'data:image/png;base64,') === 0) { 
		     $img[$i] = str_replace('data:image/png;base64,', '', $img[$i]); 
		     $ext = '.png';
		     }
		     if (strpos($img[$i], '[removed]') === 0){
		    	$img[$i] = str_replace('[removed]', '', $img[$i]); 
			    $ext = '.jpg';
		    }
		    $name = 'IMG'.strtotime("now").$ext;
		    $img[$i] = str_replace(' ', '+', $img[$i]);
		    $dimg = base64_decode($img[$i]);
		    $file = "assets/upload/".$name;
		    if (file_put_contents($file, $dimg)) {
		     $arrGbr[] = $name;
		    }
		   }
		  }

		$filedGambar = $this->arr_to_str($arrGbr);

		return $filedGambar;
	}

}

/* End of file Upload.php */
/* Location: ./application/libraries/Upload.php */
