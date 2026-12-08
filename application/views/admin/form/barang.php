<form action="" id="form_barang" method="post">
	<input type="hidden" name="id" value="<?= $id ?>">
	<input type="hidden" name="aksi_pengiriman" value="<?= $aksi_pengiriman ?>">
	<input type="hidden" name="id_pengiriman" value="<?= $id_pengiriman ?>">
	<div class="form-group">
		Nama Barang *
		<input type="text" class="form-control" name="nama" value="<?= $nama ?>" required>
	</div>
	<div class="form-group">
		Jenis pembungkus 
		<input type="text" class="form-control" name="jns_pembungkus" value="<?= $jns_pembungkus ?>">
	</div>
	<div class="form-group">
		Satuan *
		<input type="text" class="form-control" name="satuan" value="<?= $satuan ?>" required>
	</div>
	<div class="form-group">
		Jumlah satuan *
		<input type="number" class="form-control" min="0" name="jumlah" value="<?= $jumlah ?>" required>
	</div>
	<div class="form-group">
		Berat per satuan *
		<div class="input-group">
	        <input type="number" name="berat" min="0" value="<?= $berat ?>" class="form-control" required="">
	        <div class="input-group-append">
	          <div class="input-group-text">
	                KG
	          </div>
	        </div>
	      </div>
	</div>
	<div class="form-group">
		Biaya pengiriman per satuan *
		<input type="number" class="form-control" min="0" name="harga" value="<?= $harga ?>" required>
	</div>
	<button class="btn btn-primary" type="submit">SIMPAN</button>
	<button class="btn btn-danger" data-dismiss="modal" type="button">BATAL</button>
</form>
<script>
	$("#form_barang").on("submit",function(e){
		e.preventDefault();
		$.ajax({
			method : "POST",
			url : "<?= base_url('api/pengiriman/simpan_barang') ?>",
			data : new FormData(this),
			contentType : false,
			processData : false,
			dataType : "json",
			error : function(a,b){alert('error');},
			success : function(result){
				if (result.status){
					Swal.fire({
						html: '<h4>'+result.message+'</h4>',
						icon: 'success'
					});
					$("#tBarang").DataTable().ajax.reload();
					$("#myModal").modal("hide");
				} else {
					Swal.fire({
						html: '<h4>'+result.message+'</h4>',
						icon: 'warning'
					});
				}
			}
		});
	})
</script>