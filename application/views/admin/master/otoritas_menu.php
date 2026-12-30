<!DOCTYPE html>
<html>
<?php $this->load->view('admin/header'); ?>
<style>
  .matrix-parent {
    font-weight: 600;
    background-color: rgba(23, 162, 184, 0.08);
  }
  .matrix-child-indent {
    padding-left: 28px !important;
  }
  .matrix-checkbox {
    width: 17px;
    height: 17px;
    cursor: pointer;
    vertical-align: middle;
  }
  .matrix-table th, .matrix-table td {
    vertical-align: middle !important;
  }
</style>
<body class="hold-transition sidebar-mini layout-fixed">

<!-- Modal Tambah Role -->
<div class="modal fade" id="modalRole" tabindex="-1" role="dialog" aria-labelledby="modalRoleLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <form id="formRole">
        <div class="modal-header">
          <h5 class="modal-title" id="modalRoleLabel">Tambah Role Baru</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="role_name"><b>Nama Role</b></label>
            <input type="text" name="name" id="role_name" class="form-control" placeholder="Contoh: Bongkaran Makassar" required>
          </div>
          <div class="form-group mb-0">
            <label for="role_data_scope"><b>Cakupan Data</b></label>
            <select name="data_scope" id="role_data_scope" class="form-control">
              <option value="all">Semua Data</option>
              <option value="muatan">Hanya Muatan (Dari Jakarta)</option>
              <option value="bongkaran_makassar">Hanya Bongkaran Makassar (Dari Makassar)</option>
              <option value="bongkaran_balikpapan">Hanya Bongkaran Balikpapan (Dari Balikpapan)</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-save"></i> Simpan</button>
        </div>
      </form>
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
                <div class="row align-items-end mb-3">
                  <div class="col-md-4 mb-2 mb-md-0">
                    <label for="id_role"><b>Pilih Role</b></label>
                    <select id="id_role" class="form-control">
                      <option value="">Pilih Role Yang Ingin Ditampilkan</option>
                      <?php foreach ($roles->result() as $r) { ?>
                        <option value="<?= $r->id ?>" <?= ($r->id == 1 ? 'selected' : '') ?>><?= htmlspecialchars($r->name, ENT_QUOTES, 'UTF-8') ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="col-md-3 mb-2 mb-md-0">
                    <label for="data_scope"><b>Cakupan Data</b></label>
                    <select id="data_scope" class="form-control form-control-sm" <?= ($updated == 1 && !empty($scope_ready)) ? '' : 'disabled' ?>>
                      <option value="all">Semua Data</option>
                      <option value="muatan">Hanya Muatan (Dari Jakarta)</option>
                      <option value="bongkaran_makassar">Hanya Bongkaran Makassar (Dari Makassar)</option>
                      <option value="bongkaran_balikpapan">Hanya Bongkaran Balikpapan (Dari Balikpapan)</option>
                    </select>
                    <small id="legacyScopeNote" class="text-warning d-none mt-1">
                      Role ini masih memakai cakupan Bongkaran lama (Makassar &amp; Balikpapan). Pilih Bongkaran Makassar atau Bongkaran Balikpapan lalu simpan.
                    </small>
                  </div>
                  <div class="col-md-5 text-md-right">
                    <?php if ($created == 1) { ?>
                      <button type="button" class="btn btn-info btn-sm mb-1" id="btnTambahRole">
                        <i class="fa fa-plus"></i> Tambah Role
                      </button>
                    <?php } ?>
                    <?php if ($updated == 1) { ?>
                      <button type="button" class="btn btn-warning btn-sm mb-1" id="btnSinkron" title="Bersihkan duplikat/data yatim dan lengkapi menu baru untuk semua role">
                        <i class="fa fa-sync"></i> Sinkronisasi Menu
                      </button>
                      <button type="button" class="btn btn-primary btn-sm mb-1" id="btnSimpanMatrix">
                        <i class="fa fa-save"></i> Simpan Perubahan
                      </button>
                    <?php } ?>
                  </div>
                </div>

                <div class="mb-2">
                  <input type="text" id="filterMenu" class="form-control form-control-sm" placeholder="Cari nama menu atau link..." style="max-width: 320px;">
                </div>

                <div class="table-responsive">
                  <table class="table table-bordered table-hover matrix-table" style="width: 100%; font-size: 14px;" id="matrixTable">
                    <thead>
                      <tr>
                        <th>Nama Menu</th>
                        <th class="text-center" style="width: 90px;">Semua</th>
                        <th class="text-center" style="width: 120px;">
                          <label class="mb-0" style="cursor:pointer">
                            <input type="checkbox" class="matrix-checkbox mr-1" id="checkAllStatus"> Tampil
                          </label>
                        </th>
                        <th class="text-center" style="width: 120px;">
                          <label class="mb-0" style="cursor:pointer">
                            <input type="checkbox" class="matrix-checkbox mr-1" id="checkAllCreated"> Create
                          </label>
                        </th>
                        <th class="text-center" style="width: 120px;">
                          <label class="mb-0" style="cursor:pointer">
                            <input type="checkbox" class="matrix-checkbox mr-1" id="checkAllUpdated"> Update
                          </label>
                        </th>
                        <th class="text-center" style="width: 120px;">
                          <label class="mb-0" style="cursor:pointer">
                            <input type="checkbox" class="matrix-checkbox mr-1" id="checkAllDeleted"> Delete
                          </label>
                        </th>
                      </tr>
                    </thead>
                    <tbody id="matrixBody">
                      <tr>
                        <td colspan="6" class="text-center text-muted">Memuat data...</td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <?php if ($updated == 1) { ?>
                  <div class="mt-3 text-right">
                    <button type="button" class="btn btn-primary btn-sm" id="btnSimpanMatrixBottom">
                      <i class="fa fa-save"></i> Simpan Perubahan
                    </button>
                  </div>
                <?php } ?>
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
  var canUpdate = <?= (int)$updated ?> === 1;

  $('#id_role').select2({
    placeholder: "Pilih Role Yang Ingin Ditampilkan"
  });

  function escapeHtml(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function syncColumnHeaders() {
    ['status', 'created', 'updated', 'deleted'].forEach(function(col) {
      var $boxes = $('.perm-' + col);
      var total = $boxes.length;
      var checked = $boxes.filter(':checked').length;
      var headerId = '#checkAll' + col.charAt(0).toUpperCase() + col.slice(1);
      $(headerId).prop('checked', total > 0 && checked === total);
    });

    $('#matrixBody tr[data-id-menu]').each(function() {
      var $row = $(this);
      var allChecked = $row.find('.perm-col:checked').length === 4;
      $row.find('.perm-row-all').prop('checked', allChecked);
    });
  }

  function loadMatrix(idRole) {
    if (!idRole) {
      $('#matrixBody').html('<tr><td colspan="6" class="text-center text-muted">Silakan pilih role terlebih dahulu</td></tr>');
      syncColumnHeaders();
      return;
    }

    $.ajax({
      method: 'POST',
      url: '<?= base_url("admin/master_data/get_otoritas_matrix") ?>',
      data: { id_role: idRole },
      dataType: 'json',
      success: function(res) {
        var $scopeSelect = $('#data_scope');
        $scopeSelect.find('option[data-legacy="1"]').remove();
        if (res.data_scope === 'bongkaran') {
          $scopeSelect.append('<option value="bongkaran" disabled data-legacy="1">Bongkaran Lama (Makassar &amp; Balikpapan)</option>');
          $scopeSelect.val('bongkaran');
          $('#legacyScopeNote').removeClass('d-none').addClass('d-block');
        } else {
          $('#legacyScopeNote').addClass('d-none').removeClass('d-block');
          if (res.data_scope) {
            $scopeSelect.val(res.data_scope);
          }
        }
        if (!res.status || !res.data.length) {
          $('#matrixBody').html('<tr><td colspan="6" class="text-center text-muted">Data menu tidak ditemukan</td></tr>');
          syncColumnHeaders();
          return;
        }

        var disabledAttr = canUpdate ? '' : ' disabled';
        var html = '';
        res.data.forEach(function(item) {
          var rowClass = item.is_child ? '' : 'matrix-parent';
          var nameCellClass = item.is_child ? 'matrix-child-indent' : '';
          var prefix = item.is_child ? '<span class="text-muted mr-1">&rdsh;</span>' : '';
          var linkBadge = (item.link && item.link !== '#')
            ? '<small class="text-muted ml-2">(' + escapeHtml(item.link) + ')</small>'
            : '';

          html += '<tr class="' + rowClass + '" data-id-menu="' + item.id_menu + '" data-search="' + escapeHtml((item.nama_menu + ' ' + (item.link || '')).toLowerCase()) + '">'
            + '<td class="' + nameCellClass + '">' + prefix + escapeHtml(item.nama_menu) + linkBadge + '</td>'
            + '<td class="text-center"><input type="checkbox" class="matrix-checkbox perm-row-all"' + disabledAttr + '></td>'
            + '<td class="text-center"><input type="checkbox" class="matrix-checkbox perm-col perm-status"' + (item.status == 1 ? ' checked' : '') + disabledAttr + '></td>'
            + '<td class="text-center"><input type="checkbox" class="matrix-checkbox perm-col perm-created"' + (item.created == 1 ? ' checked' : '') + disabledAttr + '></td>'
            + '<td class="text-center"><input type="checkbox" class="matrix-checkbox perm-col perm-updated"' + (item.updated == 1 ? ' checked' : '') + disabledAttr + '></td>'
            + '<td class="text-center"><input type="checkbox" class="matrix-checkbox perm-col perm-deleted"' + (item.deleted == 1 ? ' checked' : '') + disabledAttr + '></td>'
            + '</tr>';
        });

        $('#matrixBody').html(html);
        applySearchFilter();
        syncColumnHeaders();
      },
      error: function() {
        Swal.fire({ icon: 'error', html: '<h4>Gagal memuat data otoritas</h4>' });
      }
    });
  }

  function applySearchFilter() {
    var keyword = ($('#filterMenu').val() || '').trim().toLowerCase();
    $('#matrixBody tr[data-id-menu]').each(function() {
      var text = $(this).data('search') || '';
      $(this).toggle(!keyword || text.indexOf(keyword) !== -1);
    });
  }

  $('#filterMenu').on('input', applySearchFilter);

  $('#id_role').on('change', function() {
    loadMatrix(this.value);
  });

  $('#matrixBody').on('change', '.perm-row-all', function() {
    var checked = this.checked;
    $(this).closest('tr').find('.perm-col').prop('checked', checked);
    syncColumnHeaders();
  });

  $('#matrixBody').on('change', '.perm-col', function() {
    var $row = $(this).closest('tr');
    // Jika Create/Update/Delete dicentang, otomatis aktifkan Tampil
    if (!$(this).hasClass('perm-status') && this.checked) {
      $row.find('.perm-status').prop('checked', true);
    }
    syncColumnHeaders();
  });

  $('#checkAllStatus, #checkAllCreated, #checkAllUpdated, #checkAllDeleted').on('change', function() {
    if (!canUpdate) return;
    var map = {
      checkAllStatus: 'status',
      checkAllCreated: 'created',
      checkAllUpdated: 'updated',
      checkAllDeleted: 'deleted'
    };
    var col = map[this.id];
    var checked = this.checked;
    $('.perm-' + col).prop('checked', checked);
    if (col !== 'status' && checked) {
      $('.perm-status').prop('checked', true);
    }
    syncColumnHeaders();
  });

  function saveMatrix() {
    var idRole = $('#id_role').val();
    if (!idRole) {
      Swal.fire({ icon: 'warning', html: '<h4>Pilih role terlebih dahulu</h4>' });
      return;
    }

    var permissions = [];
    $('#matrixBody tr[data-id-menu]').each(function() {
      var $row = $(this);
      permissions.push({
        id_menu: $row.data('id-menu'),
        status:  $row.find('.perm-status').is(':checked') ? 1 : 0,
        created: $row.find('.perm-created').is(':checked') ? 1 : 0,
        updated: $row.find('.perm-updated').is(':checked') ? 1 : 0,
        deleted: $row.find('.perm-deleted').is(':checked') ? 1 : 0
      });
    });

    var selectedScope = $('#data_scope').val();
    $.ajax({
      method: 'POST',
      url: '<?= base_url("admin/master_data/simpan_otoritas_matrix") ?>',
      data: {
        id_role: idRole,
        data_scope: selectedScope || '',
        permissions: JSON.stringify(permissions)
      },
      dataType: 'json',
      success: function(res) {
        if (res.status && selectedScope) {
          $('#data_scope').find('option[data-legacy="1"]').remove();
          $('#legacyScopeNote').addClass('d-none').removeClass('d-block');
        }
        Swal.fire({
          icon: res.status ? 'success' : 'warning',
          html: '<h4>' + res.msg + '</h4>'
        });
      },
      error: function() {
        Swal.fire({ icon: 'error', html: '<h4>Terjadi kesalahan saat menyimpan</h4>' });
      }
    });
  }

  $('#btnSimpanMatrix, #btnSimpanMatrixBottom').on('click', saveMatrix);

  $('#btnTambahRole').on('click', function() {
    $('#role_name').val('');
    $('#modalRole').modal('show');
  });

  $('#formRole').on('submit', function(e) {
    e.preventDefault();
    $.ajax({
      method: 'POST',
      url: '<?= base_url("admin/master_data/simpan_role") ?>',
      data: $(this).serialize(),
      dataType: 'json',
      success: function(res) {
        if (res.status) {
          $('#modalRole').modal('hide');
          var newOpt = new Option($('#role_name').val().trim(), res.id_role, true, true);
          $('#id_role').append(newOpt).trigger('change');
          Swal.fire({ icon: 'success', html: '<h4>' + res.msg + '</h4>' });
        } else {
          Swal.fire({ icon: 'warning', html: '<h4>' + res.msg + '</h4>' });
        }
      },
      error: function() {
        Swal.fire({ icon: 'error', html: '<h4>Gagal menambahkan role</h4>' });
      }
    });
  });

  $('#btnSinkron').on('click', function() {
    Swal.fire({
      html: '<h4>Sinkronisasi akan membersihkan baris otoritas yatim/duplikat dan melengkapi menu yang belum terdaftar untuk semua role. Lanjutkan?</h4>',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Ya, Sinkronkan',
      cancelButtonText: 'Batal'
    }).then(function(result) {
      if (result.value) {
        $.ajax({
          method: 'POST',
          url: '<?= base_url("admin/master_data/sinkron_otori") ?>',
          dataType: 'json',
          success: function(res) {
            Swal.fire({
              icon: res.status ? 'success' : 'warning',
              html: '<h4>' + res.msg + '</h4>'
            });
            if (res.status) {
              loadMatrix($('#id_role').val());
            }
          },
          error: function() {
            Swal.fire({ icon: 'error', html: '<h4>Gagal melakukan sinkronisasi</h4>' });
          }
        });
      }
    });
  });

  loadMatrix($('#id_role').val());
</script>
</body>
</html>
