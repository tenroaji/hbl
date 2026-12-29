<form action="" method="post" id="formUpdateHargaKategori">
	<div class="alert alert-info py-2 mb-3" style="font-size: 13px;">
		<i class="fas fa-info-circle mr-1"></i>
		Fitur ini memperbarui data pada tabel <b>Harga Merk / Type</b> secara massal berdasarkan <b>Kategori</b> (dan filter tambahan bila dipilih).
	</div>

	<div class="row">
		<div class="form-group col-md-6 mb-2">
			<label for="uhk_id_kategori" class="mb-1"><b>Kategori <span class="text-danger">*</span></b></label>
			<select class="form-control select2-bulk" name="id_kategori" id="uhk_id_kategori" required>
				<option value="">Pilih Kategori</option>
				<?php foreach ($kategori_list->result() as $d) { ?>
					<option value="<?= $d->id ?>" <?= ((int)$d->id === (int)$f_kategori ? 'selected' : '') ?>>
						<?= htmlspecialchars($d->nama_kategori . (!empty($d->singkatan) ? ' (' . $d->singkatan . ')' : ''), ENT_QUOTES, 'UTF-8') ?>
					</option>
				<?php } ?>
			</select>
		</div>
		<div class="form-group col-md-6 mb-2">
			<label for="uhk_id_ekspedisi" class="mb-1"><b>Pengirim / Ekspedisi</b> <small class="text-muted">(opsional)</small></label>
			<select class="form-control select2-bulk" name="id_ekspedisi" id="uhk_id_ekspedisi">
				<option value="">Semua Ekspedisi</option>
				<?php foreach ($ekspedisi_list->result() as $d) { ?>
					<option value="<?= $d->id ?>" <?= ((int)$d->id === (int)$f_ekspedisi ? 'selected' : '') ?>>
						<?= htmlspecialchars($d->nama_ekspedisi . (!empty($d->singkatan) ? ' (' . $d->singkatan . ')' : ''), ENT_QUOTES, 'UTF-8') ?>
					</option>
				<?php } ?>
			</select>
		</div>
		<div class="form-group col-md-6 mb-2">
			<label for="uhk_dari" class="mb-1"><b>Keberangkatan</b> <small class="text-muted">(opsional)</small></label>
			<select class="form-control select2-bulk" name="dari" id="uhk_dari">
				<option value="">Semua Asal</option>
				<?php foreach ($wilayah->result() as $d) { ?>
					<option value="<?= $d->id ?>" <?= ((int)$d->id === (int)$f_dari ? 'selected' : '') ?>>
						<?= htmlspecialchars($d->nama, ENT_QUOTES, 'UTF-8') ?>
					</option>
				<?php } ?>
			</select>
		</div>
		<div class="form-group col-md-6 mb-2">
			<label for="uhk_tujuan" class="mb-1"><b>Tujuan</b> <small class="text-muted">(opsional)</small></label>
			<select class="form-control select2-bulk" name="tujuan" id="uhk_tujuan">
				<option value="">Semua Tujuan</option>
				<?php foreach ($wilayah->result() as $d) { ?>
					<option value="<?= $d->id ?>" <?= ((int)$d->id === (int)$f_tujuan ? 'selected' : '') ?>>
						<?= htmlspecialchars($d->nama, ENT_QUOTES, 'UTF-8') ?>
					</option>
				<?php } ?>
			</select>
		</div>
	</div>

	<div class="card card-outline card-primary mt-2 mb-3">
		<div class="card-header py-2">
			<b>Harga Baru (Nominal Tetap)</b>
		</div>
		<div class="card-body py-2">
			<div class="row">
				<div class="form-group col-md-6 mb-2">
					<label for="uhk_harga" class="mb-1">Harga Default Baru</label>
					<input type="text" inputmode="numeric" class="form-control rupiah-input-bulk" name="harga" id="uhk_harga" placeholder="Kosongkan jika tidak diubah">
				</div>
				<div class="form-group col-md-6 mb-2">
					<label for="uhk_harga_muatan" class="mb-1">Harga Muatan Baru</label>
					<input type="text" inputmode="numeric" class="form-control rupiah-input-bulk" name="harga_muatan" id="uhk_harga_muatan" placeholder="Kosongkan jika tidak diubah">
				</div>
			</div>
			<small class="text-muted">
				<i class="fa fa-info-circle"></i> Isi minimal salah satu harga. Kolom yang dikosongkan tidak akan mengubah nilai lama.
			</small>
		</div>
	</div>

	<div class="card card-outline card-secondary mb-3">
		<div class="card-header py-2 d-flex justify-content-between align-items-center">
			<span><b>Preview Data Terdampak</b></span>
			<button type="button" class="btn btn-xs btn-outline-secondary ml-auto" id="btnRefreshPreviewUhk">
				<i class="fa fa-sync-alt"></i> Muat Ulang Preview
			</button>
		</div>
		<div class="card-body p-2" id="uhkPreviewBody">
			<div class="text-muted text-center py-2" style="font-size: 13px;">
				Pilih <b>Kategori</b> terlebih dahulu untuk melihat jumlah dan contoh data yang akan diperbarui.
			</div>
		</div>
	</div>

	<div class="form-group mb-0 d-flex justify-content-end">
		<button type="button" class="btn btn-secondary mr-2" data-dismiss="modal">Batal</button>
		<button type="submit" class="btn btn-primary" id="btnSubmitUhk" disabled>
			<i class="fa fa-save"></i> Simpan Perubahan
		</button>
	</div>
