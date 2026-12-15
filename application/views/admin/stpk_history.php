<!DOCTYPE html>
<html>
<?php $this->load->view('admin/header'); ?>
<body class="hold-transition sidebar-mini layout-fixed">

<!-- Modal Detail Perubahan -->
<div class="modal fade" id="historyModal" tabindex="-1" role="dialog" aria-labelledby="historyModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="historyModalLabel">Detail Perubahan STPK</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="historyModalBody"></div>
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
        <?php if (!$table_ready) { ?>
          <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle mr-1"></i>
            Tabel <code>histori_stpk</code> belum tersedia di database. Jalankan terlebih dahulu skrip SQL pada <code>sql/optimasi_rbac_stpk.sql</code>.
          </div>
        <?php } ?>

        <div class="card">
          <div class="card-body">
            <form id="filterHistoryForm" class="row align-items-end mb-3">
              <div class="col-md-2 col-sm-6 mb-2">
                <label for="f_nomor"><b>Nomor STPK</b></label>
                <input type="text" id="f_nomor" class="form-control form-control-sm" value="<?= htmlspecialchars((string)$nomor, ENT_QUOTES, 'UTF-8') ?>" placeholder="Cari nomor STPK...">
              </div>
              <div class="col-md-2 col-sm-6 mb-2">
                <label for="f_aksi"><b>Aksi</b></label>
                <select id="f_aksi" class="form-control form-control-sm">
                  <option value="">Semua Aksi</option>
                  <option value="CREATE">CREATE</option>
                  <option value="UPDATE">UPDATE</option>
                  <option value="STATUS">STATUS</option>
                  <option value="REALISASI">REALISASI</option>
                  <option value="DELETE">DELETE</option>
                </select>
              </div>
              <div class="col-md-3 col-sm-6 mb-2">
                <label for="f_user"><b>Pelaku</b></label>
                <select id="f_user" class="form-control form-control-sm select2">
                  <option value="">Semua User</option>
                  <?php foreach ($pengguna->result() as $u) { ?>
                    <option value="<?= $u->id ?>"><?= htmlspecialchars((string)$u->nama, ENT_QUOTES, 'UTF-8') ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="col-md-2 col-sm-6 mb-2">
                <label for="f_tgl_awal"><b>Dari Tanggal</b></label>
                <input type="date" id="f_tgl_awal" class="form-control form-control-sm">
              </div>
              <div class="col-md-2 col-sm-6 mb-2">
                <label for="f_tgl_akhir"><b>Sampai Tanggal</b></label>
                <input type="date" id="f_tgl_akhir" class="form-control form-control-sm">
              </div>
              <div class="col-md-1 col-sm-12 mb-2">
                <button type="submit" class="btn btn-primary btn-sm btn-block" title="Terapkan Filter">
                  <i class="fa fa-search"></i>
                </button>
              </div>
            </form>

            <div class="mb-3">
              <button type="button" id="btnResetFilter" class="btn btn-outline-secondary btn-sm">
                <i class="fa fa-undo"></i> Reset Filter
              </button>
            </div>

            <div class="table-responsive">
              <table class="table table-bordered table-hover" width="100%" id="historyTable" style="font-size: 13px;">
                <thead>
                  <tr>
                    <th style="width: 45px;">No</th>
                    <th style="width: 140px;">Waktu Update</th>
                    <th style="width: 120px;">No STPK</th>
                    <th style="width: 90px;">Aksi</th>
                    <th style="width: 170px;">Sumber</th>
                    <th style="width: 150px;">Pelaku</th>
                    <th>Ringkasan Perubahan</th>
                    <th style="width: 80px;">#</th>
                  </tr>
                </thead>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>

<?php $this->load->view('admin/footer'); ?>
<script>
  $('#f_user').select2({
    placeholder: "Semua User",
    allowClear: true
  });

  var historySearchTimer = null;
  var historyTable = $('#historyTable').DataTable({
    "processing": true,
    "serverSide": true,
    "order": [],
    "ajax": {
      "url": "<?= base_url('admin/stpk/get_history') ?>",
      "type": "POST",
      "global": false,
      "data": function(d) {
        d.nomor     = $('#f_nomor').val();
        d.aksi      = $('#f_aksi').val();
        d.id_user   = $('#f_user').val();
        d.tgl_awal  = $('#f_tgl_awal').val();
        d.tgl_akhir = $('#f_tgl_akhir').val();
      }
    },
    "columnDefs": [{
      "targets": [0, 6, 7],
      "orderable": false
    }],
    "initComplete": function() {
      var api = this.api();
      var $searchInput = $('#historyTable_filter input');
      $searchInput.off('.DT .historySearch')
        .on('input.historySearch', function() {
          var val = this.value;
          clearTimeout(historySearchTimer);
          historySearchTimer = setTimeout(function() {
            if (api.search() !== val) {
              api.search(val).draw();
            }
          }, 700);
        })
        .on('keydown.historySearch', function(e) {
          if (e.keyCode === 13) {
            e.preventDefault();
            clearTimeout(historySearchTimer);
            var val = this.value;
            if (api.search() !== val) {
              api.search(val).draw();
            }
          }
        });
    }
  });

  $('#filterHistoryForm').on('submit', function(e) {
    e.preventDefault();
    historyTable.ajax.reload();
  });

  $('#f_aksi, #f_user, #f_tgl_awal, #f_tgl_akhir').on('change', function() {
    historyTable.ajax.reload();
  });

  $('#btnResetFilter').on('click', function() {
    $('#f_nomor').val('');
    $('#f_aksi').val('');
    $('#f_user').val('').trigger('change');
    $('#f_tgl_awal').val('');
    $('#f_tgl_akhir').val('');
    historyTable.search('').draw();
  });

  function detailHistory(id) {
    $.ajax({
      method: 'GET',
      url: '<?= base_url("admin/stpk/detail_history") ?>/' + id,
      success: function(html) {
        $('#historyModalBody').html(html);
        $('#historyModal').modal('show');
      }
    });
  }
</script>
</body>
</html>
