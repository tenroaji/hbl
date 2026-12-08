<form action="" id="form" method="post">
	<input type="hidden" name="id" value="<?= $id ?>">
	<input type="hidden" name="action" value="<?= $action ?>">
	<div class="form-group">
		Kode Wilayah
		<input type="text" name="kode" class="form-control" readonly="" value="<?= $kode ?>">
	</div>
	<div class="form-group">
		Jenis
		<select name="jenis" class="form-control">
			<option value="Pelabuhan" <?= ($jenis == 'Pelabuhan' ? 'selected' : '')  ?> >Pelabuhan</option>
		</select>
	</div>
	<div class="form-group ui-widget">
		Wilayah
		<input type="text" class="form-control" name="nama" id="wly" value="<?= $nama ?>" required="">
		<!-- <select name="nama" class="form-control select2" required="">
			<option value="">Pilih</option>
			<?php foreach ($citys as $city): ?>
				<option value="<?= $city ?>" <?= ($nama == $city ? 'selected' : '')  ?>><?= $city ?></option>
			<?php endforeach ?>
		</select> -->
	</div>
	<div class="form-group">
		Singkatan Wilayah
		<input type="text" class="form-control" name="singkatan" id="singkatan" value="<?= $singkatan ?>" required="">
	</div>
	<button class="btn btn-primary" type="submit">SIMPAN</button>
	<button class="btn btn-danger" type="button" data-dismiss="modal">BATAL</button>
</form>
<script>
	$("#form").on("submit",function(e){
		e.preventDefault();
		$.ajax({
			method : "POST",
			url : "<?= base_url('admin/master_data/simpan_wilayah') ?>",
			data : new FormData(this),
			contentType : false,
			processData : false,
			dataType : "json",
			error : function(a,b){alert('error');},
			success : function(result){
				if (result.status){
					Swal.fire({
						html: '<h4>'+result.msg+'</h4>',
						icon: 'success'
					});
					$("#mTable").DataTable().ajax.reload();
					$("#myModal").modal("hide");
				} else {
					Swal.fire({
						html: '<h4>'+result.msg+'</h4>',
						icon: 'warning'
					});
				}
			}
		});
	});

	$("#wly").autocomplete({
      source: ["makassar","maros"]
    });
</script>