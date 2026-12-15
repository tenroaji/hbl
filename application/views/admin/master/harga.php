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
      				<div class="card-header p-2">
                <ul class="nav nav-pills" id="hargaTabs" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link active" id="tab-merk-link" data-toggle="pill" href="#tabMerk" role="tab">Harga Merk / Type</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="tab-kategori-link" data-toggle="pill" href="#tabKategori" role="tab">Harga Berdasarkan Kategori</a>
                  </li>
                </ul>
              </div>
      				<div class="card-body">
                <div class="tab-content">
                  <!-- Tab 1: Harga Merk / Type -->
                  <div class="tab-pane fade show active" id="tabMerk" role="tabpanel">
                    <div class="row">
                      <div class='col-12 mb-3 created'>
                        <button class='btn btn-sm btn-primary' id='tambah'>Tambah Harga</button>
                      </div>
                      <div class="col-md-12">
                        <div class="table-responsive">
                          <table class="table table-bordered table-striped" style="width: 100%;font-size: 14px" id="mTable">
                            <thead>
                              <tr>
                                <th>No</th>
                                <th>Merk/Type</th>
                                <th>Singkatan</th>
                                <th>Pengirim</th>
                                <th>Keberangkatan</th>
                                <th>Tujuan</th>
                                <th>Harga Default</th>
                                <th>Harga Muatan</th>
                                <th>#</th>
                              </tr>
                            </thead>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Tab 2: Harga Berdasarkan Kategori -->
                  <div class="tab-pane fade" id="tabKategori" role="tabpanel">
                    <?php if (empty($harga_kategori_ready)) { ?>
                      <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Tabel <code>harga_kategori</code> belum tersedia di database. Jalankan terlebih dahulu skrip SQL pada <code>sql/optimasi_rbac_stpk.sql</code>.
                      </div>
                    <?php } ?>
                    <div class="alert alert-info py-2" style="font-size: 13px;">
                      <i class="fas fa-info-circle mr-1"></i>
                      <b>Aturan Prioritas:</b> Pengaturan harga berdasarkan <b>Kategori + Ekspedisi</b> (Asal Jakarta = <b>Muatan</b>, Asal di Luar Jakarta = <b>Bongkaran</b>) diprioritaskan. Jika belum diatur / dikosongkan, sistem otomatis memakai harga dari <b>Merk / Type</b>.
                    </div>
                    <div class="row">
                      <div class='col-12 mb-3 created'>
                        <button class='btn btn-sm btn-primary' id='tambahKategori'><i class="fa fa-plus"></i> Tambah Harga Kategori</button>
                      </div>
                      <div class="col-md-12">
                        <div class="table-responsive">
                          <table class="table table-bordered table-striped" style="width: 100%;font-size: 14px" id="tableKategori">
                            <thead>
                              <tr>
                                <th rowspan="2" style="vertical-align: middle;">No</th>
                                <th rowspan="2" style="vertical-align: middle;">Kategori</th>
                                <th rowspan="2" style="vertical-align: middle;">Ekspedisi</th>
                                <th colspan="2" class="text-center">Dari Jakarta (Muatan)</th>
                                <th colspan="2" class="text-center">Di Luar Jakarta (Bongkaran)</th>
                                <th rowspan="2" style="vertical-align: middle;">#</th>
                              </tr>
                              <tr>
                                <th>Tidak Bermuatan</th>
                                <th>Bermuatan</th>
                                <th>Tidak Bermuatan</th>
                                <th>Bermuatan</th>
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
  if(created==0){
    $('.created').hide(500);
  }

  $('#mTable').DataTable({
    "processing": true,
    "serverSide": true,
    "order": [],
    "ajax": {
      "url": "<?= base_url("admin/master_data/get_harga")?>",
      "type": "POST",
      "data": ({updated: updated, deleted: deleted})
    }
  });

  var tableKategoriInited = false;
  function initTableKategori() {
    if (tableKategoriInited) return;
    tableKategoriInited = true;
    $('#tableKategori').DataTable({
      "processing": true,
      "serverSide": true,
      "order": [],
      "ajax": {
        "url": "<?= base_url("admin/master_data/get_harga_kategori") ?>",
        "type": "POST",
        "data": ({updated: updated, deleted: deleted})
      },
      "columnDefs": [{
        "targets": [0, 7],
        "orderable": false
      }]
    });
  }

  $('#tab-kategori-link').on('shown.bs.tab', function() {
    initTableKategori();
  });

  $("#tambah").click(function(){
    $.ajax({
      method : "POST",
      url : "<?= base_url("admin/master_data/form_harga") ?>",
      success : function(result){
        $("#myModal .modal-body").html(result);
        $("#myModal .modal-title").text("Tambah Harga");
        $("#myModal").modal("show");
      }
    });
  });

  function edit(id){
    $.ajax({
      method : "POST",
      url : "<?= base_url("admin/master_data/form_harga") ?>/"+id,
      success : function(result){
        $("#myModal .modal-body").html(result);
        $("#myModal .modal-title").text("Edit Harga");
        $("#myModal").modal("show");
      }
    });
  }

  $("#tambahKategori").click(function(){
    $.ajax({
      method : "POST",
      url : "<?= base_url("admin/master_data/form_harga_kategori") ?>",
      success : function(result){
        $("#myModal .modal-body").html(result);
        $("#myModal .modal-title").text("Tambah Harga Berdasarkan Kategori");
        $("#myModal").modal("show");
      }
    });
  });

  function editKategoriHarga(id){
    $.ajax({
      method : "POST",
      url : "<?= base_url("admin/master_data/form_harga_kategori") ?>/"+id,
      success : function(result){
        $("#myModal .modal-body").html(result);
        $("#myModal .modal-title").text("Edit Harga Berdasarkan Kategori");
        $("#myModal").modal("show");
      }
    });
  }
</script>
</body>
</html>
