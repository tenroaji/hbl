<!-- <pre> <?php print_r($data) ?> </pre> -->

<div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
  <div class="carousel-inner">
    
  <?php
    if ($data->foto != '' && $data->foto != null){
        echo"
            <div class='carousel-item active'>
              <img class='d-block w-100' src='".base_url('assets/upload/').$data->foto."' alt='First slide'>
            </div>
        ";
    }
    foreach($detail->result() as $b){
        echo"
            <div class='carousel-item'>
              <img class='d-block w-100' src='".base_url('assets/upload/').$b->image."' alt='First slide'>
            </div>
        "; 
    }
  ?>
  </div>
  <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="sr-only">Next</span>
  </a>
</div>
<table class="table">
<tr>
    <td>Nomor STPK</td>
    <td><?= $data->nomor ?></td>
</tr>
<?php
if($role == 1 || $role == 3 || $role == 9 || $role == 10){
    if(!empty($data->realisasi)){
        $harga = $data->realisasi;
    }
    else{
        $harga = $data->harga;
    }
    echo"
    <tr>
        <td>Harga</td>
        <td>Rp.".number_format($harga,0,'.','.').",-</td>
    </tr>";
}?>
<tr>
    <td>Kapal</td>
    <td><?= $data->nm_kapal ?></td>
</tr>
<tr>
    <td>Kendaraan</td>
    <td><?= $data->merk_type ?></td>
</tr>
<tr>
    <td>Kategori</td>
    <td><?= $data->kategori ?></td>
</tr>
<tr>
    <td>Status Muatan</td>
    <?php if($data->muatan == 0){$status = "Tidak Bermuatan";}
    else $status = "Bermuatan"; ?>
    <td><?= $status; ?></td>
</tr>
<tr>
    <td>Warna</td>
    <td><?= $data->warna ?></td>
</tr>
<tr>
    <td>No Polisi</td>
    <td><?= $data->no_polisi ?></td>
</tr>
<tr>
    <td>No Rangka</td>
    <td><?= $data->no_rangka ?></td>
</tr>
<tr>
    <td>No Mesin</td>
    <td><?= $data->no_mesin ?></td>
</tr>
<!--<tr>-->
<!--    <td>KM/BBM</td>-->
<!--    <td><?= $data->km ?> KM/<?= $data->bbm ?>%</td>-->
<!--</tr>-->
<tr>
    <td>Dari / Tujuan</td>
    <td><?= $data->awal ?> / <?= $data->akhir ?></td>
</tr>
<!--<tr>-->
<!--    <td>Pelayaran</td>-->
<!--    <td><?= $data->pelayaran ?></td>-->
<!--</tr>-->
<!--<tr>-->
<!--    <td>Penanggung Jawab</td>-->
<!--    <td><?= $data->penanggung_jawab ?></td>-->
<!--</tr>-->
<tr>
    <td>Service</td>
    <td><?= $data->service ?></td>
</tr>

<tr>
    <td>Nama Ekspedisi</td>
    <td><?= $data->nama_ekspedisi ?></td>
</tr>

<tr>
    <td>Catatan Penerimaan</td>
    <td><?= $data->catatan_penerimaan ?></td>
</tr>
<tr>
    <td>Tanggal dan Waktu</td>
    <td><?= $data->created_at ?></td>
</tr>
</table>