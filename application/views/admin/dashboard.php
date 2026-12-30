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
        <div class="row">
        <!-- /.info-box-content -->
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
              <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-shipping-fast"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Kiriman Tahun Ini</span>
                <span class="info-box-number">
                  <?= $totalTahunan ?>
                  <small>Unit</small>
                </span>
              </div>
            </div>
          </div>
          <!-- /.info-box-content -->
          
          <!-- /.info-box-content -->
          
        <?php if($id_role==1 || $id_role==9 || $id_role==10){?>
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-credit-card"></i></span>    

              <div class="info-box-content">
                <span class="info-box-text">Pemasukan Tahun Ini</span>
                <span class="info-box-number">
                  <small>Rp.</small>
                  <?= $hargaTahunan ?>
                </span>
              </div>
            </div>
          </div>
          <!-- /.info-box-content -->
         <?php } ?>

          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
              <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-shipping-fast"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Kiriman Bulan Ini</span>
                <span class="info-box-number">
                  <?= $totalBulanan ?>
                  <small>Unit</small>
                </span>
              </div>
              <!-- /.info-box-content -->
            </div>
          </div>
        <?php if($id_role==1 || $id_role==9 || $id_role==10){?>
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
              <span class="info-box-icon bg-success elevation-1"><i class="fas fa-credit-card"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Pemasukan<br> Bulan Ini</span>
                <span class="info-box-number">
                  <small>Rp.</small>
                  <?= $hargaBulanan ?>
                </span>
              </div>
              <!-- /.info-box-content -->
            </div>
          </div>
        </div>
        <?php } ?>
      	<div class="row">
      		<div class="col-xl-12">
      			<div class="card">
      				<div class="card-body">
                    <h2 class="mb-0">
                      <?php
                        $hour  = date('H');
                        if ($hour >= 18) {
                          $greetings = "Selamat Malam";
                        } elseif ($hour > 16) {
                           $greetings = "Selamat Sore";
                        } elseif ($hour > 11) {
                            $greetings = "Selamat Siang";
                        } elseif ($hour < 12) {
                           $greetings = "Selamat Pagi";
                        }
                        echo $greetings ." ".$this->session->userdata('nama');
                      ?>
                    </h2>
                    <h5><?= date("d/m/Y") ?></h5>
                    <div class="row mt-3" >
                      <div class="form-group col-lg-4">
                        <label>Pilih Voyage yang di ingin ditampilkan</label>
                        <select class='form-control' id='id_voyage'>
                          <option></option>
                        </select>
                      </div>
                      <div class="col-lg-12">
                        <h5 id='v'>Info Voyage <?= $voyage?> (Terbaru) </h5>
                      </div>
                      <?php if (empty($is_bongkaran)) { ?>
                      <div class="col-lg-12">
                        <center><h5>MUATAN KE TUJUAN </h5></center>
                      </div>
                      <div class="col-lg-4 col-sm-6">
                        <div class="small-box bg-danger">
                          <div class="inner">
                            <h3 id='v1'><?= $voyagePenumpukan ?> <small style="font-size: 15px">Unit</small></h3>
                            <p>Total Penumpukan Tujuan</p>
                          </div>
                          <div class="icon">
                            <i class="fa fa-shipping-fast"></i>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-4 col-sm-6">
                        <div class="small-box bg-warning">
                          <div class="inner">
                            <h3 id='v2'><?= $voyageManifest ?> <small style="font-size: 15px">Unit</small></h3>
                            <p>Total Manifest Tujuan</p>
                          </div>
                          <div class="icon">
                            <i class="fa fa-ship"></i>
                          </div>
                        </div>
                      </div>
                      
                    
                    <?php if($id_role==1 || $id_role==9 || $id_role==10){?>  
                      <div class="col-lg-4 col-sm-6">
                        <div class="small-box bg-success">
                          <div class="inner">
                            <h3 id='v3'><?= $voyageRealisasi ?></h3>
                            <p> Total Pemasukan Tujuan</p>
                          </div>
                          <div class="icon">
                            <i class="fa">Rp</i>
                          </div>
                        </div>
                      </div>
                    <?php } ?>
                      <?php } ?>
                    
                    <?php if (!isset($data_scope) || $data_scope !== 'muatan') { ?>
                     <div class="col-lg-12">
                        <center><h5><?= isset($bongkaran_title) ? $bongkaran_title : 'MUATAN BALIK' ?></h5></center>
                      </div>
                    <div class="col-lg-4 col-sm-6">
                        <div class="small-box bg-danger">
                          <div class="inner">
                            <h3 id='v4'><?= $voyageMotor->row('jumlah_penumpukan') ?> <small style="font-size: 15px">Unit</small></h3>
                            <p><?= !empty($is_bongkaran) ? 'Total Penumpukan' : 'Total Penumpukan Balik' ?></p>
                          </div>
                          <div class="icon">
                            <i class="fa fa-shipping-fast"></i>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-4 col-sm-6">
                        <div class="small-box bg-warning">
                          <div class="inner">
                            <h3 id='v5'><?= $voyageMotor->row('jumlah_manifest') ?> <small style="font-size: 15px">Unit</small></h3>
                            <p><?= !empty($is_bongkaran) ? 'Total Manifest' : 'Total Manifest Balik' ?></p>
                          </div>
                          <div class="icon">
                            <i class="fa fa-ship"></i>
                          </div>
                        </div>
                      </div>
                    
                    
                    <?php if($id_role==1 || $id_role==9 || $id_role==10){?>  
                      <div class="col-lg-4 col-sm-6">
                        <div class="small-box bg-success">
                          <div class="inner">
                            <h3 id='v6'><?= number_format($voyageMotor->row('harga_realisasi'),0,',','.') ?></h3>
                            <p><?= !empty($is_bongkaran) ? 'Total Pemasukan' : 'Total Pemasukan Balik' ?></p>
                          </div>
                          <div class="icon">
                            <i class="fa">Rp</i>
                          </div>
                        </div>
                      </div>
                    <?php } ?>
                    <?php } ?>
                      
                    </div>
                    </div>
      				</div>
      			</div>
      		</div>
          <div class="row">
            <div class="col-lg-6">
              <div class="card">
                <div class="card-header">
                  <h5 class="title">Grafik kategori kiriman</h5>
                </div>
                <div class="card-body">
                  <p class="">Grafik tidak akan tampil jika data masih kosong</p>

                  <canvas id="donutChart" style="min-height: 250px;max-height: 550px; max-width: 100%;"></canvas>
                </div>
              </div>
            </div>
            
             <!-- Donut chart -->
            <!--<div class="card card-primary card-outline">-->
            <!--  <div class="card-header">-->
            <!--    <h3 class="card-title">-->
            <!--      <i class="far fa-chart-bar"></i>-->
            <!--      Donut Chart-->
            <!--    </h3>-->

            <!--    <div class="card-tools">-->
            <!--      <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>-->
            <!--      </button>-->
            <!--      <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>-->
            <!--      </button>-->
            <!--    </div>-->
            <!--  </div>-->
            <!--  <div class="card-body">-->
            <!--    <div id="donut-chart" style="height: 300px;"></div>-->
            <!--  </div>-->
              <!-- /.card-body-->
            <!--</div>-->
            <!-- /.card -->
            
          </div>
      </div>
    </section>
  </div>
