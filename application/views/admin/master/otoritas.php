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
                  <?php
                    if($created == 1){
                      echo"
                        <div class='col-12 mb-3'>
                          <button class='btn btn-sm btn-primary' id='tambah'>Tambah otoritas</button>
                        </div>
                      ";
                    }
                  ?>
      						<div class="col-md-12">
      							<div class="table-responsive">
      								<table class="table table-bordered table-striped" style="width: 100%;font-size: 14px" id="mTable">
      									<thead>
      										<tr>
      											<th>No</th>
      											<th>Jenis</th>
      											<th>Nama Lengkap</th>
      											<th>Username</th>
      											<th>Email</th>
      											<th>Nomor Hp/Wa</th>
      											<th>Status</th>
      											<th>#</th>
      										</tr>
      									</thead>
      									<tbody></tbody>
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
 $('#mTable').DataTable({ 

  "processing": true, //Feature control the processing indicator.
  "serverSide": true, //Feature control DataTables' server-side processing mode.
  "order": [], //Initial no order.

  // Load data for the table's content from an Ajax source
  "ajax": {
      "url": "<?= base_url("admin/master_data/get_otoritas")?>",
      "type": "POST",
      "data":({updated:updated,deleted:deleted})
  },

  //Set column definition initialisation properties.
  "columnDefs": [
  { 
      "targets": [ 0,5,6,7 ], //first column / numbering column
      "orderable": false, //set not orderable
  },
  ],

});

$("#tambah").click(function(){
	$.ajax({
		method : "POST",
		url : "<?= base_url("admin/master_data/form_otoritas") ?>",
		success : function(result){
			$("#myModal .modal-body").html(result);
			$("#myModal .modal-title").text("Tambah Akun");
			$("#myModal").modal("show");
		}
	})
});

function edit(id){
  $.ajax({
    method : "GET",
    url : "<?= base_url("admin/master_data/form_otoritas/") ?>"+id,
    success : function(result){
      $("#myModal .modal-body").html(result);
      $("#myModal .modal-title").text("Edit Akun");
      $(".select2").select2();
      $("#myModal").modal("show");
    }
  })
}
</script>
</body>
</html>