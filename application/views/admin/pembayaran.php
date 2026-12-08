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
                <h5>Form Pembayaran</h5>
                <form action="" id="form">
                  <div class="row">
                    <div class="col-md-6 col-lg-12">
                      <div class="row">
                        <div class="form-group col-sm-6 col-lg-6">
                          <b>Ekspedisi</b>
                          <select name ='id_ekspedisi' id="id_ekspedisi" onchange="get_invoice(this.value)" class="form-control" required="">
                            <option value="">Pilih</option>
                            <?php foreach ($this->db->query("
                                    SELECT id,nama_ekspedisi from ekspedisi
                                  ")->result() as $k) {
                              echo "<option value='$k->id'>$k->nama_ekspedisi</option>";
                            } ?>
                          </select>
                        </div>
                        <div class="form-group col-sm-6 col-lg-6">
                          <b>No. Invoice</b>
                          <select name ='id_invoice' id="id_invoice" onchange="tampil(this.value)" class="form-control" required="">
                            <option value="">Pilih</option>
                          </select>
                        </div>
                        <div class="form-group col-sm-6 col-lg-6">
                          <b>Sisa Tagihan</b>
                          <input type="text" id="sisa_harga" class="form-control" required="" placeholder="Masukkan Harga Realisasi">
                        </div>
                        <div class="form-group col-sm-6 col-lg-6">
                          <b>Total Bayar</b>
                          <input type="text" name="tot_bayar" id="tot_bayar" class="form-control" required="" placeholder="Masukkan Harga Realisasi">
                        </div>
                        <div class="form-group col-sm-6 col-lg-6">
                          <b>Nomor Rekening</b>
                          <select name ='id_rekening' id="id_rekening" class="form-control" required="">
                            <option value="">Pilih</option>
                            <?php foreach ($this->db->query("
                                    SELECT id,nama_bank,nama_rekening,no_rekening from rekening
                                  ")->result() as $k) {
                              echo "<option value='$k->id'>$k->nama_bank A/N $k->nama_rekening ($k->no_rekening)</option>";
                            } ?>
                          </select>
                        </div>
                        <div class="form-group col-sm-6 col-lg-6">
                    		<b>Tanggal</b>
                    		<input type="date" id='tanggal' name="tanggal" class="form-control" required="">
                    	</div>
                        <div class="form-group col-sm-6 col-lg-6">
                          <b>Keterangan</b>
                          <textarea name="keterangan" id="keterangan" class="form-control" required="" placeholder="Masukkan Keterangan"></textarea>
                        </div>
                        <div class="form-group col-sm-12 col-lg-12">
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
                <h5>Data Update Pembayaran</h5>
                <div class="table-responsive">
                    <table class="table-bordered table" width="100%" id="mTable" style="font-size: 14px;">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>No. Invoice</th>
                          <th>Total Pembayaran</th>
                          <th>Rekening</th>
                          <th>Tanggal Pembayaran</th>
                          <th>Keterangan</th>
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
  $("#id_invoice").select2({
    placeholder: "Klik Dan Pilih No Invoice"
  });
  
  $("#id_ekspedisi").select2({
    placeholder: "Klik Dan Pilih Ekspedisi"
  });
  
  $("#id_rekening").select2({
    placeholder: "Klik Dan Pilih Rekening"
  });
  
  function get_invoice(id_ekspedisi){
    $.ajax({
        method : 'GET',
        url : '<?= base_url('admin/pembayaran/get_invoice') ?>/'+id_ekspedisi,
        success : function(result){
          $("#id_invoice").html(result);
        }
    })
  }
  function tampil(val){
    $.ajax({
      type : "POST",
      dataType  : "json",
      url : "<?= base_url('admin/pembayaran/sisa_pembayaran') ?>",
      data : ({id_invoice:val}),
      error : function(a,b){alert('error');},
      success : function(result){
        document.getElementById("sisa_harga").value = "Rp. "+result.nilai;
        // alert(angka(result.nilai));
      }
    });
    $('#mTable').DataTable({
      "processing": true,
      "serverSide": true,
      "order": [],
      "destroy":true,
      "ajax": {
        "url": "<?= base_url('admin/pembayaran/get_pembayaran') ?>",
        "type": "POST",
        "data":({id_invoice:val})
      }
    
    });
  }
  var rupiah = document.getElementById("tot_bayar");
  rupiah.addEventListener("keyup", function(e) {
    // tambahkan 'Rp.' pada saat form di ketik
    // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
    rupiah.value = formatRupiah(this.value, "Rp. ");
  });

  /* Fungsi formatRupiah */
  function formatRupiah(angkax, prefix) {
    var number_string = angkax.replace(/[^,\d]/g, "").toString(),
      split = number_string.split(","),
      sisa = split[0].length % 3,
      rupiah = split[0].substr(0, sisa),
      ribuan = split[0].substr(sisa).match(/\d{3}/gi);

    // tambahkan titik jika yang di input sudah menjadi angka ribuan
    if (ribuan) {
      separator = sisa ? "." : "";
      rupiah += separator + ribuan.join(".");
    }

    rupiah = split[1] != undefined ? rupiah + "," + split[1] : rupiah;
    return prefix == undefined ? rupiah : rupiah ? "Rp. " + rupiah : "";
  }

  function angka(nilai){
        if (nilai== null){
            nilai = '0';    
        }
        
        var a = nilai.split('.').join('');
        var b = eval(a);
        return b;
  }
  $("#form").on("submit",function(e){
    e.preventDefault();
    var id_invoice  = document.getElementById("id_invoice").value;
    var keterangan  = document.getElementById("keterangan").value; 
    var tot_bayar   = document.getElementById("tot_bayar").value;
    var id_rekening = document.getElementById("id_rekening").value;
    var tanggal     = document.getElementById("tanggal").value;
    var tot_bayarx  = tot_bayar.replace("Rp. ",'');
    var sisa_bayar  = document.getElementById("sisa_harga").value;
    var sisa_bayarx = sisa_bayar.replace("Rp. ",'');
    var nilai_bayar = angka(tot_bayarx);
    if(parseFloat(angka(tot_bayarx))>parseFloat(angka(sisa_bayarx))){
      Swal.fire({
        html: '<h4>Pembayaran Melebihi Sisa Tagihan..</h4><br> Sisa Tagihan Senilai '+sisa_bayarx+' Sedangkan Total Pembayaran yang anda input '+tot_bayarx,
        icon: 'warning'
      });
      return false;
    }
    $.ajax({
      type : "POST",
      dataType  : "json",
      url : "<?= base_url('admin/pembayaran/simpan_pembayaran') ?>",
      data : ({id_invoice,keterangan,nilai_bayar,id_rekening,tanggal}),
      error : function(a,b){alert('error');},
      success : function(result){
        if (result.status){
          Swal.fire({
            html: '<h4>'+result.msg+'</h4>',
            icon: 'success'
          }).then((result) => {
            document.location.href = '';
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

  $('#mTable').DataTable({
    "processing": true,
    "serverSide": true,
    "order": [],
    "destroy":true,
    "ajax": {
      "url": "<?= base_url('admin/pembayaran/get_pembayaran') ?>",
      "type": "POST",
      "data":[{}]
    }
   
  });

</script>
</body>
</html>
