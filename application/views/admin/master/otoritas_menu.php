<!DOCTYPE html>
<html>
<?php $this->load->view('admin/header'); ?>
<body class="hold-transition sidebar-mini layout-fixed">
<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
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
      						<div class="col-6 mb-3">
                    <select id="id_role" class="form-control">
                      <option></option>
                    </select>
      						</div>
      						<div class="col-md-12">
      							<div class="table-responsive">
      								<table class="table table-bordered table-striped" style="width: 100%;font-size: 14px" id="mTable">
      									<thead>
      										<tr>
      											<th>No</th>
      											<th>Nama Role</th>
      											<th>Nama Menu</th>
      											<th>Status Menu</th>
      											<th>Create</th>
      											<th>Update</th>
      											<th>Delete</th>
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

  
  $('#id_role').select2({
    placeholder: "Klik Dan Pilih Role Yang Ingin Di Tampilkan"
  });

 

  $("#tambah").click(function(){
    $.ajax({
      method : "POST",
      url : "<?= base_url("admin/master_data/form_filter_kategori") ?>",
      success : function(result){
        $("#myModal .modal-body").html(result);
        $("#myModal .modal-title").text("Tambah Filter Kategori");
        $("#myModal").modal("show");
      }
    })
  });

  function edit(id){
    $.ajax({
      method : "POST",
      url : "<?= base_url("admin/master_data/form_otoritas_menu") ?>/"+id,
      success : function(result){
        $("#myModal .modal-body").html(result);
        $("#myModal .modal-title").text("Edit Otoritas Menu");
        $("#myModal").modal("show");
      }
    })
  }

		$.ajax({
			method : 'GET',
			url : '<?= base_url('admin/master_data/get_role') ?>',
			success : function(result){
				$("#id_role").html(result);
			}
		});

  table3 = $('#mTable').DataTable({
    "processing": true,
    "serverSide": true,
    "order": [],
    "destroy":true,
    "ajax": {
      "url": "<?= base_url("admin/master_data/get_otoritas_menu") ?>",
      "type": "POST"
    }
  });

  $('#id_role').change(function(){
    var id_role = this.value;
    $('#mTable').DataTable({
    "processing": true,
    "serverSide": true,
    "order": [],
    "destroy":true,
    "ajax": {
      "url": "<?= base_url("admin/master_data/get_otoritas_menu") ?>",
      "type": "POST",
      "data":({id_role})
    }
  });
  });
</script>
</body>
</html>