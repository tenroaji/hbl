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
                <h5>Form Filter Data Piutang</h5>
                <hr>
                <form action="" method="post" id="form-rekap-muatan">
                  <div class="row">
                      <div class="col-md-6 col-lg-12">
                      <div class="row">
                        
                        <div class="form-group col-lg-6">
                          <b>EKSPEDISI</b>
                          <select class="form-control"  name="id_ekspedisi" id="id_ekspedisi">
                            <option value=""></option>
                            <option value="0">SEMUA EKSPEDISI</option>
                            <?php foreach($ekspedisi->result() as $k){ ?>
                            <option value="<?= $k->id ?>"><?= $k->nama_ekspedisi ?></option>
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
    $("#id_ekspedisi").select2({
        placeholder:"Klik Dan Pilih Ekspedisi"
    });
  });

  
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

  $("#form-rekap-muatan").on("submit",function(e){
    e.preventDefault();
    $.ajax({
      method : "POST",
      data : new FormData(this),
      url : "<?= base_url("admin/piutang/lap_piutang") ?>",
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
