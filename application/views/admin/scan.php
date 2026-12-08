<!DOCTYPE html>
<html>
<?php $this->load->view('admin/header'); ?>
<body class="hold-transition sidebar-mini layout-fixed">
	<!-- Modal -->
	<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	  <div class="modal-dialog" role="document">
	    <div class="modal-content">
	      <div class='float-right pr-3 pt-2'>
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
      	<div class="row utama">
      		<div class="col-12">
      			<div class="card">
              <div class="card-header">
                <div class="card-title">Filter Log Scan</div>
              </div>
      				<div class="card-body">
      					<form action="" method="post" id="data-post">
                  <div class="row">
                    <div class="form-group col-md-8 col-lg-6 col-xl-4">
                      <label>Kapal</label>
                      <select class='form-control' onchange='get_voyage(this.value)' name='id_kapal' id='id_kapal'>
                        <option value=''></option>
                      </select>
                    </div>
                    <div class="form-group col-md-8 col-lg-6 col-xl-4">
                      <label>Voyage</label>
                      <select class='form-control' onchange='get_status(this.value)' name='id_voyage' id='id_voyage'>
                        <option value=''></option>
                      </select>
                    </div>
                    <div class="form-group col-md-8 col-lg-6 col-xl-4">
                      <label>Status</label>
                      <select class='form-control' name='status' id='status'>
                        <option value=''></option>
                      </select>
                    </div>
                    <div class="form-group col-md-12 col-lg-12 col-xl-12">
                      <button class='form-control btn btn-primary search'>Search</button>
                    </div>
                  </div>     
                </form>
      				</div>
      			</div>
      		</div>
      	</div>
        <div class="row utama">
      		<div class="col-12">
            <div class="card">
              <div class="card-body">
                <h5>Data Scan</h5>
                <div class="table-responsive">
                    <table class="table-bordered table" width="100%" id="mTable" style="font-size: 14px;">
                      <thead>
                        <tr>
                          <th>No.</th>
                          <th>Nomor Stpk</th>
                          <th>Users</th>
                          <th>Kategori</th>
                          <th>Status</th>
                          <th>Tanggal Scan</th>
                          <th>Keterangan</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                    </table>
                  </div>
              </div>
            </div>
      		</div>
      	</div>
        <div class="row">
          <div class="col-12" id="isi"></div>
        </div>
      </div>
    </section>
  </div>
</div>

<?php $this->load->view('admin/footer'); ?>
<script>
  $(document).ready(function() {
    get_kapal();
  });

  $('#id_kapal').select2({
    placeholder:"Klik Dan Pilih Kapal"
  });
  $('#id_voyage').select2({
    placeholder:"Klik Dan Pilih Voyage"
  });
  $('#status').select2({
    placeholder:"Klik Dan Pilih Status"
  });
  var table = $('#mTable').DataTable({
    "processing": true,
    "serverSide": true,
    "order": [],
    "destroy": true,
    "ajax": {
      "url": "<?= base_url("admin/qc/get_scan") ?>",
      "type": "POST",
      "data": ({id_kapal:0,id_voyage:0,status:0})
    }
  });

  $('.search').on("click",function(e){
    e.preventDefault();
    var id_kapal  = document.getElementById("id_kapal").value;
    var id_voyage = document.getElementById("id_voyage").value;
    var status    = document.getElementById("status").value;
    $('#mTable').DataTable({
      "processing": true,
      "serverSide": true,
      "order": [],
      "destroy": true,
      "ajax": {
        "url": "<?= base_url("admin/qc/get_scan") ?>",
        "type": "POST",
        "data": ({id_kapal,id_voyage,status})
      }
    });

  });
  function detail(nomor){
    $.ajax({
        type : "POST",
        dataType  : "json",
        url: "<?= base_url() ?>admin/qc/html_pengecekan",
        data: ({nomor}),
        error: function(a, b) {
          alert("error");
        },
        success: function(result) {
          if (result.status) {
            $(".utama").hide(1000);
            $("body").addClass("sidebar-collapse");
            $("#isi").html(result.message);
          } else {
            Swal.fire("",result.message,"warning");
          }
        }
      })
  }
  function get_kapal(){
    $.ajax({
      method : 'GET',
      url : '<?= base_url('admin/qc/get_kapal') ?>',
      success : function(result){
        $("#id_kapal").html(result);
      }
    })
  }
  function get_voyage(id_kapal){
    $.ajax({
      method : 'GET',
      url : '<?= base_url('admin/qc/get_voyage') ?>/'+id_kapal,
      success : function(result){
        $("#id_voyage").html(result);
      }
    })
  }
  
  function get_status(id_voyage){
    var id_kapal = document.getElementById("id_kapal").value;
    $.ajax({
      method : 'GET',
      url : '<?= base_url('admin/qc/get_status') ?>/'+id_kapal+'/'+id_voyage,
      success : function(result){
        $("#status").html(result);
      }
    })
  }
  // $("#data-post").on("submit",function(e){
  //   e.preventDefault();
  //   $.ajax({
  //       method: "POST",
  //       data: new FormData(this),
  //       url: "<?= base_url() ?>admin/qc/html_pengecekan",
  //       processData: false,
  //       dataType : "json",
  //       contentType: false,
  //       error: function(a, b) {
  //         alert("error");
  //       },
  //       success: function(result) {
  //         if (result.status) {
  //           $("body").addClass("sidebar-collapse");
  //           $("#isi").html(result.message);
  //         } else {
  //           Swal.fire("",result.message,"warning");
  //         }
  //       }
  //     })
  // });
</script>
</body>
</html>
