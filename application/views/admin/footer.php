
<div class="modal2"><!-- Place at bottom of page --></div>

<!-- jQuery -->
<script src="<?= base_url("assets/") ?>plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="<?= base_url("assets/") ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- overlayScrollbars -->
<script src="<?= base_url("assets/") ?>plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="<?= base_url("assets/") ?>dist/js/adminlte.js"></script>
<!-- Sweetalert2 -->
<script src="<?= base_url('assets/') ?>plugins/sweetalert2/sweetalert2.min.js"></script>
<script src="<?= base_url('assets/') ?>plugins/toastr/toastr.min.js"></script>
<!-- DataTables -->
<script src="<?= base_url("assets/") ?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?= base_url("assets/") ?>plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<!-- Select2 -->
<script src="<?= base_url("assets/") ?>plugins/select2/js/select2.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<script>
  function applyDarkModeUI(isDark) {
    var htmlEl = document.documentElement;
    var bodyEl = document.body;
    var navEl  = document.getElementById("mainNavbar");
    var iconEl = document.getElementById("darkModeIcon");
    var textEl = document.getElementById("darkModeText");
    var btnEl  = document.getElementById("darkModeToggle");

    if (isDark) {
      htmlEl.classList.add("dark-mode");
      if (bodyEl) bodyEl.classList.add("dark-mode");
      if (navEl) {
        navEl.classList.remove("navbar-white", "navbar-light");
        navEl.classList.add("navbar-dark");
      }
      if (iconEl) {
        iconEl.classList.remove("fa-moon");
        iconEl.classList.add("fa-sun", "text-warning");
      }
      if (textEl) textEl.textContent = "Mode Terang";
      if (btnEl) btnEl.setAttribute("title", "Mode Terang");
    } else {
      htmlEl.classList.remove("dark-mode");
      if (bodyEl) bodyEl.classList.remove("dark-mode");
      if (navEl) {
        navEl.classList.remove("navbar-dark");
        navEl.classList.add("navbar-white", "navbar-light");
      }
      if (iconEl) {
        iconEl.classList.remove("fa-sun", "text-warning");
        iconEl.classList.add("fa-moon");
      }
      if (textEl) textEl.textContent = "Mode Gelap";
      if (btnEl) btnEl.setAttribute("title", "Mode Gelap");
    }
  }

  (function initDarkMode() {
    var isDark = false;
    try {
      isDark = localStorage.getItem("darkMode") === "1";
    } catch (e) {}
    applyDarkModeUI(isDark);

    var toggleBtn = document.getElementById("darkModeToggle");
    if (toggleBtn) {
      toggleBtn.addEventListener("click", function(e) {
        e.preventDefault();
        var nextDark = !document.documentElement.classList.contains("dark-mode");
        try {
          localStorage.setItem("darkMode", nextDark ? "1" : "0");
        } catch (err) {}
        applyDarkModeUI(nextDark);
      });
    }
  })();

	$body = $("body");
  $(document).on({
      ajaxStart: function() { $body.addClass("loading");    },
       ajaxStop: function() { $body.removeClass("loading"); }    
  });

  
	const Toast = Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 3000
    });

	function formatRupiah(angka, prefix){
			angka = angka+'';
			var number_string = angka.replace(/[^,\d]/g, '').toString(),
			split   		= number_string.split(','),
			sisa     		= split[0].length % 3,
			rupiah     		= split[0].substr(0, sisa),
			ribuan     		= split[0].substr(sisa).match(/\d{3}/gi);
 
			// tambahkan titik jika yang di input sudah menjadi angka ribuan
			if(ribuan){
				separator = sisa ? '.' : '';
				rupiah += separator + ribuan.join('.');
			}
 
			rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
			return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
		}

	$(".select2").select2();

	$("#signout").on("click",function(e){
		e.preventDefault();
		Swal.fire({
		  html: '<h4>Anda yakin ingin Sign-out?</h4>',
		  icon: 'warning',
		  showCancelButton: true,
		  confirmButtonColor: '#3085d6',
		  cancelButtonColor: '#d33',
		  confirmButtonText: 'Iya',
		  cancelButtonText: 'Tidak'
		}).then((result) => {
		  if (result.value) {
		  	document.location.href = '<?= base_url('sign_out') ?>'
		  }
		})
	});

	async function http(method,url,data = {}){
		return await new Promise(function(resolve){
			let ajaxData = {
				method,url,data,
				dataType : "json",
				error : function(a,b){alert("error")},
				success : function(result){
					resolve(result);
				}
			};
			if (data == null){
				delete ajaxData["data"];
			}
			$.ajax(ajaxData);
		});
	}

	function realupdate(table,field,value,where,key,id_table){
		$.ajax({
			method : "POST",
	  		url : '<?= base_url('admin/dashboard/realupdate') ?>',
	  		data : {table,field,value,where,key},
	  		dataType : "json",
	  		error : function(){alert(error)},
	  		success : function(result){
	  			if (result.status){
	  				$(id_table).DataTable().ajax.reload();
	  			}
	  		}
		})
	}

	function hapus(table,field,value,id_table = ''){
		Swal.fire({
		  html: '<h4>Anda yakin ingin menghapus data yang dipilih</h4>',
		  icon: 'warning',
		  showCancelButton: true,
		  confirmButtonColor: '#3085d6',
		  cancelButtonColor: '#d33',
		  confirmButtonText: 'Iya',
		  cancelButtonText: 'Tidak'
		}).then((result) => {
		  if (result.value) {
		  	$.ajax({
		  		method : "POST",
		  		url : '<?= base_url('admin/dashboard/hapus') ?>',
		  		data : {table,field,value},
		  		dataType : "json",
		  		error : function(a,b){alert("error")},
		  		success : function(result){
		  			if (result.status){
		  				if (id_table != ''){
		  					Swal.fire({
			  					icon : "success",
			  					html : "<h4>"+result.msg+"</h4>"
			  				});
			  				$(id_table).DataTable().ajax.reload();  					
		  				} else {
		  					Swal.fire({
			  					icon : "success",
			  					html : "<h4>"+result.msg+"</h4>"
			  				}).then((result) => {
							  document.location.href = '';
							});
		  				}
		  			}
		  		}
		  	})
		  }
		})
	}

	function fileChange(e,id_input,id_gbr = '') { 
	 document.getElementById(id_input).value = '';

	 for (var i = 0; i < e.files.length; i++) { 
	 
	  var file = e.files[i];

	  if (file.type == "image/jpeg" || file.type == "image/png") {

	     var reader = new FileReader();  
	     reader.onload = function(readerEvent) {

	      var image = new Image();
	      image.onload = function(imageEvent) { 

	       var max_size = 1000;
	       var w = image.width;
	       var h = image.height;
	       if(w>max_size || h>max_size){
	        if (w > h) {  if (w > max_size) { h*=max_size/w; w=max_size; }
	        } else     {  if (h > max_size) { w*=max_size/h; h=max_size; } } 
	       } 
	       
	       
	       var canvas = document.createElement('canvas');
	       canvas.width = w;
	       canvas.height = h;
	       canvas.getContext('2d').drawImage(image, 0, 0, w, h);
	       if (file.type == "image/jpeg") {
	        var dataURL = canvas.toDataURL("image/jpeg", 1.0);
	       } else {
	        var dataURL = canvas.toDataURL("image/png");    
	       }
	       document.getElementById(id_input).value += dataURL + '|';
	       if (id_gbr != ''){
	       		$("#"+id_gbr).attr("src",dataURL);
	       }
	      }
	      image.src = readerEvent.target.result;
	     }
	     reader.readAsDataURL(file);
	  } else {
	     Swal.fire("Error file","Please only select images in JPG- or PNG-format.","error");
	     $(e).val("");
	     return false;
	  }
	 }
	}
</script>