<form action="" method="post" id="form">
	<input type="hidden" name="id" value="<?= $id ?>">
	<input type="hidden" name="action" value="<?= $action ?>">
      <div class="form-group ">
          <label>Level 1</label>
          <select class='form-control' name='level1' onchange='get_level2(this.value)' id='level1'>
            <option value='0'>Parent</option>
          </select>
    </div>      
    
    <div class="form-group ">
          <label>Level 2</label>
          <select class='form-control' name='level2' id='level2'>
            <option value='0'>Parent</option>
          </select>
    </div>     
	<div class="form-group">
		Nomor
		<input type="number" class="form-control" required="" value="<?= $nomor ?>" name="nomor">
	</div>
	<div class="form-group">
		Nama Akun
		<input type="text" class="form-control" required="" value="<?= $nama ?>" name="nama">
	</div>

	<button class="btn btn-primary" type="submit">SIMPAN</button>
	<button class="btn btn-danger" data-dismiss="modal" type="button">BATAL</button>
</form>

<script>
 $(document).ready(function() {
    get_level1();
  });

  $('#level1').select2({
    placeholder:"Klik Dan Pilih"
  });
  $('#level2').select2({
    placeholder:"Klik Dan Pilih"
  });


  function get_level1(){
    $.ajax({
      method : 'GET',
      url : '<?= base_url('admin/keuangan/akun/get_level1') ?>',
      success : function(result){
        $("#level1").html(result);
      }
    })
  }
  
  
    function get_level2(level1){
    $.ajax({
      method : 'GET',
      url : '<?= base_url('admin/keuangan/akun/get_level2') ?>/'+level1,
      success : function(result){
        $("#level2").html(result);
      }
    })
  }

	$("#form").on("submit",function(e){
		e.preventDefault();
		$.ajax({
			method : "POST",
			url : "<?= base_url('admin/keuangan/akun/save') ?>",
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