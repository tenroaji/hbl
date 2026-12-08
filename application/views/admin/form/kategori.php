<form action="" method="post" id="form">
	<input type="hidden" name="id" value="<?= $id ?>">
	<input type="hidden" name="action" value="<?= $action ?>">
	<div class="form-group">
		<b>Nama Kategori</b>
		<select class="form-control" name="id_kategori" id="id_kategori">
		<?php 
			foreach ($this->db->query("select * from kategori")->result() as $d) { ?>
				<option></option>
				<option value='<?=$d->id?>' <?php if($d->id == $id_kategori){ echo"selected"; } ?> > <?=$d->nama_kategori?></option>
			<?php
			}
			?>
		?>
		</select>
	</div>
	<div class="form-group">
		<b>Nama Merk/Type</b>
		<input type="text" class="form-control" name="nama" value="<?= $nama ?>" placeholder="Masukkan Nama Merk/Type">
	</div>
	<div class="form-group">
		<b>Singkatan</b>
		<input type="text" class="form-control" name="singkatan" value="<?= $singkatan ?>" placeholder="Masukkan Nama Singkatan">
	</div>
	<div class="form-group">
		<b>Harga Default</b>
		<input type="number" class="form-control" name="harga" value="<?= $harga ?>" placeholder="Masukkan Harga	">
	</div>
	<div class="form-group">
		<b>Harga Muatan</b>
		<input type="number" class="form-control" name="harga_muatan" value="<?= $harga_muatan ?>" placeholder="Masukkan Harga	Muatan">
	</div>
	<div class="form-group">
		<button class="btn btn-primary">Simpan</button>
	</div>
</form>

<script>
	$('#id_kategori').select2({
		placeholder : "Pilih Kategori"
	});
	$("#form").on("submit",function(e){
		e.preventDefault();
		$.ajax({
			method : "POST",
			url : "<?= base_url('admin/master_data/simpan_kategori') ?>",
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