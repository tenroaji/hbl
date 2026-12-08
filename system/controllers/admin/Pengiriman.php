<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH .'third_party/mpdf/vendor/autoload.php';

class Pengiriman extends CI_Controller {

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
		$data["title"] = $this->appinfo->appname;
		$data["menu"] = "Pengiriman Kargos";
		$data["submenu"] = "";
		$data["otoritas"] = $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"]];

		$data["kapals"] = $this->db->get("kapal");
		$data["wilayah"] = $this->db->get("wilayah");
		$this->load->view('admin/pengiriman', $data, FALSE);
	}

	public function form_barang(){
		$aksi_pengiriman = $this->input->post("aksi_pengiriman");
		$id_barang = $this->input->post("id_barang");
		$id_pengiriman = $this->input->post("id_pengiriman");
		$kirim = [
			"id" => "",
			"nama" => "",
			"jns_pembungkus" => "",
			"satuan" => "",
			"jumlah" => "",
			"id_pengiriman" => $id_pengiriman,
			"harga" => "",
			"berat" => "",
			"aksi_pengiriman" => $aksi_pengiriman
		];
		if ($id_barang != '' && $id_barang != null){
			$tabel = "barang";
			if ($aksi_pengiriman === "ADD"){
				$tabel = "barang_tmp";
			}
			$query = $this->db->get_where($tabel,["id"=>$id_barang]);
			if ($query->num_rows() > 0){
				$kirim = [
					"id" => $query->row("id"),
					"nama" => $query->row("nama"),
					"jns_pembungkus" => $query->row("jns_pembungkus"),
					"satuan" => $query->row("satuan"),
					"jumlah" => $query->row("jumlah"),
					"id_pengiriman" => $id_pengiriman,
					"harga" => $query->row("harga"),
					"berat" => $query->row("berat"),
					"aksi_pengiriman" => $aksi_pengiriman
				];
				if ($aksi_pengiriman === "EDIT"){
					$kirim["id_pengiriman"] = $id_pengiriman;
				}
			}
		}
		$html = $this->load->view('admin/form/barang',$kirim,true);
		echo json_encode(["html"=>$html]);
	}

	function gen_qr($no){
		$data = $this->db->query("
			SELECT b.nama as tujuan,c.nama as dari FROM stpk a
			LEFT JOIN wilayah b ON a.tujuan = b.id
			LEFT JOIN wilayah c ON a.dari = c.id
			WHERE a.nomor = '$no'
		");
		$tujuan = $data->row("tujuan");
		$dari = $data->row("dari");

		echo '
			<div style="text-align:center;">
			<img src="https://api.qrserver.com/v1/create-qr-code/?data='.$no.'&amp;size=94x94"/><br>
				<div style="font-size:19px;">
					'.$dari.' - '.$tujuan.'
				</div>
			</div>
		';
	}

	public function get_pengiriman(){
		$this->load->model('DataTable');
		  $query = $this->db->select("*, date(created_at) as tgl")->from("pengiriman");

	      $column_order = array(null, "created_at","nomor","kota_asal","kota_tujuan","status",null);
	      $column_search = array('nomor'); //set column field database for datatable searchable 
	      $order = array('id' => 'desc'); // default order

	      $list = $this->DataTable->get_datatables($query, $column_order, $column_search, $order);
	      $data = array();
	        $no = $_POST['start'];
	        foreach ($list['result'] as $rowi) {
	        	$status = "";
	        	if ($rowi->status == "2"){
	        		$status = "<span class='text-danger'>Penumpukan Awal</span>";
	        	}

	            $no++;
	            $row = array();
	            $row[] = $no;
	            $row[] = $rowi->tgl;
	            $row[] = $rowi->nomor;
	            $row[] = $this->db->get_where("wilayah",["id"=>$rowi->kota_asal])->row("nama")." (". explode(" ", $rowi->nama_pengirim)[0] .")";
	            $row[] = $this->db->get_where("wilayah",["id"=>$rowi->kota_tujuan])->row("nama")." (". explode(" ", $rowi->nama_penerima)[0] .")";
	            $row[] = $status;
		        $row[] = '
		        	<div class="btn-group">
	                    <button type="button" class="btn btn-xs btn-info btn-flat dropdown-toggle dropdown-icon" data-toggle="dropdown" aria-expanded="false">
	                      Action
	                      <div class="dropdown-menu" style="z-index:9999" role="menu" style="">
	                        <a class="dropdown-item" href="#" onclick="detail_pengiriman(\''.$rowi->id.'\')">Detail</a>
	                        <a class="dropdown-item" href="#" onclick="edit_pengiriman(\''. $rowi->id .'\')">Edit</a>
	                        <a class="dropdown-item" href="#" onclick="cetakInvoice(\''.$rowi->id.'\')">Cetak invoice</a>
	                        <a class="dropdown-item" href="#" onclick="cetak_qr(\''.$rowi->nomor.'\')">Cetak QR</a>
	                        <a class="dropdown-item" href="#" onclick="stp(\''.$rowi->id.'\')">Surat tanda pengiriman</a>
	                        <a class="dropdown-item" href="#" onclick="hapus(\'pengiriman\',\'id\',\''.$rowi->id.'\',\'#mTable\')">Hapus</a>
	                      </div>
	                    </button>
	                  </div>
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

	public function cetak_stp($id){
		$curl = curl_init();
		curl_setopt_array($curl, array(
			CURLOPT_URL => base_url()."api/pengiriman/detail_pengiriman",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "POST",
			CURLOPT_POSTFIELDS => [
			"token" => $this->session->userdata('token'),
			"id" => $id
			],
		));

		$response = curl_exec($curl);

		curl_close($curl);
		$data = json_decode($response);
		$kirim["data"] = $data->data;
		$html = $this->load->view('admin/pdf/stp',$kirim,TRUE);
		$mpdf = new \Mpdf\Mpdf();	
		$mpdf->WriteHTML($html);
		$mpdf->Output();
	}


	public function get_barang(){
		$this->load->model('DataTable');
		$aksi_pengiriman = $this->input->post("aksi_pengiriman");
		$tabel = "barang_tmp";
		if ($aksi_pengiriman === "EDIT"){
		 $tabel = "barang";
		 $this->db->where("id_pengiriman",$this->input->post("id_pengiriman"));
		}
		  $query = $this->db->select("*")->from($tabel);

	      $column_order = array(null, "nama","jns_pembungkus","jumlah",null);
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
	            $row[] = $rowi->berat." KG";
	            $row[] = $rowi->jumlah." ".$rowi->satuan;
	            $row[] = number_format($rowi->harga,0,'.','.');
	            $row[] = number_format($rowi->harga * $rowi->jumlah,0,'.','.');
		        $row[] = '
		        	<button class="btn btn-xs btn-info" type="button"  onclick="editBarang(\''.$rowi->id.'\')"><i class="fa fa-edit"></i></button>
		        	<button class="btn btn-xs btn-danger" type="button"  onclick="hapus(\''.$tabel.'\',\'id\',\''.$rowi->id.'\',\'#tBarang\')"><i class="fa fa-trash"></i></button>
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
	function get_invoice($id = ''){
		if ($id != ''){
			$curl = curl_init();

			curl_setopt_array($curl, array(
			  CURLOPT_URL => base_url()."api/pengiriman/detail_pengiriman",
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_ENCODING => "",
			  CURLOPT_MAXREDIRS => 10,
			  CURLOPT_TIMEOUT => 0,
			  CURLOPT_FOLLOWLOCATION => true,
			  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  CURLOPT_CUSTOMREQUEST => "POST",
			  CURLOPT_POSTFIELDS => [
			  	"token" => $this->session->userdata('token'),
			  	"id" => $id
			  ],
			));

			$response = curl_exec($curl);

			curl_close($curl);
			$data = json_decode($response);
			if ($data->status){
				$kirim["data"] = $data->data;
				$kirim["title"] = $this->appinfo->appname;
				$kirim["user"] = $this->db_model->get_user($this->id_user)->result()[0];
				$this->load->view('admin/html/invoice_pengiriman',$kirim);
			}
		}
	}


}

/* End of file Pengiriman.php */
/* Location: ./application/controllers/admin/Pengiriman.php */