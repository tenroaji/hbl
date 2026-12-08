
	<input type="hidden" id="id" value="<?= $id ?>">
	<div class="row">
		<div class="col-lg-6">
			<div class="form-group">
				<b>Rekening Pertama</b>
				<select name="rekening_1" id="rekening_1" class="form-control">
                  <option value=""></option>
                  <?php foreach ($this->db->get("rekening")->result() as $k) {
                    echo "<option value='$k->id'>$k->nama_bank A/N $k->nama_rekening</option>";
                  } ?>
                </select>
			</div>
		</div>
		<div class="col-lg-6">
			<div class="form-group">
				<b>Rekening Kedua</b>
                <select name="rekening_2" id="rekening_2" class="form-control">
                  <option value=""></option>
                  <?php foreach ($this->db->get("rekening")->result() as $k) {
                    echo "<option value='$k->id'>$k->nama_bank A/N $k->nama_rekening</option>";
                  } ?>
                </select>
			</div>
		</div>
	</div>
	
	<div class="row mb-3 mt-3">
		<div class="col-12">
			<button class="btn btn-primary cetak2">Cetak Invoice</button>
		</div>
	</div>

<script>

    $("#rekening_1").select2({
        placeholder : "Pilih Nomor Rekening Tampil",
        allowClear: true
    });
    
    $("#rekening_2").select2({
        placeholder : "Pilih Nomor Rekening Tampil",
        allowClear: true
    });
    
    
    $(".cetak2").click(function(e){
        e.preventDefault();
        var ttd_1   = document.getElementById("rekening_1").value;
        var ttd_2   = document.getElementById("rekening_2").value;
        if(ttd_1==''){
            Swal.fire({
                html: '<h4>Rekening Pertama Tidak Boleh Kosong..!</h4>',
                icon: 'error'
            });
            return false;
        }
        if(ttd_2==''){
            Swal.fire({
                html: '<h4>Rekening Kedua Tidak Boleh Kosong..!</h4>',
                icon: 'error'
            });
            return false;
        }
        var id      = document.getElementById("id").value;
        $.ajax({
            method : "GET",
            url : "<?= base_url("admin/invoice/cetak/") ?>"+id+"/"+ttd_1+"/"+ttd_2,
            success : function(result){
              $("#myModal .modal-body").html(result);
              $("#myModal .modal-title").text("Invoice");
              $(".select2").select2();
              $("#myModal").modal("show");
            }
        })  
    });

</script>