<!DOCTYPE html>
<html lang="en">
<head>
	<title><?= $title ?></title>
	<style>
		* {font-family: sans-serif;}
		.row{
			display: flex;
			justify-content: space-between;
		}
		.bold{font-weight: bold;}
		.center{text-align: center;}
	</style>
</head>
<body>
	<div style="width: 290px">
		<div class="row bold" style="font-size: 14px;">
			<div>INVOICE</div>
			<div>PT HARAPAN BARU LINE</div>
		</div>
		<hr>
		<div class="row" style="font-size: 12px;">
			<div>Service/Layanan</div>
			<div><?= $data->service ?></div>
		</div>
		<div class="row" style="font-size: 12px;">
			<div>Nomor Resi/Pengiriman</div>
			<div><?= $data->nomor ?></div>
		</div>
		<div class="row" style="font-size: 12px;">
			<div>Tanggal</div>
			<div><?= $data->tanggal2 ?></div>
		</div>
		<hr>
		<div class="row" style="font-size: 12px;">
			<div><?= $data->dari ?></div>
			<div>></div>
			<div><?= $data->tujuan ?></div>
		</div>
		<div class="row" style="font-size: 12px;">
			<div><?= $data->nama_pengirim ?></div>
			<div>></div>
			<div><?= $data->nama_penerima ?></div>
		</div>
		<hr>
		<?php $total_tagihan = 0 ?>
		<?php foreach ($data->barang as $b): ?>
			<div class="row" style="font-size: 12px;">
				<div>x<?= $b->jumlah ?> <?= $b->nama ?></div>
				<div>Rp. <?= number_format($b->jumlah * $b->harga,0,'.','.') ?></div>
			</div>
			<?php $total_tagihan += $b->jumlah * $b->harga; ?>
		<?php endforeach ?>
		<div class="row" style="font-size: 12px;padding-top: 5px;">
			<div>Total Tagihan</div>
			<div>Rp. <?= number_format($b->jumlah * $b->harga,0,'.','.') ?></div>
		</div>
		<hr>
		<div class="row" style="font-size: 12px;">
			<div>Status Pembayaran</div>
			<div><?= $data->id_status >= 2 ? 'LUNAS' : 'BELUM BAYAR' ?></div>
		</div>
		<div style="font-size: 12px;margin-top: 20px;" class="center">
			Diketahui <br>
			<?= $user->role ?> <?= $user->wilayah != '' ? '- '.$user->wilayah  : '' ?> <br>
			<?= $user->nama ?> <br>
			<?= $user->telp ?>
		</div>
	</div>

</body>
</html>