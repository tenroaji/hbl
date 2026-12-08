<?php
	$kapal = $this->db->get_where("kapal",["id"=>$invoice->id_kapal])->row("nama");
	$tujuan = $this->db->get_where("wilayah",["id"=>$invoice->id_tujuan])->row("nama");
	$dari = $this->db->get_where("wilayah",["id"=>$invoice->id_dari])->row("nama");
	$vnomor = $this->db->get_where("voyage",["id"=>$invoice->id_voyage])->row("no");
	$dc = explode(" ", $invoice->created_at)[0];
	$dt = explode("-", $dc);
	$bulan = $dt[1];
	$thn = substr($dt[0], 2);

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
	<table width="100%" >
		<tr style='font-size:20px'>
		    <td colspan="2" align=""><b>PT HARAPAN BARU LINE</b></td>
			<td colspan="6" rowspan="4" align="left|center" style="font-size:20px;text-align:center;"><b>INVOICE</b></td>
		</tr>
		<tr style='font-size:10px'>
		    <td align="">Head Office   : Jl. Jenderal Sudirman, Menara Bosowa Lantai 17 Unit A Makassar-Sulawesi Selatan</td></td>
		</tr>
		<tr style='font-size:10px'>
		    <td align="">Branch Office : Jl. Yos Sudarso No. 40 Jakarta Utara</td></td>
		</tr>
		<tr style='font-size:10px'>
		    <td align="">Telp. 021-224-97461</td></td>
		</tr>
	</table>
	<hr style="border-color: #555;border-width: 2px">

	<table width="100%" style="margin-bottom:10px;font-size:10px;" cellpadding='-1px'>
		<tr>
			<td><b>Nomor</b></td>
			<td><b>:</b></td>
			<td><b><?= $invoice->nomor."/$kapal-$tujuan/V$vnomor/$bulan/$thn" ?></b></td>
			<td><b>Pengiriman</b></td>
			<td><b>:</b></td>
			<td><b>Unit/Cargo</b></td>
		</tr>
		<tr>
			<td colspan="3"></td>
			<td><b>Dari</b></td>
			<td><b>:</b></td>
			<td><b><?= $dari ?></b></td>
		</tr>
		<tr>
			<td><b>Nomor SO</b></td>
			<td><b>:</b></td>
			<td><b></b></td>
			<td><b>Diantar Ke</b></td>
			<td><b>:</b></td>
			<td><b><?= $tujuan ?></b></td>
		</tr>
		<tr>
			<td><b>Tanggal Pengiriman</b></td>
			<td><b>:</b></td>
			<td><b><?= $invoice->tgl_berangkat2 ?></b></td>
			<td colspan="3"></td>
		</tr>
		<tr>
			<td><b>Kepada</b></td>
			<td><b>:</b></td>
			<td><b><?= $invoice->nama_ekspedisi ?></b></td>
			<td><b>Mata Uang</b></td>
			<td><b>:</b></td>
			<td><b>IDR - (Rupiah)</b></td>
		</tr>
		<tr>
			<td><b>Up</td>
			<td><b>:</td>
			<td><b><?= $invoice->nama_ekspedisi ?></b></td>
			<td colspan="3"></td>
		</tr>
		<tr>
			<td><b>Alamat</b></td>
			<td><b>:</b></td>
			<td><b><?= $invoice->alamat ?></b></td>
			<td><b>Term</b></td>
			<td><b>:</b></td>
			<td><b><?= $invoice->term ?> Hari</b></td>
		</tr>
		<tr>
			<td colspan="3"></td>
			<td><b>Gudang</b></td>
			<td><b>:</b></td>
			<td><b>Head Quarter</b></td>
		</tr>
	</table>
	<?php $tagihan = 0; ?>
	<table border="1" cellspacing="0" style='font-size:10px' width="100%">
		<tr>
			<td align='center'><b>No.</b></td>
			<td align='center'><b>JENIS KIRIMAN</b></td>
			<td align='center'><b>JUMLAH</b></td>
			<td align='center'><b>NO POLISI</b></td>
			<td align='center'><b>HARGA @</b></td>
			<td align='center'><b>SUB TOTAL</b></td>
		</tr>
		<?php 
		    $no=1; 
			$tot_unit = 0;
			$tot_harga = 0;
		    foreach ($stpk as $d) { 
				$tot_unit 	= $tot_unit + $d->jum;
				$tot_harga 	= $tot_harga + $d->sub_total;
		?>
				<tr>
					<td align="center"><?= $no ?> </td>
					<td><?= $d->merk ?> </td>
					<td align='center'><?= $d->jum ?></td>
					<td><?= $d->no_polisi ?></td>
					<td align='right'><?= number_format($d->harga,0,'.','.') ?></td>
					<td align='right'><?= number_format($d->sub_total,0,'.','.') ?></td>
				</tr>
			<?php $tagihan += intval($d->sub_total); $no++ ?>
		<?php } ?>
		<tr>
			<td align="right" colspan='2'><b>TOTAL UNIT</b></td>
			<td align='center'><b><?= number_format($tot_unit,0,'.','.') ?></b></td>
			<td colspan='2' align='right'><b>TOTAL HARGA</b></td>
			<td align='right'><?= number_format($tot_harga,0,'.','.') ?></td>
		</tr>
	</table>
	<hr style="border-color: #555;border-width: 2px;">
	<table width="100%" style="font-size:11px;">
		<tr>
			<td colspan="4">Keterangan : <br> Pembayaran dapat di transfer melalui</td>
		</tr>
		<tr>
			<td colspan="2">
				<?php foreach ($ttd_1 as $d) { ?>
					- <?= $d->nama_bank ?> a/n <?= $d->nama_rekening ?> <br>
					NOREK <?= $d->no_rekening ?> <br>
				<?php } ?>
				
				<?php foreach ($ttd_2 as $d) { ?>
					- <?= $d->nama_bank ?> a/n <?= $d->nama_rekening ?> <br>
					NOREK <?= $d->no_rekening ?> <br>
				<?php } ?>
			</td>
			<td>
				Pajak : <br>
				Biaya Materai :  <?php if ($tagihan >= 5000000) { $materai = 10000; echo "Rp. 10.000";}else {$materai = 0; echo "-";}?><br>
				<br>
				Total : Rp. <?= number_format($tagihan+$materai,0,'.','.') ?>
			</td>
		</tr>
		<tr>
			<td colspan="2">Terbilang : </td>
			<td colspan="2">Dibayar :</td>
		</tr>
		<tr>
			<td colspan="2"><b><i><?= terbilang($tagihan+$materai) ?> Rupiah</i></b></td>
			<td colspan="2">Saldo : <b style="font-size:12px;">Rp. <?= number_format($tagihan+$materai,0,'.','.') ?></b></td>
		</tr>
	</table>
	<hr style="border-color: #555;border-width: 2px">
	<table width="100%" style="font-size:12px;">
		<tr>
			<td style="text-align: center; width: 25%"><?= $invoice->nama_ekspedisi ?></td>
			<td width="40%"></td>
			<td align="center">PT. HARAPAN BARU LINE</td>
			<td width="5%"></td>
		</tr>
		<tr>
			<td style="text-align: center; width: 25%">&nbsp;</td>
			<td width="40%"></td>
			<td style="text-align: center;">Jakarta, <?= $invoice->created_at2 ?></td>
			<td width="5%"></td>
		</tr>
		<tr>
			<td style="text-align: center; width: 25%">&nbsp;</td>
			<td width="40%"></td>
			<td></td>
			<td width="5%"></td>
		</tr>
		<tr>
			<td style="text-align: center; width: 25%">&nbsp;</td>
			<td width="40%"></td>
			<td></td>
			<td width="5%"></td>
		</tr>
		<tr>
			<td style="text-align: center; width: 25%">&nbsp;</td>
			<td width="40%"></td>
			<td></td>
			<td width="5%"></td>
		</tr>
				<tr>
			<td style="text-align: center; width: 25%">&nbsp;</td>
			<td width="40%"></td>
			<td></td>
			<td width="5%"></td>
		</tr>
				<tr>
			<td style="text-align: center; width: 25%">&nbsp;</td>
			<td width="40%"></td>
			<td></td>
			<td width="5%"></td>
		</tr>
		<tr>
			<td style= "width: 25%" align='center'> <div style="border-bottom: 2px solid #555"><?= $invoice->nama_ekspedisi ?></div> </td>
			<td width="40%"></td>
			<td align='center'><div style="border-bottom: 2px solid #555;"><?= $invoice->keuangan ?></div></td>
			<td width="5%"></td>
		</tr>
	</table>
	<br>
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