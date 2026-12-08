
<table width="100%" border="0" cellpadding="0" cellspacing="0">
	<tr>
		<td colspan='6' align='center'><b style="font-size: 20px">REKAP HASIL MUATAN</b></td>
	</tr>
	<tr>
		<td align='left' width='10%'><b>Voyage</b></td>
		<td align='center' width='5%'><b> : </b></td>
		<td align='left' width='40%'><b><?= strtoupper($nm_voyage) ?> </b></td>
		<td align='right' width='20%'><b>Pelabuhan Asal</b></td>
		<td align='center' width='5%'><b>:</td>
		<td align='left' width='15%'><b><?= strtoupper($nama_dari) ?></b></td>
	</tr>
	<tr>
		<td align='left'><b>ETD</b></td>
		<td align='center'><b>:</b></td>
		<td align='left'><b><?= strtoupper($tgl_voyage) ?></b></td>
		<td align='right'><b>Pelabuhan Tujuan</b></td>
		<td align='center'><b>:</b></td>
		<td align='left'><b><?= strtoupper($nama_tujuan) ?></b></td>
	</tr>
</table>
<table width="100%" border="1" cellpadding="5" cellspacing="0" style="font-size:14px;margin-top: 10px">
	<tr>
		<td align='center'><b>NO. INVOICE</b></td>
		<td align='center'><b>EKSPEDISI</b></td>
		<td align='center'><b>MERK/TYPE</b></td>
		<td align='center'><b>KATEGORI</b></td>
		<td align='center'><b>NO. POLISI</b></td>
		<td align='center'><b>UNIT</b></td>
		<?php
			if(($role == 1 || $role == 3 || $role == 9 || $role == 10) && $stat_harga == "1" ){
				echo"<td align='center'><b>HARGA</b></td>";
				echo"<td align='center'><b>TOTAL</b></td>";
			}
		?>
	</tr>
	<?php $i =1; $tot_harga=0; 
	$id_ekspedisi_cek = '';?>
	<?php foreach ($data as $d) { ?>
		
		<tr>
		
			<?php
				if($d->keterangan=='total'){
                	$b = "<b>";
					$b2 = "</b>";                        
					echo"<td></td>";
					echo"<td></td>";
				
				}
				else{
				    echo"<td>";
				    $datax = $this->db->query("
				        SELECT concat(a.nomor,'/',b.nama,'/',d.nama,'/V',e.no,'/',MONTH(a.last_update),'/',SUBSTRING(YEAR(a.last_update),3,2)) as invoice FROM invoice a 
                        LEFT JOIN kapal b ON a.id_kapal = b.id
                        LEFT JOIN wilayah c ON a.id_dari = c.id
                        LEFT JOIN wilayah d ON a.id_tujuan = d.id
                        LEFT JOIN voyage e ON a.id_voyage = e.id
                        WHERE a.id_voyage = $id_voyage and id_ekspedisi = $d->id_ekspedisi $where_tujuan $where_dari
                    ")->result();
			        if($id_ekspedisi_cek != $d->id_ekspedisi){
			            if (isset($datax)){
    				        foreach ($datax as $row){
                                echo '(<b>',$row->invoice,'&nbsp;</b>)';  
                            }
				        }
			        }
				    echo"</td>";
					echo"<td>$d->nama_ekspedisi</td>";
					$b = "";
					$b2 = "";
				}

			?>
			<td><?= $d->merk ?></td>
			<td><?= $d->kategori ?></td>
			<td><?= $d->no_polisi ?></td>
			<td><?= $b.number_format($d->unit,0,',','.').$b2?></td>
			<?php
				if(($role == 1 || $role == 3 || $role == 9 || $role == 10) && $stat_harga == "1" ){
					if($d->keterangan=='total'){
						$harga = ''; 
					}
					else{
						$harga = number_format($d->harga,0,',','.'); 
					}
					echo"<td align='right'>$b $harga $b2</td>";
					echo"<td align='right'>$b ".number_format($d->total,0,',','.')." $b2</td>";
				}
			?>
		</tr>
	<?php $id_ekspedisi_cek = $d->id_ekspedisi;} ?>
	<tr>
		<td colspan='5' align='right'><b>Total Unit</b></td>
		<td colspan='1'><b><?=  number_format($unit,0,',','.') ?></b></td>
	
	<?php
	if(($role == 1 || $role == 3 || $role == 9 || $role == 10) && $stat_harga == "1" ){
    ?>
	    
		<td colspan='2' align='right'><b><?= number_format($total_unit,0,',','.') ?></b></td>
	<?php
	}
	?>
	</tr>
	<?php
	if(($role == 1 || $role == 3 || $role == 9 || $role == 10) && $stat_harga == "1" ){
    ?>
    <?php if ($total_kargo != 0 ){ ?>
    	<tr>
		<td colspan='5' align='right'><b>Total Kargo</b></td>
		<td colspan='1'><b><?=$unit_kargo?></b></td>
		
		<td colspan='2' align='right'><b><?= number_format($total_kargo,0,',','.') ?></b></td>
	</tr>
	
	<?php }?>
	
	<tr>
		<td colspan='5' align='right'><b>Total Pendapatan</b></td>
		
		<td colspan='3' align='right'><b><?= number_format($total,0,',','.') ?></b></td>
	</tr>
	<?php
	}
	?>
</table>