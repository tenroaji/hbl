<form action="" method="post" id="form-edit" enctype="multipart/form-data">
  <input type="hidden" name="id" value="<?= $data["id"] ?>">
  <input type="hidden" name="nomor" value="<?= $data["nomor"] ?>">
  <div class="row">
    <div class="col-12">
      <div style="background-color: #f0f0f0" class="p-3 mb-3">
        <div class="row">
          <!--<div class="form-group col-lg-4">-->
          <!--  <label for="">Nama/Jenis Kendaraan</label>-->
          <!--  <input type="text" class="form-control" name="nama_jenis" value="<?= $data["nama_jenis"] ?>" required>-->
          <!--</div>-->
          
        <div class="form-group col-lg-6">
            <b>Pilih Kapal</b>
            <select class="form-control" required name="id_kapal" id="id_kapal2" onchange="get_voyage(this.value)">
            <option value=""></option>
                <?php
                    foreach ($kapal->result() as $k) {
                    echo "<option value=\"$k->id\" ". ($k->id == $data["id_kapal"] ? "selected" : "") .">$k->nama</option>";
                    }
                ?>
          </select>
        </div>
                 
        <div class="form-group voyage col-lg-6">
          <b>Pilih Voyage</b>
          <select class="form-control" name="id_voyage" id="id_voyage" onchange="get_kategori(this.value)">
            <option value=""></option>
                <?php
                    foreach ($voyage->result() as $k) {
                        echo "<option value=\"$k->id\" ". ($k->id == $data["id_voyage"] ? "selected" : "") .">$k->no</option>";
                    }
                ?>
          </select>
        </div>
                       
          
          <div class="form-group col-lg-4">
            <label for="id_kategori">Filter Kategori</label>
            <select  id='filter_kategori2' onchange="get_kategori(this.value)" class="form-control" required>
              <option value="">Pilih</option>
              <?php
                foreach ($this->db->get("kategori")->result() as $k) {
                  echo "<option value=\"$k->id\" ". ($k->id == $data["id_filter"] ? "selected" : "") .">$k->nama_kategori</option>";
                }
              ?>
            </select>
          </div>
          
          <div class="form-group col-lg-4">
            <label>Kategori</label>
            <select id='id_kategori' name='id_kategori' class="form-control">
                <?php
                    foreach ($kat_kendaraan->result() as $k) {
                        echo "<option value=\"$k->id\" ". ($k->id == $data["id_kategori"] ? "selected" : "") .">$k->nama</option>";
                    }
                ?>
              
            </select>
          </div>

          <div class="form-group col-lg-4">
            <label for="">Jumlah Roda</label>
            <input type="text" class="form-control" name="jum_roda" value="<?= $data["jum_roda"] ?>" required>
          </div>

          <div class="form-group col-lg-4">
            <label for="">Merk</label>
            <input type="text" class="form-control" name="merk" value="<?= $data["merk"] ?>" >
          </div>

          <div class="form-group col-lg-4">
            <label for="">Warna Kendaraan</label>
            <input type="text" class="form-control" name="warna" required="" value="<?= $data["warna"] ?>">
          </div>
              <!-- <div class="row">
                <div class="col-6">
                  <div class="form-group">
                    <label>KM</label>
                    <input type="number" name="km" value="<?= $data["km"] ?>" class="form-control" required>
                  </div>
                </div>
                <div class="col-6">
                 <div class="form-group">
                    <label>BBM (%)</label>
                  <input type="number" name="bbm" value="<?= $data["bbm"] ?>" class="form-control" min="1" max="100" maxlength="3" required>
                 </div>
              </div>
          </div> -->
          <div class="form-group col-lg-4">
            <label for="">No Polisi</label>
            <input type="text" class="form-control" value="<?= $data["no_polisi"] ?>" name="no_polisi">
          </div>

          <div class="form-group col-lg-4">
            <label for="">No Rangka</label>
            <input type="text" class="form-control" name="no_rangka" value="<?= $data["no_rangka"] ?>" required="">
          </div>

          <div class="form-group col-lg-4">
            <label for="">No Mesin</label>
            <input type="text" class="form-control" name="no_mesin" value="<?= $data["no_mesin"] ?>" required="">
          </div>
          
            <div class="form-group col-lg-4">
            <label for="">Jumlah Unit</label>
            <input type="text" class="form-control" name="unit" value="<?= $data["unit"] ?>" required="">
          </div>
          
          <div class="form-group col-lg-4">
            <label for="">Status Muatan</label>
            <select name="muatan" id='muatan2' class="form-control" required>
              <option value="">Pilih</option>
              <option value="0" <?= ($data["muatan"] == "0" ? "selected" : "") ?>>Tidak Bermuatan</option>
              <option value="1" <?= ($data["muatan"]== "1" ? "selected" : "") ?>>Bermuatan</option>
            </select>
          </div>

          <div class="form-group col-lg-4">
            <label for="status">Status</label>
            <select name="status" id='status2' class="form-control" required>
              <option value="">Pilih</option>
              <option value="1" <?= ($data["status"] == "1" ? "selected" : "") ?>>Penumpukan</option>
              <option value="2" <?= ($data["status"] == "2" ? "selected" : "") ?>>Di Kapal</option>
              <option value="3" <?= ($data["status"] == "3" ? "selected" : "") ?>>Sampai Di Tujuan</option>
              <option value="4" <?= ($data["status"] == "4" ? "selected" : "") ?>>Selesai</option>
              <option value="5" <?= ($data["status"] == "5" ? "selected" : "") ?>>Batal Penumpukan</option>
              <option value="6" <?= ($data["status"] == "6" ? "selected" : "") ?>>Batal Kapal</option>
              <option value="7" <?= ($data["status"] == "6" ? "selected" : "") ?>>Singgah</option>
            </select>
          </div>
          
             <div class="form-group col-lg-4">
            <label>Ekspedisi</label>
            <select id='id_ekspedisi2' name='id_ekspedisi' class="form-control">
                <?php
                foreach ($this->db->get("ekspedisi")->result() as $k) {
                  echo "<option value=\"$k->id\" ". ($k->id == $data["id_ekspedisi"] ? "selected" : "") .">$k->nama_ekspedisi</option>";
                }
                ?>
              
            </select>
          </div>

           <!-- <div class="form-group col-lg-4">
            <label for="">Foto Baru Kendaraan</label>
            <input type="file" class="form-control" onchange="fileChange(this,'base64_foto')">
            <input type="hidden" name="foto" id="base64_foto">
          </div> -->
           <div class="form-group col-lg-4">
            <label for="">Foto Baru Kendaraan</label>
            <input type="file" class="form-control" name="foto">
          </div>
      </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-12">
      <div style="background-color: #f0f0f0" class="p-3">
        <div class="row">
    <div class="col-md-4">
      <div class="row">
        <div class="col-6">
          <div class="form-group">
            <b>Service</b>
            <select name="service" id='service2' class="form-control" required>
              <option value="">Pilih</option>
              <?php
                    $service = ["CY","TL"];
                    foreach ($service as $k) {
                      echo "<option value=\"$k\" ". ($k == $data["service"] ? "selected" : "") .">$k</option>";
                    }
                  ?>
            </select>
          </div>
        </div>
        <div class="col-6">
          <div class="form-group">
            <b>Pelayaran</b>
            <input type="text" name="pelayaran" value="<?= $data["pelayaran"] ?>" class="form-control">
          </div>
        </div>
      </div>


    </div>
    <div class="col-md-4">
    <div class="form-group">
        <b>Dari</b>
        <select name="dari" id='dari2' class="form-control" required>
          <option value="">Pilih</option>
          <?php foreach ($wilayah->result() as $kp) {  ?>
            <option value="<?= $kp->id ?>" <?= $kp->id == $data["dari"] ? "selected" : "" ?>><?= $kp->nama ?></option>
          <?php } ?>
        </select>
      </div>
      <!--<div class="form-group">-->
      <!--  <b>Nama pengirim</b>-->
      <!--  <input type="text" class="form-control" value="<?= $data["nama_pengirim"] ?>" required name="nama_pengirim">-->
      <!--</div>-->
      <!--<div class="form-group">-->
      <!--  <b>Nomor HP/WA pengirim</b>-->
      <!--  <input type="tel" class="form-control" value="<?= $data["nohp_pengirim"] ?>" required name="nohp_pengirim">-->
      <!--</div>-->
      <!--<div class="form-group">-->
      <!--  <b>Alamat pengirim (kalau ada)</b>-->
      <!--  <input type="text" class="form-control" value="<?= $data["alamat_pengirim"] ?>" name="alamat_pengirim">-->
      <!--</div>-->
    </div>
    <div class="col-md-4">
    <div class="form-group">
        <b>Tujuan</b>
        <select name="tujuan" id='tujuan2' class="form-control" required>
          <option value="">Pilih</option>
          <?php foreach ($wilayah->result() as $kp) {  ?>
            <option value="<?= $kp->id ?>" <?= $kp->id == $data["tujuan"] ? "selected" : "" ?>><?= $kp->nama ?></option>
          <?php } ?>
        </select>
      </div>
      <!--<div class="form-group">-->
      <!--  <b>Nama penerima</b>-->
      <!--  <input type="text" value="<?= $data["nama_penerima"] ?>" class="form-control" required name="nama_penerima">-->
      <!--</div>-->
      <!--<div class="form-group">-->
      <!--  <b>Nomor HP/WA penerima</b>-->
      <!--  <input type="tel" value="<?= $data["nohp_penerima"] ?>" class="form-control" required name="nohp_penerima">-->
      <!--</div>-->
      <!--<div class="form-group">-->
      <!--  <b>Alamat penerima (kalau ada)</b>-->
      <!--  <input type="text" class="form-control" value="<?= $data["alamat_penerima"] ?>" name="alamat_penerima">-->
      <!--</div>-->
    </div>
    <!-- <div class="col-md-12">
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <b>Harga (Rp)</b>
            <input type="text" id="rupiah" name="harga" min="0" value="<?= number_format($data["harga"],0,'.','.') ?>" minlength="3" required="" class="form-control">
          </div>
        </div>
      </div>
    </div> -->
    <div class="col-md-6">
      <div class="form-group">
        <b>Catatan Penerima</b>
        <textarea class="form-control" rows="4" name="catatan_penerimaan"><?= $data["catatan_penerimaan"] ?></textarea>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <b>Catatan Penyerahan</b>
        <textarea class="form-control" rows="4" name="catatan_penyerahan"><?= $data["catatan_penyerahan"] ?></textarea>
      </div>
    </div>
  </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-12">
      <button class="btn btn-danger" type="button" onclick="kembali()"><i class="fa fa-arrow-left"></i> Kembali</button>
      <button class="btn btn-info" type="submit"><i class="fa fa-save"></i> Simpan</button>
    </div>
  </div>
