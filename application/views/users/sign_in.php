<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= $title ?> | Sign In</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Sweetalert -->
  <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/sweetalert2/sweetalert2.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= base_url('assets/') ?>dist/css/adminlte.min.css">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
  <style>
    
    .modal2 {
        display:    none;
        position:   fixed;
        z-index:    9999;
        top:        0;
        left:       0;
        height:     100%;
        width:      100%;
        background: rgba( 255, 255, 255, .8 ) 
                    url('<?=base_url();?>assets/images/loading.gif') 
                    50% 50% 
                    no-repeat;
    }

    /* When the body has the loading class, we turn
       the scrollbar off with overflow:hidden */
    body.loading {
        overflow: hidden;   
    }

    /* Anytime the body has the loading class, our
       modal element will be visible */
    body.loading .modal2 {
        display: block;
    }  

  </style>

</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <a href="<?= base_url() ?>">
        <div style="
          width: 100px;
          height: 90px;
          display: inline-block;
          background-size: cover;
          background-position: 0px center;
          background-image: url(<?= base_url('assets/images/banner.png') ?>);
        "></div> <br>
        <?= $title ?>
    </a>
  </div>
  <!-- /.login-logo -->
  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Silahkan masukkan username dan password anda</p>


        <div class="input-group mb-3">
          <input type="text" id="username" class="form-control" placeholder="Username">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" id="password" class="form-control" placeholder="Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <button class="btn btn-primary btn-block" id="btn">Sign in</button>

    </div>
    <!-- /.login-card-body -->
  </div>
</div>
<!-- /.login-box -->

<div class="modal2"><!-- Place at bottom of page --></div>

<!-- jQuery -->
<script src="<?= base_url('assets/') ?>plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="<?= base_url('assets/') ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="<?= base_url('assets/') ?>dist/js/adminlte.min.js"></script>
<!-- Sweetalert2 -->
<script src="<?= base_url('assets/') ?>plugins/sweetalert2/sweetalert2.min.js"></script>

<script>

  $body = $("body");
  $(document).on({
      ajaxStart: function() { $body.addClass("loading");    },
       ajaxStop: function() { $body.removeClass("loading"); }    
  });
    
    $("#btn").on("click",async function(){
      const username = $("#username").val();
      const password = $("#password").val();

      if ( !(username && password) ){
        Swal.fire("Sign-in gagal","Maaf, Terdapat inputan yang kosong","warning");
        return;
      }

      $(this).attr("disabled","");
      const cek1 = await new Promise(function(resolve){
        $.ajax({
          method : "POST",
          url : "<?= base_url('api/users/sign_in') ?>",
          data : {username,password},
          dataType : "json",
          error : function(a,b){
            alert("error");
            resolve({status:false,message:"Coba lagi nanti"});
          },
          success : function(result){
            resolve(result);
          }
        });
      });

      if (cek1["status"]){
        const token = cek1["data"]["token"];
        const nama = cek1["data"]["nama"];
        $.ajax({
          method : "POST",
          url : "<?= base_url('user/set_token') ?>",
          data : {token,nama},
          dataType : "json",
          error : function(a,b){alert("error")},
          success : function(result){
            if (result.status){
              window.location.href = '<?= base_url("admin/dashboard/") ?>';
            }
          }
        });
      } else {
        Swal.fire("Sign-in gagal",cek1["message"],"warning");
      }

      $(this).removeAttr("disabled");
    });

</script>
</body>
</html>



