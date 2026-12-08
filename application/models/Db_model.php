<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Db_model extends CI_Model {

	function max_id($field,$table,$next = ''){
		return $this->db->query("SELECT ifnull(max($field),0)+1 as id from $table $next")->row("id");
	}

	function get_penumpukan($id_wilayah){
				return $this->db->query("
		SELECT c.singkatan,c.nama_kategori as nama, (sum(a.unit)) as jum FROM stpk a
		LEFT JOIN kat_kendaraan b ON a.id_kategori = b.id
		LEFT JOIN kategori c ON b.id_kategori = c.id
		LEFT JOIN voyage d on a.id_voyage = d.id
		where d.status in ('Siap','Sandar') and a.dari = $id_wilayah AND a.status in (1)
        GROUP by c.id
		");
	}
	
		function get_penumpukan_total($id_wilayah){
		return $this->db->query("
		SELECT sum(a.unit) as jum_unit
			FROM stpk a 
			LEFT JOIN voyage b ON a.id_voyage=b.id 
			WHERE a.dari = $id_wilayah AND a.status in (1) AND b.status in ('Siap','Sandar')
		");
	}


//     	function get_penumpukan($id_wilayah){
// 		return $this->db->query("
// 			SELECT a.singkatan,a.nama, ifnull(b.jum,0) as jum FROM kat_kendaraan a 
// 				LEFT JOIN (
// 					SELECT count(id) as jum, kategori_kendaraan as kategori
// 					FROM stpk WHERE (dari = '$id_wilayah' AND status = '1') OR (tujuan = '$id_wilayah' AND status = '3')
// 					GROUP BY kategori_kendaraan 
// 				)b ON a.nama=b.kategori
// 		");
// 	}
	function get_penumpukan2($id_wilayah){
		return $this->db->query("
		SELECT sum(a.unit) as jum_unit, d.singkatan as pengirim, e.nama as tujuan
			FROM stpk a 
			LEFT JOIN voyage b ON a.id_voyage=b.id 
			LEFT JOIN wilayah c ON a.dari = c.id
            LEFT JOIN wilayah e ON a.tujuan = e.id
            LEFT JOIN ekspedisi d ON a.id_ekspedisi = d.id
			WHERE a.dari = $id_wilayah AND a.status in (1) AND b.status in ('Siap','Sandar')
			GROUP BY d.id, a.tujuan ORDER BY d.nama_ekspedisi asc
		");
	}
	
// 	Select sum(d.jum_unit)  from (SELECT count(a.id) as jum_unit, a.nama_pengirim as pengirim, c.nama as tujuan
// 			FROM stpk a 
// 			LEFT JOIN voyage b ON a.id_voyage=b.id 
// 			LEFT JOIN wilayah c ON a.dari = c.id
// 			WHERE a.dari = $id_wilayah AND a.status in (1,2,3,4) and b.status in ('Siap','Sandar','Jalan')
// 			GROUP BY nama_pengirim, c.nama) as d

// 	function get_penumpukan2($id_wilayah){
// 		return $this->db->query("
// 			SELECT count(a.id) as jum_unit, a.nama_pengirim as pengirim, b.nama as tujuan
// 			FROM stpk a LEFT JOIN wilayah b ON a.tujuan = b.id
// 			WHERE (dari = '$id_wilayah' AND a.status = '1') OR (tujuan = '$id_wilayah' AND a.status = '3')
// 			GROUP BY nama_pengirim, b.nama
// 		");
// 	}
	function get_user($id){
		return $this->db->query("
			SELECT a.*, b.nama, b.telp, b.telp_wa, b.alamat,b.id_wilayah,
			ifnull(d.nama,'') as wilayah, c.name as role FROM users a
			LEFT JOIN pengguna b ON a.id = b.id_user
			LEFT JOIN role c ON a.id_role = c.id
			LEFT JOIN wilayah d ON b.id_wilayah = d.id
			WHERE a.id = '$id'
		");
	}

	function get_role_name($id){
		$data = $this->db->get_where("role",["id"=>$id]);
		if ($data->num_rows() > 0){
			return $data->row("name");
		} else {
			return "Unknown";
		}
	}

	function get_citys(){
		$data = $this->db->get_where("regencies")->result_array();
		$result = [];
		foreach ($data as $d) {
			$name = $d["name"];
			$d1 = explode("KABUPATEN ", $name);
			$d2 = explode("KOTA ", $name);
			if (count($d1) > 1){
				$result[] = $d1[1];
			} else if (count($d2) > 1){
				$result[] = $d2[1];
			} 
		}
		return $result;
	}

	function new_id($table,$field,$count,$key,$next = ''){
		$x = $this->db->query("SELECT concat('$key', lpad(ifnull(max(right($field,$count))+1,1),$count,0)) as max from $table $next")->row('max');
		return $x;
	}

	function save($table,$data,$action,$field,$id){
		if ($action === "ADD"){
			$this->db->insert($table,$data);
		} else if ($action === "EDIT"){
			$this->db->where($field,$id);
			$this->db->update($table,$data);
		}
	}

	function hapus($table,$field,$value){
		$this->db->where($field,$value);
		$this->db->delete($table);
	}

}

/* End of file Db_model.php */
/* Location: ./application/models/Db_model.php */