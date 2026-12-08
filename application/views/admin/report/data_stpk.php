<!DOCTYPE html>
<html>
<?php $this->load->view('admin/header'); ?>
<style>
  #data-lap {
    border: 1px solid #bbb; 
    padding: 20px;
  }
</style>
<body class="hold-transition sidebar-mini layout-fixed">
	<!-- Modal -->
	<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-hidden="true">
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
                <h5>Form Filter Data STPK</h5>
                <hr>
                <form action="" method="post" id="form-stpk">
                  <div class="row">
                    <div class="col-md-6 col-lg-5">
                      <div class="form-group">
                        <b>Jenis Laporan</b>
                        <select name="jns_lap" id="jns_lap" class="form-control">
                          <option value=""></option>
                          <option value="rekap">Rekap</option>
                          <option value="detail">Detail</option>
                          <option value="detail_kategori">Detail Per Kategori</option>
                        </select>
                      </div>
                      <div class="form-group jns_filter">
                        <b>Jenis Laporan</b>
                        <select name="jns_lap2" id="jns_lap2" class="form-control">
                          <option value=""></option>
                          <option value="0">Pertanggal</option>
                          <option value="1">Pervoyage</option>
                        </select>
                      </div>
                      <div class="form-group">
                        <b>Pilih Kapal</b>
                        <select class="form-control" required name="id_kapal" id="id_kapal" onchange="get_voyage(this.value)">
                          <option value=""></option>
                          <option value="0">SEMUA KAPAL</option>
                          <?php foreach($kapal->result() as $k){ ?>
                          <option value="<?= $k->id ?>"><?= $k->nama ?></option>
                        <?php } ?>
                        </select>
                      </div>
                      <div class="form-group awal">
                        <div class="row">
                          <div class="col-lg-6">
                            <b>Tanggal awal</b>
                            <input type="date" name="tgl_awal" id="tgl_awal" onchange="get_kategori2() value="" class="form-control">
                          </div>
                          <div class="col-lg-6 akhir">  
                            <b>Tanggal akhir</b>
                            <input type="date" name="tgl_akhir" id="tgl_akhir" onchange="get_kategori2()" value="" class="form-control">
                          </div>
                        </div>
                      </div>
                      <div class="form-group voyage">
                        <b>Pilih Voyage</b>
                        <select class="form-control" name="id_voyage" id="id_voyage" onchange="get_kategori(this.value)">
                          <option value=""></option>
                        </select>
                      </div>
                      <div class="form-group pengirim">
                        <b>Pilih Pengirim</b>
                        <select class="form-control select2" name="nama_pengirim" id="nama_pengirim">
                          <option value=""></option>
                          <option value="0">SEMUA</option>
                          <?php foreach($this->db->query("SELECT nama_pengirim FROM stpk GROUP BY nama_pengirim")->result() as $k){ ?>
                          <option value="<?= $k->nama_pengirim ?>"><?= $k->nama_pengirim ?></option>
                        <?php } ?>
                        </select>
                      </div>
                      <div class="form-group kategori">
                        <b>Pilih kategori</b>
                        <select class="form-control select2"  name="id_kategori"  id="id_kategori">
                          <option value=""></option>
                          <option value="0">Semua Kategori</option>
                        </select>
                      </div>
                      <div class="form-group tujuan">
                        <b>Pilih Tujuan</b>
                        <select class="form-control select2"  name="id_tujuan"  id="id_tujuan">
                          <option value="0">SEMUA</option>
                          <?php foreach($this->db->query("SELECT a.tujuan as id,b.nama  FROM stpk a inner join wilayah b on a.tujuan=b.id GROUP BY a.tujuan")->result() as $k){ ?>
                          <option value="<?= $k->id ?>"><?= $k->nama ?></option>
                        <?php } ?>
                        </select>
                      </div>
                      
                      
                       <div class="form-group">
                        <input type="checkbox" name="cancel" id="batal"> <label for="batal">Report cancel</label>
                      </div>
                      <div class="form-group">
                        <button class="btn btn-info">Preview Report</button>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
            <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="col-12">
                    <button class="btn btn-danger btn-sm mb-2" onclick="cetakData()"> <i class="fa fa-file"></i> Cetak PDF </button>
                    <button class="btn btn-success btn-sm mb-2" onclick="cetakData2()"> <i class="fa fa-file"></i> Cetak Excel </button>
                    <div id="data-lap"></div>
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

  $(document).ready(function() {
    $('.pengirim').hide(100);
    $('.voyage').hide(1000);
    $('.tujuan').hide(1000);
    $('.kategori').hide(1000);
    $('.awal').hide(1000);
    $('.akhir').hide(1000);
    
    $('#jns_lap').on("change", function(){
        var jns_lap = this.value;
        var jns_lap2= document.getElementById("jns_lap2").value;
        $('.kategori').show(1000);
        $('.tujuan').show(1000);
        $('.pengirim').show(100);
        
    });

    $('#jns_lap2').on("change", function(){
        var jns_lap2 = this.value;
        if(jns_lap2==0){
          $('.voyage').hide(1000);
          $('.awal').show(1000);
          // $('.akhir').show(1000);

        }
        else{
          $('.voyage').show(1000);
          $('.awal').hide(1000);
          // $('.akhir').hide(1000);
        }
        
    });

    $('#tgl_awal').on("change", function(){
      $('.akhir').show(1000);
    })
    
  });
  $("#id_voyage").select2({
      placeholder:"Klik Dan Pilih Voyage"
  });
  
  $("#jns_lap").select2({
      placeholder:"Klik Dan Pilih Jenis Laporan"
  });
  
  $("#jns_lap2").select2({
      placeholder:"Klik Dan Pilih Jenis Filter Laporan"
  });
  
  $("#id_tujuan").select2({
      placeholder:"Klik Dan Pilih Tujuan"
  });
  
  $("#id_kategori").select2({
      placeholder:"Klik Dan Pilih Kategori"
  });
  
  $("#id_kapal").select2({
      placeholder:"Klik Dan Pilih Kapal"
  });
  
  $("#nama_pengirim").select2({
      placeholder:"Klik Dan Pilih Nama Pengirim"
  });
  
  function get_voyage(id_kapal){
      $.ajax({
        method : 'GET',
        url : '<?= base_url('admin/voyage/get_voyage_by_id_kapal') ?>/'+id_kapal,
        success : function(result){
          $("#id_voyage").html(result);
        }
      })
    }
   
  function get_kategori(id_voyage){
    $.ajax({
      method : 'GET',
      url : '<?= base_url('admin/report/get_kategori_by_id_kapal') ?>/'+id_voyage,
      success : function(result){
        $("#id_kategori").html(result);
      }
    })
  }
  
  function get_kategori2(){
    var tgl_awal  = document.getElementById('tgl_awal').value;
    var tgl_akhir = document.getElementById("tgl_akhir").value;
    if(tgl_awal!='' && tgl_akhir!=''){
      $.ajax({
        method : 'GET',
        url : '<?= base_url('admin/report/get_kategori_by_id_kapal2') ?>?tgl_awal='+tgl_awal+'&tgl_akhir='+tgl_akhir,
        success : function(result){
          $("#id_kategori").html(result);
        }
      });
    }
  }
  
  function cetakData(){
    var html = $("#data-lap").html();
    var url = '<?= base_url("admin/report/cetak") ?>';
    var form = $('<form action="' + url + '" method="post">' +
  `<input type="text" name="html" value='${html}' />` +
  '</form>');
    $('body').append(form);
    form.submit();
  }

  function cetakData2(){
    var html = $("#data-lap").html();
    var url = '<?= base_url("admin/report/cetak2") ?>';
    var form = $('<form action="' + url + '" method="post">' +
  `<input type="text" name="html" value='${html}' />` +
  '</form>');
    $('body').append(form);
    form.submit();
  }
    
  $("#form-stpk").on("submit",function(e){
    e.preventDefault();
    var jns_lap     = document.getElementById("jns_lap").value;
    var id_kapal    = document.getElementById("id_kapal").value;
    var id_voyage   = document.getElementById("id_voyage").value;
    var id_tujuan   = document.getElementById("id_tujuan").value;
    if( jns_lap== ''){
        Swal.fire({
			html: '<h4>Silahkan Mengisi Jenis Laporan Terlebih Dahulu</h4>',
			icon: 'warning'
		});
		return false;
    }
    if( jns_lap == 'detail_kategori' ){
        if( id_kapal == '' || id_kapal == 0 ){
            Swal.fire({
    			html: '<h4>Silahkan Mengisi Kapal Terlebih Dahulu</h4>',
    			icon: 'warning'
    		});
    		return false;
        }
        if( id_voyage== ''){
            Swal.fire({
    			html: '<h4>Silahkan Mengisi Voyage Terlebih Dahulu</h4>',
    			icon: 'warning'
    		});
    		return false;
        }
        if( id_tujuan == ''){
            Swal.fire({
    			html: '<h4>Silahkan Mengisi Tujuan Terlebih Dahulu</h4>',
    			icon: 'warning'
    		});
    		return false;
        }
    }
    
    $.ajax({
      method : "POST",
      data : new FormData(this),
      url : "<?= base_url("admin/report/lap_stpk") ?>",
      contentType : false,
      processData : false,
      success : function(html){
        $("#data-lap").html(html);
        window.location.hash = '#data-lap';
      }
    });
  });
</script>
</body>
</html>
