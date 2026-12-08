<!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-info">

    <?php if ($otoritas == "Admin") { ?>
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
      <img src="<?= base_url("assets/") ?>dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3"
           style="opacity: .8">
      <span class="brand-text font-weight-light">
        <?php 
          echo $otoritas ." ";
          $d_title = explode(' ', $title);
          if (count($d_title) > 0){
            $title = "";
            foreach ($d_title as $d) {
               $title .= substr($d, 0,1);
            }
            echo "<b>$title</b>";
          } else {
            echo $d_title[0];
          }
        ?>    
      </span>
    </a>
    <?php } ?>

    <!-- Sidebar -->
    <div class="sidebar">
      <?php if ($otoritas != "Admin") { ?>
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
          <div class="image">
            <img src="<?= base_url("assets/") ?>dist/img/user2-160x160.jpg" class="img-circle elevation-2">
          </div>
          <div class="info">
            <a href="#" class="d-block"><?= $this->session->userdata('nama'); ?></a>
          </div>
        </div>
      <?php } ?>


      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

          <?php if ($otoritas == "Admin" || $otoritas == "Resepsionis" || $otoritas == "Owner" || $otoritas == "Quality Control" || $otoritas == "Tally" || $otoritas == "Keuangan" || $otoritas == "Marketing" || $otoritas == "administrasi") { ?>
          <li class="nav-item">
            <a href="<?= base_url("admin/dashboard") ?>" class="nav-link <?= $menu == 'Dashboard' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i> <p>Dashboard</p>
            </a>
          </li>
          <?php } ?>

          <!-- <li class="nav-item">
            <a href="<?= base_url("admin/pengiriman") ?>" class="nav-link <?= $menu == 'Pengiriman Kargos' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-box"></i> <p>Pengiriman Kargos</p>
            </a>
          </li> -->
           <?php if ($otoritas == "Admin" || $otoritas == "Resepsionis") { ?>
          <li class="nav-item">
            <a href="<?= base_url("admin/kodeqr") ?>" class="nav-link <?= $menu == 'Kode QR' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-qrcode"></i> <p>Kode QR</p>
            </a>
          </li>
        <?php } ?>
         <?php if ($otoritas == "Admin" || $otoritas == "Resepsionis") { ?>
          <li class="nav-item">
            <a href="<?= base_url("admin/voyage") ?>" class="nav-link <?= $menu == 'Voyage' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-list-alt"></i> <p>Voyage</p>
            </a>
          </li>
        <?php } ?>
          <?php if ($otoritas == "Admin" || $otoritas == "Resepsionis") { ?>
          <li class="nav-item">
            <a href="<?= base_url("admin/stpk") ?>" class="nav-link <?= $menu == 'Pengiriman Kendaraan' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-shipping-fast"></i> <p>Pengiriman Kendaraan</p>
            </a>
          </li>
        <?php } ?>

        <?php if ($otoritas == "Admin" || $otoritas == "Resepsionis") { ?>
          <li class="nav-item">
            <a href="<?= base_url("admin/realisasi_harga") ?>" class="nav-link <?= $menu == 'Realisasi Harga' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-credit-card"></i> <p>Realisasi Harga</p>
            </a>
          </li>
        <?php } ?>
        <?php if ($otoritas == "Admin" || $otoritas == "Resepsionis") { ?>
          <li class="nav-item">
            <a href="<?= base_url("admin/invoice") ?>" class="nav-link <?= $menu == 'Invoice' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-file-invoice"></i> <p>Invoice</p>
            </a>
          </li>
        <?php } ?>
        <?php if ($otoritas == "Admin" || $otoritas == "Resepsionis" || $otoritas == "Owner") { ?>
          <li class="nav-item">
            <a href="<?= base_url("admin/penumpukan") ?>" class="nav-link <?= $menu == 'Penumpukan' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-box-open"></i> <p>Penumpukan</p>
            </a>
          </li>
        <?php } ?>
        <?php if ($otoritas == "Admin" || $otoritas == "Quality Control") { ?>
          <li class="nav-item">
            <a href="<?= base_url("admin/qc") ?>" class="nav-link <?= $menu == 'Quality Control' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-user-circle"></i> <p>Quality Control</p>
            </a>
          </li>
        <!-- <?php } ?>
          <?php if ($otoritas == "Admin" || $otoritas == "Tally") { ?>
          <li class="nav-item">
            <a href="<?= base_url("admin/tally") ?>" class="nav-link <?= $menu == 'Tally' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-user"></i> <p>Tally</p>
            </a>
          </li>
        <?php } ?> -->
          <?php if ($otoritas == "Admin" || $otoritas == "Resepsionis" || $otoritas == "Owner") { ?>
           <li class="nav-item has-treeview <?= $menu == 'Report' ? 'menu-open' : '' ?>">
            <a href="#" class="nav-link  <?= $menu == 'Report' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-file"></i>
              <p>
                Report / Laporan
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview" style="display: <?= $menu == 'Report' ? 'block' : 'none' ?>;">
              <?php if ($otoritas == "Admin" || $otoritas == "Resepsionis" || $otoritas == "Owner") { ?>
              <li class="nav-item pl-3">
                <a href="<?= base_url('admin/report/data_stpk') ?>" class="nav-link">
                  <i class="fa fa-car nav-icon" style="font-size: 14px"></i>
                  <p>Data STPK</p>
                </a>
              </li>
              <li class="nav-item pl-3">
                <a href="<?= base_url('admin/report/data_manifest') ?>" class="nav-link">
                  <i class="fa fa-ship nav-icon" style="font-size: 14px"></i>
                  <p>Data Manifest</p>
                </a>
              </li>
              <li class="nav-item pl-3">
                <a href="<?= base_url('admin/report/data_qc') ?>" class="nav-link">
                  <i class="fa fa-ship nav-icon" style="font-size: 14px"></i>
                  <p>Data QC</p>
                </a>
              </li>
              <li class="nav-item pl-3">
                <a href="<?= base_url('admin/report/lap_penginput') ?>" class="nav-link">
                  <i class="fa fa-users nav-icon" style="font-size: 14px"></i>
                  <p>Laporan by Penginput</p>
                </a>
              </li>
            <?php } ?>
            </ul>
          </li>
        <?php } ?>
          <?php if ($otoritas == "Admin" || $otoritas == "Resepsionis") { ?>
          <li class="nav-item has-treeview <?= $menu == 'Master data' ? 'menu-open' : '' ?>">
            <a href="#" class="nav-link  <?= $menu == 'Master data' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-database"></i>
              <p>
                Master Data
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview" style="display: <?= $menu == 'Master data' ? 'block' : 'none' ?>;">
              <?php if ($otoritas == "Admin") { ?>
              <li class="nav-item pl-3">
                <a href="<?= base_url('admin/master_data/otoritas') ?>" class="nav-link">
                  <i class="fa fa-user-cog nav-icon" style="font-size: 14px"></i>
                  <p>Otoritas Akun</p>
                </a>
              </li>
            <?php } ?>
            <?php if ($otoritas == "Admin" || $otoritas == "Resepsionis" || $otoritas == "Owner") { ?>
              <li class="nav-item pl-3">
                <a href="<?= base_url('admin/master_data/wilayah') ?>" class="nav-link">
                  <i class="fa fa-map-signs nav-icon"></i>
                  <p>Wilayah</p>
                </a>
              </li>
            <?php } ?>
            <?php if ($otoritas == "Admin") { ?>
              <li class="nav-item pl-3">
                <a href="<?= base_url('admin/master_data/kategori') ?>" class="nav-link">
                  <i class="fa fa-car nav-icon" style="font-size: 14px"></i>
                  <p>Kategori Kendaraan</p>
                </a>
              </li>
              <li class="nav-item pl-3">
                <a href="<?= base_url('admin/master_data/filter_kategori') ?>" class="nav-link">
                  <i class="fa fa-car nav-icon" style="font-size: 14px"></i>
                  <p>Kategori Filter</p>
                </a>
              </li>
            <?php } ?>
            <?php if ($otoritas == "Admin") { ?>
              <li class="nav-item pl-3">
                <a href="<?= base_url('admin/master_data/rekening') ?>" class="nav-link">
                  <i class="fa fa-credit-card nav-icon" style="font-size: 14px"></i>
                  <p>Rekening</p>
                </a>
              </li>
            <?php } ?>
            <?php if ($otoritas == "Admin" || $otoritas == "Resepsionis" || $otoritas == "Owner") { ?>
              <li class="nav-item pl-3">
                <a href="<?= base_url('admin/master_data/kapal') ?>" class="nav-link">
                  <i class="fa fa-ship nav-icon" style="font-size: 14px"></i>
                  <p>Kapal</p>
                </a>
              </li>
            <?php } ?>
            </ul>
          </li>
        <?php } ?>
          <div class="mt-2 mb-2" style="border-top: 1px solid #cecece38"></div>
          <li class="nav-item">
            <a href="#" id="signout" class="nav-link">
              <i class="nav-icon fas fa-sign-out-alt text-warning"></i> <p>Sign-out</p>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>