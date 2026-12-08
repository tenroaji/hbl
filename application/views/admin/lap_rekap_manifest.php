<table width="100%" border="0" cellpadding="0" cellspacing="0">
	<tr>
		<td><b style="font-size: 20px">REKAPITULASI DATA MANIFEST</b></td>
	</tr>
	<tr>
		<td><b>SHIP/VESSEL : <?= strtoupper($ship) ?></b></td>
	</tr>
	<tr>
		<td><b>TUJUAN : <?= strtoupper($tujuan) ?></b></td>
	</tr>
</table>

<table border="1" cellpadding="5" cellspacing="0" style="min-width: 250px;font-size:14px;margin-top: 10px">
	<tr>
		<th>Kategori</th>
		<th>Jumlah</th>
		<!-- <th>Harga</th> -->
	</tr>
	<?php $x = 0; ?>
	<?php foreach ($by_kategori as $k): ?>
		<tr>
			<td><?= $k->singkatan ?></td>
			<td align="center" width="80"><?= $k->jum ?></td>
			<!-- <td align="center" width="80"><?= $k->harga ?></td> -->
		</tr>
		<?php $x += intval($k->jum); ?>
	<?php endforeach ?>
	<tr>
		<td>Total</td>
		<td align="center" width="80"><?= $x ?></td>
	</tr>
</table>