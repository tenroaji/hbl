<!DOCTYPE html>
<html>
<?php $this->load->view('admin/header'); ?>
<style>
	.card-href{
		color: #443210
	}
	.card-href:hover {
		color: #243210
	}
</style>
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
    	<div class="container">
            <?php if (isset($view)) { ?>
                <?php if (isset($_GET["menu"])) { ?>
                    <?php if ($view == "add-manifest") { ?>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                         <form action="" method="post" id="postData">
                                            <input type="hidden" name="id_kapal" value="<?= $kapal_id ?>">
                                            <div class="row">
                                                <div class="col-xl-4 col-md-6 col-lg-5">
                                                    <div class="form-group">
                                                        <b for="">Nama Kapal</b>
                                                        <input type="text" disabled="" value="<?= $nama_kapal ?>" class="form-control">
                                                    </div>
                                                     <div class="form-group">
                                                        <b for="">Dari</b>
                                                        <select name="dari" class="form-control" required="">
                                                            <option value="">Pilih</option>
                                                            <?php foreach($wilayah->result() as $x){ ?>
                                                                <option value="<?= $x->id ?>"><?= $x->nama ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <b for="">Tujuan</b>
                                                        <select name="tujuan" class="form-control" required="">
                                                            <option value="">Pilih</option>
                                                            <?php foreach($wilayah->result() as $x){ ?>
                                                                <option value="<?= $x->id ?>"><?= $x->nama ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-xl-4 col-md-6 col-lg-5">
                                                    <div class="form-group">
                                                        <b for="">Waktu Sandar</b>
                                                        <input type="datetime-local" name="w_sandar" value="" class="form-control" required="">
                                                    </div>
                                                    <div class="form-group">
                                                        <b for="">Waktu Berangkat</b>
                                                        <input type="datetime-local" name="w_berangkat" value="" class="form-control" required="">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-xl-8 col-lg-10">
                                                    <div class="form-group">
                                                        <b>Keterangan</b>
                                                        <textarea name="keterangan" class="form-control" rows="4"></textarea>
                                                    </div>
                                                    <div class="form-group">
                                                        <button class="btn btn-info"> <i class="fa fa-save"></i> Simpan</button>
                                                        <a href="?" class="btn btn-danger"> <i class="fa fa-arrow-left"></i> Kembali</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                     <?php } else { ?>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Input Unit</h5>
                                </div>
                                <div class="card-body">
                                    <form action="" method="post" id="eksekusi">
                                        <input type="hidden" name="id_manifest" value="<?= $manifest->row("id") ?>">
                                        <input type="hidden" name="jenis" value="<?= $_GET["menu"] ?>">
                                        <div class="row">
                                            <div class="col-md-8 col-lg-6 col-xl-5">
                                                <div class="form-group">
                                                    <div class="input-group">
                                                      <input type="text" class="form-control" placeholder="Nomor QR/STPK" required="" name="kode">
                                                      <div class="input-group-append">
                                                        <button class="btn btn-info">Eksekusi</button>
                                                      </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">List Data <?= ucwords($_GET["menu"]) ?></h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" width="100%" id="mTable" style="font-size: 14px;">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Pengirim/Relasi</th>
                                                    <th>No STPK</th>
                                                    <th>No Polisi</th>
                                                    <th>No Rangka</th>
                                                    <th>Merk & Type</th>
                                                    <th>Kategori</th>
                                                    <th>#</th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
                    <?php } else { ?>
                        <?php if ($view == "list-fitur") { ?>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5>Informasi</h5>
                                            <div class="row">
                                                <div class="col-xl-6 col-md-8 col-lg-7">
                                                    <table class="table">
                                                        <tr>
                                                            <td>Dari</td>
                                                            <td>
                                                                <?= $manifest->row("nm_dari") ?>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Tujuan</td>
                                                            <td>
                                                                <?= $manifest->row("nm_tujuan") ?>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Waktu Sandar</td>
                                                            <td><?= implode(" ", explode("T", $manifest->row("w_sandar"))) ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Waktu Berangkat</td>
                                                            <td><?= implode(" ", explode("T", $manifest->row("w_berangkat"))) ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Keterangan</td>
                                                            <td><?= $manifest->row("keterangan") ?></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                                <div class="col-xl-6 col-lg-5 col-md-4">
                                                    <div class="text-right">
                                                        <button class="btn btn-success mb-2" onclick="selesai('<?= $manifest->row("id") ?>')"><i class="fa fa-save"></i> Selesai</button><br>
                                                        <button class="btn btn-info mb-2" onclick="edit('<?= $manifest->row("id") ?>')"><i class="fa fa-edit"></i> Edit</button><br>
                                                        <button class="btn btn-danger mb-2" onclick="hapus('manifest','id','<?= $manifest->row("id") ?>')"><i class="fa fa-trash"></i> Hapus</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <div class="row">
                            <div class="col-lg-3 col-md-4 col-6">
                                <a href="?kapal_id=<?= $kapal_id ?>&menu=unit+naik&id_manifest=<?= $manifest->row("id") ?>" class="card-href">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <img src="<?= base_url("assets/svg/up-arrow.svg") ?>" class="mt-2" width="50%">
                                            <h5 class="mt-3">Unit Naik</h5>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <!--  <div class="col-lg-3 col-md-4 col-6">
                                <a href="?kapal_id=<?= $kapal_id ?>&menu=unit+singgah" class="card-href">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <img src="<?= base_url("assets/svg/refresh.svg") ?>" class="mt-2" width="50%">
                                            <h5 class="mt-3">Unit Singgah</h5>
                                        </div>
                                    </div>
                                </a>
                            </div> -->
                             <div class="col-lg-3 col-md-4 col-6">
                                <a href="?kapal_id=<?= $kapal_id ?>&menu=unit+turun&id_manifest=<?= $manifest->row("id") ?>" class="card-href">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <img style="transform: rotate(180deg);" src="<?= base_url("assets/svg/up-arrow.svg") ?>" class="mt-2" width="50%">
                                            <h5 class="mt-3">Unit Turun</h5>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                     <?php } else if ($view == "add-manifest") { ?>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                         <form action="" method="post" id="postData">
                                            <input type="hidden" name="id_kapal" value="<?= $kapal_id ?>">
                                            <div class="row">
                                                <div class="col-xl-4 col-md-6 col-lg-5">
                                                    <div class="form-group">
                                                        <b for="">Nama Kapal</b>
                                                        <input type="text" disabled="" value="<?= $nama_kapal ?>" class="form-control">
                                                    </div>
                                                     <div class="form-group">
                                                        <b for="">Dari</b>
                                                        <select name="dari" class="form-control" required="">
                                                            <option value="">Pilih</option>
                                                            <?php foreach($wilayah->result() as $x){ ?>
                                                                <option value="<?= $x->id ?>"><?= $x->nama ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <b for="">Tujuan</b>
                                                        <select name="tujuan" class="form-control" required="">
                                                            <option value="">Pilih</option>
                                                            <?php foreach($wilayah->result() as $x){ ?>
                                                                <option value="<?= $x->id ?>"><?= $x->nama ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-xl-4 col-md-6 col-lg-5">
                                                    <div class="form-group">
                                                        <b for="">Waktu Sandar</b>
                                                        <input type="datetime-local" name="w_sandar" value="" class="form-control" required="">
                                                    </div>
                                                    <div class="form-group">
                                                        <b for="">Waktu Berangkat</b>
                                                        <input type="datetime-local" name="w_berangkat" value="" class="form-control" required="">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-xl-8 col-lg-10">
                                                    <div class="form-group">
                                                        <b>Keterangan</b>
                                                        <textarea name="keterangan" class="form-control" rows="4"></textarea>
                                                    </div>
                                                    <div class="form-group">
                                                        <button class="btn btn-info"> <i class="fa fa-save"></i> Simpan</button>
                                                        <a href="?" class="btn btn-danger"> <i class="fa fa-arrow-left"></i> Kembali</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                     <?php } else if ($view == "list-sandar") { ?>
                        <style>
                            .card-dt{
                                display: flex;
                                justify-content: space-between;
                                background-color: #17a2b8;
                                padding: 15px;
                                color: #fff;
                                margin-bottom: 10px;
                                border-radius: 5px;
                            }
                        </style>
                        <div class="col-lg-5 col-xl-4 col-md-7">
                            <a class="btn btn-success mb-2" href="?kapal_id=<?= $kapal_id ?>&menu=add-manifest"><i class="fa fa-plus"></i></a>
                            <?php foreach($list_sandar as $x){ ?>
                            <a href="?kapal_id=<?= $kapal_id ?>&id_manifest=<?= $x->id ?>">
                                 <div class="card-dt">
                                    <div><?= $x->dari ?></div>
                                    <div><?= $x->tujuan ?></div>
                                </div>
                            </a>
                            <?php } ?>
                        </div>
                     <?php } ?>
                 <?php } ?>
            <?php } else { ?>
    		<div class="row">
    			<?php foreach($kapal->result() as $w){  ?>
    			<div class="col-lg-3 col-md-4 col-6">
    				<a href="?kapal_id=<?= $w->id ?>" class="card-href">
    					<div class="card">
	    					<div class="card-body text-center">
	    						<img src="<?= base_url("assets/svg/cargo-ship.svg") ?>" class="mt-2" width="50%">
	    						<h5 class="mt-3"><?= $w->nama ?></h5>
	    					</div>
	    				</div>
    				</a>
    			</div>
	    		<?php } ?>
    		</div>
             <?php }  ?>
    	</div>
    </section>
  </div>
</div>

<?php $this->load->view('admin/footer'); ?>
<script>

    function selesai(id_manifest){
        Swal.fire({
          title: 'Konfirmasi kapal sampai',
          text: "",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Iya',
          cancelButtonText: 'Tidak'
        }).then((result) => {
          if (result.value) {
            $.ajax({
                method : "GET",
                url : "<?= base_url("admin/tally/selesai/") ?>"+id_manifest,
                dataType : "json",
                success : function(result){
                    if (result.status){
                            Swal.fire("Berhasil..","","success").then((e)=>{
                                document.location.href = '<?= base_url("admin/tally") ?>?kapal_id=<?= $kapal_id ?>'
                            });
                    }
                }
            });
          }
        })
    }

    <?php if (isset($view) && $view == "list-fitur"){ ?>

        function edit(id){
            $.ajax({
                method : "GET",
                url : "<?= base_url("admin/tally/html_edit/") ?>"+id,
                success : function(html){
                    $("#myModal .modal-title").text("Detail");
                    $("#myModal .modal-body").html(html);
                    $("#myModal").modal("show");
                }
            })
        }

    <?php } ?>

    <?php if (isset($view) && $view == "add-manifest"){ ?>
        $("#postData").on("submit",function(e){
            e.preventDefault();
            $.ajax({
                method : "POST",
                data : new FormData(this),
                url : "<?= base_url("api/tally/tambah_detail_tally") ?>",
                dataType : "json",
                contentType : false,
                processData : false,
                success : function(result){
                    if (result.status){
                        Swal.fire("Berhasil ditambah","","success").then((e)=>{
                            document.location.href = '?kapal_id=<?= $kapal_id ?>'
                        });
                    }
                }

            });
        })
    <?php } ?>

    <?php if (isset($_GET["menu"]) && isset($view) && $view != "add-manifest") { ?>

         $('#mTable').DataTable({
              "processing": true,"serverSide": true,"order": [],
              "ajax": {
                "url": "<?= base_url("admin/tally/get_data_unik") ?>",
                "type": "POST",
                "data" : {menu:'<?= $_GET["menu"] ?>',id_manifest : '<?= $manifest->row("id") ?>'}
              },
              "columnDefs": [{
                "targets": [0,7],
                "orderable": false, 
              }, ],
            });

        $("#eksekusi").on("submit",function(e){
            e.preventDefault();
            $.ajax({
                method : "POST",
                data : new FormData(this),
                url : "<?= base_url("api/tally/m_input_stpk") ?>",
                dataType : "json",
                contentType : false,
                processData : false,
                success : function(result){
                    if (result.status){
                        Swal.fire("",result.message,"success");
                        $('#mTable').DataTable().ajax.reload();
                        $("#eksekusi")[0].reset();
                    } else {
                        Swal.fire("",result.message,"warning");
                    }
                }
            });
        });
    <?php } ?>

</script>
</body>
</html>
