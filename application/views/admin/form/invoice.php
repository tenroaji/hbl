<form action="" method="post" id="form">
	<input type="hidden" name="id" value="<?= $id ?>">
	<input type="hidden" name="action" value="<?= $action ?>">
	<div class="row">
		<div class="col-lg-4">
			<div class="form-group">
				<b>Nomor Invoice</b>
				<input type="number"  value="<?= $nomor ?>" name="nomor" class="form-control">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="form-group">
				<b>Kapal</b>
                <select name="id_kapal" class="form-control" required="" onchange="get_voyage(this.value,'','')">
                  <option value="">Pilih</option>
                  <?php foreach ($this->db->get("kapal")->result() as $k) {
                    echo "<option value='$k->id' ". ($k->id == $id_kapal ? "selected":"") .">$k->nama</option>";
                  } ?>
                </select>
			</div>
		</div>
		<div class="col-lg-4">
			<b>Voyage</b>
            <select name="id_voyage" id="data_vg" class="form-control" required="" onchange="get_ekspedisi(this.value,'','')">
              <option value="">Pilih</option>
            </select>
		</div>
	</div>
	<div class="row">
		<div class="col-lg-4">
			<div class="form-group">
				<b>Ekspedisi</b>
				<select name="id_ekspedisi" id='id_ekspedisi' class="form-control" required="" onchange="get_dari(this.value,'','')">
                  <option value="">Pilih</option>
                  
                </select>
			</div>
		</div>
		<div class="col-lg-4">
			<b>Dari</b>
			<select name="id_dari" id="id_dari" class="form-control select2" required="" onchange="get_tujuan(this.value,'','')">
				<option value="">Pilih</option>
			</select>
		</div>
		<div class="col-lg-4">
			<b>Tujuan</b>
			<select name="id_tujuan" id="id_tujuan" class="form-control select2" required="">
				<option value="">Pilih</option>
			</select>
		</div>
	</div>
	<div class="row">
		<div class="col-lg-3">
			<b>Keuangan</b>
			<input type="text" class="form-control" name="keuangan" required="" value="<?= $keuangan ?>" placeholder="RINI">
		</div>
		<div class="col-lg-9">
			<b>Alamat (Opsional)</b>
			<input type="text" class="form-control" name="alamat" value="<?= $alamat ?>">
		</div>
	</div>
	<div class="row">
		<div class="col-lg-3">
			<b>Term</b>
			<select name="term" id="term" class="form-control select2" required="">
				<option></option>
				<option value="30" <?= ($term == '30' ? 'selected':'')?>> 30 Hari</option>
				<option value="40" <?= ($term == '40' ? 'selected':'')?>>40 Hari</option>
			</select>
		</div>
	</div>
	<div class="row mb-3 mt-3">
		<div class="col-12">
			<button class="btn btn-primary">Simpan Invoice</button>
		</div>
	</div>
</form>

<script>
	
	$(document).ready(function() {
		$("#term").select2({
			placeholder:"Klik Dan Pilih Term"
		});
		$("#id_tujuan").select2({
			placeholder:"Klik Dan Pilih Tujuan"
		});
		$("#id_dari").select2({
			placeholder:"Klik Dan Pilih Asal"
		});
		$("#id_ekspedisi").select2({
			placeholder:"Klik Dan Pilih Ekspedisi"
		});
		$("#data_vg").select2({
			placeholder:"Klik Dan Pilih Voyage"
		});
		$("#term").select2({
			placeholder:"Klik Dan Pilih Term"
		});
		var action = "<?=$action?>";
		if ( action=="EDIT"){
			var id_kapal = "<?=$id_kapal?>";
			var id_voyage = "<?=$id_voyage?>";
			get_voyage(id_kapal,'','');
			// get_ekspedisi(id_voyage);
			var id_ekspedisi = "<?=$id_ekspedisi?>";
			// $("#id_voyage").val(id_voyage).trigger('change');
			
		}
	});

	 function get_voyage(id_kapal,id_kapal2,id_voyage){
		 
		var id_voyagex="<?=$id_voyage?>";
	 	if (id_kapal != ''){
	 		$.ajax({
		        method : 'GET',
		        url : '<?= base_url('admin/voyage/get_voyage_by_id_kapal') ?>/'+id_kapal,
		        success : function(result){
		          	$("#data_vg").html(result);
					$("#data_vg").val(id_voyagex).trigger('change');
		        }
		      })
	 	} else if (id_kapal2 != '' && id_voyage != '') {
			$.ajax({
		        method : 'GET',
		        url : '<?= base_url('admin/voyage/get_voyage_by_id_kapal') ?>/'+id_kapal2+"?id_voyage="+id_voyage,
		        success : function(result){
		         	$("#data_vg").html(result);
				  	$("#data_vg").val(id_voyagex).trigger('change');
		        }
		      })
			  
			
	 	}
    }
	

	function get_ekspedisi(id_voyage){
		var id_ekspedisi = "<?=$id_ekspedisi?>";
		$.ajax({
			method : 'GET',
			url : '<?= base_url('admin/invoice/get_ekspedisi') ?>/'+id_voyage+'?edit_ekspedisi='+id_ekspedisi,
			success : function(result){
				$("#id_ekspedisi").html(result);
				$("#id_ekspedisi").val(id_ekspedisi).trigger('change');
			}
		});
	}

	function get_dari(id_ekspedisi){
		var id_voyage = document.getElementById("data_vg").value;
		var edit_dari = "<?=$id_dari?>";
		$.ajax({
			method : 'GET',
			url : '<?= base_url('admin/invoice/get_dari') ?>/'+id_ekspedisi+'/'+id_voyage+'?edit_dari='+edit_dari,
			success : function(result){
				$("#id_dari").html(result);
				$("#id_dari").val(edit_dari).trigger('change');
			}
		});
	}

	function get_tujuan(dari){
		var id_ekspedisi 	= document.getElementById("id_ekspedisi").value;
		var id_voyage 		= document.getElementById("data_vg").value;
		var edit_tujuan = "<?=$id_tujuan?>";
		$.ajax({
			method : 'GET',
			url : '<?= base_url('admin/invoice/get_tujuan') ?>/'+id_ekspedisi+'/'+id_voyage+'/'+dari,
			success : function(result){
				$("#id_tujuan").html(result);
				$("#id_tujuan").val(edit_tujuan).trigger('change');
				
			}
		});
	}



	$("#form").on("submit",function(e){
		e.preventDefault();
		$.ajax({
			method : "POST",
			url : "<?= base_url('admin/invoice/simpan_invoice') ?>",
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