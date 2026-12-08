<head>
    <title>Surat Tanda Pengiriman</title>
</head>
<body style="font-family: sans-serif;">
    

<h3 style="text-align: center;margin-bottom:3px;">
    HARAPAN BARU LINE <br>
    SURAT TANDA PENGIRIMAN
</h3>
<hr>
    <div style="margin-bottom:10px;margin-top:15px;">
        <b>Nomor Resi/Pengiriman : <?= $data->nomor ?></b> <br>
        <b>Layanan : <?= $data->service ?></b><br>
        <b>Pengiriman : dari <?= $data->dari ?> ke <?= $data->tujuan ?></b>
        <?= $data->service == "CY/DOOR" || $data->service == "DOOR/DOOR" ? "<b>Alamat Tujuan : $data->alamat_penerima</b><br>" : "" ?>
        <div style="margin-top: 10px;">Nama Pengirim : <?= $data->nama_pengirim ?></div>
        <div>Telepon Pengirim : <?= $data->telp_pengirim ?></div>
        <div>Nama Penerima : <?= $data->nama_penerima ?></div>
        <div>Telepon Penerima : <?= $data->telp_penerima ?></div>
    </div>
    <table border="1" cellpadding="10" width="100%" cellspacing="0" style="border-collapse: collapse; font-size:14px;">
        <tr>
            <th>No</th>
            <th>Barang</th>
            <th>Jumlah</th>
            <th>Total Berat</th>
            <th>Total Harga</th>
        </tr>

        <?php $i=1;foreach($data->barang as $b){  ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= $b->nama ?></td>
                <td><?= $b->jumlah ." ".$b->satuan ?></td>
                <td><?= $b->jumlah * $b->berat ?> KG</td>
                <td><?= number_format($b->jumlah * $b->harga,0,'.','.') ?>,-</td>
            </tr>
        <?php } ?>
    </table>
    <br><br>
    Diketahui
    <br><br><br><br>
    _______________________


</body>
