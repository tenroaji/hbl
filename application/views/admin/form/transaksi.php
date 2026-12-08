	<input type="hidden" name="action" id="action" value="<?= $action ?>">
	<div class="row">
		<div class="col-lg-4">
			<div class="form-group">
				<label>Nama Pemasok</label>
				<select class='form-control' name='id_supplier'  id='id_supplier'>
					<option></option>
					<?php 
						foreach ($this->db->query("select * from perusahaan order by id")->result() as $k) {
							echo "<option value='$k->id' ".($k->id==$id_supplier ? 'selected':'').">$k->nama</option>";
						} 
					?>
				</select>
			</div>
		</div>
		<div class="col-lg-3">
			<div class="form-group ">
				<label>No. Pembelian</label>
				<input type="text" class="form-control" required="" value="<?= $no_pembelian ?>" id="no_pembelian" placeholder="Input No.Pembelian">
			</div>   
		</div>    
		<div class="col-lg-2">
			<div class="form-group">
				<label>No. PO</label>
				<input type="text" class="form-control" required="" value="<?= $no_po ?>" id="no_po">
			</div>
		</div>
		<div class="col-lg-3">
			<div class="form-group ">
				<label>Tanggal Faktur</label>
				<input type="date" id="tgl_faktur" value="<?= $tgl_faktur?>" class="form-control">
			</div>     
		</div>    
		<div class="col-lg-12">
			<div class="form-group">
				<label>Keterangan</label>
				<textarea id="keterangan" class="form-control" rows="2"><?= $keterangan ?></textarea>
			</div>
		</div>
	</div>
	<hr size='10px'>
	<center style="bg-color:"><h5><strong>Detail Transaksi</strong></h5></center>
	<hr size='10px'>
	<div class="row">
		<div class="col-lg-4">
			<div class="form-group">
				<label>Akun Pembelian</label> 
				<select class='form-control' name='id_akun_pembelian'  id='id_akun_pembelian'>
					<option></option>
					<?php 
						foreach ($this->db->query("select * from akun where level1<>''")->result() as $k) {
							echo "<option value='$k->nomor'>".$k->nomor." - ".$k->nama."</option>";
						} 
					?>
				</select>
			</div>
		</div>
		<div class="col-lg-4">
			<div class="form-group">
				<label>Barang</label> 
				<select class='form-control' name='kd_barang'  id='kd_barang'>
					<option></option>
					<?php 
						foreach ($this->db->query("select * from barang")->result() as $k) {
							echo "<option value='$k->kode'>$k->kode - $k->nama</option>";
						} 
					?>
				</select>
			</div>
		</div>
		<div class="col-lg-4">
			<div class="form-group">
				<label>QTY</label>
				<input type="number" class="form-control" name="qty" id='qty' placeholder="QTY/Jumlah">
			</div>
		</div>
		<div class="col-lg-3	">
			<div class="form-group">
				<label>Harga</label>
				<input type="text" class="form-control" name="harga" id='harga' placeholder="Harga">
			</div>
		</div>
		<div class="col-lg-3">
			<div class="form-group">
				<label>Discount(%)</label>
				<input type="number" class="form-control" name="discount" id='discount' placeholder="discount %">
			</div>
		</div>
		<div class="col-lg-3">
			<div class="form-group">
				<label>Jenis Pajak</label>
				<select class='form-control' name='id_akun_pajak'  id='id_akun_pajak'>
					<option></option>
					<?php 
						foreach ($this->db->query("select * from master_pajak")->result() as $k) {
							echo "<option value='$k->id' data-persen ='$k->persen'>$k->nm_pajak</option>";
						} 
					?>
				</select>
			</div>
		</div>
		<div class="col-lg-3">
			<div class="form-group">
				<label>Nilai Pajak</label>
				<input type="text" class="form-control" name="pajak" id='pajak' placeholder="Jumlah Pajak">
			</div>
		</div>
		
		<div class="col-lg-12">
			<div class="form-group">
				<center>
					<button class="btn btn-success" id='add-rinci'>Tambah Detail</button>
					<button class="btn btn-warning" id='del-rinci'>Hapus Detail</button>
				</center>
			</div>
		</div>

		<div class="col-lg-12">
			<div class="table-responsive">
				<table class="table table-bordered table-stripped" id="data2" width="100%" style="font-size: 14px">
					<thead>
						<tr>
							<th>ID AKUN</th>
							<th>DESKRIPRSI PESANAN</th>
							<th>KODE BARANG</th>
							<th>QTY</th>
							<th>HARGA</th>
							<th>DISCOUNT</th>
							<th>PAJAK</th>
							<th>TOTAL</th>
							<th>ID AKUN PAJAK</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
		
		<div class="col-lg-6">
			<div class="row">
				
				<div class="col-lg-12">
					&nbsp;
				</div>
				<div class="col-lg-4">
					<div class="form-group ">
						<label>Tanggal Pengiriman</label>
						<input type="date" id="tgl_pengiriman" value="<?= $tgl_pengiriman?>" class="form-control">
					</div>  
				</div>
				<div class="col-lg-4">
					<div class="form-group ">
						<label>Bagian Pembelian</label>
						<input type="text" id="bag_pembelian" value="<?= $bag_pembelian?>" class="form-control">
					</div>  
				</div>
				<div class="col-lg-4">
					
				</div>
				<div class="col-lg-4">
					<div class="form-group ">
						<label>Term Pembayaran</label>
						<input type="text" id="term_pembayaran" value="<?= $term_pembayaran?>" class="form-control">
					</div>  
				</div>
				<div class="col-lg-4">
					<div class="form-group ">
						<label>Credit / Debit Memo</label>
						<input type="text" id="credit_debit_memo" value="<?= $credit_debit_memo?>" class="form-control">
					</div>  
				</div>
				<div class="col-lg-4">
					
				</div>
			</div>
		</div>
		<div class="col-lg-6">
			<div class="row">
				<div class="col-lg-6">
					<div class="form-group ">
						<label>Akun Biaya-Biaya lain</label>
						<select class='form-control' name='id_akun_biaya_lain'  id='id_akun_biaya_lain'>
							<option></option>
							<?php 
								foreach ($this->db->query("select * from akun where level1<>''")->result() as $k) {
									echo "<option value='$k->nomor' ".($k->nomor==$id_akun_biaya_lain ? 'selected':'').">".$k->nomor." - ".$k->nama."</option>";
								} 
							?>
						</select>
					</div> 
				</div> 
				<div class="col-lg-6">
					<div class="form-group ">
						<label>Biaya-Biaya lain</label>
						<input type="text" id="biaya_lain" value="<?=$biaya_lain?>" class="form-control">
					</div> 
				</div> 
				<div class="col-lg-6">
					<div class="form-group ">
						<label>Total Pajak</label>
						<input type="text" disabled id="tot_pajak" value="<?=$tot_pajak?>" class="form-control">
					</div> 
				</div> 
				<div class="col-lg-6">
					<div class="form-group ">
						<label>Total Setelah Pajak</label>
						<input type="text" readonly id="tot_setelah_pajak" value="<?=$tot_setelah_pajak?>" class="form-control">
					</div> 
				</div> 
				<div class="col-lg-6">
					<div class="form-group ">
						<label>Akun Dibayar / Uang Muka</label>
						<select class='form-control' name='id_akun_dibayar'  id='id_akun_dibayar'>
							<option></option>
							<?php 
								foreach ($this->db->query("select * from akun where level1<>''")->result() as $k) {
									echo "<option value='$k->nomor' ".($k->nomor==$id_akun_dibayar ? 'selected':'').">".$k->nomor." - ".$k->nama."</option>";
								} 
							?>
						</select>
					</div> 
				</div> 
				<div class="col-lg-6">
					<div class="form-group ">
						<label>Dibayar / Uang Muka</label>
						<input type="text" id="dibayar" value="<?=$dibayar?>" class="form-control">
					</div> 
				</div> 
				<div class="col-lg-6">
					<div class="form-group ">
						<label>Akun Terhutang</label>
						<select class='form-control' name='id_akun_hutang'  id='id_akun_hutang'>
							<option></option>
							<?php 
								foreach ($this->db->query("select * from akun where level1<>''")->result() as $k) {
									echo "<option value='$k->nomor' ".($k->nomor==$id_akun_hutang ? 'selected':'').">".$k->nomor." - ".$k->nama."</option>";
								} 
							?>
						</select>
					</div> 
				</div> 
				<div class="col-lg-6">
					<div class="form-group ">
						<label>Saldo Terhutang</label>
						<input type="text" disabled id="hutang" value="<?=$hutang?>" class="form-control">
					</div> 
				</div> 
				<div class="col-lg-12">
					<div class="form-group text-right">
						<button class="btn btn-danger" width='50px' data-dismiss="modal" type="button">BATAL</button>
						<button class="btn btn-primary" width='50px' id='simpan-rinci'>SIMPAN</button>
					</div> 
				</div> 
			</div>
		</div>
	</div>