</div>

<?php $this->load->view('admin/footer'); ?>
<script src="<?= base_url("assets/") ?>plugins/chart.js/Chart.min.js"></script>
<!-- FLOT CHARTS -->
<script src="<?= base_url("assets/") ?>plugins/flot/jquery.flot.js"></script>
<!-- FLOT RESIZE PLUGIN - allows the chart to redraw when the window is resized -->
<script src="<?= base_url("assets/") ?>plugins/flot-old/jquery.flot.resize.min.js"></script>
<!-- FLOT PIE PLUGIN - also used to draw donut charts -->
<script src="<?= base_url("assets/") ?>plugins/flot-old/jquery.flot.pie.min.js"></script>
<script>
  function get_voyage(){
    $.ajax({
      method : 'GET',
      url : '<?= base_url('admin/dashboard/get_voyage') ?>',
      success : function(result){
        $("#id_voyage").html(result);
      }
    })
  }
  $(document).ready(function() {
    get_voyage();
    $("#id_voyage").select2({
        placeholder:"Klik Dan Pilih Voyage"
    });
    $('#id_voyage').change(function(data) {
        var id_voyage = this.value;
        var no_voyage = $("#id_voyage").find(':selected').attr('data-nama');
        $.ajax({
            url : "<?= base_url() ?>admin/dashboard/get_info_voyage",
            dataType: 'json',
            type: 'POST',
            data:({id_voyage}),
            beforeSend : function(){
            },	
            success: function(data) {
                $("#v").html("Info " + no_voyage);
                $("#v1").html(data.voyagePenumpukan);
                $("#v2").html(data.voyageManifest);
                $("#v3").html(data.voyageRealisasi);
                $("#v4").html(data.voyagePenumpukanMotor);
                $("#v5").html(data.voyageManifestMotor);
                $("#v6").html(data.voyageRealisasiMotor);
            },
            processResults: function(data) {
                return {
                    results: data
                };
            }
        });
    });
  });
  function makeid(length) {
   var result           = '';
   var characters       = '0123456789abcdef';
   var charactersLength = characters.length;
   for ( var i = 0; i < length; i++ ) {
      result += characters.charAt(Math.floor(Math.random() * charactersLength));
   }
   return result;
}
  var donutChartCanvas = $('#donutChart').get(0).getContext('2d');
     var total = '<?= $grafik->num_rows() ?>';
     var warna = [];
     for(var i = 0; i < total; i++){
        warna.push("#"+makeid(6));
     }
    var donutData = {
      labels: [
          <?php
            foreach ($grafik->result() as $d) {
                echo " '$d->nama', ";
            }
          ?>
      ],
      datasets: [
        {
          data: [
            <?php
            foreach ($grafik->result() as $d) {
                echo " $d->jum, ";
            }
          ?>
          ],
          backgroundColor : warna,
        }
      ]
    }
    var donutOptions     = {
      maintainAspectRatio : false,
      responsive : true,
    }
    //Create pie or douhnut chart
    // You can switch between pie and douhnut using the method below.
    var donutChart = new Chart(donutChartCanvas, {
      type: 'doughnut',
      data: donutData,
      options: donutOptions      
    });
</script>

<script>
        /*
     * DONUT CHART
     * -----------
     */

    // var donutData = [
    //   {
    //     label: 'Series2',
    //     data : 30,
    //     color: '#3c8dbc'
    //   },
    //   {
    //     label: 'Series3',
    //     data : 20,
    //     color: '#0073b7'
    //   },
    //   {
    //     label: 'Series4',
    //     data : 50,
    //     color: '#00c0ef'
    //   }
    // ]
    var donutData = {
      labels: [
          <?php
            foreach ($grafik->result() as $d) {
                echo " '$d->nama', ";
            }
          ?>
      ],
      datasets: [
        {
          data: [
            <?php
            foreach ($grafik->result() as $d) {
                echo " $d->jum, ";
            }
          ?>
          ],
          backgroundColor : warna,
        }
      ]
    }
    $.plot('#donut-chart', donutData, {
      series: {
        pie: {
          show       : true,
          radius     : 1,
          innerRadius: 0.5,
          label      : {
            show     : true,
            radius   : 2 / 3,
            formatter: labelFormatter,
            threshold: 0.1
          }

        }
      },
      legend: {
        show: false
      }
    })
    /*
     * END DONUT CHART
     *
    
</script>

</body>
</html>
