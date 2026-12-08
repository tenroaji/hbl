<!DOCTYPE html>
<html>
<?php $this->load->view('admin/header'); ?>
<body class="hold-transition sidebar-mini layout-fixed"> 
<div class="wrapper">
  <?php $this->load->view('admin/navbar'); ?>
  <?php $this->load->view('admin/sidebar'); ?>
  <div class="content-wrapper">
    <?php $this->load->view('admin/wrapper_header'); ?>
    <section class="content">
      <div class="container">
        <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <div class="row">
                <div class="col-md-5">
                     <div class="input-group-append">
                         Warna Barcode : 
                          <input type="radio" id="warna1" name="warna" value="000" checked>Hitam
                          <input type="radio" id="warna" name="warna" value="&amp;color=00f">Biru
                         </div>   
                      <div class="input-group">
                        <input type="number" min="1" max="100" id="jumlah" class="form-control" placeholder="Jumlah QR">
                        
                        <div class="input-group-append">
                          <button class="btn btn-success" onclick="generateQR()" type="button">Generate</button>
                          <button class="btn btn-default" onclick="cetakData()">Cetak <i class="fa fa-print"></i></button>
                        </div>
                      </div>
                </div>
                <div class="col-12">
                  <div style="border:1px solid #888" class="p-2 mt-3 mb-2" id="data-qr">Silahkan Klik Generate QR (19*4 = 126) Kertas A3</div>
                  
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

  function cetakData(){
    var html = $("#data-qr").html();
    var url = '<?= base_url("admin/report/cetakQR") ?>';
    var form = $('<form action="' + url + '" target="_blank" method="post">' +
  `<input type="text" name="html" value='${html}' />` +
  '</form>');
    $('body').append(form);
    form.submit();
  }

  function generateQR(){
    let jum = $("#jumlah").val();
    var checked= $('#warna1').is(':checked');
    let warna ="";
    if (checked){
        
    }else{
     warna = $("#warna").val();
    }
    
    if (jum != "" && jum > 0){
      if (jum >12600){
        Swal.fire("Jumlah QR max 12600","","warning");
      } else {
        $.ajax({
          method : "GET",
          url : "<?= base_url() ?>admin/kodeqr/generate",
          data : {jum,warna},
          success : function(html){
            $("#data-qr").html(html);
          }
        });
      }
    } else {
      Swal.fire("Jumlah QR tidak valid","","warning");
    }
  }
  
  function reloadImage(pThis) {
    // To prevent this from being executed over and over
    pThis.onerror = null; 
      if(pThis.naturalHeight != 80)
        {
          pThis.src = pThis.src;
        }else {
            return false;
        }
 
    // Refresh the src attribute, which should make the
    // browsers reload the iamge.
    pThis.src = pThis.src;
    }
  
</script>
</body>
</html>
