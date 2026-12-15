<!DOCTYPE html>
<html>
<?php $this->load->view('admin/header'); ?>
<style>
  .form-control{
    font-size: 14px;
  }
</style>
<body class="hold-transition sidebar-mini layout-fixed">
  <!-- Modal Filter -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form action="" method="get">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Form Filter</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <b>Kapal</b>
            <select name="id_kapal" id='id_kapal' class="form-control" required="" onchange="get_voyage(this.value)">
              <option></option>
              <?php foreach ($this->db->get("kapal")->result() as $k) {
                echo "<option value='$k->id'>$k->nama</option>";
              } ?>
            </select>
          </div>
          <div class="form-group">
            <b>Voyage</b>
            <select name="voyage" id="data_vg" onchange='get_filter_kategori(this.value)' class="form-control" required="">
              <option></option>
            </select>
          </div>
          <div class="form-group">
            <b>Filter Kategori</b> <span style='color:crimson'>* Kosongkan Untuk Menampilkan Semua Filter Kategori</span>
            <select name="filter_kategori" id='filter_kategori' onchange='get_kat_kendaraan(this.value)' class="form-control">
              <option></option>
              
            </select>
          </div>
          <div class="form-group">
            <b>Merk/Type</b> <span style='color:crimson'>* Kosongkan Untuk Menampilkan Semua Merk/Type</span>
            <select name="kategori" id='kategori' class="form-control">
              <option></option>
            </select>
          </div>
          <div class="form-group">
            <b>Status</b> <span style='color:crimson'>* Kosongkan Untuk Menampilkan Semua Status</span>
            <select name="status" id="status" class="form-control">
              <option></option>
              <option value="">Semua</option>
              <option value="1">Penumpukan</option>
              <option value="2">Manifest / dikapal</option>
              <option value="3">Unit Tiba</option>
              <option value="7">Singgah</option>
              <option value="5">Batal Penumpukan</option>
              <option value="6">Batal Tally</option>
              <option value="10">Telah Dihapus</option>
            </select>
          </div>
          <div class="form-group">
            <b>Service</b> <span style='color:crimson'>* Kosongkan Untuk Menampilkan Semua Service</span>
            <select name="service" id="service" class="form-control">
              <option></option>
              <option value="">SEMUA</option>
              <option value="CY">CY</option>
              <option value="TL">TL</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Filtering</button>
        </div>
      </form>
    </div>
  </div>
