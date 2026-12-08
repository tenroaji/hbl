<div class="table-responsive">
	<table width="100%" border="0" cellpadding="0" cellspacing="0">
	<tr>
		<td align="center"><b style="font-size: 20px">PT. HARAPAN BARU LINES</b></td>
	</tr>
	<tr>
		<td align="center"><b style="font-size: 20px">LABA RUGI</b></td>
	</tr>
	<tr>
		<td align="center"><b>PERIODE TAHUN <?= $periode ?></td>
	</tr>
</table>
<br>
<table width="100%" border="0" cellpadding="5" cellspacing="0" style="font-size:12px;margin-top: 10px">
<?php

$total1 = "";
$nama1  = "";
$total2 = "";
$nama2  = "";
$id1    = "";
$id2    = "";
$level1 = "";
$total_p= 0;
$total_b= 0;
foreach ($header as $d) {
    if($d->status == '1'){
        if($d->nomor_akun=='400'){
            $total_p += $d->saldo;
        }
        else{
            $total_b += $d->saldo;
        }
        if($id1 <> $d->nomor_akun && $id1<>''){
?>
            <tr>
                <td colspan='3'><b><?=$nama2?></b></td>
                <td align="right" style='border-top:1px solid black'><b><?=$total2?></b></td>
            </tr>
            <tr>
                <td colspan='3'><b><?=$nama1?></b></td>
                <td align="right" style='border-top:1px solid black'><b><?=$total1 ?></b></td>
            </tr>
<?php
        }
        $total1 = number_format($d->saldo,2,'.',',');
        $nama1  = "TOTAL ".$d->nama;
        $id1    = $d->id;
?>
        <tr>
            <td colspan='4'><b><?= $d->nama ?></b></td>
        </tr>
<?php
    }
    else if($d->status == "2"){
        
        if($id2 <> $d->nomor_akun && $d->level1==$level1){
?>
            <tr>
                <td colspan='3'><?=$nama2?></td>
                <td align="right" style='border-top:1px solid black'><?=$total2?></td>
            </tr>
<?php
        }
        if($id1 <> $d->level1 ){
?>
            <tr>
                <td colspan='3'><?=$nama1?></td>
                <td align="right" style='border-top:1px solid black'><?=$total1 ?></td>
            </tr>
<?php
        }
        $total2 = number_format($d->saldo,2,'.',',');
        $nama2  = "<b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;TOTAL ".$d->nama;
        $id2    = $d->id;
        $level1 = $d->level1;
        
?>
        <tr>
            <td colspan='4'><b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?= $d->nama ?></b></td>
        </tr>
<?php
    }
    else{
?>
        <tr>
            <td width='100px'>&nbsp;&nbsp;&nbsp;&nbsp;</td>
            <td><?= $d->nomor_akun ?></td>
            <td><?= $d->nama ?></td>
            <td width='150px' align="right"><?= number_format($d->saldo,2,'.',',') ?></td>
        </tr>
<?php
    }
} 
?>  
    <tr>
        <td colspan='3'><b><?=$nama2?></b></td>
        <td align="right" style='border-top:1px solid black'><b><?=$total2?></b></td>
    </tr>
    <tr>
        <td colspan='3'><b><?=$nama1?></b></td>
        <td align="right" style='border-top:1px solid black'><b><?=$total1 ?></b></td>
    </tr>
    <tr>
        <td colspan='3' style="color:brown"><b>LABA/RUGI BERSIH</b></td>
        <td align="right" style='border-top:1px solid black'><b><?=number_format($total_p-$total_b,2,'.',',')?></b></td>
    </tr>
	
</table>
</div>