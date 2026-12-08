<form action="" method="post" id="form">
	<input type="hidden" name="id" value="<?= $id ?>">
	<input type="hidden" name="action" value="<?= $action ?>">

	<div class="form-group">
		Nama
		<input type="text" class="form-control" required="" value="<?= $nama ?>" name="nama">
	</div>
	<div class="form-group">
		Alamat
		<input type="text" class="form-control" required="" value="<?= $alamat ?>" name="alamat">
	</div>
	<div class="form-group">
		Telepon
		<input type="text" class="form-control" required="" value="<?= $tlpn ?>" name="tlpn">
	</div>
	<div class="form-group">
		Bank
		<input type="text" class="form-control" required="" value="<?= $bank ?>" name="bank">
	</div>
	<div class="form-group">
		Norek
		<input type="text" class="form-control" required="" value="<?= $norek ?>" name="norek">
	</div>
	<div class="form-group">
		Pemilk Norek
		<input type="text" class="form-control" required="" value="<?= $pemilik_norek ?>" name="pemilik_norek">
	</div>
	

	<button class="btn btn-primary" type="submit">SIMPAN</button>
	<button class="btn btn-danger" data-dismiss="modal" type="button">BATAL</button>
</form>

<script>  
  
	$("#form").on("submit",function(e){
		e.preventDefault();
		$.ajax({
			method : "POST",
			url : "<?= base_url('admin/keuangan/perusahaan/simpan') ?>",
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