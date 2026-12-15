<form action="" method="post" id="formHargaKategori">
	<input type="hidden" name="id" value="<?= $id ?>">
	<input type="hidden" name="action" value="<?= $action ?>">

	<div class="form-group">
		<b>Kategori</b>
		<select class="form-control" name="id_kategori" id="hk_id_kategori" required>
			<option value=""></option>
			<?php foreach ($kategori_list->result() as $d) { ?>
				<option value="<?= $d->id ?>" <?= ($d->id == $id_kategori ? 'selected' : '') ?>>
					<?= htmlspecialchars($d->nama_kategori . (!empty($d->singkatan) ? ' (' . $d->singkatan . ')' : ''), ENT_QUOTES, 'UTF-8') ?>
				</option>
			<?php } ?>
		</select>
	</div>

	<div class="form-group">
		<b>Ekspedisi</b>
		<select class="form-control" name="id_ekspedisi" id="hk_id_ekspedisi" required>
			<option value=""></option>
			<?php foreach ($ekspedisi_list->result() as $d) { ?>
				<option value="<?= $d->id ?>" <?= ($d->id == $id_ekspedisi ? 'selected' : '') ?>>
					<?= htmlspecialchars($d->nama_ekspedisi . (!empty($d->singkatan) ? ' (' . $d->singkatan . ')' : ''), ENT_QUOTES, 'UTF-8') ?>
				</option>
			<?php } ?>
		</select>
	</div>

	<div class="card card-outline card-info mb-3">
		<div class="card-header py-2">
			<b>Dari Jakarta (Muatan)</b>
		</div>
		<div class="card-body py-2">
			<div class="row">
				<div class="form-group col-md-6 mb-2">
					<label class="mb-1">Tidak Bermuatan</label>
					<input type="text" inputmode="numeric" class="form-control rupiah-input" name="harga_muatan_kosong" value="<?= ($harga_muatan_kosong !== '' ? number_format((float)$harga_muatan_kosong, 0, ',', '.') : '') ?>" placeholder="Kosongkan jika ikut Merk/Type">
				</div>
				<div class="form-group col-md-6 mb-2">
					<label class="mb-1">Bermuatan</label>
					<input type="text" inputmode="numeric" class="form-control rupiah-input" name="harga_muatan_isi" value="<?= ($harga_muatan_isi !== '' ? number_format((float)$harga_muatan_isi, 0, ',', '.') : '') ?>" placeholder="Kosongkan jika ikut Merk/Type">
				</div>
			</div>
		</div>
	</div>

	<div class="card card-outline card-warning mb-3">
		<div class="card-header py-2">
			<b>Di Luar Jakarta (Bongkaran)</b>
		</div>
		<div class="card-body py-2">
			<div class="row">
				<div class="form-group col-md-6 mb-2">
					<label class="mb-1">Tidak Bermuatan</label>
					<input type="text" inputmode="numeric" class="form-control rupiah-input" name="harga_bongkaran_kosong" value="<?= ($harga_bongkaran_kosong !== '' ? number_format((float)$harga_bongkaran_kosong, 0, ',', '.') : '') ?>" placeholder="Kosongkan jika ikut Merk/Type">
				</div>
				<div class="form-group col-md-6 mb-2">
					<label class="mb-1">Bermuatan</label>
					<input type="text" inputmode="numeric" class="form-control rupiah-input" name="harga_bongkaran_isi" value="<?= ($harga_bongkaran_isi !== '' ? number_format((float)$harga_bongkaran_isi, 0, ',', '.') : '') ?>" placeholder="Kosongkan jika ikut Merk/Type">
				</div>
			</div>
		</div>
	</div>

	<small class="text-muted d-block mb-3">
		<i class="fa fa-info-circle"></i> Kolom harga yang dikosongkan akan otomatis menggunakan harga dari <b>Merk / Type</b>.
	</small>

	<div class="form-group mb-0">
		<button class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
	</div>
</form>

<script>
	$('#hk_id_kategori').select2({
		placeholder: "Pilih Kategori",
		dropdownParent: $('#myModal')
	});

	$('#hk_id_ekspedisi').select2({
		placeholder: "Pilih Ekspedisi",
		dropdownParent: $('#myModal')
	});

	$('.rupiah-input').on('input', function() {
		this.value = formatRupiah(this.value);
	});

	$("#formHargaKategori").on("submit", function(e) {
		e.preventDefault();
		$.ajax({
			method: "POST",
			url: "<?= base_url('admin/master_data/simpan_harga_kategori') ?>",
			data: new FormData(this),
			contentType: false,
			processData: false,
			dataType: "json",
			error: function() { alert('error'); },
			success: function(result) {
				if (result.status) {
					$('#myModal').modal('hide');
					Swal.fire({
						html: '<h4>' + result.msg + '</h4>',
						icon: 'success'
					}).then(function() {
						if ($.fn.DataTable.isDataTable('#tableKategori')) {
							$('#tableKategori').DataTable().ajax.reload();
						} else {
							document.location.href = '';
						}
					});
				} else {
					Swal.fire({
						html: '<h4>' + result.msg + '</h4>',
						icon: 'warning'
					});
				}
			}
		});
	});
</script>