</form>

<script>
  $('#id_kapal2').select2({
    placeholder: "Pilih Kapal"
  });
  
  
  
    $('#id_voyage').select2({
        placeholder: "Pilih Voyage"
    });
    $('#id_ekspedisi2').select2({
        placeholder: "Pilih Ekspedisi"
    });
    $('#status2').select2({
        placeholder: "Pilih Status"
    });
    $('#muatan2').select2({
        placeholder: "Pilih Status Muatan"
    });
    $('#service2').select2({
        placeholder: "Pilih Service"
    });
    $('#dari2').select2({
        placeholder: "Pilih Wilayah Asal Pengiriman"
    });
    $('#tujuan2').select2({
        placeholder: "Pilih Wilayah Tujuan Pengiriman"
    });
    $('#id_kategori').select2({
        placeholder: "Pilih Kategori Kendaraan"
    });
    $('#filter_kategori2').select2({
        placeholder: "Pilih Filter Kategori Kendaraan"
    });
  
    function get_kategori(id_filter){
    $.ajax({
      method : 'GET',
      url : '<?= base_url('admin/stpk/get_kategori') ?>/'+id_filter,
      success : function(result){
        $("#id_kategori").html(result);
      }
    });
  }
  
    function get_kapal(id_filter){
    $.ajax({
      method : 'GET',
      url : '<?= base_url('admin/stpk/get_kapal') ?>/'+id_filter,
      success : function(result){
        $("#id_kapal").html(result);
      }
    });
  }
  
  function get_voyage(id_filter){
    $.ajax({
      method : 'GET',
      url : '<?= base_url('admin/stpk/get_voyage') ?>/'+id_filter,
      success : function(result){
        $("#id_voyage").html(result);
      }
    });
  }
  
  $("#form-edit").on("submit", function(e) {
      e.preventDefault();
      var id_kapal      = $("#id_kapal2").find(':selected').attr('value');
      var id_voyage     = $("#id_voyage").find(':selected').attr('value');
      var id_kategori   = $("#id_kategori").find(':selected').attr('value');
      var tujuan        = $("#tujuan2").find(':selected').attr('value');
      var dari          = $("#dari2").find(':selected').attr('value');
      
      if(id_kapal == ""){
        Swal.fire("Peringatan", "Kapal Tidak Boleh Kosong", "warning");
        return false;
      }
      if(id_voyage == ""){
        Swal.fire("Peringatan","Voyage Tidak Boleh Kosong", "warning");
        return false;
      }
      if(id_kategori == ""){
        Swal.fire("Peringatan","Katgori Tidak Boleh Kosong", "warning");
        return false;
      }
      if(dari == ""){
        Swal.fire("Peringatan","Wilayah Asal Pengiriman Tidak Boleh Kosong", "warning");
        return false;
      }
      if(tujuan == ""){
        Swal.fire("Peringatan","Wilayah Tujuan Pengiriman Tidak Boleh Kosong", "warning");
        return false;
      }
      
      $.ajax({
        method: "POST",
        data: new FormData(this),
        url: "<?= base_url() ?>admin/stpk/edit_stpk2",
        dataType: "json",
        processData: false,
        contentType: false,
        error: function(a, b) {
          alert("error");
        },
        success: function(result) {
          if (result.status) {
            kembali();
            Swal.fire("Berhasil", result.message, "success");
            $("#mTable").DataTable().ajax.reload();
          }
        }
      })
    });
</script>