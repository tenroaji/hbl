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
    	<div class="container">
            <div class="row">
                <div class="col-lg-6 col-xl-5">
                    <div class="card">
                        <div class="card-body">
                            <canvas id="donutChart" style="min-height: 250px; height: 550px; max-height: 550px; max-width: 100%;"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-xl-7">
                    <div class="row">
                      <div class="col-12">
                        <div class="card">
                          <div class="card-body">
                              <div class="row">
                                  <div class="col">
                                      <h5 class="mb-0" style="color: #fea228"> Total Unit </h5>
                                      <p class="mb-0"> <?= $nm_wilayah ?> </p>
                                  </div>
                                  <div class="col text-right">
                                      <h3 class="mb-0" style="color: #888"> <?= $total ?> <small>Unit</small></h3>
                                  </div>
                              </div>
                          </div>
                      </div>
                      </div>
                        <?php foreach($expedisi->result() as $x){ ?>
                            <div class="col-sm-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col">
                                                <h5 class="mb-0" style="color: #fea228"> <?= $x->pengirim ?> </h5>
                                                <p class="mb-0" style="font-size:14px;"> <?= $x->tujuan ?> </p>
                                            </div>
                                            <div class="col text-right">
                                                <h3 class="mb-0" style="color: #888"> <?= $x->jum_unit ?> </h3>
                                                <span style="font-size: 14px;color: #aaa">Unit</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
    		<div class="row">
    			<div class="col-12">
    				<div class="card">
                        <div class="card-header">
                            <h5 class="card-title">List Penumpukan Kendaraan</h5>
                        </div>
    					<div class="card-body">
    						<div class="table-responsive">
    							<table class="table" id="mTable" style="font-size: 14px" width="100%">
    								<thead>
    									<tr>
    										<th>No</th>
                                            <th>Nomor Stpk</th>
                                            <th>Kendaraan</th>
                                            <th>Tujuan</th>
                                            <th>Pengirim</th>
    										<th>Penerima</th>
    										<th>Status</th>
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
<!-- ChartJS -->
<script src="<?= base_url("assets/") ?>plugins/chart.js/Chart.min.js"></script>
<script>


    $('#mTable').DataTable({
      "processing": true,"serverSide": true,"order": [],
      "ajax": {
        "url": "<?= base_url("admin/penumpukan/get_penumpukan/").$id_wilayah ?>",
        "type": "POST"
      },
      "columnDefs": [{
        "targets": [0],
        "orderable": false, 
      }, ],
    });


     var donutChartCanvas = $('#donutChart').get(0).getContext('2d');
     var total = '<?= $penumpukan->num_rows() ?>';
     var warna = [];
     for(var i = 0; i < total; i++){
        warna.push("#"+makeid(6));
     }
    var donutData = {
      labels: [
          <?php
            foreach ($penumpukan->result() as $d) {
                echo " '$d->nama', ";
            }
          ?>
      ],
      datasets: [
        {
          data: [
            <?php
            foreach ($penumpukan->result() as $d) {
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

    // ======================



    function makeid(length) {
   var result           = '';
   var characters       = '0123456789abcdef';
   var charactersLength = characters.length;
   for ( var i = 0; i < length; i++ ) {
      result += characters.charAt(Math.floor(Math.random() * charactersLength));
   }
   return result;
}
</script>
</body>
</html>
