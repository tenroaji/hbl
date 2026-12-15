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
        <?php
        $dtoken = $this->generate->data_token();
        $this->role = $dtoken->id_role;
        $this->id_user = $dtoken->id;
        $current_uri = trim($this->uri->uri_string(), '/');
        $cur_menu    = isset($menu) ? trim($menu) : '';
        $cur_submenu = isset($submenu) ? trim($submenu) : '';

          $data = $this->db->query("select distinct a.* from menu a inner join otori b on a.id=b.id_menu and b.status=1 and b.id_role=$this->role where a.parent_id is null or a.parent_id='' order by a.id asc");
          foreach($data->result() as $key){
            $link     = base_url($key->link);
            $key_link = trim((string)$key->link, '/');

            if(!empty($key->icon_2)){
              $icon_2 = "<i class='$key->icon_2'></i> ";
            }
            else{
              $icon_2 = "";
            }

            $sub_menu       = $this->db->query("select distinct a.* from menu a inner join otori b on a.id=b.id_menu and b.status=1 and b.id_role=$this->role where a.parent_id='$key->id' order by a.id asc");
            $jml_sub_menu   = $sub_menu->num_rows();
            $has_active_sub = false;
            $sub_menux      = "";

            if($jml_sub_menu>0){
              $sub_items = "";
              foreach($sub_menu->result() as $a){
                $link2  = base_url($a->link);
                $a_link = trim((string)$a->link, '/');
                $is_sub_active = ($cur_submenu !== '' && strcasecmp($cur_submenu, trim($a->nama_menu)) === 0)
                              || ($a_link !== '' && $a_link !== '#' && strcasecmp($current_uri, $a_link) === 0);
                if($is_sub_active){
                  $has_active_sub = true;
                }
                $sub_active = $is_sub_active ? "active" : "";
                $sub_items .= "
                  <li class='$a->li_1'>
                    <a href='$link2' class='nav-link $sub_active'>
                      <i class='$a->icon_1'></i> 
                      <p>$a->nama_menu</p>
                    </a>
                  </li>
                ";
              }
            }

            $is_parent_active = $has_active_sub
                             || ($cur_menu !== '' && strcasecmp($cur_menu, trim($key->nama_menu)) === 0)
                             || ($key_link !== '' && $key_link !== '#' && strcasecmp($current_uri, $key_link) === 0);

            if($is_parent_active){
              $active    = "active";
              $display   = "block";
              $menu_open = (!empty($key->icon_2) || $jml_sub_menu > 0) ? "menu-open" : "";
            }
            else{
              $active    = "";
              $display   = "none";
              $menu_open = "";
            }

            if($jml_sub_menu>0){
              $sub_menux = "<ul class='nav nav-treeview' style='display:$display;'>" . $sub_items . "</ul>";
            }

            echo"
              <li class='$key->li_1 $menu_open'>
                <a href='$link' class='nav-link $active'>
                  <i class='$key->icon_1'></i> 
                  <p>$key->nama_menu $icon_2</p>
                </a>
                $sub_menux
              </li>
            ";
          }
        
        ?>
          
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