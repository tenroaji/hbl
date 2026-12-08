<form action="" method="post" id="postedit">
	<input type="hidden" name="id" value="<?= $m->row("id") ?>">
	<div class="form-group">
	    <b for="">Dari</b>
	    <select name="dari" class="form-control" required="">
	        <option value="">Pilih</option>
	        <?php foreach($w->result() as $x){ ?>
	            <option value="<?= $x->id ?>" <?= $x->id == $m->row("dari") ? "selected" : "" ?> ><?= $x->nama ?></option>
	        <?php } ?>
	    </select>
	</div>
	<div class="form-group">
	    <b for="">Tujuan</b>
	    <select name="tujuan" class="form-control" required="">
	        <option value="">Pilih</option>
	        <?php foreach($w->result() as $x){ ?>
	            <option value="<?= $x->id ?>" <?= $x->id == $m->row("tujuan") ? "selected" : "" ?> ><?= $x->nama ?></option>
	        <?php } ?>
	    </select>
	</div>
	<div class="form-group">
	    <b for="">Waktu Sandar</b>
	    <input type="datetime-local" name="w_sandar" value="<?= $m->row("w_sandar") ?>" class="form-control" required="">
	</div>
	<div class="form-group">
	    <b for="">Waktu Berangkat</b>
	    <input type="datetime-local" name="w_berangkat" value="<?= $m->row("w_berangkat") ?>" class="form-control" required="">
	</div>
	<div class="form-group">
	    <b>Keterangan</b>
	    <textarea name="keterangan" class="form-control" rows="4"><?= $m->row("keterangan") ?></textarea>
	</div>
	<div class="form-group">
	    <button class="btn btn-info"> <i class="fa fa-save"></i> Simpan</button>
	</div>
</form>

<script>
		$("#postedit").on("submit",function(e){
			e.preventDefault();
            $.ajax({
                method : "POST",
                data : new FormData(this),
                url : "<?= base_url("api/tally/edit_detail_tally") ?>",
                dataType : "json",
                contentType : false,
                processData : false,
                success : function(result){
                    if (result.status){
                    	Swal.fire("",result.message,"success").then((result)=>{
	                        document.location.href = ''
                    	});
                    }
                }

            });
        })
</script>