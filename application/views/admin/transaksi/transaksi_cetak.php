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
		    <td colspan=""  style='font-size:22px'><b>PURCHASE ORDER</b></td>
			<td colspan=""  align="right" style='font-size:20px'><i><b>PT HARAPAN BARU LINE</b></i></td>
			<!-- <td colspan="6" rowspan="4" align="left|center" style="font-size:20px;text-align:center;"><b>INVOICE</b></td> -->
		</tr>
	</table>
	<hr style="border-color: #555;border-width: 2px">
	
	<table width="100%" >
		<tr>
		    <td colspan="" width='15%'>No. Po</td>
			<td colspan="" width='3%' >:</td>
			<td colspan="" width='32%'><?=$header->no_po?></td>
		    <td colspan="" width='15%'>Pengiriman</td>
			<td colspan="" width='3%' >:</td>
			<td colspan="" width='32%'><?=($header->tgl_pengiriman=="0000-00-00"?"-":$header->tgl_pengiriman)?></td>
		</tr>
		<tr>
		    <td colspan="">Tanggal</td>
			<td colspan="">:</td>
			<td colspan=""><?=$header->tgl_faktur?></td>
		    <td rowspan="2">Dikirim Ke</td>
			<td rowspan="2">:</td>
			<td rowspan="2">Head Quarter</td>
		</tr>
		<tr>
		    <td colspan="">Kepada</td>
			<td colspan="">:</td>
			<td colspan=""><?=$supplier->nama;?></td>
		</tr>
		<tr>
		    <td colspan="">UP</td>
			<td colspan="">:</td>
			<td colspan=""></td>
		    <td colspan="">Mata Uang</td>
			<td colspan="">:</td>
			<td colspan="">IDR/Rupiah</td>
		</tr>
		<tr>
		    <td colspan="">Alamat</td>
			<td colspan="">:</td>
			<td colspan=""><?=$supplier->alamat?></td>
		    <td colspan="">Term</td>
			<td colspan="">:</td>
			<td colspan=""><?=$header->term_pembayaran?></td>
		</tr>
	</table>
<br>
<br>
	<table width="100%" border='0'>
		<tr>
			<td style='border-top:1px solid black;border-bottom:1px solid black;'>Deskripsi</td>
			<td style='border-top:1px solid black;border-bottom:1px solid black;'>Jumlah</td>
			<td style='border-top:1px solid black;border-bottom:1px solid black;'>Unit</td>
			<td style='border-top:1px solid black;border-bottom:1px solid black;'>Harga @</td>
			<td style='border-top:1px solid black;border-bottom:1px solid black;'>Disc</td>
			<td style='border-top:1px solid black;border-bottom:1px solid black;'>Sub Total</td>
			<td style='border-top:1px solid black;border-bottom:1px solid black;'>Pajak</td>
		</tr>
<?php
	$no = 0;
	foreach ($detail as $a){
		$no++;
?>
		<tr>
			<td><?=$a->desc_pesanan?></td>
			<td><?=$a->qty?></td>
			<td></td>
			<td><?=number_format($a->harga,2,',','.')?></td>
			<td><?=$a->discount."%"?></td>
			<td><?=number_format($a->total,2,',','.')?></td>
			<td><?=number_format($a->pajak,2,',','.')?></td>
		</tr>
<?php
	}
	if($no<10){
		for($i=$no; $i<=10; $i++){
?>
		<tr>
			<td>&nbsp;</td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
		</tr>
<?php		
		}
	}
?>
		<tr>
			<td style="border-bottom:1px solid black;">&nbsp;</td>
			<td style="border-bottom:1px solid black;"></td>
			<td style="border-bottom:1px solid black;"></td>
			<td style="border-bottom:1px solid black;"></td>
			<td style="border-bottom:1px solid black;"></td>
			<td style="border-bottom:1px solid black;"></td>
			<td style="border-bottom:1px solid black;"></td>
		</tr>
	</table>
	<table width='100%'>
		<tr>
			<td width = '60%' rowspan="5" valign='top'><?=penyebut($header->hutang)?> Rupiah</td>
			<td width = '15%'>Total Pajak</td>
			<td width = '5%'>: Rp.</td>
			<td width = '20%' align="right"><?=number_format($header->tot_pajak,2,',','.')?></td>
		</tr>
		<tr>
			<td>Biaya Pengantaran</td>
			<td>: Rp.</td>
			<td align="right"><?=number_format($header->biaya_lain,2,',','.')?></td>
		</tr>
		<tr>
			<td>Total</td>
			<td>: Rp.</td>
			<td align="right"><?=number_format($header->tot_setelah_pajak+$header->biaya_lain,2,',','.')?></td>
		</tr>
		<tr>
			<td>Dibayar</td>
			<td>: Rp.</td>
			<td align="right"><?=number_format($header->dibayar,2,',','.')?></td>
		</tr>
		<tr>
			<td>Saldo</td>
			<td>: Rp.</td>
			<td align="right"><?=number_format($header->hutang,2,',','.')?></td>
		</tr>
		<tr>
			<td align="center">&nbsp;</td>
			<td align="center" colspan='3'>&nbsp;</td>
		</tr>
		<tr>
			<td align="center"><?=strtoupper($supplier->nama)?></td>
			<td align="center" colspan='3'>PT. HARAPAN BARU LINES</td>
		</tr>
		
		<tr>
			<td align="center">&nbsp;</td>
			<td align="center" colspan='3'>&nbsp;</td>
		</tr>
		<tr>
			<td align="center">&nbsp;</td>
			<td align="center" colspan='3'>&nbsp;</td>
		</tr>
		<tr>
			<td align="center">&nbsp;</td>
			<td align="center" colspan='3'>&nbsp;</td>
		</tr>
		<tr>
			<td align="center">&nbsp;</td>
			<td align="center" colspan='3'>&nbsp;</td>
		</tr>
		<tr>
			<td align="center"><hr width="35%"></td>
			<td align="center" colspan='3'><hr size='2px' width="40%" style='color:black'></td>
		</tr>
	</table>
</div>
<br>
<button class="btn btn-danger" onclick="cetakData()">Export PDF</button>
<button class="btn btn-success" onclick="cetakData2()">Export Excel</button>

<script>
	function cetakData(){
	    var html = $("#data-lap").html();
	    var url = '<?= base_url("admin/report/cetakQR") ?>';
	    var form = $('<form action="' + url + '" method="post">' +
	  `<input type="text" name="html" value='${html}' />` +
	  '</form>');
	    $('body').append(form);
	    form.submit();
	  }

	  function cetakData2(){
	    var html = $("#data-lap").html();
	    var url = '<?= base_url("admin/report/cetak2") ?>';
	    var form = $('<form action="' + url + '" method="post">' +
	  `<input type="text" name="html" value='${html}' />` +
	  '</form>');
	    $('body').append(form);
	    form.submit();
	  }
</script>