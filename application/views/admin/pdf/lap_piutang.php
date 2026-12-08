
<table width="100%" border="0" cellpadding="0" cellspacing="0">
	<tr>
		<td align='center'><b style="font-size: 20px">PT. HARAPAN BARU LINE</b></td>
	</tr>
	<tr>
		<td><b>DAFTAR PIUTANG</td>
	</tr>
	<tr>
		<td><b>PERIODE 2021</b></td>
	</tr>
</table>
<table width="100%" border="1" cellpadding="5" cellspacing="0" style="font-size:14px;margin-top: 10px">
	<tr>
		<th align='center' rowspan='2'>No.</th>
		<th align='center' rowspan='2'>Nama Relasi</th>
		<th align='center' rowspan='2'>Saldo Awal</th>
		<th align='center' rowspan='2'>Debet</th>
		<th align='center' rowspan='2'>Kredit</th>
		<th align='center' rowspan='2'>Saldo</th>
		<th align='center' rowspan='2'>Umur Piutang</th>
		<th align='center' colspan='4'>Aging Piutang</th>
	</tr>
	<tr>
		<th>0-30</th>
		<th>31-60</th>
		<th>61-90</th>
		<th>>90</th>
	</tr>
	<?php $i =1; $tot_saldo=0;$tot_debet=0;$tot_kredit=0;$tot_term=0;$tot_age1=0;$tot_age2=0;$tot_age3=0;$tot_age4=0;?>
	<?php foreach ($data as $d) {
		$debet 	= $d->debet; 	$tot_debet 	= $tot_debet + $debet;
		$kredit	= $d->kredit;	$tot_kredit = $tot_kredit + $kredit;
		$saldo	= $d->saldo;	$tot_saldo	= $tot_saldo + $saldo;
		$term	= $d->term;		$tot_term	= $tot_term + $term;
		$age1	= $d->age1;		$tot_age1	= $tot_age1 + $age1;
		$age2	= $d->age2;		$tot_age2	= $tot_age2 + $age2;
		$age3	= $d->age3;		$tot_age3	= $tot_age3 + $age3;
		$age4	= $d->age4;		$tot_age4	= $tot_age4 + $age4;
	?>
		<tr>
			<td><?= $i ?></td>
			<td><?= $d->nama_ekspedisi ?></td>
			<td align='right'><?= number_format(0,0,',','.');?></td>
			<td align='right'><?= number_format($debet,0,',','.');?></td>
			<td align='right'><?= number_format($kredit,0,',','.');?></td>
			<td align='right'><?= number_format($saldo,0,',','.');?></td>
			<td align='right'><?= number_format($term,0,',','.');?></td>
			<td align='right'><?= number_format($age1,0,',','.');?></td>
			<td align='right'><?= number_format($age2,0,',','.');?></td>
			<td align='right'><?= number_format($age3,0,',','.');?></td>
			<td align='right'><?= number_format($age4,0,',','.');?></td>
			
		</tr>
	<?php $i++; } ?>
	<tr>
		<td colspan='2' align='right'><b>TOTAL</b></td>
		<td align='right'><b><?= number_format(0,0,',','.');?></b></td>
		<td align='right'><b><?= number_format($tot_debet,0,',','.');?></b></td>
		<td align='right'><b><?= number_format($tot_kredit,0,',','.');?></b></td>
		<td align='right'><b><?= number_format($tot_saldo,0,',','.');?></b></td>
		<td align='right'><b>-</b></td>
		<td align='right'><b><?= number_format($tot_age1,0,',','.');?></b></td>
		<td align='right'><b><?= number_format($tot_age2,0,',','.');?></b></td>
		<td align='right'><b><?= number_format($tot_age3,0,',','.');?></b></td>
		<td align='right'><b><?= number_format($tot_age4,0,',','.');?></b></td>
		
	</tr>
</table>