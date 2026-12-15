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
                <h5>Form Filter Data Manifest</h5>
                <hr>
                <form action="" method="post" id="form-manifest">
                  <div class="row">
                      <div class="col-md-6 col-lg-12">
                      <div class="row">
                          
                        <div class="form-group col-lg-6">
                          <b>Tipe Laporan</b>
                          <select name="type_lap" id="type_lap" class="form-control">
                            <option value="STPK">Stpk</option>
                            <option value="MANIFEST">Manifest</option>
                          </select>
                        </div>  
                        
                        <div class="form-group col-lg-6">
                          <b>Jenis Laporan</b>
                          <select name="jns_lap" id="jns_lap" class="form-control">
                            <option value=""></option>
                            <option value="rekap">Rekap</option>
                            <!--<option value="detail">Detail</option>-->
                            <option value="detail_kategori">Detail Per Kategori</option>
                          </select>
                        </div>
                        <div class="form-group jns_filter col-lg-6">
                          <b>Jenis Filter Laporan</b>
                          <select name="jns_lap2" id="jns_lap2" class="form-control">
                            <option value=""></option>
                            <option value="0">Pertanggal</option>
                            <option value="1">Pervoyage</option>
                          </select>
                        </div>
                        <div class="form-group col-lg-6">
                          <b>Pilih Kapal</b>
                          <select class="form-control" required name="id_kapal" id="id_kapal" onchange="get_voyage(this.value)">
                            <option value=""></option>
                            <option value="0">Semua Kapal</option>
                            <?php foreach($kapal->result() as $k){ ?>
                            <option value="<?= $k->id ?>"><?= $k->nama ?></option>
                          <?php } ?>
                          </select>
                        </div>
                        <div class="form-group awal col-lg-6">
                          <div class="row">
                            <div class="col-lg-6">
                              <b>Tanggal awal</b>
                              <input type="date" name="tgl_awal" id="tgl_awal" onchange="get_kategori2()" value="" class="form-control">
                            </div>
                            <div class="col-lg-6 akhir">  
                              <b>Tanggal akhir</b>
                              <input type="date" name="tgl_akhir" id="tgl_akhir" onchange="get_kategori2()" value="" class="form-control">
                            </div>
                          </div>
                        </div>
                        <div class="form-group voyage col-lg-6">
                          <b>Pilih Voyage</b>
                          <select class="form-control" name="id_voyage" id="id_voyage" onchange="get_kategori(this.value)">
                            <option value=""></option>
                          </select>
                        </div>
                       
                        <div class="form-group pengirim col-lg-6">
                          <b>Pilih Ekspedisi</b>
                          <select class="form-control select2" name="ekspedisi" id="ekspedisi">
                            <option value="0">Semua Ekspedisi</option>
                            <?php foreach($this->db->query("SELECT * FROM ekspedisi")->result() as $k){ ?>
                            <option value="<?= $k->id ?>"><?= $k->nama_ekspedisi ?></option>
                          <?php } ?>
                          </select>
                        </div>
                        <div class="form-group kategori col-lg-6">
                          <b>Pilih kategori</b>
                          <select class="form-control select2"  name="id_kategori"  id="id_kategori">
                            <option value="0">Semua Kategori</option>
                          </select>
                        </div>
                        <div class="form-group dari col-lg-6">
                          <b>Pilih Asal Pengiriman</b>
                          <select class="form-control select2"  name="id_dari"  id="id_dari">
                            <option value="0">Semua Asal</option>
                            <?php foreach($this->db->query("SELECT a.dari as id,b.nama  FROM stpk a inner join wilayah b on a.dari=b.id GROUP BY a.dari")->result() as $k){
                              $is_jkt = in_array((int)$k->id, isset($jakarta_ids) ? $jakarta_ids : [8, 9], true);
                              if (isset($data_scope) && $data_scope === 'bongkaran' && $is_jkt) continue;
                              if (isset($data_scope) && $data_scope === 'muatan' && !$is_jkt) continue;
                            ?>
                            <option value="<?= $k->id ?>"><?= $k->nama ?></option>
                          <?php } ?>
                          </select>
                        </div>
                        <div class="form-group tujuan col-lg-6">
                          <b>Pilih Tujuan Pengiriman</b>
                          <select class="form-control select2"  name="id_tujuan"  id="id_tujuan">
                            <option value="0">Semua Tujuan</option>
                            <?php foreach($this->db->query("SELECT a.tujuan as id,b.nama  FROM stpk a inner join wilayah b on a.tujuan=b.id GROUP BY a.tujuan")->result() as $k){ ?>
                            <option value="<?= $k->id ?>"><?= $k->nama ?></option>
                          <?php } ?>
                          </select>
                        </div>
                        <div class="form-group service col-lg-6">
                          <b>Filter Service</b>
                          <select class="form-control select2"  name="filter_service"  id="filter_service">
                            <option value="0">Semua Service</option>
                            <option value="CY">CY</option>
                            <option value="TL">TL</option>
                          </select>
                        </div>
                        <?php if(($id_role == 1 || $id_role == 3 || $id_role == 9 || $id_role == 10)){ ?>
                        <div class="form-group harga col-lg-6">
                          <b>Tampilkan Harga</b>
                          <select class="form-control select2"  name="harga"  id="harga">
                            <option value="0">Tidak</option>
                            <option value="1">Ya</option>
                          </select>
                        </div>
                        <?php } ?>
                        <div class="form-group service col-lg-6">
                          <b>Tampilkan Service</b>
                          <select class="form-control select2"  name="service"  id="service">
                            <option value="0">Tidak</option>
                            <option value="1">Ya</option>
                          </select>
                        </div>
                        <div class="form-group col-lg-12">
                          <button class="btn btn-info">Preview Report</button>
                        </div>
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
    $('#id_kapal').change(function(data) {
        var id_kapal = this.value;
        $.ajax({
            url : "<?= base_url() ?>admin/report/load_voyage",
            dataType: 'json',
            type: 'POST',
            data:({id_kapal}),
            beforeSend : function(){
            },	
            success: function(data) {
                var html = "<option value=''> - Pilih - </option>";
                for (i = 0; i < data.length; i++) {
                    html += "<option value='" + data[i].id_voyage + "' data-nmvoyage='"+data[i].nama_voyage+"' >" + data[i].nama_voyage+"</option>"; 
                }
                $("#id_voyage").html(html);
                // swal({
                //     title: "Berhasil..!!",
                //     text : "Load Data Rekening Berhasil",
                //     type : "success"
                // });
            },
            processResults: function(data) {
                return {
                    results: data
                };
            }
        });
    });
    $('.pengirim').hide(100);
    $('.voyage').hide(1000);
    $('.tujuan').hide(1000);
    $('.dari').hide(1000);
    $('.kategori').hide(1000);
    $('.awal').hide(1000);
    $('.akhir').hide(1000);
    $('.service').hide(1000);
    $('.harga').hide(1000);
    
    $('#jns_lap').on("change", function(){
        var jns_lap = this.value;
        var jns_lap2= document.getElementById("jns_lap2").value;
        $('.kategori').show(1000);
        $('.dari').show(1000);
        $('.tujuan').show(1000);
        $('.pengirim').show(100);
        if(jns_lap == 'rekap'){
          $('.harga').hide(1000);
          $('.service').hide(100);
        }
        else{
          $('.harga').show(1000);
          $('.service').show(100);
        }
        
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
        placeholder:"Klik Dan Pilih Tujuan Pengiriman"
    });
    
    $("#id_dari").select2({
        placeholder:"Klik Dan Pilih Asal Pengiriman"
    });
    
    $("#id_kategori").select2({
        placeholder:"Klik Dan Pilih Kategori"
    });
    
    $("#harga").select2({
        placeholder:"Klik Dan Pilih Tampilan Harga"
    });
    
    $("#service").select2({
        placeholder:"Klik Dan Pilih Tampilan Service"
    });
    
    $("#id_kapal").select2({
        placeholder:"Klik Dan Pilih Kapal"
    });
    
    $("#nama_pengirim").select2({
        placeholder:"Klik Dan Pilih Nama Pengirim"
    });
    
    $("#type_lap").select2({
        placeholder:"Klik Dan Pilih Tipe Laporan"
    });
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

  function get_manifest(id_kapal){
    if (id_kapal != ''){
      $.ajax({
        method : "GET",
        url : "<?= base_url() ?>admin/report/html_list_manifest/"+id_kapal,
        success : function(html){
          if (html != ""){
            $("[name='id_manifest']").html(html);
            $("[name='id_manifest']").removeAttr("disabled");
          } else {
            Swal.fire("Landasan Tidak tersedia","","warning");
          }
        }
      });
    } else {
      $("[name='id_manifest']").html("");
      $("[name='id_manifest']").attr("disabled","");
    }
  }

  $("#form-manifest").on("submit",function(e){
    e.preventDefault();
    $.ajax({
      method : "POST",
      data : new FormData(this),
      url : "<?= base_url("admin/report/lap_manifest") ?>",
      contentType : false,
      processData : false,
      success : function(html){
        $("#data-lap").html(html);
      }
    });
  });
</script>
</body>
</html>
