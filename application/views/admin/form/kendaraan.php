<form action="" id="form" method="post">
	<input type="hidden" name="id" value="<?= $id ?>">
	<input type="hidden" name="action" value="<?= $action ?>">
	<input type="hidden" name="foto" value="<?= $foto ?>">
	<div class="container-fluid">
		<div class="row">
			<div class="col-lg-7 pr-md-3">
				<div class="form-group">
					Nama/Jenis kendaraan *
					<input type="text" class="form-control" name="nama_jenis" required="" value="<?= $nama_jenis ?>">
				</div>
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							Merk *
							<input type="text" class="form-control" name="merk" required="" value="<?= $merk ?>">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							Kategori *
							<select name="kategori" class="form-control" required="">
								<option value="">Pilih</option>
								<?php
									$kategoris = ["Kendaraan Kecil","Truk Bermuatan","Tronton","Truk sedang","Alat Berat"];
									foreach ($kategoris as $k) {
										echo "<option value=\"$k\" ". ($k == $kategori ? "selected" : "") .">$k</option>";
									}
								?>
							</select>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							Warna *
							<input type="text" class="form-control" name="warna" required="" value="<?= $warna ?>">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							Jumlah Roda *
							<input type="number" class="form-control" name="jumlah_roda" min="0" required="" value="<?= $jumlah_roda ?>">
						</div>
					</div>
				</div>
				<div class="form-group">
					Kode kendaraan *
					<input type="text" class="form-control" name="kode" required="" readonly="" value="<?= $kode ?>">
				</div>
				
			</div>
			<div class="col-lg-5">
				<div class="form-group">
					Nomor Rangka *
					<input type="number" class="form-control" name="no_rangka" value="<?= $no_rangka ?>" required>
				</div>
				<div class="form-group">
					Nomor Mesin *
					<input type="number" class="form-control" name="no_mesin" value="<?= $no_mesin ?>" required>
				</div>
				
			</div>
			<div class="col-12">
				<div class="form-group">
					<?php if ( $foto != '') { ?>
						<img height="50px" class="mr-3" style="float: left" src="<?= base_url("assets/upload/$foto") ?>">
					<?php } ?>
					Foto kendaraan <br>
					<input type="file" onchange="fileChange(this,'base64_foto')">
					<input type="hidden" name="base64_foto" id="base64_foto">
					<div style="clear: both;"></div>
				</div>
			</div>
			<div class="col-12 mb-3">
				<button class="btn btn-primary" type="submit">SIMPAN</button>
				<button class="btn btn-danger" data-dismiss="modal" type="button">BATAL</button>
			</div>
		</div>
	</div>
</form>

<script>
	$("#form").on("submit",function(e){
		e.preventDefault();
		$.ajax({
			method : "POST",
			url : "<?= base_url('admin/master_data/simpan_kendaraan') ?>",
			data : new FormData(this),
			contentType : false,
			processData : false,
			dataType : "json",
			error : function(a,b){alert('error');console.log(a,b)},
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