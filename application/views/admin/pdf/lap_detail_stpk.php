
<table width="100%" border="0" cellpadding="0" cellspacing="0">
	<tr>
		<td><b style="font-size: 20px">DATA DETAIL STPK 
		<!--TANGGAL <?= $awal ?> s/d <?= $akhir ?>-->
		</b></td>
	</tr>
	<tr>
		<td><b>SHIP/VESSEL : <?= strtoupper($ship) ?></td>
	</tr>
</table>
<table width="100%" border="1" cellpadding="5" cellspacing="0" style="font-size:14px;margin-top: 10px">
	<tr>
		<th>No</th>
		<th>No.STPK</th>
		<th>Pengirim</th>
		<th>Penerima</th>
		<th>Jenis</th>
		<th>Warna</th>
		<th>No.Mesin</th>
		<th>No.Rangka</th>
		<th>Merk/Type</th>
		<th>No.Polisi</th>
		<?php
			if($role == 1 || $role == 3 || $role == 9 || $role == 10 ){
				echo"<th>Harga</th>";
			}
		?>
		<th>Keterangan</th>
	</tr>
	<?php $i =1; ?>
	<?php foreach ($data as $d) { ?>
		<tr>
			<td><?= $i++ ?></td>
			<td><?= $d->nomor ?></td>
			<td><?= $d->nama_pengirim ?></td>
			<td><?= $d->nama_penerima ?></td>
			<td><?= $d->kategori ?></td>
			<td><?= $d->warna ?></td>
			<td><?= $d->no_mesin ?></td>
			<td><?= $d->no_rangka ?></td>
			<td><?= $d->merk ?></td>
			<td><?= $d->no_polisi ?></td>
			<?php
				if($role == 1 || $role == 3 || $role == 9 || $role == 10 ){
					  $hargax= number_format($d->harga, 0, ',', '.');
					echo"<td>$hargax</td>";
				}
			?>
			<td><?php if ($d->muatan==0) echo "-"; else echo "Bermuatan";?></td>
		</tr>
	<?php } ?>
</table>