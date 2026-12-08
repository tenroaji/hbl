<div style="font-family: arial">
<div style="font-size:20px;margin-bottom: 10px"><b>SURAT TANDA PENGIRIMAN KENDARAAN</b></div>
<!--<div><b>SHIP/VESSEL : <?= $data->nm_kapal ?></b></div>-->
<!--<div><b>PELABUHAN AWAL : <?= $data->awal ?></b></div>-->
<!--<div style="margin-bottom: 10px"><b>PELABUHAN TUJUAN : <?= $data->akhir ?></b></div>-->


<table border="1" cellpadding="5" cellspacing="0" width="100%" style="font-size:12px;margin-bottom:20px;">
	<tr style="background-color: #f1f1f1;">
		<td width='15%'>Tgl. <?= $data->hari ?></td>
		<td width='15%'>Bln. <?= $data->bulan ?></td>
		<td width='15%'>Thn. <?= $data->tahun ?></td>
		<td widht='55%' colspan='3'>Penanggung Jawab / Duty of : <?= $data->penanggung_jawab ?></td>
	</tr>
	<tr>
	   <td colspan='3'>Nama Kapal : <?= $data->nm_kapal ?></td>
	   <td colspan='3'>Pelayaran : <?= $data->pelayaran ?></td>
	</tr>
	<tr style="background-color: #f1f1f1;">
	   <td colspan='2'>Dari : <?= $data->awal ?></td>
	   <td colspan='2'>Tujuan : <?= $data->akhir ?></td>
	   <td colspan='2'>Service : <?= $data->service ?></td>
	</tr>
	<tr>
	   <td colspan='3' style="border-bottom:hidden"><b>Pengirim</b></td>
	   <td colspan='3' style="border-bottom:hidden"><b>Tujuan</b></td>
	</tr>
	<tr>
	   <td colspan='3' style="border-top:hidden;border-bottom:hidden;">Nama : <?= $data->nama_pengirim ?></td>
	   <td colspan='3' style="border-top:hidden;border-bottom:hidden;">Nama : <?= $data->nama_penerima ?></td>
	</tr>
	<!--<tr>-->
	<!--   <td colspan='3' style="border-top:hidden;border-bottom:hidden;">Alamat : <?= $data->alamat_pengirim ?></td>-->
	<!--   <td colspan='3' style="border-top:hidden;border-bottom:hidden;">Alamat : <?= $data->alamat_penerima ?></td>-->
	<!--</tr>-->
	<tr>
	   <td colspan='3' style="border-top:hidden">Telp : <?= $data->nohp_pengirim ?></td>
	   <td colspan='3' style="border-top:hidden">Telp : <?= $data->nohp_penerima ?></td>
	</tr>
	<tr style="background-color: #f1f1f1;">
	   <td colspan='3' style="border-bottom:hidden">Merk / Type : <?= $data->merk_type ?></td>
	   <td colspan='3' style="border-bottom:hidden">Kategori : <?= $data->nama_kategori ?></td>
	</tr>
	<tr style="background-color: #f1f1f1;">
	   <td colspan='3' style="border-top:hidden;border-bottom:hidden;">No. Rangka : <?= $data->no_rangka ?></td>
	   <td colspan='3' style="border-top:hidden;border-bottom:hidden;">No. Polisi : <?= $data->no_polisi ?></td>
	</tr>
	<tr style="background-color: #f1f1f1;">
	   <td colspan='3' style="border-top:hidden;border-bottom:hidden;">No. Mesin : <?= $data->no_mesin ?></td>
	   <td colspan='3' style="border-top:hidden;border-bottom:hidden;">Warna : <?= $data->warna ?></td>
	</tr>
	<tr>
	    <td colspan='6' style='border-bottom:hidden'>
	       <table border='0' width='100%' >
	            <tr>
	                <td colspan='2' align='center'><b>PERLENGKAPAN KENDARAAN</b></td>
	            </tr>
	            <tr>
	                <td width='50%'>
	                    <table border='1' align='center' width='100%' style="border-collapse:collapse; font-size:12px;">
	                        <tr>
	                            <td align='center' width='10%'><b>NO</b></td>
	                            <td align='center' width=''><b>PERLENGKAPAN</b></td>
	                            <td align='center' width='15%'><b>ADA</b></td>
	                            <td align='center' width='15%'><b>TIDAK</b></td>
	                        </tr>
	                            
                        <?php
                            $query = $this->db->query("SELECT a.*,IF(b.iya=1,'&radic;','') as iya,IF(b.iya=1,'','&radic;') as tidak
                            FROM kelengkapan_kendaraan a 
                            LEFT JOIN dk_kendaraan b ON a.id=b.id_kelengkapan AND b.id_stpk=$data->id  limit 14 offset 0");
                            $no = 1;
                            foreach($query->result() as $key){
                                echo"
                                    <tr>
                                        <td align='center'><b>$no</b></td>
                                        <td>$key->nama</td>
                                        <td align='center'>$key->iya</td>
                                        <td align='center'>$key->tidak</td>
                                    </tr>
                                ";
                                $no++;
                            }
                        ?>
	                    </table>
	                </td>
	                <td width='50%'>
	                    <table border='1' align='center' width='100%' style="border-collapse:collapse; font-size:12px;">
	                        <tr>
	                            <td align='center' width='10%'><b>NO</b></td>
	                            <td align='center' width=''><b>PERLENGKAPAN</b></td>
	                            <td align='center' width='15%'><b>ADA</b></td>
	                            <td align='center' width='15%'><b>TIDAK</b></td>
	                        </tr>
	                            
                        <?php
                            $query = $this->db->query("SELECT a.*,IF(b.iya=1,'&radic;','') as iya ,IF(b.iya=1,'','&radic;') as tidak
                            FROM kelengkapan_kendaraan a 
                            LEFT JOIN dk_kendaraan b ON a.id=b.id_kelengkapan AND b.id_stpk=$data->id limit 14 offset 14");
                            $no = 15;
                            foreach($query->result() as $key){
                                echo"
                                    <tr>
                                        <td align='center'><b>$no</b></td>
                                        <td>$key->nama</td>
                                        <td align='center'>$key->iya</td>
                                        <td align='center'>$key->tidak</td>
                                    </tr>
                                ";
                                $no++;
                            }
                        ?>
	                    </table>
	                </td>
	            </tr>
	            <tr>
	                <td>
    	               <table border='1' align='center' width='100%' style="border-collapse:collapse; font-size:12px;">
    	                    <tr>
    	                        <td style='padding-top:10px' height='80px' valign='top'><b>&nbsp;Catatan Penerimaan : </b><br><?=$data->catatan_penerimaan?></td>
    	                    </tr>
    	               </table>
	               </td>
	               <td>
    	               <table border='1' align='center' width='100%' style="border-collapse:collapse; font-size:12px;">
    	                    <tr>
    	                        <td style='padding-top:10px' height='80px' valign='top'><b>&nbsp;Catatan Penyerahan :</b><br><?=$data->catatan_penyerahan?></td>
    	                    </tr>
    	               </table>
	               <td>
	            </tr>
	            
	            <tr>
	                <td colspan='2'>
    	               <table border='1' align='center' width='100%' style="border-collapse:collapse; font-size:12px; " >
    	                    <tr>
    	                        <td style="border-bottom:hidden;padding-left:7px;padding-top:10px"><b>PERHATIAN !!</b></td>
    	                    </tr>
    	                    <tr>
    	                        <td style="border-top:hidden;border-bottom:hidden; padding-left:7px">-</b></td>
    	                    </tr>
    	                    <tr>
    	                        <td style="border-top:hidden;border-bottom:hidden; padding-left:7px">-</b></td>
    	                    </tr>
    	                    <tr>
    	                        <td style="border-top:hidden;border-bottom:hidden; padding-left:7px">-</td>
    	                    </tr>
    	                    <tr>
    	                        <td style="border-top:hidden;border-bottom:hidden;padding-left:7px">-</td>
    	                    </tr>
    	                    <tr>
    	                        <td style="border-top:hidden;border-bottom:hidden;padding-left:7px">-</td>
    	                    </tr>
    	                    <tr>
    	                        <td style="border-top:hidden;padding-left:7px">-</td>
    	                    </tr>
    	               </table>
	               </td>
               </tr>
               <tr>
	                <td widht='50%'>
    	               <table border='1' align='center' width='100%' style="border-collapse:collapse; font-size:12px; " >
    	                    <tr>
    	                        <td style="border-bottom:hidden;padding-left:7px;padding-top:10px">Tanggal,<?= $data->tgl ?></td>
    	                    </tr>
    	                    <tr>
    	                        <td style="border-bottom:hidden;padding-left:7px;"><b>Pengirim</b></td>
    	                    </tr>
    	                    <tr>
    	                        <td style="border-bottom:hidden;padding-left:7px;padding-top:10px"><b>&nbsp;</b></td>
    	                    </tr>
    	                    <tr>
    	                        <td style="border-bottom:hidden;padding-left:7px;padding-top:10px"><b>&nbsp;</b></td>
    	                    </tr>
    	                    <tr>
    	                        <td style="border-bottom:hidden;padding-left:7px;"><b>&nbsp;</b></td>
    	                    </tr>
    	                    <tr>
    	                        <td style="border-bottom:hidden;padding-left:7px;" align='center'>(------------------------------------)</td>
    	                    </tr>
    	                    <tr>
    	                        <td style="padding-bottom:7px;" align='center'><b>Nama Jelas</b></td>
    	                    </tr>
    	               </table>
	               </td>
	                <td widht='50%'>
    	               <table border='1' align='center' width='100%' style="border-collapse:collapse; font-size:12px; " >
    	                    <tr>
    	                        <td style="border-bottom:hidden;padding-left:7px;padding-top:10px">Tanggal,<?= $data->tgl ?></td>
    	                    </tr>
    	                    <tr>
    	                        <td style="border-bottom:hidden;padding-left:7px;"><b>Petugas</b></td>
	                        </tr>
    	                    <tr>
    	                        <td style="border-bottom:hidden;padding-left:7px;padding-top:10px"><b>&nbsp;</b></td>
    	                    </tr>
    	                    <tr>
    	                        <td style="border-bottom:hidden;padding-left:7px;padding-top:10px"><b>&nbsp;</b></td>
    	                    </tr>
    	                    <tr>
    	                        <td style="border-bottom:hidden;padding-left:7px;"><b>&nbsp;</b></td>
    	                    </tr>
    	                    <tr>
    	                        <td style="border-bottom:hidden;padding-left:7px;" align='center'>(------------------------------------)</td>
    	                    </tr>
    	                    <tr>
    	                        <td style="padding-bottom:7px;" align='center'><b>Nama Jelas</b></td>
    	                    </tr>
    	               </table>
	               </td>
               </tr>
	       </table>
	    </td>
	</tr>
	
</table>

</div>
