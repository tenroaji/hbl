<form action="" method="post" id="form">
	<input type="hidden" name="id" value="<?= $id ?>">
	<input type="hidden" name="action" value="<?= $action ?>">
	<div class="row">
		<div class="col-md-6 pr-md-4">
			<div class="form-group">
				Nama lengkap *
				<input type="text" name="nama" class="form-control" value="<?= $nama ?>" required>
			</div>
			<div class="form-group">
				Email *
				<input type="email" class="form-control" name="email" value="<?= $email ?>" required>
			</div>
			<div class="form-group">
				Nomor HP *
				<input type="tel" class="form-control" name="telp" value="<?= $telp ?>" required>
			</div>
			<div class="form-group">
				Nomor WA 
				<input type="tel" class="form-control" name="telp_wa" value="<?= $telp_wa ?>">
			</div>
			<div class="form-group">
				Alamat lengkap
				<textarea class="form-control" name="alamat" rows="3"><?= $alamat ?></textarea>
			</div>
		</div>
		<div class="col-md-6 pr-md-4">
			<div class="form-group">
				Jenis akun *
				<select name="id_role" class="form-control" required>
					<option value="">Pilih</option>
					<?php foreach ($roles->result() as $role) {
						echo "<option value=\"$role->id\" ". ($jenis == $role->id ? 'selected' : '') .">$role->name</option>";
					} ?>
				</select>
			</div>
			<div class="form-group">
				Wilayah 
				<select name="id_wilayah" class="form-control">
					<option value="">Pilih</option>
					<?php foreach ($wilayah->result() as $w) {
						echo "<option value=\"$w->id\" ". ($id_wilayah == $w->id ? 'selected' : '') ." >". $w->nama ."</option>";
					} ?>
				</select>
			</div>
			<div class="form-group">
				kapal 
				<select name="id_kapal" class="form-control">
					<option value="">Pilih</option>
					<?php foreach ($kapal->result() as $w) {
						echo "<option value=\"$w->id\" ". ($id_kapal == $w->id ? 'selected' : '') ." >". $w->nama ."</option>";
					} ?>
				</select>
			</div>
			<div class="form-group">
				Username *
				<input type="text" class="form-control" name="username" value="<?= $username ?>" required="">
			</div>
			<?php 
// 			if ($action === "ADD") {
			?>
			<div class="form-group">
				Password *
				<input type="password" class="form-control" name="password"  required="">
			</div>
			<?php 
// 			}
			?>
		</div>
	</div>
	<button class="btn btn-primary" type="submit">SIMPAN</button>
	<button class="btn btn-danger" data-dismiss="modal" type="button">BATAL</button>
</form>

<script>
	$("#form").on("submit",function(e){
		e.preventDefault();
		$.ajax({
			method : "POST",
			url : "<?= base_url('admin/master_data/simpan_otoritas') ?>",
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
	})
</script>