<div class="table-responsive">
	<table width="100%" border="0" cellpadding="0" cellspacing="0">
	<tr>
		<td><b style="font-size: 20px">BUKU BESAR</b></td>
	</tr>
	<tr>
		<td><b>PERIODE : <?= $tgl_awal." - ".$tgl_akhir ?></td>
	</tr>
</table>

	<?php foreach ($header as $d) { ?>
        <table width="100%" border="1" cellpadding="5" cellspacing="0" style="font-size:12px;margin-top: 10px">
        	<tr>
        		<th><b><?=$d['id_akun']?></b></th>
        		<th colspan='4'><b><?=$d['nama_akun']?></b></th>
        	</tr>
        	<tr>
        		<th align='center'><b>Tanggal</b></th>
        		<th align='center'><b>TP</b></th>
        		<th align='center'><b>No. Ref.</b></th>
        		<th align='center'><b>Keterangan</b></th>
        		<th align='center'><b>Debet</b></th>
        		<th align='center'><b>Kredit</b></th>
        	</tr>
        	<?php
        	$total_debet = 0;
        	$total_kredit = 0;
        	foreach ($d['detail'] as $x) { 
        	    $total_debet += $x->debet; 
        	    $total_kredit += $x->kredit;
        	?>
        		<tr>
        			<td align='center' style='white-space: n									owrap;'><?= $x->tgl_kas ?></td>
        			<td align='center' style='white-space: nowrap;'><?= $x->tbl ?></td>
        			<td align='center' style='white-space: nowrap;'><?= $x->no_ref ?></td>
        			<td align='justify' style='white-space: nowrap;'><?= $x->ket ?></td>
        			<td align='right' style='white-space: nowrap;'><?= number_format($x->debet,2,'.',',') ?></td>
        			<td align='right' style='white-space: nowrap;'><?= number_format($x->kredit,2,'.',',') ?></td>
        		</tr>
        	<?php
        	} 
        	$mutasi = $total_debet-$total_kredit;
        	?>
        	<tr>
        	   <td><b>Saldo Awal :</b></td>
        	   <td align='right'><?= number_format($d['saldo_awal'],2,'.',',') ?></td>
        	   <td></td>
        	   <td align='right'><b>Total :</b></td>
        	   <td align='right'><?= number_format($total_debet,2,'.',',') ?></td>
        	   <td align='right'><?= number_format($total_kredit,2,'.',',') ?></td>
        	</tr>
        	
        	<tr>
        	   <td><b>Saldo Akhir :</b></td>
        	   <td align='right'><?= number_format($d['saldo_awal']+$mutasi,2,'.',',') ?></td>
        	   <td></td>
        	   <td align='right'><b>Mutasi :</b></td>
        	   <td align='right'><?= number_format($mutasi,2,'.',',') ?></td>
        	   <td align='right'></td>
        	</tr>
        </table>
        
	<?php } ?>
</div>