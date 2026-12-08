
<table width="100%" border="0" cellpadding="0" cellspacing="0">
	<tr>
		<td><b style="font-size: 20px">DATA DETAIL STPK TANGGAL <?= $awal ?> s/d <?= $akhir ?></b></td>
	</tr>
	<tr>
		<td><b>SHIP/VESSEL : <?= strtoupper($ship) ?></td>
	</tr>
</table>
<?php foreach ($data as $d) { ?>
<table width="100%" border="1" cellpadding="5" cellspacing="0" style="font-size:14px;margin-top: 10px">
	<tr>
		<th>No</th>
		<th>No.STPK</th>
		<th>Pengirim</th>
		<th>Penerima</th>
		<th>Unit</th>
		<th>Jenis</th>
		<th>Warna</th>
		<th>No.Mesin</th>
		<th>No.Rangka</th>
		<th>Merk/Type</th>
		<th>No.Polisi</th>
		<th>Keterangan</th>
	</tr>
<?php
//     $query = $this->db->query("
//         select nomor AS no_stpk,nama_pengirim,nama_penerima,'1' AS unit,b.id_kategori AS jenis,c.nama_kategori,c.singkatan as singkatan_kategori,warna,no_mesin,no_rangka,
//         concat(merk,' ',nama_jenis) AS 'merk',no_polisi,muatan FROM stpk a
//         inner join kat_kendaraan b on a.id_kategori=b.id
//         inner join kategori c on b.id_kategori=c.id
// 		WHERE status in('2','3','4') $where_kapal $where_tgl $where_voyage and c.id=$d->id_kategori $where_tujuan $where_pengirim
// 		ORDER BY b.id_kategori ASC,nama_pengirim ASC
// 	");
    $query = $this->db->query("
        select nomor AS no_stpk,nama_pengirim,nama_penerima,'1' AS unit,b.id_kategori AS jenis,c.nama_kategori,c.singkatan as singkatan_kategori,warna,no_mesin,no_rangka,
        if(merk='',b.nama,merk) AS 'merk',no_polisi,muatan FROM stpk a
        inner join kat_kendaraan b on a.id_kategori=b.id
        inner join kategori c on b.id_kategori=c.id
		WHERE status in('2','3','4') $where_kapal $where_tgl $where_voyage and c.id=$d->id_kategori $where_dari $where_tujuan $where_pengirim
		ORDER BY b.id_kategori ASC,nama_pengirim ASC
	");
	
	$no=1;
    foreach($query->result() as $key){ 
?>
        <tr>
            <td><?= $no ?></td>
            <td><?= $key->no_stpk ?></td>
            <td><?= $key->nama_pengirim ?></td>
            <td><?= $key->nama_penerima ?></td>
            <td>1</td>
            <td><?= $key->singkatan_kategori ?></td>
            <td><?= $key->warna ?></td>
            <td><?= $key->no_mesin ?></td>
            <td><?= $key->no_rangka ?></td>
            <td><?= $key->merk ?></td>
            <td><?= $key->no_polisi ?></td>
            <td><?php if ($key->muatan==0) echo "-"; else echo "Bermuatan";?></td>
            
        </tr>
        
<?php
        if($query->num_rows() == $no){
            echo"
                <tr>
                    <td colspan='3'><b>$key->nama_kategori</b></td>
                    <td><b>TOTAL</b></td>
                    <td><b>$no</b></td>
                    <td colspan='7'><b>UNIT</b></td>
                </tr>
            ";
        }
        $no++;
    }
?>


<?php } ?>
</table>