<form action="" method="post" id="form">
	<input type="hidden" name="id" value="<?= $id ?>">
	<input type="hidden" name="action" value="<?= $action ?>">
	<div class="form-group">
		<b>Nama Kategori</b>
		<input type="text" class="form-control" name="nama_kategori" value="<?= $nama_kategori ?>" placeholder="Ketikkan Nama Kategori Disini">
	</div>
	<div class="form-group">
		<b>Singkatan Kategori</b>
		<input type="text" class="form-control" name="singkatan" value="<?= $singkatan ?>" placeholder="Ketikkan Singkatan Kategori Disini">
	</div>
	<div class="form-group">
		<button class="btn btn-primary">Simpan</button>
	</div>
</form>

<script>
	$("#form").on("submit",function(e){
		e.preventDefault();
		$.ajax({
			method : "POST",
			url : "<?= base_url('admin/master_data/simpan_filter_kategori') ?>",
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
					}).then((result) => {
					  document.location.href = '';
					});
				} else {
					Swal.fire({
						html: '<h4>'+result.msg+'</h4>',
						icon: 'warning'
					});
				}
			}
		});
	})
</script>