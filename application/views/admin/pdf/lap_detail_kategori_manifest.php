
<table width="100%" border="0" cellpadding="0" cellspacing="0">
	<tr>
		<td><b style="font-size: 20px">DATA DETAIL KATEGORI MANIFEST</b></td>
	</tr>
	<tr>
		<td><b>SHIP/VESSEL : <?= strtoupper($ship) ?></td>
	</tr>
	
	<tr>
		<td><b>TANGGAL : <?= strtoupper($tgl_voyage) ?></td>
	</tr>
	
	<tr>
		<td><b>ASAL : <?= strtoupper($nm_dari) ?></td>
	</tr>
	
	<tr>
		<td><b>TUJUAN : <?= strtoupper($nm_tujuan) ?></td>
	</tr>
</table>
<?php foreach ($data as $d) { ?>
<table width="100%" border="1" cellpadding="5" cellspacing="0" style="font-size:14px;margin-top: 10px">
	<tr>
		<th>No</th>
		<th>No.STPK</th>
		<th>Ekspedisi</th>
		<th>Unit</th>
		<th>Jenis</th>
		<?php
			if($stat_service == "1" ){
				echo"<th>Service </th>";
			}
		?>
		<th>Warna</th>
		<th>No.Mesin</th>
		<th>No.Rangka</th>
		<th>Merk/Type</th>
		<th>No.Polisi</th>
		<?php
			if(($role == 1 || $role == 3 || $role == 9 || $role == 10) && $stat_harga == "1" ){
				echo"<th>Harga </th>";
			}
		?>
		<th>Keterangan</th>
	</tr>
<?php
    
    $query = $this->db->query("
        select nomor AS no_stpk,d.nama_ekspedisi,a.unit,b.id_kategori AS jenis,c.nama_kategori,c.singkatan as singkatan_kategori,a.service,warna,no_mesin,no_rangka,
        if(merk='',b.nama,merk) AS 'merk',no_polisi,muatan,
        CASE
            WHEN (a.realisasi IS NULL or a.realisasi = 0)
            THEN a.harga*a.unit
            WHEN (a.realisasi IS NOT NULL and a.realisasi > 0)
            THEN a.realisasi*a.unit
            ELSE 0 
        END as harga
        FROM stpk a
        inner join kat_kendaraan b on a.id_kategori=b.id
        inner join kategori c on b.id_kategori=c.id
        inner join ekspedisi d on a.id_ekspedisi = d.id
		WHERE $where_status $where_kapal $where_tgl $where_voyage and c.id='$d->id_kategori' $where_dari $where_tujuan $where_ekspedisi $where_service
		ORDER BY b.id_kategori ASC,d.nama_ekspedisi,c.singkatan asc, merk asc
	");

	$no=1;
	$tot_unit=0;
    foreach($query->result() as $key){ 
        $tot_unit = $tot_unit + $key->unit;
?>
        <tr>
            <td><?= $no ?></td>
            <td><?= $key->no_stpk ?></td>
            <td><?= $key->nama_ekspedisi ?></td>
            <td><?= $key->unit ?></td>
            <td><?= $key->singkatan_kategori ?></td>
			<?php
				if($stat_service == "1" ){
					echo"<td>$key->service</td>";
				}
			?>
            <td><?= $key->warna ?></td>
            <td><?= $key->no_mesin ?></td>
            <td><?= $key->no_rangka ?></td>
            <td><?= $key->merk ?></td>
            <td><?= $key->no_polisi ?></td>
			<?php
				if(($role == 1 || $role == 3 || $role == 9 || $role == 10) && $stat_harga == "1" ){
				    $harga = number_format($key->harga,0,',','.'); 
					echo"<td>$harga</td>";
				}
			?>
			
			<?php 
			if ($key->muatan == 1 ){
			    $muatan = "Bermuatan";
			} else {
			    $muatan = "-";
			}
			?>
            <td><?= $muatan; ?></td>
        </tr>
        
<?php
        if($query->num_rows() == $no){
            echo"
                <tr>
                    <td colspan='3'><b>$key->nama_kategori</b></td>
                    <td><b>TOTAL</b></td>
                    <td><b>$tot_unit</b></td>
                    <td colspan='7'><b>UNIT</b></td>
                </tr>
            ";
        }
        $no++;
    }
?>


<?php } ?>
</table>