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
			<div>PT HARAPAN BARU LINE</div>
			<div>INVOICE</div>
		</div>
		<hr>
		<div class="row" style="font-size: 12px;">
			<div>No Stpk</div>
			<div><?= $data->nomor ?></div>
		</div>
		<div class="row" style="font-size: 12px;">
			<div>Kategori Kendaraan</div>
			<div><?= $data->kategori_kendaraan ?></div>
		</div>
		<div class="row" style="font-size: 12px;">
			<div>Kendaraan</div>
			<div><?= $data->nama_jenis ?></div>
		</div>
		<div class="row" style="font-size: 12px;">
			<div>Warna</div>
			<div><?= $data->warna ?></div>
		</div>
		<div class="row" style="font-size: 12px;">
			<div>Dari</div>
			<div><?= $this->db->get_where("wilayah",["id"=>$data->dari])->row("nama") ?></div>
		</div>
		<div class="row" style="font-size: 12px;">
			<div>Tujuan</div>
			<div><?= $this->db->get_where("wilayah",["id"=>$data->tujuan])->row("nama") ?></div>
		</div>
		<div class="row" style="font-size: 12px;">
			<div>Service/Layanan</div>
			<div><?= $data->service ?></div>
		</div>
		<hr>
		<div class="row" style="font-size: 12px;padding-top: 5px;">
			<div>Total Tagihan</div>
			<div>Rp. <?= number_format($data->harga,0,'.','.') ?></div>
		</div>
		<hr>
		<div class="row" style="font-size: 12px;">
			<div>Status Pembayaran</div>
			<div><?= $data->status > 0 ? 'LUNAS' : 'BELUM BAYAR' ?></div>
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