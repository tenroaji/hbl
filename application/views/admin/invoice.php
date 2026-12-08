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
                          <button class='btn btn-primary btn-sm' id='tambah'>Tambah Invoice</button>
                        </div>
                      ";
                    }
                  ?>
                  
                  <div class="col-12">
                    <div class="table-responsiv">
                      <table class="table table-bordered table-stripped" id="mTable" width="100%" style="font-size: 14px">
                        <thead>
                          <tr>
                            <th>No</th>
                            <th>No Invoice</th>
                            <th>Nama kapal</th>
                            <th>No Voyage</th>
                            <th>Pengirim</th>
                            <th>Tgl Berangkat</th>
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
    $("#tambah").click(function(){
      $.ajax({
        method : "POST",
        url : "<?= base_url("admin/invoice/form_invoice") ?>",
        success : function(result){
          $("#myModal .modal-body").html(result);
          $("#myModal .modal-title").text("Tambah Invoice");
          $("#myModal").modal("show");
        }
      })
    });
    
    function cetak(id){
      $.ajax({
        method : "POST",
        url : "<?= base_url("admin/invoice/modal_cetak_invoice/") ?>"+id,
        success : function(result){
          $("#myModal .modal-body").html(result);
          $("#myModal .modal-title").text("Modal Cetak Invoice");
          $("#myModal").modal("show");
        }
      })
    }
    

    function edit(id){
      $.ajax({
        method : "GET",
        url : "<?= base_url("admin/invoice/form_invoice/") ?>"+id,
        success : function(result){
          $("#myModal .modal-body").html(result);
          $("#myModal .modal-title").text("Edit Invoice");
          $(".select2").select2();
          $("#myModal").modal("show");

        }
      })
    }

    $('#mTable').DataTable({ 
    
      "processing": true, //Feature control the processing indicator.
      "serverSide": true, //Feature control DataTables' server-side processing mode.
      "order": [], //Initial no order.
    
      // Load data for the table's content from an Ajax source
      "ajax": {
          "url": "<?= base_url("admin/invoice/get_invoice")?>",
          "type": "POST",
          "data":({updated:updated,deleted:deleted})
      },
    
      //Set column definition initialisation properties.
      "columnDefs": [
      { 
          "targets": [ 0,6 ], //first column / numbering column
          "orderable": false, //set not orderable
      },
      ],
    
    });
</script>
</body>
</html>
