<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller {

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
		$data["submenu"] 	= "Transaksi";
		$query 				= $this->db->query("select * from otori where id_menu=28 and id_role=$this->role");
		$data["created"] 	= $query->row("created");
		$data["updated"] 	= $query->row("updated");
		$data["deleted"] 	= $query->row("deleted");
		$data["otoritas"] 	= $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$this->load->view('admin/transaksi/transaksi', $data, FALSE);
    }

	public function form($id = ""){
		$data["action"] 				= 'ADD';
		$data["id_supplier"] 			= '';
		$data["no_pembelian"] 			= '';
		$data["no_po"] 					= '';
		$data["tgl_faktur"] 			= '';
		$data["keterangan"]				= '';
		$data["tgl_pengiriman"]			= '';
		$data["bag_pembelian"]			= '';
		$data["term_pembayaran"]		= '';
		$data["credit_debit_memo"]		= '';
		$data["id_akun_biaya_lain"]		= '';
		$data["biaya_lain"]				= '';
		$data["id_akun_dibayar"]		= '';
		$data["dibayar"]				= '';
		$data["tot_pajak"]				= '';
		$data["tot_setelah_pajak"]		= '';
		$data["hutang"]					= '';
		$data["id_akun_hutang"]			= '';
	
		if ($id != ''){
			$data["action"] = 'EDIT';
			$akun = $this->db->get_where("transaksi",["no_pembelian"=>$id]);
			$data["id_supplier"] 		= $akun->row("id_supplier");
			$data["no_pembelian"] 		= $akun->row("no_pembelian");
			$data["no_po"] 				= $akun->row("no_po");
			$data["tgl_faktur"] 		= $akun->row("tgl_faktur");
			$data["keterangan"] 		= $akun->row("keterangan");
			$data["tgl_pengiriman"] 	= $akun->row("tgl_pengiriman");
			$data["bag_pembelian"] 		= $akun->row("bag_pembelian");
			$data["term_pembayaran"] 	= $akun->row("term_pembayaran");
			$data["credit_debit_memo"]	= $akun->row("credit_debit_memo");
			$data["id_akun_biaya_lain"]	= $akun->row("id_akun_biaya_lain");
			$data["biaya_lain"]			= "Rp. ".number_format($akun->row("biaya_lain"),0,',','.');
			$data["credit_debit_memo"]	= $akun->row("id_akun_dibayar");
			$data["id_akun_dibayar"]	= $akun->row("id_akun_dibayar");
			$data["dibayar"]			= "Rp. ".number_format($akun->row("dibayar"),0,',','.');
			$data["tot_pajak"]			= "Rp. ".number_format($akun->row("tot_pajak"),0,',','.');
			$data["tot_setelah_pajak"]	= "Rp. ".number_format($akun->row("tot_setelah_pajak"),0,',','.');
			$data["hutang"]				= "Rp. ".number_format($akun->row("hutang"),0,',','.');
			$data["id_akun_hutang"]		= $akun->row("id_akun_hutang");
			$data['detail'] 			= $this->db->get_where("transaksi_detail",["no_pembelian"=>$id]);
		} 
		$this->load->view('admin/form/transaksi',$data);
	}

	public function save(){
		$id_supplier		= $this->input->post("id_supplier");
		$no_pembelian 		= $this->input->post("no_pembelian"); 
		$no_po				= $this->input->post("no_po");
		$tgl_faktur			= $this->input->post("tgl_faktur");
		$keterangan			= $this->input->post("keterangan");
		$tgl_pengiriman		= $this->input->post("tgl_pengiriman");
		$bag_pembelian		= $this->input->post("bag_pembelian");
		$term_pembayaran	= $this->input->post("term_pembayaran");
		$credit_debit_memo	= $this->input->post("credit_debit_memo");
		$biaya_lain			= $this->input->post("biaya_lain");
		$id_akun_biaya_lain	= $this->input->post("id_akun_biaya_lain");
		$dibayar			= $this->input->post("dibayar");
		$id_akun_dibayar	= $this->input->post("id_akun_dibayar");
		$tot_pajak			= $this->input->post("tot_pajak");
		$tot_setelah_pajak	= $this->input->post("tot_setelah_pajak");
		$hutang				= $this->input->post("hutang");
		$id_akun_hutang		= $this->input->post("id_akun_hutang");
		$status				= $this->input->post("status");
		
		$aid_akun_pembelian	= $this->input->post("id_akun_pembelian");
		$aid_barang			= $this->input->post("id_barang");
		$adesc_pesanan		= $this->input->post("desc_pesanan");
		$aqty				= $this->input->post("qty");
		$aharga 			= $this->input->post("harga");
		$adiscount 			= $this->input->post("discount");
		$apajak 			= $this->input->post("pajak");
		$atotal 			= $this->input->post("total");
		$aid_akun_pajak		= $this->input->post("id_akun_pajak");

		$id_akun_pembelian	= explode('||',$aid_akun_pembelian);
		$id_barang			= explode('||',$aid_barang);
		$desc_pesanan		= explode('||',$adesc_pesanan);
		$qty				= explode('||',$aqty);
		$harga				= explode('||',$aharga);
		$discount			= explode('||',$adiscount);
		$pajak				= explode('||',$apajak);
		$total				= explode('||',$atotal);
		$id_akun_pajak		= explode('||',$aid_akun_pajak);

		$length = count($id_barang);
		$tot 	= 0;
		for($i=0;$i<$length;$i++){ 
			$detail[]=array(
				"no_pembelian"		=> $no_pembelian,
				"id_akun_pembelian"	=> $id_akun_pembelian[$i],
				"id_barang"			=> $id_barang[$i],
				"desc_pesanan"		=> $desc_pesanan[$i],
				"qty"				=> $qty[$i],
				"harga"				=> $harga[$i],
				"discount"			=> $discount[$i],
				"pajak"				=> $pajak[$i],
				"total"				=> $total[$i],
				"id_akun_pajak"		=> $id_akun_pajak[$i]
			);
		}
		$header = array(
			"no_pembelian" 		=> $no_pembelian,
			"id_supplier"		=> $id_supplier,
			"no_po"				=> $no_po,
			"tgl_faktur"		=> $tgl_faktur,
			"keterangan"		=> $keterangan,
			"tgl_pengiriman"	=> $tgl_pengiriman,
			"bag_pembelian"		=> $bag_pembelian,
			"term_pembayaran"	=> $term_pembayaran,
			"credit_debit_memo"	=> $credit_debit_memo,
			"biaya_lain"		=> $biaya_lain,
			"id_akun_biaya_lain"=> $id_akun_biaya_lain,
			"dibayar"			=> $dibayar,
			"id_akun_dibayar"	=> $id_akun_dibayar,
			"dibayar"			=> $dibayar,
			"tot_pajak"			=> $tot_pajak,
			"tot_setelah_pajak"	=> $tot_setelah_pajak,
			"hutang"			=> $hutang,
			"id_akun_hutang"	=> $id_akun_hutang
		);

		if($status=='ADD'){
            $this->db->trans_start();
            $this->db->insert("transaksi",$header);
            $this->db->insert_batch("transaksi_detail",$detail);
            $this->db->trans_complete();
            echo json_encode($this->db->trans_status());
        }
        else{
            $this->db->trans_start();
            $this->db->update('transaksi', $header, array('no_pembelian' => $no_pembelian));
            $this->db->delete('transaksi_detail', array('no_pembelian' => $no_pembelian));
            $this->db->insert_batch("transaksi_detail",$detail);
            $this->db->trans_complete();
            echo json_encode($this->db->trans_status());
        }

	}
	
	public function get_data(){
		$this->load->model('DataTable');
		$query 			= $this->db->select("*")->from('transaksi');
		$updated 		= $this->input->post("updated");
		$deleted 		= $this->input->post("deleted");	
		$column_order 	= array("no_pembelian","no_po","tgl_faktur","keterangan","tot_setelah_pajak",null);
		$column_search 	= array('no_pembelian','no_po','keterangan'); //set column field database for datatable searchable 
		$order 			= array('no_pembelian' => 'desc'); // default order
	
		$list 			= $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
		$data 			= array();
		$no 			= $_POST['start'];
		foreach ($list['result'] as $rowi) {
			$no++;
			$row = array();
			$row[] = $rowi->no_pembelian;
			$row[] = $rowi->no_po;
			$row[] = $rowi->tgl_faktur;
			$row[] = $rowi->keterangan;
			$row[] = number_format($rowi->tot_setelah_pajak,2,'.',',');
			if($updated == 1 && $deleted == 1){
				$row[] = '
				<button class="btn btn-xs btn-success" onclick="cetak(\''.$rowi->no_pembelian.'\')"><i class="fa fa-file"></i> Cetak</button>
					<button class="btn btn-xs btn-info" onclick="edit(\''.$rowi->no_pembelian.'\')"><i class="fa fa-edit"></i></button>
					<button class="btn btn-xs btn-danger"  onclick="hapus_kas(\''.$rowi->no_pembelian.'\')"><i class="fa fa-trash"></i></button>
				';
			}
			else if($updated == 0 && $deleted == 1){
				$row[] = '
				<button class="btn btn-xs btn-success" onclick="cetak(\''.$rowi->no_pembelian.'\')"><i class="fa fa-file"></i> Cetak</button>
					<button class="btn btn-xs btn-danger"  onclick="hapus_kas(\''.$rowi->no_pembelian.'\')"><i class="fa fa-trash"></i></button>
				';
			}
			else if($updated == 1 && $deleted == 0){
				$row[] = '
				<button class="btn btn-xs btn-success" onclick="cetak(\''.$rowi->no_pembelian.'\')"><i class="fa fa-file"></i> Cetak</button>
					<button class="btn btn-xs btn-info" onclick="edit(\''.$rowi->no_pembelian.'\')"><i class="fa fa-edit"></i></button>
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
		$no_pembelian	= $this->input->post("no_pembelian");
		$query			= $this->db->query("
			select a.* from transaksi_detail a
			where no_pembelian='$no_pembelian'
		");
		$data 			= array();
		$no 			= 0;
		foreach ($query->result() as $rowi) {
			$no++;
			$row = array();
			$row[] = $rowi->id_akun_pembelian;
			// $row[] = $rowi->no_pembelian;
			$row[] = $rowi->desc_pesanan;
			$row[] = $rowi->id_barang;
			$row[] = $rowi->qty;
			$row[] = $rowi->harga;
			$row[] = $rowi->discount;
			$row[] = $rowi->pajak;
			$row[] = $rowi->total;
			$row[] = $rowi->id_akun_pajak;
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

	public function delete(){
		$no_pembelian = $this->input->post("id");
		$this->db->query("
			delete a,b from transaksi a left join transaksi_detail b on a.no_pembelian=b.no_pembelian where a.no_pembelian='$no_pembelian'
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

	public function modal_cetak($id = ""){
		$data["id"] = $id;
		$header = $this->db->get_where("transaksi",["no_pembelian"=>$id])->row();
		$data["supplier"] = $this->db->query("select * from perusahaan where id='$header->id_supplier'")->row();
		$data["header"] = $header;
		$data["detail"] = $this->db->get_where("transaksi_detail",["no_pembelian"=>$id])->result();
		$this->load->view('admin/transaksi/transaksi_cetak',$data);
	}

	public function cetak($no_pembelian){
		// $data["ttd_1"]      = $this->db->get_where("rekening",["id"=>$ttd1])->result();
		// $data["ttd_2"]      = $this->db->get_where("rekening",["id"=>$ttd2])->result();
	
		$this->load->view('admin/html/invoice',$data);
	}
	

}

/* End of file Qc.php */
/* Location: ./application/controllers/admin/Qc.php */