<form action="" method="post" id="form">
	<input type="hidden" name="id" value="<?= $id ?>">
	<input type="hidden" name="action" value="<?= $action ?>">
	<div class="form-group">
		<b>Nama Merk/Type</b>
		<select class="form-control" name="id_kat_kendaraan" id="id_kat_kendaraan">
		<?php 
			foreach ($this->db->query("select * from kat_kendaraan")->result() as $d) { ?>
				<option></option>
				<option value='<?=$d->id?>' <?php if($d->id == $id_kat_kendaraan){ echo"selected"; } ?> > <?=$d->nama . "(".$d->singkatan.")"?></option>
			<?php
			}
			?>
		?>
		</select>
	</div>
	<div class="form-group">
		<b>Pengirim</b>
		<select class="form-control" name="id_ekspedisi" id="id_ekspedisi">
		<?php 
			foreach ($this->db->query("select * from ekspedisi")->result() as $d) { ?>
				<option></option>
				<option value='<?=$d->id?>' <?php if($d->id == $id_ekspedisi){ echo"selected"; } ?> > <?=$d->nama_ekspedisi . " (".$d->singkatan.")"?></option>
			<?php
			}
			?>
		?>
		</select>
	</div>
	
	<div class="form-group">
		<b>Harga Default</b>
		<input type="text" inputmode="numeric" class="form-control rupiah-input" name="harga" value="<?= ($harga !== '' ? number_format((float)$harga, 0, ',', '.') : '') ?>" placeholder="Masukkan Harga">
	</div>
	<div class="form-group">
		<b>Harga Muatan</b>
		<input type="text" inputmode="numeric" class="form-control rupiah-input" name="harga_muatan" value="<?= ($harga_muatan !== '' ? number_format((float)$harga_muatan, 0, ',', '.') : '') ?>" placeholder="Masukkan Harga Muatan">
	</div>
	
     <div class="form-group">
        <b>Dari</b>
        <select name="dari" id='dari' class="form-control" required>
          <option value="">Pilih </option>
          <?php foreach ($wilayah->result() as $kp) { ?>
            
            <option value="<?= $kp->id ?>" <?= $kp->id == $dari ? "selected" : "" ?>><?= $kp->nama ?></option>
          <?php } ?>
        </select>
      </div>
      
       <div class="form-group">
        <b>Tujuan</b>
        <select name="tujuan" id='tujuan' class="form-control" required>
          <option value="">Pilih</option>
          <?php foreach ($wilayah->result() as $kp) {  ?>
            <option value="<?= $kp->id ?>" <?= $kp->id == $tujuan ? "selected" : "" ?>><?= $kp->nama ?></option>
          <?php } ?>
        </select>
      </div>
      
     
	<div class="form-group">
		<button class="btn btn-primary">Simpan</button>
	</div>
</form>

<script>
	$('#id_kat_kendaraan').select2({
		placeholder : "Pilih Merk/Type"
	});

	$('#id_ekspedisi').select2({
		placeholder : "Pilih Ekspedisi"
	});
	$('.rupiah-input').on('input', function() {
		this.value = formatRupiah(this.value);
	});
	$("#form").on("submit",function(e){
		e.preventDefault();
		$.ajax({
			method : "POST",
			url : "<?= base_url('admin/master_data/simpan_harga') ?>",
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