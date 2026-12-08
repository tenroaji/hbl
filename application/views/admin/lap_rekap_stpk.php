<table width="100%" border="0" cellpadding="0" cellspacing="0">
	<tr>
		<td><b style="font-size: 20px">REKAPITULASI DATA STPK TANGGAL <?= $awal ?> s/d <?= $akhir ?></b></td>
	</tr>
	<tr>
		<td><b>SHIP/VESSEL : <?= strtoupper($ship) ?></b></td>
	</tr>
	<tr>
		<td><b>JUMLAH TOTAL : <?= $total ?> STPK </b></td>
	</tr>
</table>

<table border="1" cellpadding="5" cellspacing="0" style="min-width: 250px;font-size:14px;margin-top: 10px">
	<tr>
		<th>Kategori</th>
		<th>Jumlah</th>
		<!-- <th>Harga</th> -->
	</tr>
	<?php foreach ($by_kategori as $k): ?>
		<tr>
			<td><?= $k->kategori ?></td>
			<td align="center" width="80"><?= $k->jumlah ?></td>
			<!-- <td align="center" width="80"><?= $k->harga ?></td> -->
		</tr>
	<?php endforeach ?>
</table>

<table border="1" cellpadding="5" cellspacing="0" style="min-width: 250px;font-size:14px;margin-top: 10px">
	<tr>
		<th>Service</th>
		<th>Jumlah</th>
		<!-- <th>Harga</th> -->
	</tr>
	<?php foreach ($by_service as $k): ?>
		<tr>
			<td><?= $k->service ?></td>
			<td align="center" width="80"><?= $k->jumlah ?></td>
			<!-- <td align="center" width="80"><?= $k->harga ?></td> -->
		</tr>
	<?php endforeach ?>
</table>