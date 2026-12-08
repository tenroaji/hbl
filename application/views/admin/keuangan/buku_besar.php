<!DOCTYPE html>
<html>
<?php $this->load->view('admin/header'); ?>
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
                <h5>Form Filter Data Rekap Muatan</h5>
                <hr>
                <form action="" method="post" id="form-rekap-muatan">
                  <div class="row">
                      <div class="col-md-6 col-lg-12">
                      <div class="row">
                        
					  <div class="form-group col-lg-4">
                          <b>Pilih Akun</b>
                          <select class="form-control select2" data-allow-clear="1"  name="id_akun"  id="id_akun">
                            <option value=""></option>
                            <option value="0">Semua</option>
                            <?php foreach($this->db->query("SELECT *  FROM akun where level1 != '' and level2 != ''")->result() as $k){ ?>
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
    // $('.tujuan').hide(1000);
    $('.kategori').hide(1000);
    // $('.awal').hide(1000);
    // $('.akhir').hide(1000);
    $('.harga').hide(1000);
    
    $('#jns_lap').on("change", function(){
        var jns_lap = this.value;
        var jns_lap2= document.getElementById("jns_lap2").value;
        $('.kategori').show(1000);
        $('.tujuan').show(1000);
        $('.pengirim').show(100);
        if(jns_lap == 'rekap'){
          $('.harga').show(1000);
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
    
    $("#id_akun").select2({
        placeholder:"Klik Dan Pilih Akun"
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
    
    $("#id_kapal").select2({
        placeholder:"Klik Dan Pilih Kapal"
    });
    
    $("#nama_pengirim").select2({
        placeholder:"Klik Dan Pilih Nama Pengirim"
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
//     var form = $('<form action="' + url + '" method="post" target="_blank">' +
//   `<input type="text" name="html" value='${html}' />` +
//   '</form>');
// //   console.log(html);
//     $('body').append(form);
    // form.submit();
    
    // Create a new form element
    var form = $("<form></form>");
    
    // Set the form's action, method, and target attributes
    form.attr("action", url);
    form.attr("method", "post");
    form.attr("target", "_blank");
    
    // Create an input element and set its type, name, and value attributes
    var input = $("<input>");
    input.attr("type", "text");
    input.attr("name", "html");
    input.attr("value", html);
    
    // Append the input element to the form element
    form.append(input);
    
    // Append the form element to the DOM
    $("body").append(form);
    form.submit();
  }

  function cetakData2(){
    var html = $("#data-lap").html();
    var url = '<?= base_url("admin/report/cetak2") ?>';
//     var form = $('<form action="' + url + '" method="post" target="_blank">' +
//   `<input type="text" name="html" value='${html}' />` +
//   '</form>');
//     $('body').append(form);
//     form.submit();

    var form = $("<form></form>");
    
    // Set the form's action, method, and target attributes
    form.attr("action", url);
    form.attr("method", "post");
    form.attr("target", "_blank");
    
    // Create an input element and set its type, name, and value attributes
    var input = $("<input>");
    input.attr("type", "text");
    input.attr("name", "html");
    input.attr("value", html);
    
    // Append the input element to the form element
    form.append(input);
    
    // Append the form element to the DOM
    $("body").append(form);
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

  $("#form-rekap-muatan").on("submit",function(e){
    e.preventDefault();
    var tgl_awal    = document.getElementById("tgl_awal").value;
    var tgl_akhir   = document.getElementById("tgl_akhir").value;
    if(tgl_awal==''){
        Swal.fire("Tanggal Awal Tidak Boleh Kosong","","warning");
    }
    if(tgl_akhir==''){
        Swal.fire("Tanggal Akhir Tidak Boleh Kosong","","warning");
    }
    $.ajax({
      method : "POST",
      data : new FormData(this),
      url : "<?= base_url("admin/keuangan/buku_besar/cetak") ?>",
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
