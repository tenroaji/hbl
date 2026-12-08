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
                <form action="" method="post" id="form">
                  <div class="row">
                    <div class="col-md-6 col-lg-4 col-xl-4">
                      <div class="form-group">
                        <b>Pilih Otoritas</b>
                        <select name="role" id="role" class="form-control" required>
                          <option value=""> - Pilih - </option>
                          <option value="2"> Reception </option>
                          <option value="7"> Tally </option>
                          <option value="4"> Quality Control (QC) </option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6 col-lg-4 col-xl-4">
                      <div class="form-group">
                        <b>Pilih Kapal</b>
                        <select class="form-control" required name="id_kapal" id="id_kapal" onchange='get_voyage(this.value)'>
                          <option value=""></option>
                          <?php foreach($kapal->result() as $k){ ?>
                          <option value="<?= $k->id ?>"><?= $k->nama ?></option>
                        <?php } ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6 col-lg-4 col-xl-4">
                      <div class="form-group">
                        <b>Pilih Voyage</b>
                        <select class="form-control" name="id_voyage" id="id_voyage">
                          <option value=""></option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6 col-lg-4 col-xl-4">
                      <div class="form-group">
                        <b>Tanggal Awal</b>
                        <input type="date" name="tgl_awal" class="form-control" >
                      </div>
                    </div>
                    <div class="col-md-6 col-lg-4 col-xl-4">
                      <div class="form-group">
                        <b>Tanggal Akhir</b>
                        <input type="date" name="tgl_akhir" class="form-control" >
                      </div>
                    </div>
                    <div class="col-md-6 col-lg-4 col-xl-4">
                      <div class="form-group">
                          &nbsp;
                        <button class="btn btn-info w-100">SEND</button>
                      </div>
                    </div>
                  </div>
                </form>
                <div id="datanya" class="row"></div>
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
  $("#role").select2({
        placeholder :  "Pilih Otoritas"
  });
  
  $("#id_kapal").select2({
        placeholder :  "Pilih Kapal"
  });
  
  $("#id_voyage").select2({
        placeholder :  "Pilih Voyage"
  });
  $("#form").on("submit",function(e){
    e.preventDefault();
    $.ajax({
      method : "POST",
      data : new FormData(this),
      url : "<?= base_url("admin/report/get_lap_per_penginput") ?>",
      contentType : false,
      processData : false,
      success : function(html){
        $("#datanya").html(html);
      }
    });
  });
  function get_voyage(id_kapal){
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
                html += "<option value='" + data[i].id_voyage + "' data-nmvoyage='"+data[i].nama_voyage+"' >Voyage " + data[i].nama_voyage+"</option>"; 
            }
            $("#id_voyage").html(html);
        },
        processResults: function(data) {
            return {
                results: data
            };
        }
    });
  }
  function excel_data(id_html){
    var html = $("#"+id_html).html();
    var url = '<?= base_url("admin/report/cetak2") ?>';
    var form = $('<form action="' + url + '" method="post">' +
  `<input type="text" name="html" value='${html}' />` +
  '</form>');
    $('body').append(form);
    form.submit();
  }

  function get_detail(elm,role,id_user,title,id_voyage,tgl_awal,tgl_akhir,id_kapal){
    let query = $(elm).attr("query");
    console.log(query);
    $.ajax({
      method : "POST",
      data : {query,role,title,id_voyage,tgl_awal,tgl_akhir,id_kapal,id_user},
      url : "<?= base_url("admin/report/get_lap_det_per_penginput") ?>",
      success : function(html){
        $("#datanya").html(html);
      }
    });
  }
</script>
</body>
</html>
