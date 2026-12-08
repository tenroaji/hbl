<form action="" method="post" id="voyage">
	<input type="hidden" name="id" value="<?= $id ?>">
	<input type="hidden" name="action" value="<?= $action ?>">
	<div class="form-group">
		<b>Tanggal Sandar</b>
		<input type="date" name="tanggal" class="form-control" value="<?= $tanggal ?>">
	</div>
	<div class="form-group">
		<b>Tanggal Jalan</b>
		<input type="date" name="tanggal2" class="form-control" value="<?= $tanggal2 ?>">
	</div>
	<div class="form-group">
		<div class="row">
			<div class="col-6">
				<b>Pilih Kapal</b>
				<select name="id_kapal" required="" class="form-control" onchange="auto_voyage(this.value)">
					<option value="">Pilih</option>
					<?php foreach ($this->db->get("kapal")->result() as $k) {
						echo "<option value='$k->id' ". ($k->id == $id_kapal ? 'selected' : '') .">$k->nama</option>";
					} ?>
				</select>
			</div>
			<div class="col-6">
				<b>No Voyage</b>
				<input type="number" readonly name="no" id="no" class="form-control" value = "<?= $no ?>">
			</div>
		</div>
	</div>
	<div class="form-group">
		<b>Tujuan</b>
		<input type="text" placeholder="JKT - MKSR - BPPN" name="tujuan" class="form-control" value="<?= $tujuan ?>">
	</div>
	<div class="form-group">
		<b>Status Voyage</b>
		<select name="status" required="" class="form-control">
			<option value="Siap" <?= 'Siap' == $status ? 'selected' : '' ?>>Siap</option>
			<option value="Sandar" <?= 'Sandar' == $status ? 'selected' : '' ?>>Sandar</option>
			<option value="Jalan" <?= 'Jalan' == $status ? 'selected' : '' ?>>Jalan</option>
			<option value="Selesai" <?= 'Selesai' == $status ? 'selected' : '' ?>>Selesai</option>
		</select>
	</div>
	<div class="form-group">
		<b>Catatan</b>
		<textarea name="catatan" class="form-control" rows="2"><?= $catatan ?></textarea>
	</div>
	<button class="btn btn-primary btn-block">Simpan</button>
</form>
<script>

    function auto_voyage(id_kapal){
        $.ajax({
            method : 'GET',
            url : '<?= base_url('admin/voyage/get_no_voyage') ?>/'+id_kapal,
            success : function(result){
                document.getElementById("no").value=result;
            }
        })
    }
	$("#voyage").on("submit",function(e){
		e.preventDefault();
		$.ajax({
			method : "POST",
			url : "<?= base_url('admin/voyage/simpan_voyage') ?>",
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
</script>