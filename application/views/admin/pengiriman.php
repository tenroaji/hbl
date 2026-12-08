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
  <style>
      .table td, .table th {
          /*padding: 0.45rem;*/
          vertical-align: top;
          border-top: 1px solid #dee2e6;
          background-color: #fff;
      }
  </style>
  <?php $this->load->view('admin/navbar'); ?>
  <?php $this->load->view('admin/sidebar'); ?>
  <div class="content-wrapper">
    <?php $this->load->view('admin/wrapper_header'); ?>
    <section class="content">
      <div class="container-fluid">
      	<div class="row">
      		<div class="col-12">
      			<div class="card" id="lcard">
      				<div class="card-body">
      					<div class="row mb-3">
      						<div class="col-12">
      							<button class="btn btn-primary btn-sm" id="tambah">Tambah pengiriman</button>
      							<!-- <button class="btn btn-primary btn-sm">Filter Data</button> -->
      						</div>
      					</div>
      					<div class="row">
      						<div class="col-12">
      							<h5>Semua data pengiriman</h5>
                            <div class="table-responsive">
                                  <table class="table table-bordered table-stripped" width="100%" id="mTable" style="font-size: 14px">
                                        <thead>
                                              <tr>
                                                    <th>No</th>
                                                    <th>Tanggal</th>
                                                    <th>No Resi/Pengiriman</th>
                                                    <th>Dari</th>
                                                    <th>Tujuan</th>
                                                    <th>Status Pengiriman</th>
                                                    <th>#</th>
                                              </tr>
                                        </thead>
                                  </table>
                      </div>
      						</div>
      					</div>
      				</div>
      			</div>
      			<div class="card" style="display: none" id="fcard">
      				<div class="card-header">
      					<div class="card-title"></div>
      				</div>
      				<div class="card-body">
      					<form action="" method="post" id="pengiriman_form">
                  <input type="hidden" name="id" value="">
      						<input type="hidden" name="aksi_pengiriman" value="">
      						<div class="row">
      							<div class="col-lg-4">
      								<div class="form-group">
      									Nomor Resi/Pengiriman *
      									<input type="text" class="form-control" name="nomor" readonly="">
      								</div>
                      <div class="form-group">
                            Servis/Layanan *
                            <select name="service" class="form-control" required="">
                                  <option value="">Pilih</option>
                                  <option value="CY/CY">CY/CY</option>
                                  <option value="CY/DOOR">CY/DOOR</option>
                                  <option value="DOOR/CY" disabled="">DOOR/CY</option>
                                  <option value="DOOR/DOOR" disabled="">DOOR/DOOR</option>
                            </select>
                      </div>
                       <div class="form-group">
                            Dari *
                            <select name="kota_asal" class="form-control select2" required="">
                                  <option value="">Pilih</option>
                                  <?php foreach($wilayah->result() as $k) { ?>
                                  <option value="<?= $k->id ?>"><?= $k->nama ?></option>
                                  <?php } ?>
                            </select>
                      </div>
                      <div class="form-group">
                            Tujuan *
                            <select name="kota_tujuan" class="form-control select2" required="">
                                  <option value="">Pilih</option>
                                  <?php foreach($wilayah->result() as $k) { ?>
                                  <option value="<?= $k->id ?>"><?= $k->nama ?></option>
                                  <?php } ?>
                            </select>
                      </div>
      							</div>
      							<div class="col-lg-4 col-md-6">
      								<div class="form-group">
      									Nama Pengirim *
      									<input type="text" class="form-control" required="" name="nama_pengirim">
      								</div>
      								<div class="form-group">
      									Telepon Pengirim *
      									<input type="tel" class="form-control" required="" placeholder="08XXXXXXXXXX" name="telp_pengirim">
      								</div>
      								<div class="form-group">
      									Alamat Pengirim 
      									<input type="text" class="form-control"  name="alamat_pengirim">
      								</div>
      							</div>
      							<div class="col-lg-4 col-md-6">
      								<div class="form-group">
      									Nama Penerima *
      									<input type="text" class="form-control" required="" name="nama_penerima">
      								</div>
      								<div class="form-group">
      									Telepon Penerima *
      									<input type="tel" class="form-control" required="" placeholder="08XXXXXXXXXX" name="telp_penerima">
      								</div>
      								<div class="form-group">
      									Alamat Penerima 
      									<input type="text" class="form-control" name="alamat_penerima">
      								</div>
      							</div>
      						</div>
      						<div class="row">
                                                <div class="col-12">Data Barang</div>
      							<div class="col-12">
      								<div style="background-color: #f5f5f5;border-radius: 5px;border: 1px solid #dee2e6;position: relative;" class="p-3">
      									<div class="row">
      										<div class="col-12">
                                                                        <div class="table-responsive">
                                                                              <table class="table table-bordered table-stripped" width="100%" id="tBarang" style="font-size: 14px;">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th>No</th>
                                                                                        <th>Nama Barang</th>
                                                                                        <th>Berat</th>
                                                                                        <th>jumlah</th>
                                                                                        <th>harga</th>
                                                                                        <th>total harga</th>
                                                                                        <th>#</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody></tbody>
                                                                              </table>
                                                                        </div>
                                                                        <button title="Tambah Barang" class="btn btn-sm btn-warning" style="border-radius: 50px;position: absolute;margin: auto;left: 0;right: 0;" type="button" id="tambah_barang"><i class="fa fa-plus"></i> Tambah Barang</button>
                                                                  </div>
      									</div>
      								</div>
      							</div>
      						</div>
                                          <div class="row mt-3">
                                                <div class="col-12">
                                                      <div class="form-group">
                                                            Keterangan 
                                                            <textarea name="keterangan" name="keterangan" class="form-control" rows="3"></textarea>
                                                      </div>
                                                </div>
                                          </div>
                                          <div class="row">
                                                <div class="col-12">
                                                      <button type="submit" class="btn btn-primary" disabled="">SIMPAN</button>
                                                      <button type="button" class="btn btn-danger" onclick="kembali()">KEMBALI</button>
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

      let action = "";


      $('#mTable').DataTable({ 

              "processing": true, //Feature control the processing indicator.
              "serverSide": true, //Feature control DataTables' server-side processing mode.
              "order": [], //Initial no order.

              // Load data for the table's content from an Ajax source
              "ajax": {
                  "url": "<?= base_url("admin/pengiriman/get_pengiriman")?>",
                  "type": "POST"
              },

              //Set column definition initialisation properties.
              "columnDefs": [
              { 
                  "targets": [ 0,6 ], //first column / numbering column
                  "orderable": false, //set not orderable
              },
              ],
            });

      $("#tambah_barang").on("click",async function(){
            let id = $(this).attr("id_pengiriman");
            console.log(id);
            const d = await http("POST","<?= base_url() ?>admin/pengiriman/form_barang",{aksi_pengiriman:action,id_pengiriman:id});
            $("#myModal .modal-title").text("Tambah Barang");
            $("#myModal .modal-body").html(d.html);
            $("#myModal").modal("show");
      });

      async function detail_pengiriman(id){
        let dataPengiriman = await http("POST","<?= base_url("api/pengiriman/detail_pengiriman") ?>",{id});
        if (dataPengiriman.status){
          let d = dataPengiriman.data;
          let list = '';
          let b = d.barang;
          for(var i =0;i<b.length;i++){
            let x = b[i];
            let total_berat = formatRupiah(x.berat * x.jumlah,"Rp. ");
            let total_harga = formatRupiah(x.harga * x.jumlah,"Rp. ");
            list += `
              <tr>
                <td>${x.nama} ${ (x.jns_pembungkus != '' ? '('+x.jns_pembungkus+')' : '') }</td>
                <td>${x.jumlah} ${x.satuan}</td>
                <td>${total_berat} KG</td>
                <td>${total_harga}</td>
              </tr>
            `;
          }
          let html = `
              <p style="margin-bottom:0px">No Resi/Pengiriman : ${d.nomor}</p>
              <div style="width:100%;display:flex;justify-content: space-between;font-size:14px;padding:10px;">
                <div>
                  <b>Dari : </b>
                   <ul>
                    <li>Kota/Kab : ${d.dari}</li>
                    <li>Nama : ${d.nama_pengirim}</li>
                    <li>Telp : ${d.telp_pengirim}</li>
                    <li>ALamat : ${d.alamat_pengirim}</li>
                  </ul>
                </div>
                <div>
                  <b>Tujuan</b>
                  <ul style="margin-right:10px;">
                    <li>Kota/Kab : ${d.tujuan}</li>
                    <li>Nama : ${d.nama_penerima}</li>
                    <li>Telp : ${d.telp_penerima}</li>
                    <li>Alamat : ${d.alamat_penerima}</li>
                  </ul>
                </div>
              </div>
              <div class="table-responsive" style="font-size:14px">
                <table width="100%" border="1" cellspacing="0" cellpadding="4">
                  <tr>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>T Berat</th>
                    <th>T Harga</th>
                  </tr>
                  ${list}
                </table>
              </div>
              <p style="margin-top:20px">Note : - ${d.keterangan}</p>
          `;
            $("#myModal .modal-title").text("Detail Pengiriman");
            $("#myModal .modal-body").html(html);
            $("#myModal").modal("show");
        }
      }

      async function edit_pengiriman(id){
            $("#tBarang").dataTable().fnDestroy();
            action = "EDIT";
            $("#tambah_barang").attr("id_pengiriman",id);

            $('#tBarang').DataTable({ 

              "processing": true, //Feature control the processing indicator.
              "serverSide": true, //Feature control DataTables' server-side processing mode.
              "order": [], //Initial no order.

              // Load data for the table's content from an Ajax source
              "ajax": {
                  "url": "<?= base_url("admin/pengiriman/get_barang")?>",
                  "type": "POST",
                  "data" : {aksi_pengiriman:action,id_pengiriman:id}
              },

              //Set column definition initialisation properties.
              "columnDefs": [
              { 
                  "targets": [ 0,5,6 ], //first column / numbering column
                  "orderable": false, //set not orderable
              },
              ],
            });

            let dataPengiriman = await http("POST","<?= base_url("api/pengiriman/detail_pengiriman") ?>",{id});
            if (dataPengiriman.status){
              let d = dataPengiriman.data;
              $("input[name='id']").val(d.id);
              $("input[name='nomor']").val(d.nomor);
              $("[name='kota_asal']").val(d.kota_asal).trigger("change");
              $("[name='kota_tujuan']").val(d.kota_tujuan).trigger("change");
              $("[name='service']").val(d.service);
              $("input[name='nama_pengirim']").val(d.nama_pengirim);
              $("input[name='alamat_pengirim']").val(d.alamat_pengirim);
              $("input[name='telp_pengirim']").val(d.telp_pengirim);
              $("input[name='nama_penerima']").val(d.nama_penerima);
              $("input[name='alamat_penerima']").val(d.alamat_penerima);
              $("input[name='telp_penerima']").val(d.telp_penerima);
              $("[name='keterangan']").val(d.keterangan);
              $("input[name='aksi_pengiriman']").val(action);
              $("#lcard").hide(500);
              $("#fcard").show(500);
              $("#fcard .card-title").text("Edit data pengiriman");
            }
      }

	$("#tambah").on("click",async function(){
            $("#tBarang").dataTable().fnDestroy();
		const get_pengiriman = await http("GET","<?= base_url() ?>api/pengiriman/get_nomor");
    $("#tambah_barang").attr("id_pengiriman",'');
		if (get_pengiriman.status){
			$("input[name='nomor']").val(get_pengiriman.data.nomor);
		}
            action = "ADD";
            $("input[name='aksi_pengiriman']").val(action);

            $('#tBarang').DataTable({ 

              "processing": true, //Feature control the processing indicator.
              "serverSide": true, //Feature control DataTables' server-side processing mode.
              "order": [], //Initial no order.

              // Load data for the table's content from an Ajax source
              "ajax": {
                  "url": "<?= base_url("admin/pengiriman/get_barang")?>",
                  "type": "POST",
                  "data" : {aksi_pengiriman:action}
              },

              //Set column definition initialisation properties.
              "columnDefs": [
              { 
                  "targets": [ 0,5,6 ], //first column / numbering column
                  "orderable": false, //set not orderable
              },
              ],
            });

            $("#lcard").hide(500);
            $("#fcard").show(500);
            $("#fcard .card-title").text("Tambah data pengiriman");
	});

      async function editBarang(id){
            let id_pengiriman = $("#tambah_barang").attr("id_pengiriman");
            const d = await http("POST","<?= base_url() ?>admin/pengiriman/form_barang",{aksi_pengiriman:action,id_barang:id,id_pengiriman});
            $("#myModal .modal-title").text("Edit Barang");
            $("#myModal .modal-body").html(d.html);
            $("#myModal").modal("show");
      }

      function kembali(){
            $("#lcard").show(500);
            $("#fcard").hide(500);
            $("#pengiriman_form")[0].reset();
            $(".select2").val("").trigger("change");
      }

      function stp(id){
        window.open('<?= base_url() ?>admin/pengiriman/cetak_stp/'+id, '_blank');
      }

      $("#pengiriman_form").on("submit",function(e){
            e.preventDefault();
            $.ajax({
                  url : "<?= base_url("api/pengiriman/simpan_pengiriman") ?>",
                  method : "POST",
                  data : new FormData(this),
                  dataType : "json",
                  contentType : false,
                  processData : false,
                  error : function(){alert("error")},
                  success : function(result){
                        if (result.status){
                              Swal.fire({
                                html: '<h4>'+ result.message +'</h4>',
                                icon: 'success'
                              });
                              kembali();
                              $("#mTable").DataTable().ajax.reload();
                        } else {
                               Swal.fire({
                                html: '<h4>'+ result.message +'</h4>',
                                icon: 'warning'
                              });
                        }
                  }
            });
      });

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

      function cetakInvoice(id)
      {
          var url = "<?php echo base_url(); ?>admin/pengiriman/get_invoice/"+id;
   
          var win = window.open(url,'','width=330,height=500');
          win.focus();
          win.onload= function(){
               win.print();
               if (navigator.userAgent.toString().indexOf("Firefox") > 10){
                win.close();
               }
          }
      }
</script>
</body>
</html>
