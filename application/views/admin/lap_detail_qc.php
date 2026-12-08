<div class="table-responsive">
	<table width="100%" border="0" cellpadding="0" cellspacing="0">
	<tr>
		<td><b style="font-size: 20px">DATA DETAIL QC STPK</b></td>
	</tr>
	<tr>
		<td><b>SHIP/VESSEL : <?= strtoupper($ship) ?></td>
	</tr>
	<tr>
		<td><b>STATUS : <?= strtoupper($status) ?></b></td>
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
				echo"<th>Harga </th>";
			}
		?>
		<th>Keterangan</th>
		<?php foreach ($this->db->query("SELECT nama FROM kelengkapan_kendaraan")->result() as $key) {
			echo "<th style='white-space: nowrap;'>";
			echo $key->nama;
			echo "</th>";
		} ?>
	</tr>
	<?php $i =1; ?>
	<?php foreach ($data as $d) { ?>
		<tr>
			<td><?= $i++ ?></td>
			<td style='white-space: nowrap;'><?= $d->nomor ?></td>
			<td style='white-space: nowrap;'><?= $d->nama_pengirim ?></td>
			<td style='white-space: nowrap;'><?= $d->nama_penerima ?></td>
			<td style='white-space: nowrap;'><?= $d->kategori ?></td>
			<td style='white-space: nowrap;'><?= $d->warna ?></td>
			<td style='white-space: nowrap;'><?= $d->no_mesin ?></td>
			<td style='white-space: nowrap;'><?= $d->no_rangka ?></td>
			<td style='white-space: nowrap;'><?= $d->merk ?></td>
			<td style='white-space: nowrap;'><?= $d->no_polisi ?></td>
			<?php
				if($role == 1 || $role == 3 || $role == 9 || $role == 10 ){
					echo"<td style='white-space: nowrap;'>$d->harga</td>";
				}
			?>
			
			<td style='white-space: nowrap;'><?= $d->keterangan ?></td>
			<?php foreach ($this->db->query("SELECT b.* FROM kelengkapan_kendaraan a JOIN dk_kendaraan b ON a.id=b.id_kelengkapan WHERE b.id_stpk = '$d->id' ")->result() as $s) {
				echo "<td style='white-space: nowrap;text-align:center;'>";
				if ($s->iya != null && $s->iya != ""){
					echo "ADA";
				} else if ($s->tidak != null && $s->tidak != ""){
					echo "TIDAK ADA";
				}
				echo "</td>";
			} ?>
		</tr>
	<?php } ?>
</table>
</div>