<!DOCTYPE html>
<html>
<?php $this->load->view('admin/header'); ?>
<body class="hold-transition sidebar-mini layout-fixed">
	<!-- Modal -->
	<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	  <div class="modal-dialog" role="document">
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
      	<div class="row created">
      		<div class="col-12">
            <div class="card">
              <div class="card-body">
                <h5>Form Realisasi</h5>
                <form action="" id="form">
                  <div class="row">
                    <div class="col-md-6 col-lg-12">
                      <div class="row">

                        <div class="form-group col-lg-4">
                          <b>Kapal</b>
                          <select name="id_kapal" id="id_kapal" class="form-control" required="" onchange="get_voyage(this.value)">
                            <option value=""></option>
                            <?php foreach ($this->db->get("kapal")->result() as $k) {
                              echo "<option value='$k->id'>$k->nama</option>";
                            } ?>
                          </select>
                        </div>

                        <div class="form-group col-lg-4">
                          <b>Voyage</b>
                          <select name="voyage" id="data_vg" onchange='get_ekspedisi(this.value)' class="form-control" required="">
                            <option value=""></option>
                          </select>
                        </div>
                        
                        <div class="form-group col-lg-4">
                          <b>Dari</b>
                          <select name="id_dari" id="id_dari" class="form-control" required="">
                            <option value=""></option>
                            <?php foreach ($this->db->query("select id,nama from wilayah where id not in(8,9) union all select 8,'Jakarta'")->result() as $k) {
                              echo "<option value='$k->id'>$k->nama</option>";
                            } ?>
                          </select>
                        </div>
                        
                        <div class="form-group col-lg-4">
                          <b>Tujuan</b>
                          <select name="id_tujuan" id="id_tujuan" class="form-control" required="">
                            <option value=""></option>
                            <?php foreach ($this->db->query("select id,nama from wilayah where id not in(8,9) union all select 8,'Jakarta'")->result() as $k) {
                              echo "<option value='$k->id'>$k->nama</option>";
                            } ?>
                          </select>
                        </div>
                        
                        <div class="form-group col-lg-4">
                          <b>Ekspedisi</b>
                          <select name="id_ekspedisi" id="id_ekspedisi" onchange='get_filter_kategori(this.value)' class="form-control select2" required="">
                            <option value=""></option>
                          </select>
                        </div>
                        <div class="form-group col-lg-4">
                          <b>Filter Kategori</b>
                          <select name="filter_kategori" id="filter_kategori" onchange='get_kategori(this.value)' class="form-control select2" required="">
                            <option value=""></option>
                          </select>
                        </div>
                        <div class="form-group col-lg-4">
                          <b>Kategori</b>
                          <select name="kategori" id="kategori" class="form-control select2">
                            <option value=""></option>
                          </select>
                        </div>


                        <div class="form-group col-lg-4">
                          <b>Status Muatan</b>
                          <select name="muatan" id="muatan" class="form-control select2" required="">
                            <option value=""></option>
                            <option value="0">Tidak Bermuatan</option>
                            <option value="1">Bermuatan</option>
                          </select>
                        </div>

                        <div class="form-group col-lg-4">
                          <b>Harga Realisasi</b>
                          <input type="number" name="harga" class="form-control" required="" placeholder="Masukkan Harga Realisasi">
                        </div>
                        
                        <div class="form-group col-lg-12">
                          <b>Keterangan</b>
                          <textarea name='keterangan' id='keterangan' class='form-control' placeholder="Ketikkan Keterangan"></textarea>
                        </div>

                        <div class="form-group col-lg-12">
                          <button class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
                        </div>

                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
      		</div>
      	</div>
        <div class="row">
      		<div class="col-12">
            <div class="card">
              <div class="card-body">
                <h5>Data Update Realisasi</h5>
                <div class="table-responsive">
                    <table class="table-bordered table" width="100%" id="mTable" style="font-size: 14px;">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Nama Kapal</th>
                          <th>Nama Voyage</th>
                          <th>Nama Filter Kategori</th>
                          <th>Merk/Type</th>
                          <th>Nama Ekspedisi</th>
                          <th>Dari</th>
                          <th>Tujuan</th>
                          <th>Keterangan</th>
                          <th>Harga Update</th>
                          <th>Tanggal Update</th>
                        </tr>
                      </thead>
                    </table>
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
  $('.created').hide(1000);
  var created = <?= $created ?>;
  if(created == 1){
    $('.created').show(1000);
  }
  else{
    $('.created').hide(1000);
  }
  $("#id_kapal").select2({
    placeholder: "Klik Dan Pilih Kapal"
  });
  $("#data_vg").select2({
    placeholder: "Klik Dan Pilih Voyage"
  });
  $("#kategori").select2({
    placeholder: "Klik Dan Pilih kategori",
    allowClear: true
  });
  
  $("#id_dari").select2({
    placeholder: "Klik Dan Pilih Dari"
  });
  
  $("#id_tujuan").select2({
    placeholder: "Klik Dan Pilih Tujuan"
  });
  
  $("#filter_kategori").select2({
    placeholder: "Klik Dan Pilih filter_kategori"
  });
  $("#id_ekspedisi").select2({
    placeholder: "Klik Dan Pilih Ekspedisi"
  });
  $("#muatan").select2({
    placeholder: "Klik Dan Pilih Muatan"
  });
  $("#id_kapal").select2({
    placeholder: "Klik Dan Pilih Kapal"
  });
  
    var table = $('#mTable').DataTable({
        "processing": true,
        "serverSide": true,
        "order": [],
        "ajax": {
          "url": "<?= base_url("admin/realisasi_harga/get_realisasi") ?>",
          "type": "POST"
        }
    });
    function get_voyage(id_kapal){
      $.ajax({
        method : 'GET',
        url : '<?= base_url('admin/voyage/get_voyage_by_id_kapal') ?>/'+id_kapal,
        success : function(result){
          $("#data_vg").html(result);
        }
      })
    }
    
    function get_ekspedisi(id_voyage){
        var id_kapal = document.getElementById("id_kapal").value;
        $.ajax({
            method : 'GET',
            url : '<?= base_url('admin/realisasi_harga/get_ekspedisi') ?>/'+id_kapal+'/'+id_voyage,
            success : function(result){
              $("#id_ekspedisi").html(result);
            }
        })
    }
    
    function get_filter_kategori(id_ekspedisi){
        var id_kapal    = document.getElementById("id_kapal").value;
        var id_voyage   = document.getElementById("data_vg").value;
        $.ajax({
            method : 'GET',
            url : '<?= base_url('admin/realisasi_harga/get_filter_kategori') ?>/'+id_kapal+'/'+id_voyage+'/'+id_ekspedisi,
            success : function(result){
              $("#filter_kategori").html(result);
            }
        })
    }
    
    function get_kategori(id){
        var id_kapal        = document.getElementById("id_kapal").value;
        var id_voyage       = document.getElementById("data_vg").value;
        var id_ekspedisi    = document.getElementById("id_ekspedisi").value;
        $.ajax({
            method : 'GET',
            url : '<?= base_url('admin/realisasi_harga/get_kategori') ?>/'+id_kapal+'/'+id_voyage+'/'+id_ekspedisi+'/'+id,
            success : function(result){
              $("#kategori").html(result);
            }
        })
    }
    
    $("#form").on("submit",function(e){
    e.preventDefault();
    $.ajax({
      method : "POST",
      url : "<?= base_url('admin/realisasi_harga/simpan_realisasi') ?>",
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
          }).then((result) => {
           table.ajax.reload();
          })
        } else {
          Swal.fire({
            html: '<h4>'+result.msg+'</h4>',
            icon: 'warning'
          });
        }
      }
    });
  });


</script>
</body>
</html>
