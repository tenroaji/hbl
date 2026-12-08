<!DOCTYPE html>
<html id="beranda">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= $title ?></title>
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
    <link href="https://fonts.googleapis.com/css2?family=Staatliches&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/owlc/owl.carousel.min.css">

    <style>
        @media (max-width: 576px) {
            .gambar {
                display: none;
            }
        }

        @media (max-width: 992px) {
            .gambar {
                display: none;
            }
        }

        .bg-prime {
            background-color: #006cb7;
        }

        .ft {
            font-family: 'Staatliches', cursive;
        }

        nav.navbar.navbar-expand-lg {
            box-shadow: 0 0px 10px 0px rgba(0, 0, 0, .3);
        }

        .laptop {
            display: none;
        }

        .hp {
            display: block;
        }

        .center-data {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .card-x {
            margin-top: 50px;
            position: relative;
            padding: 15px;
            border-radius: 8px;
            background-color: #fff;
        }

        .card-x p {
            line-height: normal;
            color: #353535;

        }

        .card-x .img-testimoni {
            margin-top: -50px;
            margin-bottom: 10px;
            border: 4px solid #fff;
            width: 80px;
            height: 80px;
            background-size: cover;
            border-radius: 50px;
        }

        .title-data {
            letter-spacing: 0.8px;
            color: #2a2a2a;
        }

        .title-data:after {
            content: "";
            height: 3px;
            width: 100px;
            background-color: #006cb7;
            position: absolute;
            bottom: 0;
            left: 8px;
        }

        .bku.title-data:after {
            background-color: #fdc300;
        }

        .offers-content {
            border-radius: 5px;
            position: relative;
            height: 100%;
            padding-left: 15px;
            padding-top: 20px;
            padding-bottom: 10px;
            padding-right: 15px;
            border: 1px solid #006cb755;
        }

        /*.offers-content img {*/
        /*    position: absolute;*/
        /*    left: 20px;*/
        /*    top: 20px;*/
        /*}*/

        .offers-content h3 {
            font-size: 18px;
            font-family: 'Raleway', sans-serif;
            font-weight: 700;
            color: #2a2a2a;
            position: relative;
            text-transform: uppercase;
            padding-bottom: 10px;
        }

        .offers-content p {
            font-size: 14px;
            color: #777777;
        }

        .offers-content h3::after {
            width: 30px;
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 3px;
            display: inline-block;
            background-color: #fdc300;
        }

        .atas-kanan {
            position: absolute;
            top: 0;
            right: 0;
        }

        .bg-dark {
            background-color: #2d3741;
        }

        .features-block {
            width: 50%;
            float: left;
            box-sizing: border-box;
            background-color: #2d3741;
            position: relative;
            padding-left: 10.6%;
            z-index: 1;
        }

        .features-block::before {
            content: "";
            position: absolute;
            width: 130px;
            height: 100%;
            bottom: 0;
            top: 0;
            left: auto;
            background-color: #2d3741;
            right: -60px;
            transform: skewX(9deg);
            z-index: -1;
        }

        .c-prime {
            color: #006cb7 !important;
        }

        .box-data {
            padding-left: 50px;
            position: relative;
            color: #ffffffdd;
            margin-bottom: 20px;
        }

        .box-data .img {
            border: 2px solid #ffffff99;
            padding: 7px;
            width: 40px;
            height: 40px;
            position: absolute;
            left: 0;
            top: 0;
        }

        .bg-prime-2 {
            background-color: #005d9d;
        }

        @media only screen and (min-width: 992px) {
            .laptop {
                display: block;
            }

            .hp {
                display: none;
            }

            .features-block::before {
                transform: skewX(8deg);
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg fixed-top navbar-dark bg-prime">
        <div class="container">
            <a class="navbar-brand" href="#" style="display: flex;">
                <div style="
                width: 70px;
                height: 60px;
                display: inline-block;
                filter: brightness(0) invert(1);
                background-size: cover;
                display:inline-block;
                background-position: 0px center;
                background-image: url(<?= base_url('assets/images/banner.png') ?>);
            "></div>
                <div style="height:60px">
                    <h4 class="pt-3 pl-3 mb-0 ft">Harapan Baru Line</h4>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse ft" id="navbarSupportedContent">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link page-scroll" href="#beranda">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link page-scroll" href="#tentang">Tentang kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link page-scroll" href="#layanan">Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link page-scroll" href="#testimoni">Testimoni</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link page-scroll" href="#hub-kami">Hubungi Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link page-scroll" style="
                            background-color: #fff;
                            border-radius: 5px;
                            color: #006cb7;
                        " href="<?= base_url("sign_in") ?>">Login Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="content-nav mb-2"></div>

    <div class="owl-carousel owl-theme slider">
        <div class="item">
            <img src="<?= base_url("assets/images/Headers_1.jpg") ?>">
        </div>
        <div class="item">
            <img src="<?= base_url("assets/images/Headers_2.jpg") ?>">
        </div>
        <div class="item">
            <img src="<?= base_url("assets/images/Headers_3.jpg") ?>">
        </div>
        <div class="item">
            <img src="<?= base_url("assets/images/Headers_4.jpg") ?>">
        </div>
    </div>

    <section class="pt-4 pb-4 pt-lg-5 pb-lg-5" style="background-color: #f8f8f8;margin-top:-20px;" id="tentang">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-4">
                    <h4 class="ft hp"> PT Harapan baru line</h4>
                    <img src="<?= base_url("assets/images/kapalduta1.jpeg") ?>"
                        style="border-radius:8px;box-shadow: 0 5px 10px -4px rgba(0,0,0,.3);" width="100%;">
                </div>
                <div class="col-lg-7 pt-2 center-data">
                    <h4 class="ft laptop"> PT Harapan baru line</h4>
                    <p style="line-height: normal;font-size:14px;text-align:justify;">Berkomitmen untuk merubah sistem
                        yang ada dengan menawarkan sebuah perusahaan jasa logistic dengan konsep berbeda dengan kesiapan
                        tenaga analisis tehnis yang ramah berpengalaman dibidangnya. Dengan pola management yang
                        terbuka, memungkinkan untuk menganalisa estimasi biaya, estimasi pengiriman, pemilihan sarana
                        yang di inginkan, memberi beberapa opsi rute serta tehnis pengiriman Cargo agar tetap terjaga
                        sampai ketujuan.
                </div>
            </div>
        </div>
    </section>
    <section class="pt-4 pb-4 pt-lg-5 pb-lg-5" style="position: relative;" id="layanan">
        <img src="<?= base_url("assets/images/d3.png") ?>" width="65%" class="atas-kanan">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-11">
                    <h2 class="ft title-data">Layanan Pengiriman</h2>
                </div>
                <div class="col-lg-11 pt-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="offers-content">
                                <div class="row">
                                    <div class="col-md-3 gambar">
                                        <img src="https://harapanbaruline.id/assets/images/icon-motor.png" width='100px'
                                            height='auto' alt="icons">
                                    </div>
                                    <div class="col-md-9">
                                        <h3>Sepeda motor</h3>
                                        <p>Truck motor(From warehouse Factory to ware house destination), Break bulk
                                            didalam kapal ro-ro, Full container (Dalam pengiriman sepeda motor ke
                                            masing-masing daerah kami menggunakan SOP masing-masing ATPM)</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="offers-content">
                                <div class="row">
                                    <div class="col-md-3 gambar">
                                        <img src="https://harapanbaruline.id/assets/images/icon_mobil.png" width='100px'
                                            height='auto' alt="icons">
                                    </div>
                                    <div class="col-md-9">
                                        <h3>Mobil</h3>
                                        <p>Kapal roro (Dalam pengiriman kendaraan roda empat atau lebih kami memakai SOP
                                            masing-masing ATPM)</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="offers-content">
                                <div class="row">
                                    <div class="col-md-3 gambar">
                                        <img src="https://harapanbaruline.id/assets/images/icon-cargo.png" width='100px'
                                            height='auto' alt="icons">
                                    </div>
                                    <div class="col-md-9">
                                        <h3>Cargo</h3>
                                        <p>Kapal roro(Kami menerima pengiriman cargo baik jumlah besar maupun kecil
                                            sesuai dengan standar packing yang baik dan berkualitas)</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="offers-content">
                                <div class="row">
                                    <div class="col-md-3 gambar">
                                        <img src="https://harapanbaruline.id/assets/images/icon-alat-berat.jpg"
                                            width='100px' height='auto' alt="icons">
                                    </div>
                                    <div class="col-md-9">
                                        <h3>Alat berat</h3>
                                        <p>Kapal roro(Kami melayani pengiriman alat berat dari ukuran 2t-45t)</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>
    <section class="pt-4 pb-5 bg-dark">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-11">
                    <h3 class="ft title-data bku" style="color: #fff;">Client DAN PARTNER</h3>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-11 pt-3">
                    <div style="background-color: #fff;border-radius:5px;" class="p-3">
                        <img src="<?= base_url("assets/images/s1.jpg") ?>" height="50px" style="margin-right:15px;">
                        <img src="<?= base_url("assets/images/s2.jpg") ?>" height="50px" style="margin-right:15px;">
                        <img src="<?= base_url("assets/images/s3.png") ?>" height="50px" style="margin-right:15px;">
                        <img src="<?= base_url("assets/images/s4.jpg") ?>" height="50px" style="margin-right:15px;">
                        <img src="<?= base_url("assets/images/s5.jpg") ?>" height="50px" style="margin-right:15px;">
                        <img src="<?= base_url("assets/images/s6.jpg") ?>" height="50px" style="margin-right:15px;">
                        <img src="<?= base_url("assets/images/s7.jpg") ?>" height="50px" style="margin-right:15px;">
                        <img src="<?= base_url("assets/images/s8.jpg") ?>" height="50px" style="margin-right:15px;">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="pt-4 pb-4 pt-lg-5 pb-lg-5" style="position: relative;background-color:#f5f5f5;" id="testimoni">
        <img src="<?= base_url("assets/images/d3.png") ?>" width="65%" class="atas-kanan">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-11">
                    <h3 class="ft title-data">Testimoni</h3>
                </div>
            </div>
            <div class="row justify-content-center mt-3">
                <div class="col-lg-11">
                    <div class="owl-carousel owl-theme testimoni-owl">
                        <div class="item">
                            <div class="card-x">
                                <div class="img-testimoni"
                                    style="background-image: url(<?= base_url("assets/images/Testimoni_1.jpg") ?>);">
                                </div>
                                <p>Pengiriman kendaraan tidak pernah ada kendala sejak 3 tahun berkerjasama dengan
                                    Harapan Baru Line. Terima kasih</p>
                                <p class="c-prime">Fadli Hanafi</p>
                            </div>
                        </div>
                        <div class="item">
                            <div class="card-x">
                                <div class="img-testimoni"
                                    style="background-image: url(<?= base_url("assets/images/Testimoni_2.jpg") ?>);">
                                </div>
                                <p>Penjualan kendaraan ke daerah Sulawesi semakin lancar sejak pengirimannya ditangani
                                    oleh Harapan Baru Line. Cepat dan harga terjangkau</p>
                                <p class="c-prime">Iqbal Maulana</p>
                            </div>
                        </div>
                        <div class="item">
                            <div class="card-x">
                                <div class="img-testimoni"
                                    style="background-image: url(<?= base_url("assets/images/Testimoni_3.jpg") ?>);">
                                </div>
                                <p>Sebelumnya pengiriman alat berat ke luar pulau jawa sering mengalami keterlambatan,
                                    namun setelah bekerjasama dengan Harapan Baru Line pengiriman menjadi lebih tepat
                                    waktu</p>
                                <p class="c-prime">Hao Tien</p>
                            </div>
                        </div>
                        <div class="item">
                            <div class="card-x">
                                <div class="img-testimoni"
                                    style="background-image: url(<?= base_url("assets/images/Testimoni_4.jpg") ?>);">
                                </div>
                                <p>Sejauh ini, kendaraan dan cargo yang dikirim selalu aman dan tepat waktu, itu juga
                                    sangat terlihat dari perusahaan ini karena memiliki aplikasi pendataan unit
                                    pengiriman yang tervalidasi dengan baik yang berbasis pada sistem informasi.</p>
                                <p class="c-prime">Iwa Muhammad</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="hub-kami">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6 bg-prime">
                    <div class="row pt-4 pb-4 justify-content-center">
                        <div class="col-lg-10">
                            <h3 class="ft mb-4" style="color: #fff;">Hubungi Kami</h3>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="box-data">
                                        <i class="fa fa-phone img" style="font-size: 23px;"></i>
                                        <p class="mb-0 mt-0">TELEPON</p>
                                        <h5>(021) 22497461</h5>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="box-data">
                                        <i class="fa fa-phone img" style="font-size: 23px;"></i>
                                        <p class="mb-0">WhatsApp (JAKARTA & BALIKPAPAN)</p>
                                        <h5><a href="https://api.whatsapp.com/send?phone=628111551981"
                                                style='color:white'> 08111551981 (Bp. ADE)</h5></a>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="box-data">
                                        <i class="fa fa-phone img" style="font-size: 23px;"></i>
                                        <p class="mb-0">WhatsApp (MAKASSAR)</p>
                                        <h5><a href="https://api.whatsapp.com/send?phone=6281288116610"
                                                style='color:white'> 081288116610 (Bp. ASHARY T)</h5></a>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="box-data">
                                        <i class="fa fa-envelope img" style="font-size: 23px;"></i>
                                        <p class="mb-0">EMAIL</p>
                                        <h5>harapanbaruhbl@gmail.com</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="box-data">
                                        <i class="fa fa-map img" style="font-size: 21px;"></i>
                                        <p class="mb-0">HEAD OFFICE</p>
                                        <p>Ruko Enggano Megah, Blok 7S,7T Jl. Enggano Raya Tg Priok - Jakarta Utara</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row pt-4 pb-4 justify-content-center">
                        <div class="col-lg-10">
                            <h3 class="ft mb-4">Lokasi</h3>
                            <iframe onload="iFrameHeight(this)" id="blockrandom-115" name=""
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.6779854544325!2d106.89328121399113!3d-6.173849195530251!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f520aed63795%3A0xd18f4ce7a8259dbb!2sKirana%20Boutique%20Office!5e0!3m2!1sid!2sid!4v1575688395254!5m2!1sid!2sid"
                                width="100%" height="150" scrolling="auto" frameborder="1" title="Googlemap"
                                class="wrapper">No iframes</iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="p-4 mt-5 mt-md-0 bg-dark text-center" style="color: #ffffff66;">
        &copy; 2019 PT. Harapan Baru Line
    </div>






    <!-- jQuery -->
    <script src="<?= base_url('assets/') ?>plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="<?= base_url('assets/') ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="<?= base_url('assets/') ?>dist/js/adminlte.min.js"></script>
    <!-- Sweetalert2 -->
    <script src="<?= base_url('assets/') ?>plugins/sweetalert2/sweetalert2.min.js"></script>
    <!-- Owl Carrousel 2 -->
    <script src="<?= base_url('assets/') ?>plugins/owlc/owl.carousel.min.js"></script>
    <script>
        $(".content-nav").height($(".navbar").height() + "px");

        $('.slider').owlCarousel({
            loop: true,
            margin: 10,
            nav: false,
            items: 1
        })

        $('.testimoni-owl').owlCarousel({
            loop: true,
            margin: 10,
            nav: true,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 3
                },
            }
        });

        $(".page-scroll").on("click", function (e) {
            var tujuan = $(this).attr("href");
            $("html").animate({
                scrollTop: $(tujuan).offset().top - 80
            });
            $("#navbarSupportedContent").removeClass("show");
        });
    </script>

</body>

</html>