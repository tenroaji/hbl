	<input type="hidden" name="action" value="<?= $action ?>">
	<div class="row">
		<div class="col-lg-6">
			<div class="form-group ">
				<label>No. Ref</label>
				<input type="text" class="form-control" required="" value="<?= $no_ref ?>" id="no_ref" placeholder="Input No.Referensi">
				<input type="hidden" class="form-control" required="" value="<?= $no_ref ?>" id="no_ref_edit" placeholder="Input No.Referensi">
				<input type="hidden" class="form-control" value="<?= $action ?>" id="action">
			</div>   
		</div>   
		
		<div class="col-lg-6">
			<div class="form-group ">
				<label>Tanggal Kas</label>
				<input type="date" id="tgl_kas" value="<?= $tgl_kas?>" class="form-control">
			</div>     
		</div>     
		<div class="col-lg-6">
			<div class="form-group">
				Akun Kas
				<select class='form-control' name='id_akun'  id='id_akun'>
					<option></option>
					<?php 
						foreach ($this->db->query("select * from akun where level1!='' and level2 != ''")->result() as $k) {
							echo "<option value='$k->id' ".($k->id==$id_akun ? 'selected':'').">$k->nama</option>";
						} 
					?>
				</select>
			</div>
		</div>
		<div class="col-lg-6">
			<div class="form-group">
				Dari
				<input type="text" class="form-control" required="" value="<?= $dari ?>" id="dari">
			</div>
		</div>
		<div class="col-lg-12">
			<div class="form-group">
				Keterangan
				<textarea id="keterangan" class="form-control" rows="2"><?= $keterangan ?></textarea>
			</div>
		</div>
	</div>
	<hr size='10px'>
	<center><h5><strong>ALOKASI DANA</strong></h5></center>
	<hr size='10px'>
	<div class="row">
		<div class="col-lg-6">
			<div class="form-group">
				Akun Kas 
				<select class='form-control' name='id_akun_terima'  id='id_akun_terima'>
					<option></option>
					<?php 
						foreach ($this->db->query("select * from akun where level1 != '' and level2 != ''")->result() as $k) {
							echo "<option value='$k->id' >$k->nama</option>";
						} 
					?>
				</select>
			</div>
		</div>
		<div class="col-lg-6">
			<div class="form-group">
				Nilai
				<input type="number" class="form-control" name="nilai" id='nilai'>
			</div>
		</div>
		<div class="col-lg-6">
			<div class="form-group">
				Dept
				<input type="text" class="form-control" name="dept" id='dept'>
			</div>
		</div>
		<div class="col-lg-6">
			<div class="form-group">
				Job
				<input type="text" class="form-control" name="job" id='job'>
			</div>
		</div>
		
		<div class="col-lg-12">
			<div class="form-group">
				<center>
					<button class="btn btn-success" id='add-rinci'>Tambah Alokasi Dana</button>
					<button class="btn btn-warning" id='del-rinci'>Hapus Alokasi Dana</button>
				</center>
			</div>
		</div>
		<div class="col-lg-12">
			<div class="table-responsiv">
				<table class="table table-bordered table-stripped" id="data2" width="100%" style="font-size: 14px">
					<thead>
						<tr>
							<th>KODE</th>
							<th>NAMA AKUN</th>
							<th>DEPT</th>
							<th>NILAI</th>
							<th>JOB</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
	</div>
	<button class="btn btn-primary" id='simpan-rinci'>SIMPAN</button>
	<button class="btn btn-danger" data-dismiss="modal" type="button">BATAL</button>