<script>
	

 	$(document).ready(function() {
		var no_pembelian = "<?= $no_pembelian;?>"
		var table2 = $('#data2').DataTable({
			responsive : true,
			"destroy": true,
			"select" : true,
			"order": [],
			select: true,
			"columnDefs": [
				{
					"targets": [ 8,2],
					"visible": false,
					"searchable": false
				}
			],
			"ajax": {
				"url": "<?= base_url("admin/transaksi/transaksi/get_detail")?>",
				"type": "POST",
				"data":({no_pembelian})
			},
			
			//optional
			
		});
		$('#data2 tbody').on('click', 'tr', function () {
			if ( $(this).hasClass('selected') ) {
				$(this).removeClass('selected');
				$('td', this).css('background-color', '');
				
			}
			else {
				//hapus class selected datatables #table2.$('tr.selected').removeClass('selected');
				$(this).addClass('selected');
				var rowData = table2.row('.selected').data();
				//table2.row('.selected').remove().draw( false );
				var color = '#1C3FAA';
				var rgbaCol = 'rgba(' + parseInt(color.slice(-6,-4),16)
					+ ',' + parseInt(color.slice(-4,-2),16)
					+ ',' + parseInt(color.slice(-2),16)
					+',0.5)';
				$('td', this).css('background-color', rgbaCol);
				// $('td', this).css('background-opacity', 0.4);
			}
			
		} );
		
		$("#id_akun_pajak").on("change",function(){
			var persen_pajak	= $("#id_akun_pajak").find(":selected").attr("data-persen");
			var harga 			= document.getElementById("harga").value;
			var hargax 			= angka(harga.replace("Rp. ",''));
			var discount		= document.getElementById("discount").value;
			var qty				= document.getElementById("qty").value;
			var harga_bersih	= (qty * hargax)-((qty * hargax) * discount/100);
			if(this.value=='1'){
				var nilai_pajak = harga_bersih/11;
			}
			else{
				var nilai_pajak = harga_bersih * (persen_pajak/100)
			}
			document.getElementById("pajak").value= "Rp. "+number_format(nilai_pajak.toFixed(0),0,',','.');
		});
		
		$("#add-rinci").on("click",function(e){
			e.preventDefault();
			var id_akun_pembelian	= $("#id_akun_pembelian option:selected").val();
			var nm_akun_pembelian	= $("#id_akun_pembelian option:selected").text();
			var kd_barang 			= $("#kd_barang option:selected").val();
			var nm_barang 			= $("#kd_barang option:selected").text();
			var qty 				= document.getElementById("qty").value;
			var harga 				= document.getElementById("harga").value;
			var discount			= document.getElementById("discount").value;
			var id_akun_pajak		= $("#id_akun_pajak option:selected").val();
			var pajak				= document.getElementById("pajak").value;
			var hargax 				= angka(harga.replace("Rp. ",''));
			var total_harga			= number_format((qty * hargax),0,',','.');
			if(id_akun_pembelian == ''){
				Swal.fire({
					html: '<h4>Akun Pembelian Tidak Boleh Kosong</h4>',
					icon: 'warning'
				});
				return false;
			}
			if(qty==''){
				Swal.fire({
					html: '<h4>QTY Tidak Boleh Kosong</h4>',
					icon: 'warning'
				});
				return false;
			}
			if(harga==''){
				Swal.fire({
					html: '<h4>Harga Tidak Boleh Kosong</h4>',
					icon: 'warning'
				});
				return false;
			}

			table2.row.add([
				id_akun_pembelian,nm_barang,kd_barang,qty,harga,discount,pajak,"Rp. "+total_harga,id_akun_pajak
			]).draw(false);
			
			$("#id_akun_pembelian").val(null).trigger("change");
			$("#kd_barang").val(null).trigger("change");
			document.getElementById("qty").value="";
			document.getElementById("harga").value="";
			document.getElementById("discount").value="";
			$('#id_akun_pajak').val(null).trigger('change');
			document.getElementById("pajak").value="";

			
			var rowData = $('#data2').DataTable().rows().data();
			var tot_pajak = 0;
			var tot_harga = 0;
			for(var q=0;q<rowData.length;q++){
				tot_pajak = tot_pajak + angka(rowData[q][6].replace('Rp. ','')) ;
				tot_harga = tot_harga + angka(rowData[q][7].replace('Rp. ','')) - ((angka(rowData[q][7].replace('Rp. ',''))*angka(rowData[q][5].replace('Rp. ','')))/100);
			}
			var tot_setelah_pajak = tot_harga+tot_pajak;
			document.getElementById("tot_pajak").value = "Rp. "+number_format(tot_pajak,0,',','.');
			document.getElementById("tot_setelah_pajak").value = "Rp. "+number_format(tot_setelah_pajak,0,',','.');

			if(document.getElementById("dibayar").value==''){
			var biaya_lain = 0;
			}
			else{
				var biaya_lain = angka(document.getElementById("biaya_lain").value.replace("Rp. ",""));
			}
			var dibayar = document.getElementById("dibayar").value;
			if(dibayar==''){
				var dibayar = 0;
			}
			else{
				var dibayar = angka(document.getElementById("dibayar").value.replace("Rp. ",""));
			}
			var hutang = tot_setelah_pajak+biaya_lain-dibayar;
			document.getElementById("hutang").value="Rp. "+number_format(hutang,0,',','.');

		});
		$('#del-rinci').on('click', function (e) {
			e.preventDefault();
			//hapus selected datatables
			table2.rows('.selected').remove().draw( false );
			table2.$('tr.selected').removeClass('selected');
		});
		$('#simpan-rinci').on('click', function (e) {
			e.preventDefault();
			var id_supplier 		= $("#id_supplier").find(":selected").attr("value");
			var no_pembelian		= document.getElementById("no_pembelian").value;
			var no_po 				= document.getElementById("no_po").value;
			var tgl_faktur			= document.getElementById("tgl_faktur").value;
			var keterangan			= document.getElementById("keterangan").value;
			var tgl_pengiriman		= document.getElementById("tgl_pengiriman").value;
			var bag_pembelian		= document.getElementById("bag_pembelian").value;
			var term_pembayaran		= document.getElementById("term_pembayaran").value;
			var credit_debit_memo	= document.getElementById("credit_debit_memo").value;
			var id_akun_biaya_lain	= document.getElementById("id_akun_biaya_lain").value;
			var id_akun_dibayar		= document.getElementById("id_akun_dibayar").value;
			var id_akun_hutang		= document.getElementById("id_akun_hutang").value;
			if(document.getElementById("dibayar").value != ""){
				var dibayar = angka(document.getElementById("dibayar").value.replace("Rp. ",""));
			}
			else{
				var dibayar = 0;
			}
			if(document.getElementById("biaya_lain").value != ""){
				var biaya_lain = angka(document.getElementById("biaya_lain").value.replace("Rp. ",""));
			}
			else{
				var biaya_lain = 0;
			}
			if(document.getElementById("tot_pajak").value != ""){
				var tot_pajak = angka(document.getElementById("tot_pajak").value.replace("Rp. ",""));
			}
			else{
				var tot_pajak = 0;
			}
			if(document.getElementById("tot_setelah_pajak").value != ""){
				var tot_setelah_pajak	= angka(document.getElementById("tot_setelah_pajak").value.replace("Rp. ",""));
			}
			else{
				var tot_setelah_pajak	= 0;
			}
			if(document.getElementById("hutang").value != ""){
				var hutang = angka(document.getElementById("hutang").value.replace("Rp. ",""));
			}
			else{
				var hutang = 0;
			}
			var status 			= document.getElementById("action").value;
			if(no_pembelian==''){
				Swal.fire({
					html: '<h4>No.Pembelian Tidak Boleh Kosong</h4>',
					icon: 'warning'
				});
				return false;
			}
			if(tgl_faktur==''){
				Swal.fire({
					html: '<h4>Tanggal Faktur Tidak Boleh Kosong</h4>',
					icon: 'warning'
				});
				return false;
			}
			if(keterangan==''){
				Swal.fire({
					html: '<h4>Keterangan Tidak Boleh Kosong</h4>',
					icon: 'warning'
				});
				return false;
			}
			if(id_supplier==''){
				Swal.fire({
					html: '<h4>Suplier Tidak Boleh Kosong</h4>',
					icon: 'warning'
				});
				return false;
			}
			if(biaya_lain != '0'){
				if(id_akun_biaya_lain==""){
					Swal.fire({
						html: '<h4>Akun Biaya Lain Tidak Boleh Kosong</h4>',
						icon: 'warning'
					});
					return false;
				}
			}
			if(dibayar != '0'){
				if(id_akun_dibayar==""){
					Swal.fire({
						html: '<h4>Akun Dibayar/Uang Muka Tidak Boleh Kosong</h4>',
						icon: 'warning'
					});
					return false;
				}
			}
			if(hutang != '0'){
				if(id_akun_hutang==""){
					Swal.fire({
						html: '<h4>Akun Terhutang Tidak Boleh Kosong</h4>',
						icon: 'warning'
					});
					return false;
				}
			}
			
			if($('#data2').DataTable().rows().data().length<1){
				Swal.fire({
					html: '<h4>Detail Transaksi Tidak Boleh Kosong</h4>',
					icon: 'warning'
				});
				return false;
			}
			a0 = [];
			a1 = [];
			a2 = [];
			a3 = [];
			a4 = [];
			a5 = [];
			a6 = [];
			a7 = [];
			a8 = [];
			var rowData = $('#data2').DataTable().rows().data();
			for(var q=0;q<rowData.length;q++){
                
                a0.push(rowData[q][0]);
                a1.push(rowData[q][1]);
                a2.push(rowData[q][2]);
                a3.push(rowData[q][3]);
                a4.push(angka(rowData[q][4].replace("Rp. ","")));
                a5.push(rowData[q][5]);
                a6.push(angka(rowData[q][6].replace("Rp. ","")));
                a7.push(angka(rowData[q][7].replace("Rp. ","")));
                a8.push(rowData[q][8]);
            }   
            id_akun_pembelian	= (a0.join('||'));
            desc_pesanan		= (a1.join('||'));
            id_barang			= (a2.join('||'));
            qty					= (a3.join('||'));
            harga				= (a4.join('||'));
            discount			= (a5.join('||'));
            pajak				= (a6.join('||'));
            total				= (a7.join('||'));
            id_akun_pajak		= (a8.join('||'));
			
			$.ajax({
                type : "POST",
                dataType  : "json",
                url : '<?php echo base_url(); ?>admin/transaksi/transaksi/save', 
                data : ({
					id_supplier,no_pembelian, no_po, tgl_faktur, keterangan, id_akun_pembelian, desc_pesanan, id_barang, qty, harga, 
					discount, pajak, total,id_akun_pajak, tgl_pengiriman, bag_pembelian, term_pembayaran, credit_debit_memo, 
					dibayar, biaya_lain, tot_pajak, tot_setelah_pajak, hutang, status,id_akun_biaya_lain,id_akun_dibayar,id_akun_hutang
				}),
				beforeSend : function(){
					swal.fire({
                        title:"Proses Penyimpanan Data", 
                        text:"Tunggu Sebentar",
                        width:"400px",
                        imageUrl: "<?php echo base_url();?>/assets/images/loading2.gif", 
                        showConfirmButton: false,
                        // showCancelButton: false,
                        // allowOutsideClick: false
						button: false,     
                        closeOnClickOutside: false,
                        closeOnEsc: false,
                        allowOutsideClick: false,
                    });
                
                },
                success	: function (data){
					Swal.fire({
						html: '<h4>Data Berhasil Tersimpan</h4>',
						icon: 'success'
					});
					$('#mTable').DataTable().ajax.reload();
					$("#myModal").modal("hide");
                }
            });       
		});

  	});

	$('#id_supplier').select2({
		placeholder:"Pilih Pemasok"
	});
	$('#kd_barang').select2({
		placeholder:"Pilih Akun Kas Tujuan"
	});
	$('#id_akun_pajak').select2({
		placeholder:"Pilih Jenis Pajak"
	});
	$('#id_akun_pembelian').select2({
		placeholder:"Pilih Akun Kas Pembelian"
	});
	$('#id_akun_biaya_lain').select2({
		placeholder:"Pilih Akun Kas Biaya Lain-lain"
	});
	$('#id_akun_dibayar').select2({
		placeholder:"Pilih Akun Kas Dibayar/Uang Muka"
	});
	$('#id_akun_hutang').select2({
		placeholder:"Pilih Akun Kas Hutang"
	});

	// $("#form").on("submit",function(e){
	// 	e.preventDefault();
	// 	$.ajax({
	// 		method : "POST",
	// 		url : "<?= base_url('admin/keuangan/keuangan/simpan') ?>",
	// 		data : new FormData(this),
	// 		contentType : false,
	// 		processData : false,
	// 		dataType : "json",
	// 		error : function(a,b){alert('error');},
	// 		success : function(result){
	// 			if (result.status){
	// 				Swal.fire({
	// 					html: '<h4>'+result.msg+'</h4>',
	// 					icon: 'success'
	// 				});
	// 				$("#mTable").DataTable().ajax.reload();
	// 				$("#myModal").modal("hide");
	// 			} else {
	// 				Swal.fire({
	// 					html: '<h4>'+result.msg+'</h4>',
	// 					icon: 'warning'
	// 				});
	// 			}
	// 		}
	// 	});
	// })

	
	var harga = document.getElementById("harga");
	harga.addEventListener("keyup", function(e) {
		// tambahkan 'Rp.' pada saat form di ketik
		// gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
		harga.value = formatRupiah(this.value, "Rp. ");
	});
	var pajak = document.getElementById("pajak");
	pajak.addEventListener("keyup", function(e) {
		// tambahkan 'Rp.' pada saat form di ketik
		// gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
		pajak.value = formatRupiah(this.value, "Rp. ");
	});
	var biaya_lain = document.getElementById("biaya_lain");
	biaya_lain.addEventListener("keyup", function(e) {
		if(document.getElementById("dibayar").value==''){
			var dibayar = 0;
		}
		else{
			var dibayar = angka(document.getElementById("dibayar").value.replace("Rp. ",""));
		}
		
		if(document.getElementById("tot_setelah_pajak").value==''){
			var tot_setelah_pajak = 0;
		
		}
		else{
			var tot_setelah_pajak = angka(document.getElementById("tot_setelah_pajak").value.replace("Rp. ",""));
		}
		
		document.getElementById("hutang").value = tot_setelah_pajak+biaya_lain.value
		biaya_lain.value = formatRupiah(this.value, "Rp. ");
		hutang = (tot_setelah_pajak+angka(biaya_lain.value.replace("Rp. ","")))-dibayar;
		document.getElementById("hutang").value = "Rp. "+number_format(hutang,0,',','.');

	});

	var dibayar = document.getElementById("dibayar");
	dibayar.addEventListener("keyup", function(e) {
		if(document.getElementById("dibayar").value==''){
			var biaya_lain = 0;
		}
		else{
			var biaya_lain = angka(document.getElementById("biaya_lain").value.replace("Rp. ",""));
		}
		var tot_setelah_pajak = document.getElementById("tot_setelah_pajak").value;
		if(tot_setelah_pajak==''){
			var tot_setelah_pajak = 0;
		}
		else{
			var tot_setelah_pajak = angka(document.getElementById("tot_setelah_pajak").value.replace("Rp. ",""));
		}
		dibayar.value = formatRupiah(this.value, "Rp. ");
		if(dibayar.value==''){
			nilai_dibayar = 0
		} 
		else{
			nilai_dibayar = angka(this.value.replace("Rp. ",""))
		}
		hutang = (tot_setelah_pajak+biaya_lain)-nilai_dibayar;
		document.getElementById("hutang").value = "Rp. "+number_format(hutang,0,',','.');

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
	function number_format (number, decimals, decPoint, thousandsSep) { 
		number = (number + '').replace(/[^0-9+\-Ee.]/g, '')
		var n = !isFinite(+number) ? 0 : +number
		var prec = !isFinite(+decimals) ? 0 : Math.abs(decimals)
		var sep = (typeof thousandsSep === 'undefined') ? ',' : thousandsSep
		var dec = (typeof decPoint === 'undefined') ? '.' : decPoint
		var s = ''

		var toFixedFix = function (n, prec) {
		var k = Math.pow(10, prec)
		return '' + (Math.round(n * k) / k)
			.toFixed(prec)
		}

		// @todo: for IE parseFloat(0.55).toFixed(0) = 0;
		s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.')
		if (s[0].length > 3) {
		s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep)
		}
		if ((s[1] || '').length < prec) {
		s[1] = s[1] || ''
		s[1] += new Array(prec - s[1].length + 1).join('0')
		}

		return s.join(dec)
	}
</script>