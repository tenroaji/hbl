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
<!-- Modal Large (Bulk Update Harga per Kategori) -->
<div class="modal fade" id="modalBulkHarga" tabindex="-1" role="dialog" aria-labelledby="modalBulkHargaLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalBulkHargaLabel">Update Harga Berdasarkan Kategori</h5>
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
                    <div class="row mb-3 align-items-end">
                      <div class="col-md-2 col-sm-6 mb-2">
                        <label for="f_kategori" class="mb-1"><b>Kategori</b></label>
                        <select id="f_kategori" class="form-control form-control-sm select2-filter">
                          <option value="">Semua Kategori</option>
                          <?php foreach ($kategori_list->result() as $d) { ?>
                            <option value="<?= $d->id ?>"><?= htmlspecialchars($d->nama_kategori . (!empty($d->singkatan) ? ' (' . $d->singkatan . ')' : ''), ENT_QUOTES, 'UTF-8') ?></option>
                          <?php } ?>
                        </select>
                      </div>
                      <div class="col-md-3 col-sm-6 mb-2">
                        <label for="f_kat_kendaraan" class="mb-1"><b>Merk / Type</b></label>
                        <select id="f_kat_kendaraan" class="form-control form-control-sm select2-filter">
                          <option value="">Semua Merk/Type</option>
                          <?php foreach ($kat_kendaraan_list->result() as $d) { ?>
                            <option value="<?= $d->id ?>"><?= htmlspecialchars($d->nama . (!empty($d->singkatan) ? ' (' . $d->singkatan . ')' : ''), ENT_QUOTES, 'UTF-8') ?></option>
                          <?php } ?>
                        </select>
                      </div>
                      <div class="col-md-2 col-sm-6 mb-2">
                        <label for="f_ekspedisi" class="mb-1"><b>Pengirim / Ekspedisi</b></label>
                        <select id="f_ekspedisi" class="form-control form-control-sm select2-filter">
                          <option value="">Semua Ekspedisi</option>
                          <?php foreach ($ekspedisi_list->result() as $d) { ?>
                            <option value="<?= $d->id ?>"><?= htmlspecialchars($d->nama_ekspedisi, ENT_QUOTES, 'UTF-8') ?></option>
                          <?php } ?>
                        </select>
                      </div>
                      <div class="col-md-2 col-sm-6 mb-2">
                        <label for="f_dari" class="mb-1"><b>Keberangkatan</b></label>
                        <select id="f_dari" class="form-control form-control-sm select2-filter">
                          <option value="">Semua Asal</option>
                          <?php foreach ($wilayah->result() as $d) { ?>
                            <option value="<?= $d->id ?>"><?= htmlspecialchars($d->nama, ENT_QUOTES, 'UTF-8') ?></option>
                          <?php } ?>
                        </select>
                      </div>
                      <div class="col-md-2 col-sm-6 mb-2">
                        <label for="f_tujuan" class="mb-1"><b>Tujuan</b></label>
                        <select id="f_tujuan" class="form-control form-control-sm select2-filter">
                          <option value="">Semua Tujuan</option>
                          <?php foreach ($wilayah->result() as $d) { ?>
                            <option value="<?= $d->id ?>"><?= htmlspecialchars($d->nama, ENT_QUOTES, 'UTF-8') ?></option>
                          <?php } ?>
                        </select>
                      </div>
                      <div class="col-md-1 col-sm-6 mb-2">
                        <button type="button" id="btnResetMerk" class="btn btn-outline-secondary btn-sm btn-block" title="Reset Filter">
                          <i class="fa fa-undo"></i>
                        </button>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-12 mb-3">
                        <button class="btn btn-sm btn-primary created mr-1" id="tambah"><i class="fa fa-plus"></i> Tambah Harga</button>
                        <?php if ((int)$updated === 1) { ?>
                          <button class="btn btn-sm btn-warning" id="btnUpdateHargaKategori"><i class="fa fa-edit"></i> Update Harga per Kategori</button>
                        <?php } ?>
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
                    <div class="row mb-3 align-items-end">
                      <div class="col-md-4 col-sm-6 mb-2">
                        <label for="fk_kategori" class="mb-1"><b>Filter Kategori</b></label>
                        <select id="fk_kategori" class="form-control form-control-sm select2-filter">
                          <option value="">Semua Kategori</option>
                          <?php foreach ($kategori_list->result() as $d) { ?>
                            <option value="<?= $d->id ?>"><?= htmlspecialchars($d->nama_kategori . (!empty($d->singkatan) ? ' (' . $d->singkatan . ')' : ''), ENT_QUOTES, 'UTF-8') ?></option>
                          <?php } ?>
                        </select>
                      </div>
                      <div class="col-md-4 col-sm-6 mb-2">
                        <label for="fk_ekspedisi" class="mb-1"><b>Filter Ekspedisi</b></label>
                        <select id="fk_ekspedisi" class="form-control form-control-sm select2-filter">
                          <option value="">Semua Ekspedisi</option>
                          <?php foreach ($ekspedisi_list->result() as $d) { ?>
                            <option value="<?= $d->id ?>"><?= htmlspecialchars($d->nama_ekspedisi, ENT_QUOTES, 'UTF-8') ?></option>
                          <?php } ?>
                        </select>
                      </div>
                      <div class="col-md-2 col-sm-6 mb-2">
                        <button type="button" id="btnResetKategori" class="btn btn-outline-secondary btn-sm">
                          <i class="fa fa-undo"></i> Reset Filter
                        </button>
                      </div>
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

  $('.select2-filter').select2({
    allowClear: true,
    width: '100%'
  });

  var tableMerk = $('#mTable').DataTable({
    "processing": true,
    "serverSide": true,
    "order": [],
    "ajax": {
      "url": "<?= base_url("admin/master_data/get_harga")?>",
      "type": "POST",
      "global": false,
      "data": function(d) {
        d.updated          = updated;
        d.deleted          = deleted;
        d.id_kategori      = $('#f_kategori').val();
        d.id_kat_kendaraan = $('#f_kat_kendaraan').val();
        d.id_ekspedisi     = $('#f_ekspedisi').val();
        d.dari             = $('#f_dari').val();
        d.tujuan           = $('#f_tujuan').val();
      }
    }
  });

  $('#f_kategori, #f_kat_kendaraan, #f_ekspedisi, #f_dari, #f_tujuan').on('change', function() {
    tableMerk.ajax.reload();
  });

  $('#btnResetMerk').on('click', function() {
    $('#f_kategori, #f_kat_kendaraan, #f_ekspedisi, #f_dari, #f_tujuan').val('').trigger('change.select2');
    tableMerk.search('').draw();
  });

  var tableKategoriInited = false;
  var tableKategori = null;
  function initTableKategori() {
    if (tableKategoriInited) return;
    tableKategoriInited = true;
    tableKategori = $('#tableKategori').DataTable({
      "processing": true,
      "serverSide": true,
      "order": [],
      "ajax": {
        "url": "<?= base_url("admin/master_data/get_harga_kategori") ?>",
        "type": "POST",
        "global": false,
        "data": function(d) {
          d.updated      = updated;
          d.deleted      = deleted;
          d.id_kategori  = $('#fk_kategori').val();
          d.id_ekspedisi = $('#fk_ekspedisi').val();
        }
      },
      "columnDefs": [{
        "targets": [0, 7],
        "orderable": false
      }]
    });
  }

  $('#fk_kategori, #fk_ekspedisi').on('change', function() {
    if (tableKategori) {
      tableKategori.ajax.reload();
    }
  });

  $('#btnResetKategori').on('click', function() {
    $('#fk_kategori, #fk_ekspedisi').val('').trigger('change.select2');
    if (tableKategori) {
      tableKategori.search('').draw();
    }
  });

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

  $("#btnUpdateHargaKategori").click(function(){
    $.ajax({
      method : "POST",
      url : "<?= base_url("admin/master_data/form_update_harga_kategori") ?>",
      data : {
        id_kategori  : $('#f_kategori').val(),
        id_ekspedisi : $('#f_ekspedisi').val(),
        dari         : $('#f_dari').val(),
        tujuan       : $('#f_tujuan').val()
      },
      success : function(result){
        $("#modalBulkHarga .modal-body").html(result);
        $("#modalBulkHarga .modal-title").text("Update Harga Merk/Type Berdasarkan Kategori");
        $("#modalBulkHarga").modal("show");
      },
      error : function(xhr){
        var msg = (xhr.responseJSON && xhr.responseJSON.msg) ? xhr.responseJSON.msg : 'Gagal memuat form update harga';
        Swal.fire({ html: '<h4>' + msg + '</h4>', icon: 'error' });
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