</div>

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
        <div class="container">
          <div class="row">
            <div class="col-12">
              <button class="btn btn-primary btn-sm mb-3" data-toggle="modal" data-target="#exampleModal"><i class="fa fa-list-alt"></i> Filter Data</button>
              <div class="card" id="home">
                <div class="card-body">
                  <?php $get = ""; ?>
                  <?php 
                    if (isset($_GET["id_kapal"]) && $_GET["id_kapal"] != '' && isset($_GET["voyage"]) && $_GET["voyage"] != ''){
                      $data_kapal = $this->db->get_where("kapal",["id"=>$_GET["id_kapal"]]);
                      if ($data_kapal->num_rows() > 0){
                        $data_voyage = $this->db->get("voyage",["id_kapal"=>$_GET["id_kapal"],"id"=>$_GET["voyage"]]);
                        if ($data_voyage->num_rows() > 0){
                          $get = "?id_kapal=$_GET[id_kapal]&voyage=$_GET[voyage]";
                          $filter_ok = true;
                          $nama_kapal = $data_kapal->row("nama");
                          $no_voyage = $data_voyage->row("no");
                          $text = "Kapal $nama_kapal, Voyage $no_voyage";
                          if (isset($_GET["filter_kategori"]) && $_GET["filter_kategori"] != ''){
                            $get .= "&filter_kategori=$_GET[filter_kategori]";
                            $text .= ", Filter Kategori $_GET[filter_kategori]";
                          }
                          if (isset($_GET["service"]) && $_GET["service"] != ''){
                            $get .= "&service=$_GET[service]";
                            $text .= ", Service $_GET[service]";
                          }
                          if (isset($_GET["kategori"]) && $_GET["kategori"] != ''){
                            $get .= "&kategori=$_GET[kategori]";
                            $text .= ", Kategori $_GET[kategori]";
                          }
                          if (isset($_GET["status"]) && $_GET["status"] != ''){
                            $get .= "&status=$_GET[status]";
                            $nm_st = "Unit tiba";
                            if ($_GET["status"] == 1){
                              $nm_st = "Penumpukan";
                            }else if ($_GET["status"] == 2){
                              $nm_st = "Manifest";
                            }
                            $text .= ", status $nm_st";
                          }
                          echo "<h5 class='mb-3 text-center'>";
                          echo $text;
                          echo "</h5>";
                        }
                      }
                    } 
                  ?>
                  <div class="table-responsive">
                    <table class="table-bordered table" width="100%" id="mTable" style="font-size: 14px;">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Tanggal</th>
                          <th>Kategori</th>
                          <th>No STPK</th>
                          <th>Dari</th>
                          <th>Tujuan</th>
                          <th>Resepsionis</th>
                          <th>Status</th>
                          <th>#</th>
                        </tr>
                      </thead>
                    </table>
                  </div>
                </div>
              </div>
              <div class="card" id="editStpk" style="display: none;font-size: 14px">
                <div class="card-body">
                  <h4 class="title">Edit Data Pengiriman Kendaraan</h4>
                  <hr>
                  <div class="isi"></div>
                </div>
              </div>
              <div class="card" id="addStpk" style="display: none;font-size: 14px">
                <div class="card-body">
                  <h4 class="title"></h4>
                  <hr>
                  <form action="" method="post" id="form-data">
                    <div class="row">
                      <div class="col-12">
                        <div style="background-color: #f0f0f0" class="p-3 mb-3">
                          <div class="row">
                          <div class="col-lg-4 col-md-6">
                            <div class="form-group">
                              <label for="">Nama/Jenis Kendaraan</label>
                              <input type="text" class="form-control" name="nama_jenis" required>
                            </div>
                            <div class="row">
                              <div class="col-6">
                                <div class="form-group">
                                  <label for="">Kategori kendaraan</label>
                                  <select name="kategori_kendaraan" class="form-control" required>
                                    <option value="">Pilih</option>
                                    <?php
                                      // $kategoris = ["Kendaraan Kecil","Truk Bermuatan","Tronton","Truk Sedang","Alat Berat","Motor"];
                                      foreach ($this->db->get("kat_kendaraan")->result() as $k) {
                                        echo "<option value=\"$k->nama\">$k->nama</option>";
                                      }
                                    ?>
                                  </select>
                                </div>
                              </div>
                              <div class="col-6">
                                <div class="form-group">
                                  <label for="">Jumlah Roda</label>
                                  <input type="text" class="form-control" name="jum_roda" required>
                                </div>
                              </div>
                            </div>
                            <div class="form-group">
                              <label for="">Merk</label>
                              <input type="text" class="form-control" name="merk" required>
                            </div>
                          </div>
                          <div class="col-lg-4 col-md-6">
                            <div class="form-group">
                              <label for="">Warna Kendaraan</label>
                              <input type="text" class="form-control" name="warna" required="">
                            </div>
                                <!-- <div class="row">
                                  <div class="col-6">
                                    <div class="form-group">
                                      <label>KM</label>
                                      <input type="number" name="km" class="form-control" required>
                                    </div>
                                  </div>
                                  <div class="col-6">
                                   <div class="form-group">
                                      <label>BBM (%)</label>
                                    <input type="number" name="bbm" class="form-control" min="1" max="100" maxlength="3" required>
                                   </div>
                                </div>
                            </div> -->
                            <div class="form-group">
                              <label for="">No Polisi</label>
                              <input type="text" class="form-control" name="no_polisi">
                            </div>
                          </div>
                          <div class="col-lg-4 col-md-6">
                            <div class="form-group">
                              <label for="">No Rangka</label>
                              <input type="text" class="form-control" name="no_rangka" required="">
                            </div>
                            <div class="form-group">
                              <label for="">No Mesin</label>
                              <input type="text" class="form-control" name="no_mesin" required="">
                            </div>
                             <div class="form-group">
                              <label for="">Foto Kendaraan</label>
                              <input type="file" class="form-control" onchange="fileChange(this,'base64_foto')">
                              <input type="hidden" name="foto" id="base64_foto">
                            </div>
                          </div>
                        </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-12">
                        <div style="background-color: #f0f0f0" class="p-3">
                          <div class="row">
                      <div class="col-md-4">
                        <div class="row">
                          <div class="col-6">
                            <div class="form-group">
                              <b>Service</b>
                              <select name="service" class="form-control" required>
                                <option value="">Pilih</option>
                                <option value="CY">CY</option>
                                <option value="TL">TL</option>
                               <!--  <option value="CY/CY">CY/CY</option>
                                <option value="CY/TL">CY/TL</option>
                                <option value="TL/CY" disabled="">TL/CY</option>
                                <option value="TL/TL" disabled="">TL/TL</option> -->
                              </select>
                            </div>
                          </div>
                          <div class="col-6">
                            <div class="form-group">
                              <b>Pelayaran</b>
                              <input type="text" name="pelayaran" class="form-control">
                            </div>
                          </div>
                        </div>

                        <div class="form-group">
                          <b>Kapal</b>
                          <select name="id_kapal" class="form-control" required>
                            <option value="">Pilih</option>
                            <?php foreach ($kapal->result() as $kp) {  ?>
                              <option value="<?= $kp->id ?>"><?= $kp->nama . " (" . $kp->warna . ")" ?></option>
                            <?php } ?>
                          </select>
                        </div>
                        <div class="form-group">
                          <div class="row">
                            <div class="col-6">
                              <b>Lansir Naik</b>
                              <input type="text" name="lansir" class="form-control">
                            </div>
                             <div class="col-6">
                              <b>Lansir Turun</b>
                              <input type="text" name="lansir_turun" class="form-control">
                            </div>
                          </div>
                        </div>
                        <div class="form-group">
                          <b>Penanggung Jawab</b>
                          <input type="text" name="penanggung_jawab" class="form-control">
                        </div>
                      </div>
                      <div class="col-md-4">
                      <div class="form-group">
                          <b>Dari</b>
                          <select name="dari" class="form-control" required>
                            <option value="">Pilih</option>
                            <?php foreach ($wilayah->result() as $kp) {  ?>
                              <option value="<?= $kp->id ?>"><?= $kp->nama ?></option>
                            <?php } ?>
                          </select>
                        </div>
                        <div class="form-group">
                          <b>Nama pengirim</b>
                          <input type="text" class="form-control" required name="nama_pengirim">
                        </div>
                        <div class="form-group">
                          <b>Nomor HP/WA pengirim</b>
                          <input type="tel" class="form-control" required name="nohp_pengirim">
                        </div>
                        <div class="form-group">
                          <b>Alamat pengirim (kalau ada)</b>
                          <input type="text" class="form-control" name="alamat_pengirim">
                        </div>
                      </div>
                      <div class="col-md-4">
                      <div class="form-group">
                          <b>Tujuan</b>
                          <select name="tujuan" class="form-control" required>
                            <option value="">Pilih</option>
                            <?php foreach ($wilayah->result() as $kp) {  ?>
                              <option value="<?= $kp->id ?>"><?= $kp->nama ?></option>
                            <?php } ?>
                          </select>
                        </div>
                        <div class="form-group">
                          <b>Nama penerima</b>
                          <input type="text" class="form-control" required name="nama_penerima">
                        </div>
                        <div class="form-group">
                          <b>Nomor HP/WA penerima</b>
                          <input type="tel" class="form-control" required name="nohp_penerima">
                        </div>
                        <div class="form-group">
                          <b>Alamat penerima (kalau ada)</b>
                          <input type="text" class="form-control" name="alamat_penerima">
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="row">
                          <div class="col-md-6">
                            <div class="form-group">
                              <b>Harga (Rp)</b>
                              <input type="text" id="rupiah" name="harga" min="0" minlength="3" class="form-control">
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <b>Catatan Penerima</b>
                          <textarea class="form-control" rows="4" name="catatan_penerimaan"></textarea>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <b>Catatan Penyerahan</b>
                          <textarea class="form-control" rows="4" name="catatan_penyerahan"></textarea>
                        </div>
                      </div>
                    </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-12">
                        <button class="btn btn-danger" type="button" onclick="kembali()"><i class="fa fa-arrow-left"></i> Kembali</button>
                        <button class="btn btn-info" type="submit"><i class="fa fa-save"></i> Simpan</button>
                      </div>
                    </div>
                  </form>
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
  
    var updated = <?= $updated ?>;
    var deleted = <?= $deleted ?>;
    $('#service').select2({
      placeholder: "Pilih Service"
    });
    
    $('#kategori').select2({
      placeholder: "Pilih Kategori"
    });
    
    $('#filter_kategori').select2({
      placeholder: "Pilih Filter Kategori"
    });

    $('#id_kapal').select2({
      placeholder: "Pilih Kapal"
    });
    
    $('#service').select2({
      placeholder: "Pilih Service"
    });
    
    $('#status').select2({
      placeholder: "Pilih Status"
    });
    
    $('#data_vg').select2({
      placeholder: "Pilih Voyage"
    });
    
    function get_filter_kategori(id_voyage){
        var id_kapal = document.getElementById("id_kapal").value;
        $.ajax({
            method : 'GET',
            url : '<?= base_url('admin/stpk/get_filter_kategori') ?>/'+id_kapal+'/'+id_voyage,
            success : function(result){
              $("#filter_kategori").html(result);
            }
        })
    }
    function get_kat_kendaraan(id){
        var id_kapal = document.getElementById("id_kapal").value;
        var id_voyage = document.getElementById("data_vg").value;
        $.ajax({
            method : 'GET',
            url : '<?= base_url('admin/stpk/get_kategori2') ?>/'+id_kapal+'/'+id_voyage+'/'+id,
            success : function(result){
              $("#kategori").html(result);
            }
        })
    }
    function get_voyage(id_kapal){
      $.ajax({
        method : 'GET',
        url : '<?= base_url('admin/voyage/get_voyage_by_id_kapal') ?>/'+id_kapal,
        success : function(result){
          $("#data_vg").html(result);
        }
      })
    }

    function initStpkTable(ajaxUrl, destroy) {
      var searchTimer = null;
      var config = {
        "processing": true,
        "serverSide": true,
        "order": [],
        "ajax": {
          "url": ajaxUrl,
          "type": "POST",
          "global": false,
          "data": ({updated: updated, deleted: deleted})
        },
        "columnDefs": [{
          "targets": [0, 7, 8],
          "orderable": false,
        }],
        "initComplete": function() {
          var api = this.api();
          var $searchInput = $('#mTable_filter input');
          $searchInput.off('.DT .stpkSearch')
            .on('input.stpkSearch', function() {
              var val = this.value;
              clearTimeout(searchTimer);
              searchTimer = setTimeout(function() {
                if (api.search() !== val) {
                  api.search(val).draw();
                }
              }, 700);
            })
            .on('keydown.stpkSearch', function(e) {
              if (e.keyCode === 13) {
                e.preventDefault();
                clearTimeout(searchTimer);
                var val = this.value;
                if (api.search() !== val) {
                  api.search(val).draw();
                }
              }
            });
        }
      };

      if (destroy) {
        config.bDestroy = true;
      }

      return $('#mTable').DataTable(config);
    }

    function filter_kategori(kategori){
      initStpkTable("<?= base_url("admin/stpk/get_stpk") ?>?kategori=" + kategori, true);
    }

    function filter_tanggal(tgl){
      initStpkTable("<?= base_url("admin/stpk/get_stpk") ?>?f_tanggal=" + tgl, true);
    }

    function tambah_stpk() {
      $("#home").hide(300);
      $("#addStpk").show(300);
      $("#addStpk .title").text("Form Tambah pengiriman Kendaraan");
    }

    initStpkTable("<?= base_url("admin/stpk/get_stpk").$get ?>", false);

    function editStpk(id){
      $.ajax({
        type : "GET",
        url : "<?= base_url("admin/stpk/edit_data/") ?>"+id,
        success : function (result){
          $("#editStpk .isi").html(result);
          $("#home").hide(300);
          $("#editStpk").show(300);
        }
      })
    }
    
    function hapusStpk(id){
      $.ajax({
        type : "GET",
        url : "<?= base_url("admin/stpk/delete_stpk/") ?>"+id,
        success : function (result){
            Swal.fire("Berhasil", result.message, "success");
            $("#mTable").DataTable().ajax.reload();
        }
      })
    }

    function cetak_qr(no){
          var url = "<?php echo base_url(); ?>admin/pengiriman/gen_qr/"+no;
   
          var win = window.open(url,'','width=330,height=500');
          win.focus();
          win.onload= function(){
               win.print();
               if (navigator.userAgent.toString().indexOf("Firefox") > 10){
                win.close();
               }
          }
      }

    function diterima(id){
      Swal.fire({
      title: 'Konfirmasi pengiriman diterima',
      text: "Anda yakin unit yang dikirim sudah diterima",
      icon: 'info',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Iya',
      cancelButtonText: 'Tidak'
    }).then((result) => {
      if (result.value) {
        $.ajax({
          method : "POST",
          dataType : "json",
          url : "<?= base_url("admin/stpk/diterima") ?>",
          data : {id},
          success : function(result){
            if (result.status){
              Swal.fire(result.message,"","success");
              $("#mTable").DataTable().ajax.reload();
            }
          }
        })
      }
    })
    }

    function detailStpk(id){
      $.ajax({
        method : "GET",
        url : "<?= base_url("admin/stpk/det_stpk/") ?>"+id,
        success : function(html){
          $("#myModal .modal-title").text("Detail STPK");
          $("#myModal .modal-body").html(html);
          $("#myModal").modal("show");
        }
      });
    }

    var rupiah = document.getElementById('rupiah');
    rupiah.addEventListener('keyup', function(e){
      // tambahkan 'Rp.' pada saat form di ketik
      // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
      rupiah.value = formatRupiah(this.value);
    });
 
    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix){
      var number_string = angka.replace(/[^,\d]/g, '').toString(),
      split       = number_string.split(','),
      sisa        = split[0].length % 3,
      rupiah        = split[0].substr(0, sisa),
      ribuan        = split[0].substr(sisa).match(/\d{3}/gi);
 
      // tambahkan titik jika yang di input sudah menjadi angka ribuan
      if(ribuan){
        separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
      }
 
      rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
      return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
    }



    $("#form-data").on("submit", function(e) {
      e.preventDefault();
      $.ajax({
        method: "POST",
        data: new FormData(this),
        url: "<?= base_url() ?>api/stpk/tambah_stpk",
        dataType: "json",
        processData: false,
        contentType: false,
        error: function(a, b) {
          alert("error");
        },
        success: function(result) {
          if (result.status) {
            kembali();
            Swal.fire("Berhasil", result.message, "success");
            $("#mTable").DataTable().ajax.reload();
          }
        }
      })
    });

    function excelStpk(id){
      var url = "<?php echo base_url(); ?>admin/stpk/print_stpk2/"+id;
   
          var win = window.open(url);
          win.focus();
    }

    function printStpk(id)
    {
      var url = "<?php echo base_url(); ?>admin/stpk/print_stpk/"+id;
   
          var win = window.open(url);
          win.focus();
          // win.onload= function(){
          //      win.print();
          //      if (navigator.userAgent.toString().indexOf("Firefox") > 10){
          //       win.close();
          //      }
          // }
    }

    function cetakInvoice(id)
      {
          var url = "<?php echo base_url(); ?>admin/stpk/get_invoice/"+id;
   
          var win = window.open(url,'','width=330,height=500');
          win.focus();
          win.onload= function(){
               win.print();
               if (navigator.userAgent.toString().indexOf("Firefox") > 10){
                win.close();
               }
          }
      }

    function kembali() {
      $("#home").show(300);
      $("#addStpk").hide(300);
      $("#editStpk").hide(300);
      $("#addStpk form")[0].reset();
    }
  </script>
</body>

</html>