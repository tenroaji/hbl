<!DOCTYPE html>
<html>
<?php $this->load->view('admin/header'); ?>
<body class="hold-transition sidebar-mini layout-fixed">
	<!-- Modal -->
	<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	  <div class="modal-dialog modal-lg" role="document">
	    <div class="modal-content">
	      <div class="modal-header">
	        <h5 class="modal-title">Modal title</h5>
	        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	          <span aria-hidden="true">&times;</span>
	        </button>
	      </div>
	      <div class="modal-body">
	      </div>
	    </div>
	  </div>
	</div>
<div class="wrapper">
  <?php $this->load->view('admin/navbar'); ?>
  <?php $this->load->view('admin/sidebar'); ?>
  <div class="content-wrapper">
    <?php $this->load->view('admin/wrapper_header'); ?>
    <section class="content">
      <div class="container-fluid">
      	<div class="row">
      		<div class="col-12">
      			<div class="card">
      				<div class="card-body">
      					<div class="row">
      						<div class="col-12 mb-3 created">
      							<button class="btn btn-primary btn-sm" id="tambah">Tambah Kas Masuk</button>
      						</div>
      						<div class="col-12">
      							<div class="table-responsiv">
      								<table class="table table-bordered table-stripped" id="mTable" width="100%" style="font-size: 14px">
      									<thead>
      										<tr>
	      										<th>No</th>
                                                <th>No. Ref</th>
	      										<th>Tanggal Kas</th>
	      										<th>Nilai</th>
												<th>Dari</th>
	      										<th>Keterangan</th>
	      										<th>#</th>
	      									</tr>
      									</thead>
      								</table>
      							</div>
      						</div>
      					</div>
      				</div>
      			</div>
      		</div>
      	</div>
      </div>
    </section>
  </div>
</div>

<?php $this->load->view('admin/footer'); ?>
<script>

	var updated = <?= $updated ?>;
	var deleted = <?= $deleted ?>;
	var created = <?= $created ?>;
	if(created == 0){
		$('.created').hide(500);
	}
	$('#mTable').DataTable({ 

  	"processing": true, //Feature control the processing indicator.
  	"serverSide": true, //Feature control DataTables' server-side processing mode.
  	"order": [], //Initial no order.

  	// Load data for the table's content from an Ajax source
  	"ajax": {
  	    "url": "<?= base_url("admin/kas/kas_masuk/get_data")?>",
  	    "type": "POST",
      	"data":({updated:updated,deleted:deleted})
  	},

  	//Set column definition initialisation properties.
  	"columnDefs": [
		{ 
			"targets": [ 0,5 ], //first column / numbering column
			"orderable": false, //set not orderable
		},
  	],

	});

	var t = $('#mTable2').DataTable({select:true});
	

	$('#mTable2 tbody').on( 'click', 'tr', function () {
		if ( $(this).hasClass('selected') ) {
			$(this).removeClass('selected');
		}
		else {
			t.$('tr.selected').removeClass('selected');
			$(this).addClass('selected');
		}
	} );

	$('#button').click( function () {
		t.row('.selected').remove().draw( false );
	} );

	$("#tambah").click(function(){
		$.ajax({
			method : "POST",
			url : "<?= base_url("admin/kas/kas_masuk/form") ?>",
			success : function(result){
				$("#myModal .modal-body").html(result);
				$("#myModal .modal-title").text("Input Kas Masuk");
				$("#myModal").modal("show");
			}
		})
	});

	function edit(id){
	  $.ajax({
	    method : "GET",
	    url : "<?= base_url("admin/kas/kas_masuk/form?id=") ?>"+id,
	    success : function(result){
	      $("#myModal .modal-body").html(result);
	      $("#myModal .modal-title").text("EDIT KAS MASUK");
	      $("#myModal").modal("show");
	    }
	  })
	}

	function cetak(id){
		$.ajax({
      		method : "GET",
      		url : '<?= base_url('admin/kas/kas_masuk/modal_cetak') ?>',
      		data : {id},
      		error:function(jqXHR, textStatus, errorThrown) {
              alert('Error : '+jqXHR.status);
            },
      		success : function(result){
        		$("#myModal .modal-body").html(result);
        		$("#myModal .modal-title").text("Modal Cetak");
        		$("#myModal").modal("show");
			}
	  	})
	
    }

	function hapus_kas(id){
		Swal.fire({
		  html: '<h4>Anda yakin ingin menghapus data yang dipilih</h4>',
		  icon: 'warning',
		  showCancelButton: true,
		  confirmButtonColor: '#3085d6',
		  cancelButtonColor: '#d33',
		  confirmButtonText: 'Iya',
		  cancelButtonText: 'Tidak'
		}).then((result) => {
		  if (result.value) {
		  	$.ajax({
		  		method : "POST",
		  		url : '<?= base_url('admin/kas/kas_masuk/delete') ?>',
		  		data : {id},
		  		dataType : "json",
		  		error : function(a,b){alert("error")},
		  		success : function(result){
		  			if (result.status==0){
						Swal.fire({
							icon : "error",
							html : "<h4>"+result.msg+"</h4>"
						});	
		  			}
					else {
						Swal.fire({
							icon : "success",
							html : "<h4>"+result.msg+"</h4>"
						});
						$("#mTable").DataTable().ajax.reload();  
					}
		  		}
		  	})
		  }
		})
	}
</script>
</body>
</html>