</form>

<script>
(function() {
	var uhkTotalMatched = 0;
	var uhkSampleCache = [];
	var uhkPreviewTimer = null;
	var uhkPreviewSeq = 0;

	function escHtml(str) {
		return String(str == null ? '' : str)
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;')
			.replace(/'/g, '&#39;');
	}

	function parseBulkNominal(str) {
		var s = String(str == null ? '' : str).trim();
		if (s === '') return null;
		var clean = s.replace(/\./g, '').replace(',', '.');
		var num = parseFloat(clean);
		return isNaN(num) ? null : num;
	}

	function fmtNum(num) {
		if (num == null || isNaN(num)) return '0';
		return Number(num).toLocaleString('id-ID', { maximumFractionDigits: 2 });
	}

	function updateSubmitState() {
		var kat = $('#uhk_id_kategori').val();
		var hDef = parseBulkNominal($('#uhk_harga').val());
		var hMtn = parseBulkNominal($('#uhk_harga_muatan').val());
		var valid = (kat && (hDef !== null || hMtn !== null) && uhkTotalMatched > 0);
		$('#btnSubmitUhk').prop('disabled', !valid);
	}

	function renderPreview() {
		var kat = $('#uhk_id_kategori').val();
		if (!kat) {
			$('#uhkPreviewBody').html(
				'<div class="text-muted text-center py-2" style="font-size: 13px;">Pilih <b>Kategori</b> terlebih dahulu untuk melihat jumlah dan contoh data yang akan diperbarui.</div>'
			);
			updateSubmitState();
			return;
		}

		if (uhkTotalMatched === 0) {
			$('#uhkPreviewBody').html(
				'<div class="alert alert-warning py-2 mb-0" style="font-size: 13px;"><i class="fa fa-exclamation-triangle mr-1"></i> Tidak ditemukan data harga merk/type yang sesuai dengan filter yang dipilih.</div>'
			);
			updateSubmitState();
			return;
		}

		var newDef = parseBulkNominal($('#uhk_harga').val());
		var newMtn = parseBulkNominal($('#uhk_harga_muatan').val());

		var html = '<div class="alert alert-light border py-2 mb-2" style="font-size: 13px;">';
		html += '<i class="fa fa-check-circle text-success mr-1"></i> Ditemukan <b>' + fmtNum(uhkTotalMatched) + '</b> baris data harga yang sesuai filter.';
		html += '</div>';

		html += '<div class="table-responsive"><table class="table table-sm table-bordered table-striped mb-1" style="font-size: 12px;">';
		html += '<thead><tr>';
		html += '<th>Merk / Type</th>';
		html += '<th>Pengirim</th>';
		html += '<th>Rute</th>';
		html += '<th class="text-right">Harga Default</th>';
		html += '<th class="text-right">Harga Muatan</th>';
		html += '</tr></thead><tbody>';

		for (var i = 0; i < uhkSampleCache.length; i++) {
			var r = uhkSampleCache[i];
			var merkLabel = escHtml(r.nama_merk) + (r.singkatan ? ' (' + escHtml(r.singkatan) + ')' : '');
			var ruteLabel = escHtml(r.nama_dari || '-') + ' &rarr; ' + escHtml(r.nama_tujuan || '-');

			var defCell = fmtNum(r.harga);
			if (newDef !== null) {
				defCell = '<span class="text-muted">' + fmtNum(r.harga) + '</span> &rarr; <b class="text-success">' + fmtNum(newDef) + '</b>';
			}

			var mtnCell = fmtNum(r.harga_muatan);
			if (newMtn !== null) {
				mtnCell = '<span class="text-muted">' + fmtNum(r.harga_muatan) + '</span> &rarr; <b class="text-success">' + fmtNum(newMtn) + '</b>';
			}

			html += '<tr>';
			html += '<td>' + merkLabel + '</td>';
			html += '<td>' + escHtml(r.nama_ekspedisi || '-') + '</td>';
			html += '<td>' + ruteLabel + '</td>';
			html += '<td class="text-right">' + defCell + '</td>';
			html += '<td class="text-right">' + mtnCell + '</td>';
			html += '</tr>';
		}

		html += '</tbody></table></div>';
		if (uhkTotalMatched > uhkSampleCache.length) {
			html += '<small class="text-muted">Menampilkan ' + uhkSampleCache.length + ' contoh dari total ' + fmtNum(uhkTotalMatched) + ' data yang akan diperbarui.</small>';
		}

		$('#uhkPreviewBody').html(html);
		updateSubmitState();
	}

	function loadPreview() {
		var seq = ++uhkPreviewSeq;
		var idKategori = $('#uhk_id_kategori').val();
		if (!idKategori) {
			uhkTotalMatched = 0;
			uhkSampleCache = [];
			renderPreview();
			return;
		}

		$('#uhkPreviewBody').html('<div class="text-center text-muted py-2" style="font-size: 13px;"><i class="fa fa-spinner fa-spin mr-1"></i> Memuat preview data...</div>');
		$('#btnSubmitUhk').prop('disabled', true);

		$.ajax({
			method: 'POST',
			url: "<?= base_url('admin/master_data/preview_update_harga_kategori') ?>",
			dataType: 'json',
			global: false,
			data: {
				id_kategori: idKategori,
				id_ekspedisi: $('#uhk_id_ekspedisi').val(),
				dari: $('#uhk_dari').val(),
				tujuan: $('#uhk_tujuan').val()
			},
			error: function() {
				if (seq !== uhkPreviewSeq) return;
				uhkTotalMatched = 0;
				uhkSampleCache = [];
				$('#uhkPreviewBody').html('<div class="alert alert-danger py-2 mb-0" style="font-size: 13px;">Gagal memuat preview data. Silakan coba lagi.</div>');
				updateSubmitState();
			},
			success: function(res) {
				if (seq !== uhkPreviewSeq) return;
				if (res.status) {
					uhkTotalMatched = parseInt(res.total, 10) || 0;
					uhkSampleCache = Array.isArray(res.sample) ? res.sample : [];
					renderPreview();
				} else {
					uhkTotalMatched = 0;
					uhkSampleCache = [];
					$('#uhkPreviewBody').html('<div class="alert alert-warning py-2 mb-0" style="font-size: 13px;">' + escHtml(res.msg) + '</div>');
					updateSubmitState();
				}
			}
		});
	}

	$('.select2-bulk').select2({
		width: '100%',
		dropdownParent: $('#modalBulkHarga')
	});

	$('#uhk_id_kategori, #uhk_id_ekspedisi, #uhk_dari, #uhk_tujuan').on('change', function() {
		loadPreview();
	});

	$('.rupiah-input-bulk').on('input', function() {
		this.value = formatRupiah(this.value);
		clearTimeout(uhkPreviewTimer);
		uhkPreviewTimer = setTimeout(function() {
			renderPreview();
		}, 120);
	});

	$('#btnRefreshPreviewUhk').on('click', function() {
		loadPreview();
	});

	$('#formUpdateHargaKategori').on('submit', function(e) {
		e.preventDefault();
		var formEl = this;
		var katText = $('#uhk_id_kategori option:selected').text().trim();
		var eksVal = $('#uhk_id_ekspedisi').val();
		var dariVal = $('#uhk_dari').val();
		var tujuanVal = $('#uhk_tujuan').val();
		var hDef = parseBulkNominal($('#uhk_harga').val());
		var hMtn = parseBulkNominal($('#uhk_harga_muatan').val());

		if (!$('#uhk_id_kategori').val()) {
			Swal.fire({ html: '<h4>Pilih kategori terlebih dahulu</h4>', icon: 'warning' });
			return;
		}
		if (hDef === null && hMtn === null) {
			Swal.fire({ html: '<h4>Isi minimal salah satu kolom harga</h4>', icon: 'warning' });
			return;
		}
		if (uhkTotalMatched <= 0) {
			Swal.fire({ html: '<h4>Tidak ada data harga yang sesuai filter</h4>', icon: 'warning' });
			return;
		}

		var detail = '<div style="text-align:left; font-size:14px;">';
		detail += '<p class="mb-2">Anda akan memperbarui <b>' + fmtNum(uhkTotalMatched) + '</b> baris data harga merk/type:</p>';
		detail += '<ul class="mb-0 pl-3">';
		detail += '<li><b>Kategori:</b> ' + escHtml(katText) + '</li>';
		detail += '<li><b>Ekspedisi:</b> ' + escHtml(eksVal ? $('#uhk_id_ekspedisi option:selected').text().trim() : 'Semua Ekspedisi') + '</li>';
		detail += '<li><b>Keberangkatan:</b> ' + escHtml(dariVal ? $('#uhk_dari option:selected').text().trim() : 'Semua Asal') + '</li>';
		detail += '<li><b>Tujuan:</b> ' + escHtml(tujuanVal ? $('#uhk_tujuan option:selected').text().trim() : 'Semua Tujuan') + '</li>';
		if (hDef !== null) {
			detail += '<li><b>Harga Default Baru:</b> Rp ' + fmtNum(hDef) + '</li>';
		}
		if (hMtn !== null) {
			detail += '<li><b>Harga Muatan Baru:</b> Rp ' + fmtNum(hMtn) + '</li>';
		}
		detail += '</ul></div>';

		Swal.fire({
			title: 'Konfirmasi Update Harga',
			html: detail,
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#6c757d',
			confirmButtonText: 'Ya, Update Sekarang',
			cancelButtonText: 'Batal'
		}).then(function(confirmRes) {
			if (!confirmRes.value && !confirmRes.isConfirmed) return;
			$.ajax({
				method: 'POST',
				url: "<?= base_url('admin/master_data/simpan_update_harga_kategori') ?>",
				data: new FormData(formEl),
				contentType: false,
				processData: false,
				dataType: 'json',
				error: function() {
					Swal.fire({ html: '<h4>Terjadi kesalahan saat menyimpan data</h4>', icon: 'error' });
				},
				success: function(result) {
					if (result.status) {
						$('#modalBulkHarga').modal('hide');
						Swal.fire({
							html: '<h4>' + escHtml(result.msg) + '</h4>',
							icon: 'success'
						}).then(function() {
							if ($.fn.DataTable.isDataTable('#mTable')) {
								$('#mTable').DataTable().ajax.reload(null, false);
							}
						});
					} else {
						Swal.fire({
							html: '<h4>' + escHtml(result.msg) + '</h4>',
							icon: 'warning'
						});
					}
				}
			});
		});
	});

	if ($('#uhk_id_kategori').val()) {
		loadPreview();
	}
})();
</script>
