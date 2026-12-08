<form action="" method="post" id="form">
	<input type="hidden" name="id" value="<?= $id ?>">
	<input type="hidden" name="action" value="<?= $action ?>">
   
	<div class="form-group">
		Nama Pajak
		<input type="text" class="form-control" required="" value="<?= $nm_pajak ?>" name="nm_pajak">
	</div>
	<div class="form-group">
		Jumlah Persen
		<input type="number" class="form-control" required="" value="<?= $persen ?>" name="persen">
	</div>

	<button class="btn btn-primary" type="submit">SIMPAN</button>
	<button class="btn btn-danger" data-dismiss="modal" type="button">BATAL</button>
</form>

<script>


  
  
	$("#form").on("submit",function(e){
		e.preventDefault();
		$.ajax({
			method : "POST",
			url : "<?= base_url('admin/keuangan/pajak/save') ?>",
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