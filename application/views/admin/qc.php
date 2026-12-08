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
    		<div class="row">
    			<div class="col-12">
    				<h4>List Wilayah</h4>
    			</div>
    		</div>
    		<div class="row">
    			<?php foreach($wilayah->result() as $w){  ?>
    			<div class="col-lg-3 col-md-4 col-6">
    				<a href="<?= base_url("admin/qc/list_data_wilayah") ?>" class="card-href">
    					<div class="card">
	    					<div class="card-body text-center">
	    						<img src="<?= base_url("assets/svg/hanging-map.svg") ?>" width="75%">
	    						<h5><?= $w->nama ?></h5>
	    					</div>
	    				</div>
    				</a>
    			</div>
	    		<?php } ?>
    		</div>
    		<div class="row mt-3">
    			<div class="col-12">
    				<h4>List Kapal</h4>
    			</div>
    		</div>
    		<div class="row">
    			<?php foreach($kapal->result() as $w){  ?>
    			<div class="col-lg-3 col-md-4 col-6">
    				<a href="" class="card-href">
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
    	</div>
    </section>
  </div>
</div>

<?php $this->load->view('admin/footer'); ?>
</body>
</html>
