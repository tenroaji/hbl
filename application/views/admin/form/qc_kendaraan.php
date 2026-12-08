<div class="row">
	<div class="col-md-5 mb-3">
		<div class="card">
			<div class="card-body">
				<h4><a href="<?=base_url("admin/qc")?>" class='btn btn-warning'>Kembali</a> Data Kendaraan</h4>
				<div class="table-responsive">
				<table class="table table-bordered">
					<tr>
					    <td>Nomor STPK</td>
					    <td><?= $stpk->nomor ?></td>
					</tr>
					<tr>
					    <td>Harga</td>
					    <td>Rp. <?= number_format($stpk->harga,0,'.','.') ?>,-</td>
					</tr>
					<tr>
					    <td>Kapal</td>
					    <td><?= $stpk->nm_kapal ?></td>
					</tr>
					<tr>
					    <td>Kendaraan</td>
					    <td><?= $stpk->merkx ?></td>
					</tr>
					<tr>
					    <td>Kategori</td>
					    <td><?= $stpk->nama_kategori ?></td>
					</tr>
					<tr>
					    <td>Warna</td>
					    <td><?= $stpk->warna ?></td>
					</tr>
					<tr>
					    <td>No Polisi</td>
					    <td><?= $stpk->no_polisi ?></td>
					</tr>
					<tr>
					    <td>No Rangka</td>
					    <td><?= $stpk->no_rangka ?></td>
					</tr>
					<tr>
					    <td>No Mesin</td>
					    <td><?= $stpk->no_mesin ?></td>
					</tr>
					<tr>
					    <td>KM/BBM</td>
					    <td><?= $stpk->km ?> KM/<?= $stpk->bbm ?>%</td>
					</tr>
					<tr>
					    <td>Dari / Tujuan</td>
					    <td><?= $stpk->awal ?> / <?= $stpk->akhir ?></td>
					</tr>
					<tr>
					    <td>Pelayaran</td>
					    <td><?= $stpk->pelayaran ?></td>
					</tr>
					<tr>
					    <td>Penanggung Jawab</td>
					    <td><?= $stpk->penanggung_jawab ?></td>
					</tr>
					<tr>
					    <td>Service</td>
					    <td><?= $stpk->service ?></td>
					</tr>

					<tr>
					    <td>Nama Pengirim/Penerima</td>
					    <td><?= $stpk->nama_pengirim ?> / <?= $stpk->nama_penerima ?></td>
					</tr>

					<tr>
					    <td>No.HP Pengirim/Penerima</td>
					    <td><?= $stpk->nohp_pengirim ?> / <?= $stpk->nohp_penerima ?></td>
					</tr>
					<?php if ($stpk->alamat_pengirim != '' && $stpk->alamat_pengirim != null) { ?>
					    <tr>
					        <td>Alamat Pengirim</td>
					        <td><?= $stpk->alamat_pengirim ?></td>
					    </tr>
					<?php } ?>
					<?php if ($stpk->alamat_penerima != '' && $stpk->alamat_penerima != null) { ?>
					    <tr>
					        <td>Alamat Pengirim</td>
					        <td><?= $stpk->alamat_penerima ?></td>
					    </tr>
					<?php } ?>
					<tr>
					    <td>Lansir</td>
					    <td><?= $stpk->lansir ?></td>
					</tr>
					<tr>
					    <td>Tanggal dan Waktu</td>
					    <td><?= $stpk->created_at ?></td>
					</tr>
				</table>
				</div>
				<div class="text-left">
				    <?php
				        if ($stpk->foto != '' && $stpk->foto != null){
				            echo '<img src="'.base_url("assets/upload/").$stpk->foto.'" width="100%" class="mb-3">';
				        }
				    ?>
				</div>
			</div>
		</div>
	</div>
	<div class="col-md-7">
		<div class="card">
			<div class="card-body">
				<h4>Kelengkapan kendaraan</h4>
				<div class="table-responsive" style="font-size: 14px">
					<table class="table table-bordered">
						<tr>
							<td align="center"><b>No</b></td>
							<td><b>Nama</b></td>
							<td align="center"><b>Tersedia</b></td>
							<!-- <td align="center"><b>Tidak</b></td> -->
						</tr>
						<?php $i = 1; ?>
						<?php foreach ($kelengkapan as $d): ?>
							<tr>
								<td align="center"><?= $i++ ?> </td>
								<td><?= $d->nama ?> </td>
								<td align="center"><input disabled <?= $d->iya == 1 ? "checked" : "" ?> type="checkbox"></td>
								<!-- <td align="center"> <input <?= $d->tidak == 1 ? "checked" : "" ?> onclick="tidak(this,'<?= $d->id ?>')" type="checkbox"></td> -->
							</tr>
						<?php endforeach ?>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<div class="row mb-3">
					<div class="col-lg-6"><h4>List Data Kerusakan Kendaraan</h4></div>
					<div class="col-lg-6 text-right">
						<!-- <button class="btn btn-primary btn-sm" onclick="form_data_kerusakan()"><i class="fa fa-plus"></i> Data kerusakan</button> -->
					</div>
				</div>
				<div class="table-responsive" style="font-size: 14px">
					<table class="table table-bordered" width="100%" id="tableD">
						<thead>
							<tr>
								<th>No</th>
								<th>Nama Kerusakan</th>
								<th>Keterangan</th>
								<th width='140px'>Foto</th>
							</tr>
						</thead>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	$("#tableD").DataTable({
      "processing": true,"serverSide": true,"order": [],
      "ajax": {
        "url": "<?= base_url("admin/qc/get_kerusakan/").$stpk->id ?>",
        "type": "POST"
      },
      "columnDefs": [{
        "targets": [0,3],
        "orderable": false, 
      }, ],
    });
    
    function test(url){
        $('.modal').modal('show'); 
        $('.modal-body').html("<img src='"+url+"'  height='auto' width='100%'>");
    }
	function up_kerusakan(form){
		$.ajax({
			method : "POST",
			data : form,
			dataType : "json",
			url : "<?= base_url("api/qc/input_kerusakan") ?>",
			contentType : false,
			processData : false,
			success : function(result){
				let tipe = "warning";
				if (result.status){
					tipe = "success";
					$("#tableD").DataTable().ajax.reload();
					$("#myModal").modal("hide");
				}
				Swal.fire({
			        icon: tipe,
			        title: result.message
			      });
			}
		});
	}

	function et_kerusakan(form){
		$.ajax({
			method : "POST",
			data : form,
			dataType : "json",
			url : "<?= base_url("api/qc/update_kerusakan") ?>",
			contentType : false,
			processData : false,
			success : function(result){
				let tipe = "warning";
				if (result.status){
					tipe = "success";
					$("#tableD").DataTable().ajax.reload();
					$("#myModal").modal("hide");
				}
				Swal.fire({
			        icon: tipe,
			        title: result.message
			      });
			}
		});
	}

	function iya(e,id){
		var d_iya = 0;
		if( e.checked ) {
			d_iya = 1;
		}

		$.ajax({
			method : "POST",
			url : "<?= base_url() ?>admin/qc/update_iya",
			data : {d_iya,id},
			dataType : "json",
			success : function(result){
				if (result.status){
					Toast.fire({
				        icon: 'success',
				        title: 'Berhasil diubah'
				      })
				}
			}
		});
	}

	function tidak(e,id){
		var d_tidak = 0;
		if( e.checked ) {
			d_tidak = 1;
		}

		$.ajax({
			method : "POST",
			url : "<?= base_url() ?>admin/qc/update_tidak",
			data : {d_tidak,id},
			dataType : "json",
			success : function(result){
				if (result.status){
					Toast.fire({
				        icon: 'success',
				        title: 'Berhasil diubah'
				      })
				}
			}
		});
	}

</script>