<script>
	

 	$(document).ready(function() {
		var no_ref = "<?= $no_ref;?>"
		var table2 = $('#data2').DataTable({
			"destroy": true,
			"select" : true,
			responsive : true,
			"order": [],
			select: true,
			"ajax": {
				"url": "<?= base_url("admin/kas/kas_masuk/get_detail")?>",
				"type": "POST",
				"data":({no_ref})
			}
			//optional
			
		});
		$('#data2 tbody').on('click', 'tr', function () {
			if ( $(this).hasClass('selected') ) {
				$(this).removeClass('selected');
				$('td', this).css('background-color', '');
				
			}
			else {
				//hapus class selected datatables #table2.$('tr.selected').removeClass('selected');
				$(this).addClass('selected');
				var rowData = table2.row('.selected').data();
				//table2.row('.selected').remove().draw( false );
				var color = '#1C3FAA';
				var rgbaCol = 'rgba(' + parseInt(color.slice(-6,-4),16)
					+ ',' + parseInt(color.slice(-4,-2),16)
					+ ',' + parseInt(color.slice(-2),16)
					+',0.5)';
				$('td', this).css('background-color', rgbaCol);
				// $('td', this).css('background-opacity', 0.4);
			}
			
		} );
		
		
		$("#add-rinci").on("click",function(e){
			e.preventDefault();
			var id_akun = $("#id_akun_terima option:selected").val();
			var nm_akun = $("#id_akun_terima option:selected").text();
			var nilai 	= document.getElementById("nilai").value;
			var dept 	= document.getElementById("dept").value;
			var job 	= document.getElementById("job").value;
			if(id_akun==''){
				Swal.fire({
					html: '<h4>Akun Alokasi Dana Tidak Boleh Kosong</h4>',
					icon: 'warning'
				});
				return false;
			}
			if(nilai==''){
				Swal.fire({
					html: '<h4>Nilai Alokasi Dana Tidak Boleh Kosong</h4>',
					icon: 'warning'
				});
				return false;
			}

			table2.row.add([
				id_akun,nm_akun,dept,nilai,job
			]).draw(false);
			
			$("#id_akun_terima").val(null).trigger("change");
			document.getElementById("nilai").value="";
			document.getElementById("dept").value="";
			document.getElementById("job").value="";
		});
		$('#del-rinci').on('click', function (e) {
			e.preventDefault();
			//hapus selected datatables
			table2.rows('.selected').remove().draw( false );
			table2.$('tr.selected').removeClass('selected');
		});
		$('#simpan-rinci').on('click', function (e) {
			e.preventDefault();
			var no_ref 		= document.getElementById("no_ref").value;
			var no_ref_edit	= document.getElementById("no_ref_edit").value;
			var tgl_kas 	= document.getElementById("tgl_kas").value;
			var id_akun		= document.getElementById("id_akun").value;
			var dari		= document.getElementById("dari").value;
			var ket			= document.getElementById("keterangan").value;
			var status 		= document.getElementById("action").value;
			if(no_ref==''){
				Swal.fire({
					html: '<h4>No.Ref Tidak Boleh Kosong</h4>',
					icon: 'warning'
				});
				return false;
			}
			if(tgl_kas==''){
				Swal.fire({
					html: '<h4>Tanggal Kas Tidak Boleh Kosong</h4>',
					icon: 'warning'
				});
				return false;
			}
			if(id_akun==''){
				Swal.fire({
					html: '<h4>Akun Asaal Tidak Boleh Kosong</h4>',
					icon: 'warning'
				});
				return false;
			}
			if(dari==''){
				Swal.fire({
					html: '<h4>Dari Tidak Boleh Kosong</h4>',
					icon: 'warning'
				});
				return false;
			}
			if(ket==''){
				Swal.fire({
					html: '<h4>Keterangan Tidak Boleh Kosong</h4>',
					icon: 'warning'
				});
				return false;
			}
			if($('#data2').DataTable().rows().data().length<1){
				Swal.fire({
					html: '<h4>Alokasi Dana Tidak Boleh Kosong</h4>',
					icon: 'warning'
				});
				return false;
			}
			a1 = [];
			a2 = [];
			a3 = [];
			a4 = [];
			var rowData = $('#data2').DataTable().rows().data();
			for(var q=0;q<rowData.length;q++){
                
                a1.push(rowData[q][0]);
                a2.push(rowData[q][2]);
                a3.push(rowData[q][3]);
                a4.push(rowData[q][4]);
            }   
            id_akun_terima	= (a1.join('||'));
            dept			= (a2.join('||'));
            nilai			= (a3.join('||'));
            job				= (a4.join('||'));
			
			$.ajax({
                type : "POST",
                dataType  : "json",
                url : '<?php echo base_url(); ?>admin/kas/kas_masuk/save', 
                data : ({
					status,no_ref,no_ref_edit, tgl_kas, id_akun, dari, ket, id_akun_terima, dept, nilai, job
				}),
				beforeSend : function(){
					swal.fire({
                        title:"Proses Penyimpanan Data", 
                        text:"Tunggu Sebentar",
                        width:"400px",
                        imageUrl: "<?php echo base_url();?>/assets/images/loading2.gif", 
                        showConfirmButton: false,
                        // showCancelButton: false,
                        // allowOutsideClick: false
						button: false,     
                        closeOnClickOutside: false,
                        closeOnEsc: false,
                        allowOutsideClick: false,
                    });
                
                },
                success	: function (data){
					Swal.fire({
						html: '<h4>Data Berhasil Tersimpan</h4>',
						icon: 'success'
					});
					$('#mTable').DataTable().ajax.reload();
					$("#myModal").modal("hide");
                }
            });       
		});

  	});


	$('#id_akun').select2({
		placeholder:"Klik Dan Pilih Akun Kas Asal"
	});
	$('#id_akun_terima').select2({
		placeholder:"Klik Dan Pilih Akun Kas Tujuan"
	});

	$("#form").on("submit",function(e){
		e.preventDefault();
		$.ajax({
			method : "POST",
			url : "<?= base_url('admin/keuangan/keuangan/simpan') ?>",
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