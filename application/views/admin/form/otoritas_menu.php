<form action="" method="post" id="form">
	<input type="hidden" name="id" value="<?= $id ?>">
	<input type="hidden" name="action" value="<?= $action ?>">
	<div class="form-group">
		<b>Nama Role</b>
		<input type="text" class="form-control" id="nama_role" value="<?= $nama_role ?>" disabled>
	</div>
	<div class="form-group">
		<b>Nama Menu</b>
		<input type="text" class="form-control" id="nama_menu" value="<?= $nama_menu ?>" disabled>
	</div>
	<div class="form-group">
		<b>Status Menu</b>
		<select name='status' id="status" class="form-control">
			<option></option>
			<option value='0' <?= $status==0?'selected':''?>>Non-Aktif</option>
			<option value='1' <?= $status==1?'selected':''?>>Aktif</option>
		</select>
	</div>
	<div class="form-group">
		<b>Status Create</b>
		<select name='created' id="created" class="form-control">
			<option></option>
			<option value='0' <?= $created==0?'selected':''?>>Non-Aktif</option>
			<option value='1' <?= $created==1?'selected':''?>>Aktif</option>
		</select>
	</div>
	<div class="form-group">
		<b>Status Update</b>
		<select name='updated' id="updated" class="form-control">
			<option></option>
			<option value='0' <?= $updated==0?'selected':''?>>Non-Aktif</option>
			<option value='1' <?= $updated==1?'selected':''?>>Aktif</option>
		</select>
	</div>
	<div class="form-group">
		<b>Status Delete</b>
		<select name='deleted' id="deleted" class="form-control">
			<option></option>
			<option value='0' <?= $deleted==0?'selected':''?>>Non-Aktif</option>
			<option value='1' <?= $deleted==1?'selected':''?>>Aktif</option>
		</select>
	</div>
	<div class="form-group">
		<button class="btn btn-primary">Simpan</button>
	</div>
</form>

<script>
	$("#status").select2({
		placeholde: "Pilih Status" 
	});
	$("#created").select2({
		placeholde: "Pilih Created" 
	});
	$("#updated").select2({
		placeholde: "Pilih Update" 
	});
	$("#deleted").select2({
		placeholde: "Pilih Status Delete" 
	});
	$("#form").on("submit",function(e){
		e.preventDefault();
		$.ajax({
			method : "POST",
			url : "<?= base_url('admin/master_data/simpan_otoritas_menu') ?>",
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