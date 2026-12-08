<?php
	// $kapal = $this->db->get_where("kapal",["id"=>$invoice->id_kapal])->row("nama");
	// $tujuan = $this->db->get_where("wilayah",["id"=>$invoice->id_tujuan])->row("nama");
	// $data = $this->db->get_where("wilayah",["id"=>$invoice->id_dari])->row("nama");
	// $vnomor = $this->db->get_where("voyage",["id"=>$invoice->id_voyage])->row("no");
	// $dc = explode(" ", $invoice->created_at)[0];
	// $dt = explode("-", $dc);
	// $bulan = $dt[1];
	// $thn = substr($dt[0], 2);

	function penyebut($nilai) {
		$nilai = abs($nilai);
		$huruf = array("", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");
		$temp = "";
		if ($nilai < 12) {
			$temp = " ". $huruf[$nilai];
		} else if ($nilai <20) {
			$temp = penyebut($nilai - 10). " Belas";
		} else if ($nilai < 100) {
			$temp = penyebut($nilai/10)." Puluh". penyebut($nilai % 10);
		} else if ($nilai < 200) {
			$temp = " Seratus" . penyebut($nilai - 100);
		} else if ($nilai < 1000) {
			$temp = penyebut($nilai/100) . " Ratus" . penyebut($nilai % 100);
		} else if ($nilai < 2000) {
			$temp = " Seribu" . penyebut($nilai - 1000);
		} else if ($nilai < 1000000) {
			$temp = penyebut($nilai/1000) . " Ribu" . penyebut($nilai % 1000);
		} else if ($nilai < 1000000000) {
			$temp = penyebut($nilai/1000000) . " Juta" . penyebut($nilai % 1000000);
		} else if ($nilai < 1000000000000) {
			$temp = penyebut($nilai/1000000000) . " Milyar" . penyebut(fmod($nilai,1000000000));
		} else if ($nilai < 1000000000000000) {
			$temp = penyebut($nilai/1000000000000) . " Trilyun" . penyebut(fmod($nilai,1000000000000));
		}     
		return $temp;
	}
 
	function terbilang($nilai) {
		if($nilai<0) {
			$hasil = "minus ". trim(penyebut($nilai));
		} else {
			$hasil = trim(penyebut($nilai));
		}     		
		return $hasil;
	}

?>
<div style="border:1px solid #555;font-size: 14px" id="data-lap">
<hr style="border-color: #555;border-width: 2px;">
	<table width="100%" >
		<tr>
		    <td colspan=""  style='font-size:22px'><b>BUKTI <?= $data->nama ?> MASUK</b></td>
			<td colspan=""  align="right" style='font-size:20px'><i><b>PT HARAPAN BARU LINE</b></i></td>
			<!-- <td colspan="6" rowspan="4" align="left|center" style="font-size:20px;text-align:center;"><b>INVOICE</b></td> -->
		</tr>
	</table>
	<hr style="border-color: #555;border-width: 2px">
	
	<table width="100%" >
		<tr>
		    <td>Telah Diterima Dari : <?= $data->dari?></td>
			<td>Nomor : <?= $data->no_ref?></td>			
		</tr>

		<tr>
		    <td>&nbsp;</td>
			<td>Tanggal : <?= date('d F Y', strtotime($data->tgl_kas));?></td>			
		</tr>
		<tr>
			<td>Keterangan : <?= $data->keterangan?></td>			
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td>Perincian / Alokasi :</td>			
			<td>&nbsp;</td>
		</tr>
	</table>


	<table border="1" cellspacing="0" style='font-size:12px' width="100%">
		<tr>
			<td align='center'><b>Kode</b></td>
			<td align='center'><b>Rekening</b></td>
			<td align='center'><b>Nilai</b></td>
		</tr>
		<?php 
		    $no=1; 
			$tot_unit = 0;
			$tot_harga = 0;
		    foreach ($detail as $d) { 
				// $tot_unit 	= $tot_unit + $d->jum;
				$tot_harga 	+=  $d->nilai;
		?>
				<tr>
					<td align="center"><?= $d->nomor ?> </td>
					<td align="center"><?= $d->nama ?> </td>
					<td align='right'><?= number_format($d->nilai,0,'.','.') ?></td>
				</tr>
			
		<?php } ?>
	
	</table>
	<!-- <hr style="border-color: #555;border-width: 2px;"> -->
	<br>
	<table width="100%">
		<tr>
			<td align="left" ><?= penyebut($tot_harga); ?> Rupiah </td>
			<td align='right'><b>TOTAL</b></td>
			<td align='right' style="border-bottom: 1px solid black;"><b><?= number_format($tot_harga,0,'.','.') ?></b></td>
		</tr>

	
	</table>
	<br>
	<br>
	<br>
	<br>	
	<br>
	<br>
	<br>

	<table  width="25%">
	
		<tr>
		<td align="center"><?= $data->dari?></td>
		</tr>
		<tr><td>&nbsp;</td></tr>
		<tr><td>&nbsp;</td></tr>
		<tr><td>&nbsp;</td></tr>
		<tr><td>&nbsp;</td></tr>
		<tr><td>&nbsp;</td></tr>
		<tr><td style="border-bottom: 1px solid black;">&nbsp;</td></tr>
	</table>
	<br>
	
</div>
<br>
<button class="btn btn-danger" onclick="cetakData()">Export PDF</button>
<!-- <button class="btn btn-success" onclick="cetakData2()">Export Excel</button> -->

<script>
	function cetakData(){
	    var html = $("#data-lap").html();
	    var url = '<?= base_url("admin/report/cetakQR") ?>';
	    var form = $('<form action="' + url + '" method="post" target="_blank">' +
	  `<input type="text" name="html" value='${html}' />` +
	  '</form>');
	    $('body').append(form);
	    form.submit();
	  }

	  function cetakData2(){
	    var html = $("#data-lap").html();
	    var url = '<?= base_url("admin/report/cetak2") ?>';
	    var form = $('<form action="' + url + '" method="post" "_blank">' +
	  `<input type="text" name="html" value='${html}' />` +
	  '</form>');
	    $('body').append(form);
	    form.submit();
	  }
</script>