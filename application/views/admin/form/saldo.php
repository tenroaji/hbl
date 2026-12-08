<form action="" method="post" id="form">
	<input type="hidden" name="id" value="<?= $id ?>">
	<input type="hidden" name="action" value="<?= $action ?>">
      <div class="form-group ">
          <label>Nama Akun</label>
          <select class='form-control' name='id_akun'   id='id_akun'>
		  
          </select>
    </div>      
      
	<div class="form-group">
		Saldo
		<input type="number" class="form-control" required="" step=".01" value="<?= $saldo ?>" name="saldo">
	</div>
	<div class="form-group">
		Tanggal
		<input type="date" class="form-control" required="" value="<?= $tanggal ?>" name="tanggal">
	</div>

	<button class="btn btn-primary" type="submit">SIMPAN</button>
	<button class="btn btn-danger" data-dismiss="modal" type="button">BATAL</button>
</form>

<script>

$(document).ready(function() {
    get_akun();
  });

  $('#id_akun').select2({
    placeholder:"Klik Dan Pilih"
  });


  function get_akun(){
    $.ajax({
      method : 'GET',
      url : '<?= base_url('admin/keuangan/saldo/get_akun') ?>',
      success : function(result){
        $("#id_akun").html(result);
      }
    })
  }
  
  
	$("#form").on("submit",function(e){
		e.preventDefault();
		$.ajax({
			method : "POST",
			url : "<?= base_url('admin/keuangan/saldo/simpan') ?>",
			data : new FormData(this),
			contentType : false,
			processData : false,
			dataType : "json",
			error : function(a,b){alert('error');},
			success : function(result){
				if (result.status){
					Swal.fire({
						html: '<h4>'+result.msg+'</h4>',
						icon: 'success'
					});
					$("#mTable").DataTable().ajax.reload();
					$("#myModal").modal("hide");
				} else {
					Swal.fire({
						html: '<h4>'+result.msg+'</h4>',
						icon: 'warning'
					});
				}
			}
		});
	})
</script>