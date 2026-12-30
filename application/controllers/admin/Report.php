<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH .'third_party/mpdf/vendor/autoload.php';

class Report extends CI_Controller {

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

	public function cetak(){
		$html = $this->input->post("html",true);
// 		$mpdf = new \Mpdf\Mpdf(['format' => 'Legal']);	
// 		$mpdf->WriteHTML($html);
// 		$mpdf->AddPage('L');
// 		$mpdf->Output("hbl-report.pdf",\Mpdf\Output\Destination::DOWNLOAD);
		echo $html;
		echo '
			<script>
				window.print();
			</script>
		';
	}

	public function cetakQR(){
		$html = $this->input->post("html",false);
		echo $html;
		echo '
			<script>
				window.print();
			</script>
		';
	}
    
	public function cetak2(){
		$html = $this->input->post("html",false);
		header("Content-type: application/vnd-ms-excel");
		header("Content-Disposition: attachment; filename=hbl-Report.xls");
		echo $html;
		echo '
			<script>
				window.print();
			</script>
		';
	}

    
    public function get_kategori_by_id_kapal($id_voyage){
        $scope_sql = $this->response->scope_where_sql($this->role, 'a');
        $list_kategori = $this->db->query("SELECT c.id,c.nama_kategori FROM stpk a left join kat_kendaraan b on a.id_kategori = b.id
                                            inner join kategori c on b.id_kategori =c.id WHERE a.id_voyage = '$id_voyage' $scope_sql group by c.id ORDER BY c.id DESC ");
		$html = '<option value="0">Semua Kategori</option>';
		foreach ($list_kategori->result() as $d) {
			
		    $html .= "<option value='$d->id'>$d->nama_kategori</option>";
		
		}
		echo $html;
    }

	
    public function get_kategori_by_id_kapal2(){
		$tgl_awal = $this->input->get('tgl_awal');
		$tgl_akhir = $this->input->get('tgl_akhir');
		$scope_sql = $this->response->scope_where_sql($this->role, 'a');
        $list_kategori = $this->db->query("SELECT c.id,c.nama_kategori FROM stpk a left join kat_kendaraan b on a.id_kategori = b.id
                                            left join kategori c on b.id_kategori =c.id WHERE a.created_at between '$tgl_awal' and  '$tgl_akhir' $scope_sql group by c.id ORDER BY c.id DESC ");
		$html = '<option value="0">Semua Kategori</option>';
		foreach ($list_kategori->result() as $d) {
			
		    $html .= "<option value='$d->id'>$d->nama_kategori</option>";
		
		}
		echo $html;
    }
    
	public function data_stpk(){
		$data["title"] = $this->appinfo->appname;
		$data["menu"] = "Report";
		$data["submenu"] = "Data STPK";
		$data["otoritas"] = $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$data["kapal"] = $this->db->get("kapal");
		$this->load->view('admin/report/data_stpk', $data, FALSE);
	}

	public function data_rekap_hasil_muatan(){
		$data["title"] = $this->appinfo->appname;
		$data["menu"] = "Keuangan";
		$data["submenu"] = "Data Rekap Muatan";
		$data["otoritas"] = $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$data["kapal"] = $this->db->get("kapal");
		$this->load->view('admin/report/data_rekap_muatan', $data, FALSE);
	}

	public function data_manifest()
	{
		$data["title"] = $this->appinfo->appname;
		$data["menu"] = "Report";
		$data["submenu"] = "Data Manifest";
		$data["otoritas"] = $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$data["kapal"] = $this->db->get("kapal");
		$data["voyage"] = $this->db->get("voyage");   
		$data["id_role"] = $this->role;
		$data["data_scope"] = $this->response->get_role_scope($this->role);
		$data["allowed_dari_ids"] = $this->response->get_scope_wilayah_ids($this->role);
		$this->load->view('admin/report/data_manifest', $data, FALSE);
	}
	
	public function load_voyage()
	{
	    $id_kapal   = $this->input->post("id_kapal");
	    $scope_sql  = $this->response->scope_where_sql($this->role, 'a');
	    $id_voyage  = $this->db->query("select a.id_voyage,concat(no,'-',year(tanggal)) as nama_voyage from stpk a inner join voyage b on a.id_voyage=b.id where a.id_kapal='$id_kapal' $scope_sql group by a.id_voyage order by tanggal desc")->result();
	    echo json_encode($id_voyage);
	}

	public function data_qc(){
		$data["title"]	 	= $this->appinfo->appname;
		$data["menu"] 		= "Report";
		$data["submenu"] 	= "Data QC";
		$data["otoritas"] 	= $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$data["kapal"] 		= $this->db->get("kapal");
		$data["role"] 		= $this->role;
		$this->load->view('admin/report/data_qc', $data, FALSE);
	}

	public function get_lap_det_per_penginput(){
		$role = $this->input->post("role");
		$id_voyage = $this->input->post("id_voyage");
		$tgl_awal = $this->input->post("tgl_awal");
		$id_user = $this->input->post("id_user");
		$tgl_akhir = $this->input->post("tgl_akhir");
		$id_kapal = $this->input->post("id_kapal");
		$title = $this->input->post("title");
		$query_lanjut = "";
		
		if(!empty($tgl_awal)){
		    $where_tgl_awal = "and date(a.created_at) >= '$tgl_awal' ";
		    $where_tgl_awal2 = "and date(c.last_update) >= '$tgl_awal'";
		    
		}
		else{
		    $where_tgl_awal = "";
		    $where_tgl_awal2 = "";
		}
		if(!empty($tgl_akhir)){
		    $where_tgl_akhir = "and date(a.created_at) <= '$tgl_akhir'";
		    $where_tgl_akhir2 = "and date(c.last_update) <= '$tgl_akhir'";
		    
		}
		else{
		    $where_tgl_akhir = "";
		    $where_tgl_akhir2 = "";
		}
		if(!empty($id_voyage)){
		    $where_voyage = "and a.id_voyage = $id_voyage";
		    $where_voyage2 = "and b.id_voyage = $id_voyage";
		    
		}
		else{
		    $where_voyage = "";
		    $where_voyage2 = "";
		}
		if ($role == "2"){
			$query_lanjut = " SELECT a.*,b.nama as orang,
				w.nama as nm_dari, x.nama as nm_tujuan
				FROM stpk a
	            JOIN pengguna b ON a.created_by = b.id_user
	            LEFT JOIN wilayah w ON a.dari=w.id
	            LEFT JOIN wilayah x ON a.tujuan=x.id
				WHERE a.id_kapal = '$id_kapal' $where_tgl_awal $where_tgl_akhir $where_voyage 
				and a.created_by = '$id_user' and a.status in (1,2,3,4,7)
			";
		} else if ($role == "7"){
	        $query_lanjut = " 
	            SELECT a.*,b.nama AS orang,w.nama AS nm_dari, x.nama AS nm_tujuan
                FROM stpk a
                LEFT JOIN det_manifest c ON a.id=c.id_stpk
                LEFT JOIN pengguna b ON c.last_user = b.id_user
                LEFT JOIN wilayah w ON a.dari=w.id
                LEFT JOIN wilayah x ON a.tujuan=x.id
                WHERE a.id_kapal = $id_kapal $where_tgl_awal2 $where_tgl_akhir2 $where_voyage
                AND c.last_user = $id_user AND a.status IN ('2','3','4','7')
			";
		} else if ($role == "4"){
			$query_lanjut = "
    			SELECT 
    				b.*, c. nama as orang,w.nama as nm_dari, x.nama as nm_tujuan
    			FROM log_scan a 
    			LEFT JOIN stpk b ON a.id_stpk=b.id
    			LEFT JOIN pengguna c ON a.id_user = c.id_user
    			LEFT JOIN wilayah w ON a.dari=w.id
                LEFT JOIN wilayah x ON a.tujuan=x.id
    			WHERE b.id_kapal = '$id_kapal' $where_tgl_awal $where_tgl_akhir $where_voyage2
    			and a.last_user = '$id_user'
			";
		}

		$data = $this->db->query($query_lanjut);
		$body = "";
		$i = 1;
		foreach ($data->result() as $d) {
			$body .= '
				<tr>
					<td>'.($i++).'</td>
					<td>'.$d->nomor.'</td>
					<td>'.$d->nm_dari.'</td>
					<td>'.$d->nm_tujuan.'</td>
					<td>'.$d->nama_pengirim.'</td>
					<td>'.$d->nama_penerima.'</td>
					<td>'.$d->nama_jenis.'</td>
					<td>'.$d->merk.'</td>
					<td>'.$d->kategori_kendaraan.'</td>
					<td>'.$d->no_rangka.'</td>
					<td>'.$d->no_mesin.'</td>
					<td>'.$d->no_polisi.'</td>
					<td>'.$d->muatan.'</td>
				</tr>
			';
		}
		$html = '
			<div class="col-sm-12 mb-3">
				<button type="button" onclick="excel_data(\'mantap\')" class="btn btn-success btns-sm">Cetak excel</button>
			</div>
			<div class="col-sm-12" id="mantap">
				<h4 class="text-left">'.$title.'</h4>
				<div class="table-responsive">
				<table class="table table-bordered" style="font-size:13px;">
					<thead>
						<tr>
							<th>No</th>
							<th>No STPK</th>
							<th>Dari</th>
							<th>Tujuan</th>
							<th>Pengirim</th>
							<th>Penerima</th>
							<th>Kendaraan</th>
							<th>Merk</th>
							<th>Kategori</th>
							<th>No rangka</th>
							<th>No mesin</th>
							<th>No polisi</th>
							<th>status</th>
						</tr>
					</thead>
					<tbody>
					'.$body.'
					</tbody>
				</table>
				</div>
			</div>
		';

		echo $html;
	}

	public function get_lap_per_penginput(){
		$role       = $this->input->post("role");
		$id_voyage  = $this->input->post("id_voyage");
		$tgl_awal   = $this->input->post("tgl_awal");
		$tgl_akhir  = $this->input->post("tgl_akhir");
		$id_kapal   = $this->input->post("id_kapal");
		
		if(!empty($id_voyage)){
		    $where_voyage   = "AND a.id_voyage = $id_voyage";
		    $where_voyage2  = "AND b.id_voyage = $id_voyage";
		}
		else{
		    $where_voyage   = "";
		    $where_voyage2  = "";
		}
		
		if(!empty($tgl_awal)){
		    $where_tgl_awal   = "AND date(a.created_at) >= '$tgl_awal'";
		    $where_tgl_awal2  = "AND date(a.last_update) >= '$tgl_awal'";
		}
		else{
		    $where_tgl_awal   = "";
		    $where_tgl_awal2  = "";
		}
		
		if(!empty($tgl_akhir)){
		    $where_tgl_akhir    = "AND date(a.created_at) <= '$tgl_akhir'";
		    $where_tgl_akhir2   = "AND date(a.last_update) <= '$tgl_akhir'";
		}
		else{
		    $where_tgl_akhir    = "";
		    $where_tgl_akhir2   = "";
		}
		
		$data       = null;
		$title      = "";
		$kapal      = "Kapal : ".$this->db->get_where("kapal",["id"=>$id_kapal])->row("nama");
		$tgl        =  "Tanggal : $tgl_awal <i>s/d</i> $tgl_akhir";
		$query_lanjut = "";
		if ($role == "2"){
			$title = "Rekapitulasi Data Inputan Reception";
			$data = $this->db->query("SELECT
				b.nama,b.id_user,
				count(a.id) as jumlah,
				format(sum(a.harga),0) as harga
				FROM stpk a
	            LEFT JOIN pengguna b ON a.created_by = b.id_user
				WHERE a.status in (1,2,3,4,7) $where_tgl_awal $where_tgl_akhir $where_voyage and a.id_kapal = $id_kapal
				GROUP BY a.created_by
			")->result();
		} else if ($role == "7"){
			$title = "Rekapitulasi Data Scan Tally";
			$data = $this->db->query("SELECT 
				c.nama,c.id_user,
				count(a.id) as jumlah,
				format(sum(b.harga),0) as harga
			FROM det_manifest a 
			LEFT JOIN stpk b ON a.id_stpk=b.id
			LEFT JOIN pengguna c ON a.last_user = c.id_user
			WHERE a.status in (1,2,3,4,7) $where_voyage2 $where_tgl_awal2 $where_tgl_akhir2 and b.id_kapal = $id_kapal
			GROUP BY a.last_user
			")->result();
		} else if ($role == "4"){
			$title = "Rekapitulasi Data Scan Quality Control";
			$data = $this->db->query("SELECT 
				c.nama,c.id_user,
				count(a.id) as jumlah,
				format(sum(b.harga),0) as harga
			FROM log_scan a 
			LEFT JOIN stpk b ON a.id_stpk=b.id
			LEFT JOIN pengguna c ON a.id_user = c.id_user
			WHERE a.status in (1,2,3,4,7) $where_voyage2 $where_tgl_awal $where_tgl_akhir and b.id_kapal = $id_kapal
			GROUP BY a.id_user")->result();
		}
		if($data != null && count($data) > 0){
			$html_opsi = '
			<h4>'.$title.'</h4>
			<ul class="list-group">';
			$lap = '';
			$jumlah=0;
			$i=1;
			foreach($data as $x){
			    $jumlah= $jumlah + $x->jumlah;
				$lap .= '
					<tr>
						<td align="center">'.($i++).'</td>
						<td>'.$x->nama.'</td>
						<td align="center">'.$x->jumlah.'</td>
					</tr>
				';
				$html_opsi .= '<li class="list-group-item d-flex justify-content-between align-items-center">
				    '.$x->nama.'
				    <button style="cursor:pointer;" class="btn btn-info btn-sm" query="'.$query_lanjut.'" onclick="get_detail(this,\''.$role.'\',\''.$x->id_user.'\',\''.$title.' oleh '.$x->nama.'\',\''.$id_voyage.'\',\''.$tgl_awal.'\',\''.$tgl_akhir.'\',\''.$id_kapal.'\')">'.$x->jumlah.'</button>
				  </li>';
			}
			$html_opsi .= '</ul>';

			echo "
				<div class='col-12 mb-4' style='border-top:1px solid #aaa;'>
				</div>
				<div class='col-md-6'>".$html_opsi."</div>
				<div class='col-md-6'>
					<button type='button' class='btn btn-sm btn-success mb-2' onclick='excel_data(\'listumum\')'>Cetak Excel</button>
					<div style='border:1px solid #777;padding:10px;font-size:14px;' id='listumum'>
						<b>".$title."<br>".$kapal."<br>".$tgl."</b>
						<table border='1' style='min-width:300px;' class='mt-2' cellpadding='5' cellspacing='0'>
							<tr>
								<th align='center'>No</th>
								<th>Nama</th>
								<td align='center'><b>Jumlah</b></td>
							</tr>
							".$lap."
							<tr>
							   <td colspan='2' align='right'><b>Total</b></td> 
							   <td align='center'><b>$jumlah</b></td> 
							<tr>
						</table>
					</div>
				</div>
			";

		}
	}

	function lap_penginput(){
		$data["title"] = $this->appinfo->appname;
		$data["menu"] = "Report";
		$data["submenu"] = "Laporan by Penginput";
		$data["otoritas"] = $this->db_model->get_role_name($this->role);
		$data["breadcrumb"] = ["Admin",$data["menu"],$data["submenu"]];
		$data["kapal"] = $this->db->get("kapal");
		$this->load->view('admin/report/data_perpenginput', $data, FALSE);
	}

	// ========================================


	function html_list_manifest($id_kapal){
		$data = $this->db->query("
			SELECT a.id, b.nama as kapal, c.nama as dari, d.nama as tujuan FROM manifest a
			LEFT JOIN kapal b ON a.id_kapal=b.id
			LEFT JOIN wilayah c ON a.dari = c.id
			LEFT JOIN wilayah d ON a.tujuan = d.id
			WHERE a.id_kapal = '$id_kapal'
		");
		$html = '';
		foreach ($data->result() as $d) {
			$html .= '<option value="'.$d->id.'"> dari '. $d->dari.' ke ' . $d->tujuan .'</option>';
		}
		echo $html;
	}

	// ========================================

	function lap_qc(){
		$id_kapal = $this->input->post("id_kapal");
		$tgl_awal = $this->input->post("tgl_awal");
		$status = $this->input->post("status");
		$tgl_akhir = $this->input->post("tgl_akhir");
		$report = $this->input->post("report");
		$kirim["ship"] = $this->db->get_where("kapal",["id"=>$id_kapal])->row("nama");
		if ($status == "1"){
			$kirim["status"] = "Penumpukan Awal";
		} else if ($status == "2"){
			$kirim["status"] = "Di Kapal";
		} else {
			$kirim["status"] = "Penumpukan Tujuan";
		}
		if ($report == "detail"){
			$query = $this->db->query("
				SELECT
					a.id,
					a.nomor, a.nama_pengirim, a.nama_penerima,
					b.singkatan as kategori, a.warna, a.no_mesin,
					a.no_rangka, if(a.merk='',b.nama,a.merk) as merk, a.no_polisi, a.harga, a.muatan as keterangan
				FROM log_scan c
				JOIN stpk a ON c.id_stpk=a.id
				JOIN kat_kendaraan b ON a.id_kategori = b.id
				WHERE c.status = '$status' AND a.id_kapal = '$id_kapal'
				and date(a.created_at) >= '$tgl_awal' and date(a.created_at) <= '$tgl_akhir'
			");
			$kirim["data"] = $query->result();
			$kirim["role"] = $this->role;
			$this->load->view('admin/pdf/lap_detail_qc',$kirim, FALSE);
		}
	}


		function lap_manifest(){
		$jns        	= $this->input->post("jns_lap");
		$id_kapal   	= $this->input->post("id_kapal");
		$tgl_awal   	= $this->input->post("tgl_awal");
		$tgl_akhir  	= $this->input->post("tgl_akhir");
		$ekspedisi   	= $this->input->post("ekspedisi");
		$id_dari  	    = $this->input->post("id_dari");
		$id_tujuan  	= $this->input->post("id_tujuan");
		$id_voyage  	= $this->input->post("id_voyage");
		$id_kategori	= $this->input->post("id_kategori");
		$stat_harga 	= $this->input->post("harga");
		$stat_service	= $this->input->post("service");
		$report     	= $this->input->post("report");
	    $filter_service = $this->input->post("filter_service");
	    $type_lap       = $this->input->post("type_lap");

        $where_status = "";
        if ($type_lap  == "STPK"){
            $where_status = "a.status in (1,2,3,4,7)";
        }else if ($type_lap  == "MANIFEST"){
            $where_status = "a.status in (2,3,4,7)";
        }
        
        
       $where_ekspedisi = "";
        if (!empty($ekspedisi) || $ekspedisi != 0){
            $where_ekspedisi = "and a.id_ekspedisi = '$ekspedisi'";
        }else {
            $where_ekspedisi = "";
        }

		$where_tgl = "";
		if (!empty($tgl_awal) && !empty($tgl_akhir)){
            $where_tgl  = "and date(a.created_at) >= '$tgl_awal' and date(a.created_at) <= '$tgl_akhir'";
            $tgl_voyage = $this->tanggal_format_indonesia($tgl_awal);
        }else {
            $where_tgl  = "";
            $tgl_voyage = "-";
        }
        $where_kategori = "";
        if (!empty($id_kategori) || $id_kategori != 0){
            $where_kategori = "and c.id = $id_kategori";
        }else {
            $where_kategori = "";
        }
        
        if(!empty($id_voyage) || $id_voyage!=0){
            $where_voyage   = "and a.id_voyage=$id_voyage";
            $tgl_voyage     = $this->tanggal_format_indonesia($this->db->query("select tanggal2 from voyage where id=$id_voyage")->row("tanggal2"));
        }
        else{
            $where_voyage   = "";
            $tgl_voyage     = "-";
        }
        
        $where_dari = "";
        if($id_dari==8 || $id_dari==9){
            $where_dari = "and a.dari in(8,9)";
            $nm_dari  = $this->db->get_where("wilayah",["id"=>$id_dari])->row("nama");
        }
        else if(empty($id_dari) || $id_dari == 0){
            $where_dari = "";
            $nm_dari    = "ALL";
        }
        else{
            $where_dari = "and a.dari = $id_dari";
            $nm_dari    = $this->db->get_where("wilayah",["id"=>$id_dari])->row("nama");
        }

        $data_scope = $this->response->get_role_scope($this->role);
        $scope_sql  = $this->response->scope_where_sql($this->role, 'a');
        if ($scope_sql !== ''){
            $where_dari .= $scope_sql;
            $scope_label = $this->response->get_scope_label($data_scope);
            if ($nm_dari === "ALL"){
                $nm_dari = "ALL (" . $scope_label . ")";
            } else if (!$this->response->is_stpk_allowed_for_role($this->role, $id_dari)){
                $nm_dari = $scope_label . " (Asal di luar akses)";
            }
        }
        
        $where_tujuan = "";
        if($id_tujuan==8 || $id_tujuan==9){
            $where_tujuan = "and a.tujuan in(8,9)";
            $nm_tujuan      = $this->db->get_where("wilayah",["id"=>$id_tujuan])->row("nama");
        }
        else if(empty($id_tujuan) || $id_tujuan == 0){
            $where_tujuan   = "";
            $nm_tujuan      = "ALL";
        }
        else{
            $where_tujuan   = "and a.tujuan = $id_tujuan";
            $nm_tujuan      = $this->db->get_where("wilayah",["id"=>$id_tujuan])->row("nama");
        }
        
        $where_service = "";
        if(!empty($filter_service) || $filter_service != 0){
            $where_service = "and a.service = '$filter_service'";
        }
        else{
            $where_service = "";
        }
        
		$ship = "";
		$where_kapal = "";
		if ($id_kapal != 0){
			$where_kapal = "and id_kapal = '$id_kapal' ";
			$ship .= $this->db->get_where("kapal",["id"=>$id_kapal])->row("nama");
		} else {
			$x_ship = $this->db->get("kapal");
			foreach ($x_ship->result() as $s) {
				if ($ship != ""){
					$ship .= ", ";
				}
				$ship .= $s->nama;
			}
		}

		$kirim["ship"] = $ship;

		if ($jns == "detail"){
				$kirim["tujuan"] = "Semua";
			if ($id_tujuan != '0'){
				$kirim["tujuan"] = $this->db->get_where("wilayah",["id"=>$id_tujuan])->row("nama");
			}
			$query = $this->db->query("
				SELECT 
					a.nomor, a.nama_pengirim, a.nama_penerima,
					c.singkatan as kategori, a.warna, a.no_mesin, a.id_kategori,
					a.no_rangka,a.service, a.merk, a.no_polisi, a.muatan,
					CASE
						WHEN (a.realisasi IS NULL or a.realisasi = 0)
						THEN a.harga*a.unit
						WHEN (a.realisasi IS NOT NULL and a.realisasi > 0)
						THEN a.realisasi*a.unit
						ELSE 0 
					END as harga
				FROM stpk a
				LEFT JOIN kat_kendaraan b ON a.id_kategori = b.id
				LEFT JOIN kategori c ON b.id_kategori = c.id
				WHERE $where_status $where_tgl $where_voyage $where_kategori $where_pengirim $where_dari $where_tujuan $where_service 
				order by a.id_kapal asc,a.nama_pengirim asc,a.service asc
			")->result();
			$kirim["stat_harga"]	= $stat_harga;
			$kirim["stat_service"]	= $stat_service;
			$kirim["data"] 			= $query;
			$kirim["awal"] 			= $tgl_awal;
			$kirim["akhir"] 		= $tgl_akhir;
			$kirim["role"]			= $this->role;
			$this->load->view('admin/pdf/lap_detail_manifest', $kirim, FALSE);
		}
		
		else if($jns == "detail_kategori"){

            $query = $this->db->query("
		    SELECT id_kapal,id_voyage,c.id as id_kategori,tujuan FROM stpk a
				 LEFT JOIN kat_kendaraan b ON a.id_kategori = b.id
                 LEFT JOIN kategori c ON b.id_kategori = c.id
                 LEFT JOIN ekspedisi d ON a.id_ekspedisi = d.id  
				WHERE $where_status  $where_voyage $where_tgl $where_kategori $where_ekspedisi $where_dari $where_tujuan $where_service 
				group by c.id  ORDER BY c.singkatan ASC
			")->result();
			
			$kirim["tgl_voyage"] = $tgl_voyage;
			$kirim["nm_dari"] = $nm_dari;
			$kirim["nm_tujuan"] = $nm_tujuan;
			$kirim["data"] = $query;
			$kirim["stat_harga"]	= $stat_harga;
			$kirim["stat_service"]	= $stat_service;
			$kirim['where_ekspedisi'] = $where_ekspedisi;
			$kirim['where_status'] = $where_status;
			$kirim['where_dari'] = $where_dari;
			$kirim['where_tujuan'] = $where_tujuan;
			$kirim['where_tgl'] = $where_tgl;
			$kirim['where_voyage'] = $where_voyage;
			$kirim['where_service'] = $where_service;
			$kirim['where_kapal'] = $where_kapal;
		    $kirim["awal"] = $tgl_awal;
			$kirim["akhir"] = $tgl_akhir;
			$kirim["role"]	= $this->role;
			$this->load->view('admin/pdf/lap_detail_kategori_manifest', $kirim, FALSE);
		}
		
		else if ($jns == "rekap") {
			$kirim["tujuan"] = "ALL";
			if ($id_tujuan != '0'){
				$kirim["tujuan"] = $this->db->get_where("wilayah",["id"=>$id_tujuan])->row("nama");
			}
			$by_kategori = $this->db->query("
				SELECT
				c.singkatan as singkatan,
				sum(a.unit) as jum,
				format(sum(a.harga),0) as harga
				FROM stpk a
				LEFT JOIN kat_kendaraan b ON a.id_kategori = b.id
				left join kategori c on b.id_kategori=c.id
				WHERE $where_status  $where_kapal $where_voyage $where_ekspedisi $where_tgl $where_kategori $where_dari $where_tujuan $where_service
				GROUP BY c.id order by c.id asc
			")->result();

			$kirim["total"] = $this->db->query("SELECT a.id FROM stpk a WHERE $where_status $where_ekspedisi $where_kapal $where_voyage $where_tgl $where_kategori $where_dari $where_tujuan $where_service")->num_rows();
			$kirim["by_kategori"] = $by_kategori;
			$kirim["awal"] = $tgl_awal;
			$kirim["akhir"] = $tgl_akhir;
			$this->load->view('admin/pdf/lap_rekap_manifest', $kirim, FALSE);
		}
	}
	
    function getBulan($bln)
    {
        switch ($bln) {
            case  1:
                return  "Januari";
                break;
            case  2:
                return  "Februari";
                break;
            case  3:
                return  "Maret";
                break;
            case  4:
                return  "April";
                break;
            case  5:
                return  "Mei";
                break;
            case  6:
                return  "Juni";
                break;
            case  7:
                return  "Juli";
                break;
            case  8:
                return  "Agustus";
                break;
            case  9:
                return  "September";
                break;
            case  10:
                return  "Oktober";
                break;
            case  11:
                return  "November";
                break;
            case  12:
                return  "Desember";
                break;
        }
    }
    
    function  tanggal_format_indonesia($tgl)
    {

        $tanggal  = explode('-', $tgl);
        $bulan  = $this->getBulan($tanggal[1]);
        $tahun  =  $tanggal[0];
        return  $tanggal[2] . ' ' . $bulan . ' ' . $tahun;
    }
    
	function lap_stpk(){
		$jns        = $this->input->post("jns_lap");
		$id_kapal   = $this->input->post("id_kapal");
		$tgl_awal   = $this->input->post("tgl_awal");
		$tgl_akhir  = $this->input->post("tgl_akhir");
		$pengirim   = $this->input->post("nama_pengirim");
		$id_tujuan  = $this->input->post("id_tujuan");
		$id_voyage  = $this->input->post("id_voyage");
		$id_kategori= $this->input->post("id_kategori");
		$report     = $this->input->post("report");

        $where_pengirim = "";
        if (!empty($pengirim) || $pengirim != 0){
            $where_pengirim = "and a.nama_pengirim = '$pengirim'";
        }else {
            $where_pengirim = "";
        }

		$where_tgl = "";
		if (!empty($tgl_awal) && !empty($tgl_akhir)){
            $where_tgl = "and date(a.created_at) >= '$tgl_awal' and date(a.created_at) <= '$tgl_akhir'";
        }else {
            $where_tgl = "";
        }
        $where_kategori = "";
        if (!empty($id_kategori) || $id_kategori != 0){
            $where_kategori = "and c.id = $id_kategori";
        }else {
            $where_kategori = "";
        }
        
        if(!empty($id_voyage) || $id_voyage!=0){
            $where_voyage = "and a.id_voyage=$id_voyage";
        }
        else{
            $where_voyage = "";
        }
        $where_tujuan = "";
        if(!empty($id_tujuan) || $id_tujuan != 0){
            $where_tujuan = "and a.tujuan = $id_tujuan";
        }
        else{
            $where_tujuan = "";
        }
        
		$statusnya = "status IN (1,2,3,4,7)";
		if (isset($_POST["cancel"]) && $_POST["cancel"] == "on"){
			$statusnya = "status = 5 OR status = 6";
		}

		$ship = "";
		$where_kapal = "";
		if ($id_kapal != 0){
			$where_kapal = "and id_kapal = '$id_kapal' ";
			$ship .= $this->db->get_where("kapal",["id"=>$id_kapal])->row("nama");
		} else {
			$x_ship = $this->db->get("kapal");
			foreach ($x_ship->result() as $s) {
				if ($ship != ""){
					$ship .= ", ";
				}
				$ship .= $s->nama;
			}
		}

		$kirim["ship"] = $ship;

		if ($jns == "detail"){

			$query = $this->db->query("
				SELECT 
					a.nomor, a.nama_pengirim, a.nama_penerima,
					c.singkatan as kategori, a.warna, a.no_mesin,
					a.no_rangka, a.merk, a.no_polisi, a.harga, a.muatan
				FROM stpk a
				LEFT JOIN kat_kendaraan b ON a.id_kategori = b.id
				LEFT JOIN kategori c ON b.id_kategori = c.id
				WHERE $statusnya $where_tgl $where_voyage $where_kapal $where_kategori $where_pengirim $where_tujuan
			")->result();
			$kirim["data"] = $query;
			$kirim["awal"] = $tgl_awal;
			$kirim["akhir"] = $tgl_akhir;
			$kirim["role"]	= $this->role;
			$this->load->view('admin/pdf/lap_detail_stpk', $kirim, FALSE);
		}
		
		else if($jns == "detail_kategori"){
		    $query = $this->db->query("
		    SELECT id_kapal,id_voyage,c.id as id_kategori,tujuan FROM stpk a
				LEFT JOIN kat_kendaraan b ON a.id_kategori = b.id
                LEFT JOIN kategori c ON b.id_kategori = c.id  
				WHERE a.status (1,2,3,4,7) $where_kapal $where_voyage $where_tgl $where_kategori $where_pengirim $where_tujuan group by c.id  ORDER BY c.singkatan ASC
			")->result();
			
			$kirim["data"] = $query;
			$kirim['where_pengirim'] = $where_pengirim;
			$kirim['where_tujuan'] = $where_tujuan;
			$kirim['where_tgl'] = $where_tgl;
			$kirim['where_voyage'] = $where_voyage;
			$kirim['where_kapal'] = $where_kapal;
		    $kirim["awal"] = $tgl_awal;
			$kirim["akhir"] = $tgl_akhir;
			$kirim["role"]	= $this->role;
			$this->load->view('admin/pdf/lap_detail_kategori_stpk', $kirim, FALSE);
		}
		
		else if ($jns == "rekap") {

	        $kirim["tujuan"] = "ALL";
			if ($id_tujuan != '0'){
				$kirim["tujuan"] = $this->db->get_where("wilayah",["id"=>$id_tujuan])->row("nama");
			}
			$by_kategori = $this->db->query("
				SELECT
				c.singkatan as kategori,
				sum(a.unit) as jumlah,
				format(sum(a.harga),0) as harga
				FROM stpk a
				LEFT JOIN kat_kendaraan b ON a.id_kategori = b.id
				left join kategori c on b.id_kategori=c.id
				WHERE $statusnya  $where_kapal $where_voyage $where_tgl $where_kategori $where_pengirim $where_tujuan
				GROUP BY c.id order by c.id asc
			")->result();
			
				$kirim["by_service"] = $this->db->query("
				SELECT
				a.service,
				sum(a.unit) as jumlah,
				format(sum(a.harga),0) as harga
				FROM stpk a
				WHERE $statusnya $where_kapal $where_voyage $where_tgl $where_kategori $where_pengirim $where_tujuan
				GROUP BY service
			")->result();

			$kirim["total"] = $this->db->query("SELECT sum(a.unit) as total FROM stpk a WHERE $statusnya $where_kapal $where_voyage $where_tgl $where_kategori $where_pengirim $where_tujuan")->row("total");
			$kirim["by_kategori"] = $by_kategori;
			$kirim["awal"] = $tgl_awal;
			$kirim["akhir"] = $tgl_akhir;
			$this->load->view('admin/pdf/lap_rekap_stpk', $kirim, FALSE);
		}
	}

	function lap_rekap_muatan(){
		$jns        	= $this->input->post("jns_lap");
		$id_kapal   	= $this->input->post("id_kapal");
		$tgl_awal   	= $this->input->post("tgl_awal");
		$tgl_akhir  	= $this->input->post("tgl_akhir");
		$id_ekspedisi   = $this->input->post("id_ekspedisi");
		$id_dari  	    = $this->input->post("id_dari");
		$id_tujuan  	= $this->input->post("id_tujuan");
		$id_voyage  	= $this->input->post("id_voyage");
		$id_kategori	= $this->input->post("id_kategori");
		$stat_harga 	= $this->input->post("harga");
		$report     	= $this->input->post("report");

        $where_ekspedisi = "";
        if (!empty($id_ekspedisi) || $id_ekspedisi != 0){
            $where_ekspedisi = "and a.id_ekspedisi = '$id_ekspedisi'";
        }else {
            $where_ekspedisi = "";
        }

		$where_tgl = "";
		if (!empty($tgl_awal) && !empty($tgl_akhir)){
            $where_tgl = "and date(a.created_at) >= '$tgl_awal' and date(a.created_at) <= '$tgl_akhir'";
        }else {
            $where_tgl = "";
        }
        $where_kategori = "";
        if (!empty($id_kategori) || $id_kategori != 0){
            $where_kategori = "and c.id = $id_kategori";
        }else {
            $where_kategori = "";
        }
        
        if(!empty($id_voyage) || $id_voyage!=0){
            $where_voyage = "and a.id_voyage=$id_voyage";
        }
        else{
            $where_voyage = "";
        }
        $where_tujuan = "";
        $where_tujuan_invoice = "";
        if($id_tujuan==8 || $id_tujuan==9){
             $where_tujuan = "and a.tujuan in (8,9)";
             $where_tujuan_invoice = "and a.id_tujuan in (8,9)";
             $nama_tujuan = "JAKARTA";
        }
        else if(empty($id_tujuan) || $id_tujuan == 0){
            $where_tujuan = "";
            $where_tujuan_invoice = "";
            $nama_tujuan = "ALL";
        }
        else{
            $where_tujuan = "and a.tujuan = $id_tujuan";
             $where_tujuan_invoice = "and a.id_tujuan in ($id_tujuan)";
             $nama_tujuan = $this->db->query("select nama from wilayah where id=$id_tujuan")->row("nama");
        }
        
        $where_dari = "";
        $where_dari_invoice = "";
        if($id_dari==8 || $id_dari==9){
             $where_dari = "and a.dari in (8,9)";
             $where_dari_invoice = "and a.id_dari in (8,9)";
             $nama_dari = "JAKARTA";
        }
        else if(empty($id_dari) || $id_dari == 0){
            $where_dari = "";
            $where_dari_invoice = "";
            $nama_dari = "ALL";
        }
        else{
            $where_dari = "and a.dari = $id_dari";
            $where_dari_invoice = "and a.id_dari in ($id_dari)";
            $nama_dari = $this->db->query("select nama from wilayah where id=$id_dari")->row("nama");
        }
		$statusnya = "status in (2,3,4,7)";
		if (isset($_POST["cancel"]) && $_POST["cancel"] == "on"){
			$statusnya = "status = 5 OR status = 6";
		}

		$ship = "";
		$where_kapal = "";
		if ($id_kapal != 0){
			$where_kapal = "and id_kapal = '$id_kapal' ";
			$ship .= $this->db->get_where("kapal",["id"=>$id_kapal])->row("nama");
		} else {
			$x_ship = $this->db->get("kapal");
			foreach ($x_ship->result() as $s) {
				if ($ship != ""){
					$ship .= ", ";
				}
				$ship .= $s->nama;
			}
		}

		$kirim["ship"] = $ship;

		if ($jns == "rekap"){
			$kirim["tujuan"] = "ALL";
			if ($id_tujuan != '0'){
				$kirim["tujuan"] = $this->db->get_where("wilayah",["id"=>$id_tujuan])->row("nama");
			}

					$query = $this->db->query("
				SELECT * FROM(
				    select id_ekspedisi,nomor,nama_ekspedisi,nama_penerima,
				    sum(unit) as unit,kategori, warna, no_mesin,no_rangka,service, 
					merk, no_polisi, keterangan,muatan,harga as harga, sum(total) as total  
					from(
    					SELECT a.id_ekspedisi,a.nomor, d.nama_ekspedisi, a.nama_penerima,
    					a.unit, c.singkatan AS kategori, a.warna, a.no_mesin, a.no_rangka,a.service, 
    					if(a.merk='',CONCAT(b.nama,' ',if(a.muatan=1,'(Bermuatan)','')),CONCAT(if(b.nama='Lainnya',CONCAT('(',a.merk,')'),a.merk),' ',if(a.muatan=1,'(Bermuatan)',''))) AS merk, 
    					if(a.unit>1,'PROFIT',a.no_polisi) as no_polisi, a.keterangan,a.muatan,
    					CASE WHEN (a.realisasi IS NULL) THEN IFNULL(a.harga,0) 
                    	WHEN (a.realisasi IS NOT NULL) THEN IFNULL(a.realisasi,0) ELSE 0 END AS harga, 
                    	CASE WHEN (a.realisasi IS NULL) THEN IFNULL(a.harga,0)*IFNULL(a.unit,0)
                    	WHEN (a.realisasi IS NOT NULL) THEN IFNULL(a.realisasi,0)*IFNULL(a.unit,0) ELSE 0 END AS total  
    					FROM stpk a 
    					LEFT JOIN kat_kendaraan b ON a.id_kategori = b.id 
    					LEFT JOIN kategori c ON b.id_kategori = c.id 
    					LEFT JOIN ekspedisi d on a.id_ekspedisi = d.id
    					WHERE $statusnya $where_tgl $where_voyage $where_kapal $where_kategori $where_ekspedisi $where_dari $where_tujuan
    				)x group by id_ekspedisi,merk,no_polisi,muatan	
					
					
					UNION ALL
					SELECT id_ekspedisi,nomor, nama_ekspedisi,nama_penerima,SUM(unit) AS unit,'' askategori,warna,no_mesin,no_rangka,service, 
    				merk,no_polisi,keterangan,muatan, harga as harga,sum(total) as total
    				from(
    					SELECT a.id_ekspedisi,'' AS nomor, d.nama_ekspedisi, '' AS nama_penerima,unit AS unit, '' AS kategori, '' AS warna, '' AS no_mesin, '' AS no_rangka,'' AS service, 
    					'' AS  merk, '' AS no_polisi, 'total' AS keterangan,a.muatan, 
    					CASE WHEN (a.realisasi IS NULL) THEN IFNULL(a.harga,0) 
                    	WHEN (a.realisasi IS NOT NULL) THEN IFNULL(a.realisasi,0) ELSE 0 END AS harga, 
                    	CASE WHEN (a.realisasi IS NULL) THEN IFNULL(a.harga,0)*IFNULL(a.unit,0)
                    	WHEN (a.realisasi IS NOT NULL) THEN IFNULL(a.realisasi,0)*IFNULL(a.unit,0) ELSE 0 END AS total 
    					FROM stpk a 
    					LEFT JOIN kat_kendaraan b ON a.id_kategori = b.id 
    					LEFT JOIN kategori c ON b.id_kategori = c.id 
    					LEFT JOIN ekspedisi d on a.id_ekspedisi = d.id
    					WHERE $statusnya $where_tgl $where_voyage $where_kapal $where_kategori $where_ekspedisi $where_dari $where_tujuan 
    				)t	GROUP BY id_ekspedisi
				)X 
				ORDER BY nama_ekspedisi,total ASC
				
			")->result();
			$query2 = $this->db->query("
				select ifnull(sum(unit),0) as unit,ifnull(sum(unit_kargo),0) as unit_kargo,
				ifnull(sum(total_unit),0) as total_unit ,ifnull(sum(total_kargo),0) as total_kargo,ifnull(sum(total),0) as total 
				from(
					SELECT 
					    ifnull(sum(
                    	CASE 
                    	    WHEN (a.realisasi IS NULL) THEN a.harga*a.unit
                    	    WHEN (a.realisasi IS NOT NULL) THEN a.realisasi*a.unit 
                	        ELSE 0 
                	    END ),0) AS total,
                	    ifnull(sum(
                	    CASE 
                    	    WHEN (a.realisasi IS NULL) THEN a.harga * a.unit
                    	    WHEN (a.realisasi IS NOT NULL) THEN a.realisasi * a.unit
                	        ELSE 0 
                	    END ),0) AS total_unit,
                	    0 AS total_kargo,
                	    sum(unit) as unit,0 as unit_kargo
					FROM stpk a 
					LEFT JOIN kat_kendaraan b ON a.id_kategori = b.id 
					LEFT JOIN kategori c ON b.id_kategori = c.id 
					LEFT JOIN ekspedisi d on a.id_ekspedisi = d.id
					WHERE $statusnya $where_tgl $where_voyage $where_kapal $where_kategori $where_ekspedisi $where_dari $where_tujuan
					UNION ALL
					SELECT 
					    ifnull(sum(
                    	CASE 
                    	    WHEN (a.realisasi IS NULL) THEN a.harga * a.unit
                    	    WHEN (a.realisasi IS NOT NULL) THEN a.realisasi * a.unit
                	        ELSE 0 
                	    END ),0) AS total,
                	    ifnull(sum(
                	    CASE 
                    	    WHEN (a.realisasi IS NULL) THEN a.harga * a.unit
                    	    WHEN (a.realisasi IS NOT NULL) THEN a.realisasi * a.unit 
                	        ELSE 0 
                	    END ),0) AS total_kargo,
                	    0 AS total_unit,
                	    0 as unit,sum(unit) as unit_kargo
					FROM stpk a 
					LEFT JOIN kat_kendaraan b ON a.id_kategori = b.id 
					LEFT JOIN kategori c ON b.id_kategori = c.id 
					LEFT JOIN ekspedisi d on a.id_ekspedisi = d.id
					WHERE $statusnya $where_tgl $where_voyage $where_kapal $where_ekspedisi $where_dari $where_tujuan and c.id=17
				)x
				
			");
			
			$queryx = $this->db->query("select no,date_format(tanggal2,'%d-%M-%Y') as tgl from voyage where id=$id_voyage");
			
			$kirim['tgl_voyage']    = $queryx->row("tgl");
			$kirim['nm_voyage']     = $queryx->row("no");
			$kirim['total'] 		= $query2->row("total");
			$kirim['total_unit']    = $query2->row("total_unit");
			$kirim['total_kargo']   = $query2->row("total_kargo");
			$kirim['unit'] 			= $query2->row("unit");
			$kirim['unit_kargo']    = $query2->row("unit_kargo");
			$kirim["stat_harga"]	= $stat_harga;
			$kirim["data"] 			= $query;
			$kirim["awal"] 			= $tgl_awal;
			$kirim["akhir"] 		= $tgl_akhir;
			$kirim['where_tujuan']  = $where_tujuan_invoice;
			$kirim['where_dari']    = $where_dari_invoice;
			$kirim["role"]			= $this->role;
			$kirim["id_voyage"]		= $id_voyage;
			$kirim["id_dari"]		= $id_dari;
			$kirim["id_tujuan"]		= $id_tujuan;
			$kirim["nama_dari"]		= $nama_dari;
			$kirim["nama_tujuan"]   = $nama_tujuan;
			$this->load->view('admin/pdf/lap_rekap_muatan', $kirim, FALSE);
		}
		
	}




}

/* End of file Report.php */
/* Location: ./application/controllers/admin/Report.php */