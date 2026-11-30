<?php
// mencegah direct access file PHP agar file PHP tidak bisa diakses secara langsung dari browser dan hanya dapat dijalankan ketika di include oleh file lain
// jika file diakses secara langsung
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
  // alihkan ke halaman error 404
  header('location: 404.html');
}
// jika file di include oleh file lain, tampilkan isi file
else {
?>
  <li class="nav-section">
    <span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
    <h4 class="text-section">Inventory</h4>
  </li>
  <li class="nav-item <?php echo $_GET['module'] == 'inventory' ? 'active' : ''; ?>">
    <a href="?module=inventory" <?php echo isset($_SESSION['hak_akses']) && $_SESSION['hak_akses'] === 'Admin APD' ? 'class="access-denied-feature"' : ''; ?>>
      <i class="fas fa-warehouse"></i>
      <p>Data Inventory Gudang</p>
    </a>
  </li>
<?php
  // pengecekan hak akses untuk menampilkan menu sesuai dengan hak akses
  // jika hak akses = Administrator, tampilkan menu
  if ($_SESSION['hak_akses'] === 'Admin APD') {
    $menuAdminApd = array(
      array('Inventory', array(
        array('Dashboard', 'dashboard', 'fa-home'),
        array('Data Barang', 'barang', 'fa-clone'),
        array('Jenis Barang', 'jenis', 'fa-tags'),
        array('Satuan', 'satuan', 'fa-ruler'),
      )),
      array('Transaksi', array(
        array('Barang Masuk', 'barang_masuk', 'fa-sign-in-alt'),
        array('Barang Keluar', 'barang_keluar', 'fa-sign-out-alt'),
        array('Surat Jalan Generator', 'surat_jalan', 'fa-file-signature'),
        array('SPP', 'spp', 'fa-clipboard-list'),
        array('Penyesuaian Stok', 'penyesuaian_stok', 'fa-adjust'),
      )),
      array('Laporan', array(
        array('Laporan Stok', 'laporan_stok', 'fa-file-signature'),
        array('Laporan Barang Masuk', 'laporan_barang_masuk', 'fa-file-import'),
        array('Laporan Barang Keluar', 'laporan_barang_keluar', 'fa-file-export'),
      )),
      array('Pengaturan', array(
        array('Manajemen User', 'user', 'fa-user'),
      )),
    );
    foreach ($menuAdminApd as $bagianMenu) { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
        <h4 class="text-section"><?php echo htmlspecialchars($bagianMenu[0], ENT_QUOTES, 'UTF-8'); ?></h4>
      </li>
      <?php foreach ($bagianMenu[1] as $menuItem) { ?>
        <li class="nav-item">
          <a href="?module=<?php echo rawurlencode($menuItem[1]); ?>" class="access-denied-feature">
            <i class="fas <?php echo htmlspecialchars($menuItem[2], ENT_QUOTES, 'UTF-8'); ?>"></i>
            <p><?php echo htmlspecialchars($menuItem[0], ENT_QUOTES, 'UTF-8'); ?></p>
          </a>
        </li>
      <?php } ?>
    <?php } ?>
    <li class="nav-section">
      <span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
      <h4 class="text-section">APD</h4>
    </li>
    <li class="nav-item <?php echo isset($_GET['module']) && $_GET['module'] === 'jadwal_apd' ? 'active' : ''; ?>">
      <a href="?module=jadwal_apd">
        <i class="fas fa-user-shield"></i>
        <p>Jadwal Pengambilan APD</p>
      </a>
    </li>
<?php
  }
  // jika hak akses = Administrator, tampilkan menu
  elseif ($_SESSION['hak_akses'] == 'Administrator') {
    // pengecekan menu aktif
    // jika menu dashboard dipilih, menu dashboard aktif
    if ($_GET['module'] == 'dashboard') { ?>
      <li class="nav-item active">
        <a href="?module=dashboard">
          <i class="fas fa-home"></i>
          <p>Dashboard</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu dashboard tidak aktif
    else { ?>
      <li class="nav-item">
        <a href="?module=dashboard">
          <i class="fas fa-home"></i>
          <p>Dashboard</p>
        </a>
      </li>
    <?php
    }

    // jika menu data barang (tampil data / tampil detail / form entri / form ubah) dipilih, menu data barang aktif
    if ($_GET['module'] == 'barang' || $_GET['module'] == 'tampil_detail_barang' || $_GET['module'] == 'form_entri_barang' || $_GET['module'] == 'form_ubah_barang') { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Master</h4>
      </li>

      <li class="nav-item active submenu">
        <a data-toggle="collapse" href="#barang">
          <i class="fas fa-clone"></i>
          <p>Barang</p>
          <span class="caret"></span>
        </a>

        <div class="collapse show" id="barang">
          <ul class="nav nav-collapse">
            <li class="active">
              <a href="?module=barang">
                <span class="sub-item">Data Barang</span>
              </a>
            </li>
            <li>
              <a href="?module=jenis">
                <span class="sub-item">Jenis Barang</span>
              </a>
            </li>
            <li>
              <a href="?module=satuan">
                <span class="sub-item">Satuan</span>
              </a>
            </li>
          </ul>
        </div>
      </li>
    <?php
    }
    // jika menu jenis barang (tampil data / form entri / form ubah) dipilih, menu jenis barang aktif
    elseif ($_GET['module'] == 'jenis' || $_GET['module'] == 'form_entri_jenis' || $_GET['module'] == 'form_ubah_jenis') { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Master</h4>
      </li>

      <li class="nav-item active submenu">
        <a data-toggle="collapse" href="#barang">
          <i class="fas fa-clone"></i>
          <p>Barang</p>
          <span class="caret"></span>
        </a>

        <div class="collapse show" id="barang">
          <ul class="nav nav-collapse">
            <li>
              <a href="?module=barang">
                <span class="sub-item">Data Barang</span>
              </a>
            </li>
            <li class="active">
              <a href="?module=jenis">
                <span class="sub-item">Jenis Barang</span>
              </a>
            </li>
            <li>
              <a href="?module=satuan">
                <span class="sub-item">Satuan</span>
              </a>
            </li>
          </ul>
        </div>
      </li>
    <?php
    }
    // jika menu satuan (tampil data / form entri / form ubah) dipilih, menu satuan aktif
    elseif ($_GET['module'] == 'satuan' || $_GET['module'] == 'form_entri_satuan' || $_GET['module'] == 'form_ubah_satuan') { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Master</h4>
      </li>

      <li class="nav-item active submenu">
        <a data-toggle="collapse" href="#barang">
          <i class="fas fa-clone"></i>
          <p>Barang</p>
          <span class="caret"></span>
        </a>

        <div class="collapse show" id="barang">
          <ul class="nav nav-collapse">
            <li>
              <a href="?module=barang">
                <span class="sub-item">Data Barang</span>
              </a>
            </li>
            <li>
              <a href="?module=jenis">
                <span class="sub-item">Jenis Barang</span>
              </a>
            </li>
            <li class="active">
              <a href="?module=satuan">
                <span class="sub-item">Satuan</span>
              </a>
            </li>
          </ul>
        </div>
      </li>
    <?php
    }
    // jika tidak dipilih, menu barang tidak aktif
    else { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Master</h4>
      </li>

      <li class="nav-item">
        <a data-toggle="collapse" href="#barang">
          <i class="fas fa-clone"></i>
          <p>Barang</p>
          <span class="caret"></span>
        </a>

        <div class="collapse" id="barang">
          <ul class="nav nav-collapse">
            <li>
              <a href="?module=barang">
                <span class="sub-item">Data Barang</span>
              </a>
            </li>
            <li>
              <a href="?module=jenis">
                <span class="sub-item">Jenis Barang</span>
              </a>
            </li>
            <li>
              <a href="?module=satuan">
                <span class="sub-item">Satuan</span>
              </a>
            </li>
          </ul>
        </div>
      </li>
    <?php
    }

    // jika menu barang masuk (tampil data / form entri) dipilih, menu barang masuk aktif
    if ($_GET['module'] == 'barang_masuk' || $_GET['module'] == 'form_entri_barang_masuk') { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Transaksi</h4>
      </li>

      <li class="nav-item active">
        <a href="?module=barang_masuk">
          <i class="fas fa-sign-in-alt"></i>
          <p>Barang Masuk</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu barang masuk tidak aktif
    else { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Transaksi</h4>
      </li>

      <li class="nav-item">
        <a href="?module=barang_masuk">
          <i class="fas fa-sign-in-alt"></i>
          <p>Barang Masuk</p>
        </a>
      </li>
    <?php
    }

    // jika menu barang keluar (tampil data / form entri) dipilih, menu barang keluar aktif
    if ($_GET['module'] == 'barang_keluar' || $_GET['module'] == 'form_entri_barang_keluar') { ?>
      <li class="nav-item active">
        <a href="?module=barang_keluar">
          <i class="fas fa-sign-out-alt"></i>
          <p>Barang Keluar</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu barang keluar tidak aktif
    else { ?>
      <li class="nav-item">
        <a href="?module=barang_keluar">
          <i class="fas fa-sign-out-alt"></i>
          <p>Barang Keluar</p>
        </a>
      </li>
    <?php
    }

    ?>
    <li class="nav-item <?php echo $_GET['module'] == 'surat_jalan' ? 'active' : ''; ?>">
      <a href="?module=surat_jalan">
        <i class="fas fa-file-signature"></i>
        <p>Surat Jalan Generator</p>
      </a>
    </li>
    <li class="nav-item <?php echo $_GET['module'] == 'spp' ? 'active' : ''; ?>">
      <a href="?module=spp">
        <i class="fas fa-clipboard-list"></i>
        <p>SPP</p>
      </a>
    </li>
    <li class="nav-item <?php echo $_GET['module'] == 'jadwal_apd' ? 'active' : ''; ?>">
      <a href="?module=jadwal_apd">
        <i class="fas fa-user-shield"></i>
        <p>Jadwal Pengambilan APD</p>
      </a>
    </li>
    <?php

    // jika menu penyesuaian stok dipilih, menu penyesuaian stok aktif
    if ($_GET['module'] == 'penyesuaian_stok' || $_GET['module'] == 'form_entri_penyesuaian_stok') { ?>
      <li class="nav-item active">
        <a href="?module=penyesuaian_stok">
          <i class="fas fa-adjust"></i>
          <p>Penyesuaian Stok</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu penyesuaian stok tidak aktif
    else { ?>
      <li class="nav-item">
        <a href="?module=penyesuaian_stok">
          <i class="fas fa-adjust"></i>
          <p>Penyesuaian Stok</p>
        </a>
      </li>
    <?php
    }

    // jika menu laporan stok dipilih, menu laporan stok aktif
    if ($_GET['module'] == 'laporan_stok') { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Laporan</h4>
      </li>

      <li class="nav-item active">
        <a href="?module=laporan_stok">
          <i class="fas fa-file-signature"></i>
          <p>Laporan Stok</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu laporan stok tidak aktif
    else { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Laporan</h4>
      </li>

      <li class="nav-item">
        <a href="?module=laporan_stok">
          <i class="fas fa-file-signature"></i>
          <p>Laporan Stok</p>
        </a>
      </li>
    <?php
    }

    // jika menu laporan barang masuk dipilih, menu laporan barang masuk aktif
    if ($_GET['module'] == 'laporan_barang_masuk') { ?>
      <li class="nav-item active">
        <a href="?module=laporan_barang_masuk">
          <i class="fas fa-file-import"></i>
          <p>Laporan Barang Masuk</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu laporan barang masuk tidak aktif
    else { ?>
      <li class="nav-item">
        <a href="?module=laporan_barang_masuk">
          <i class="fas fa-file-import"></i>
          <p>Laporan Barang Masuk</p>
        </a>
      </li>
    <?php
    }

    // jika menu laporan barang keluar dipilih, menu laporan barang keluar aktif
    if ($_GET['module'] == 'laporan_barang_keluar') { ?>
      <li class="nav-item active">
        <a href="?module=laporan_barang_keluar">
          <i class="fas fa-file-export"></i>
          <p>Laporan Barang Keluar</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu laporan barang keluar tidak aktif
    else { ?>
      <li class="nav-item">
        <a href="?module=laporan_barang_keluar">
          <i class="fas fa-file-export"></i>
          <p>Laporan Barang Keluar</p>
        </a>
      </li>
    <?php
    }

    // jika menu manajemen user (tampil data / form entri / form ubah) dipilih, menu manajemen user aktif
    if ($_GET['module'] == 'user' || $_GET['module'] == 'form_entri_user' || $_GET['module'] == 'form_ubah_user') { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Pengaturan</h4>
      </li>

      <li class="nav-item active">
        <a href="?module=user">
          <i class="fas fa-user"></i>
          <p>Manajemen User</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu manajemen user tidak aktif
    else { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Pengaturan</h4>
      </li>

      <li class="nav-item">
        <a href="?module=user">
          <i class="fas fa-user"></i>
          <p>Manajemen User</p>
        </a>
      </li>
    <?php
    }
  }
  // jika hak akses = Admin Gudang, tampilkan menu
  elseif ($_SESSION['hak_akses'] == 'Admin Gudang') {
    // pengecekan menu aktif
    // jika menu dashboard dipilih, menu dashboard aktif
    if ($_GET['module'] == 'dashboard') { ?>
      <li class="nav-item active">
        <a href="?module=dashboard">
          <i class="fas fa-home"></i>
          <p>Dashboard</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu dashboard tidak aktif
    else { ?>
      <li class="nav-item">
        <a href="?module=dashboard">
          <i class="fas fa-home"></i>
          <p>Dashboard</p>
        </a>
      </li>
    <?php
    }

    // jika menu data barang (tampil data / tampil detail / form entri / form ubah) dipilih, menu data barang aktif
    if ($_GET['module'] == 'barang' || $_GET['module'] == 'tampil_detail_barang' || $_GET['module'] == 'form_entri_barang' || $_GET['module'] == 'form_ubah_barang') { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Master</h4>
      </li>

      <li class="nav-item active submenu">
        <a data-toggle="collapse" href="#barang">
          <i class="fas fa-clone"></i>
          <p>Barang</p>
          <span class="caret"></span>
        </a>

        <div class="collapse show" id="barang">
          <ul class="nav nav-collapse">
            <li class="active">
              <a href="?module=barang">
                <span class="sub-item">Data Barang</span>
              </a>
            </li>
            <li>
              <a href="?module=jenis">
                <span class="sub-item">Jenis Barang</span>
              </a>
            </li>
            <li>
              <a href="?module=satuan">
                <span class="sub-item">Satuan</span>
              </a>
            </li>
          </ul>
        </div>
      </li>
    <?php
    }
    // jika menu jenis barang (tampil data / form entri / form ubah) dipilih, menu jenis barang aktif
    elseif ($_GET['module'] == 'jenis' || $_GET['module'] == 'form_entri_jenis' || $_GET['module'] == 'form_ubah_jenis') { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Master</h4>
      </li>

      <li class="nav-item active submenu">
        <a data-toggle="collapse" href="#barang">
          <i class="fas fa-clone"></i>
          <p>Barang</p>
          <span class="caret"></span>
        </a>

        <div class="collapse show" id="barang">
          <ul class="nav nav-collapse">
            <li>
              <a href="?module=barang">
                <span class="sub-item">Data Barang</span>
              </a>
            </li>
            <li class="active">
              <a href="?module=jenis">
                <span class="sub-item">Jenis Barang</span>
              </a>
            </li>
            <li>
              <a href="?module=satuan">
                <span class="sub-item">Satuan</span>
              </a>
            </li>
          </ul>
        </div>
      </li>
    <?php
    }
    // jika menu satuan (tampil data / form entri / form ubah) dipilih, menu satuan aktif
    elseif ($_GET['module'] == 'satuan' || $_GET['module'] == 'form_entri_satuan' || $_GET['module'] == 'form_ubah_satuan') { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Master</h4>
      </li>

      <li class="nav-item active submenu">
        <a data-toggle="collapse" href="#barang">
          <i class="fas fa-clone"></i>
          <p>Barang</p>
          <span class="caret"></span>
        </a>

        <div class="collapse show" id="barang">
          <ul class="nav nav-collapse">
            <li>
              <a href="?module=barang">
                <span class="sub-item">Data Barang</span>
              </a>
            </li>
            <li>
              <a href="?module=jenis">
                <span class="sub-item">Jenis Barang</span>
              </a>
            </li>
            <li class="active">
              <a href="?module=satuan">
                <span class="sub-item">Satuan</span>
              </a>
            </li>
          </ul>
        </div>
      </li>
    <?php
    }
    // jika tidak dipilih, menu barang tidak aktif
    else { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Master</h4>
      </li>

      <li class="nav-item">
        <a data-toggle="collapse" href="#barang">
          <i class="fas fa-clone"></i>
          <p>Barang</p>
          <span class="caret"></span>
        </a>

        <div class="collapse" id="barang">
          <ul class="nav nav-collapse">
            <li>
              <a href="?module=barang">
                <span class="sub-item">Data Barang</span>
              </a>
            </li>
            <li>
              <a href="?module=jenis">
                <span class="sub-item">Jenis Barang</span>
              </a>
            </li>
            <li>
              <a href="?module=satuan">
                <span class="sub-item">Satuan</span>
              </a>
            </li>
          </ul>
        </div>
      </li>
    <?php
    }

    // jika menu barang masuk (tampil data / form entri) dipilih, menu barang masuk aktif
    if ($_GET['module'] == 'barang_masuk' || $_GET['module'] == 'form_entri_barang_masuk') { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Transaksi</h4>
      </li>

      <li class="nav-item active">
        <a href="?module=barang_masuk">
          <i class="fas fa-sign-in-alt"></i>
          <p>Barang Masuk</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu barang masuk tidak aktif
    else { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Transaksi</h4>
      </li>

      <li class="nav-item">
        <a href="?module=barang_masuk">
          <i class="fas fa-sign-in-alt"></i>
          <p>Barang Masuk</p>
        </a>
      </li>
    <?php
    }

    // jika menu barang keluar (tampil data / form entri) dipilih, menu barang keluar aktif
    if ($_GET['module'] == 'barang_keluar' || $_GET['module'] == 'form_entri_barang_keluar') { ?>
      <li class="nav-item active">
        <a href="?module=barang_keluar">
          <i class="fas fa-sign-out-alt"></i>
          <p>Barang Keluar</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu barang keluar tidak aktif
    else { ?>
      <li class="nav-item">
        <a href="?module=barang_keluar">
          <i class="fas fa-sign-out-alt"></i>
          <p>Barang Keluar</p>
        </a>
      </li>
    <?php
    }

    echo '<li class="nav-item ' . ($_GET['module'] == 'surat_jalan' ? 'active' : '') . '"><a href="?module=surat_jalan"><i class="fas fa-file-signature"></i><p>Surat Jalan Generator</p></a></li>';
    echo '<li class="nav-item ' . ($_GET['module'] == 'spp' ? 'active' : '') . '"><a href="?module=spp"><i class="fas fa-clipboard-list"></i><p>SPP</p></a></li>';
    echo '<li class="nav-item ' . ($_GET['module'] == 'jadwal_apd' ? 'active' : '') . '"><a href="?module=jadwal_apd"><i class="fas fa-user-shield"></i><p>Jadwal Pengambilan APD</p></a></li>';

    // jika menu penyesuaian stok dipilih, menu penyesuaian stok aktif
    if ($_GET['module'] == 'penyesuaian_stok' || $_GET['module'] == 'form_entri_penyesuaian_stok') { ?>
      <li class="nav-item active">
        <a href="?module=penyesuaian_stok">
          <i class="fas fa-adjust"></i>
          <p>Penyesuaian Stok</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu penyesuaian stok tidak aktif
    else { ?>
      <li class="nav-item">
        <a href="?module=penyesuaian_stok">
          <i class="fas fa-adjust"></i>
          <p>Penyesuaian Stok</p>
        </a>
      </li>
    <?php
    }

    // jika menu laporan stok dipilih, menu laporan stok aktif
    if ($_GET['module'] == 'laporan_stok') { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Laporan</h4>
      </li>

      <li class="nav-item active">
        <a href="?module=laporan_stok">
          <i class="fas fa-file-signature"></i>
          <p>Laporan Stok</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu laporan stok tidak aktif
    else { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Laporan</h4>
      </li>

      <li class="nav-item">
        <a href="?module=laporan_stok">
          <i class="fas fa-file-signature"></i>
          <p>Laporan Stok</p>
        </a>
      </li>
    <?php
    }

    // jika menu laporan barang masuk dipilih, menu laporan barang masuk aktif
    if ($_GET['module'] == 'laporan_barang_masuk') { ?>
      <li class="nav-item active">
        <a href="?module=laporan_barang_masuk">
          <i class="fas fa-file-import"></i>
          <p>Laporan Barang Masuk</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu laporan barang masuk tidak aktif
    else { ?>
      <li class="nav-item">
        <a href="?module=laporan_barang_masuk">
          <i class="fas fa-file-import"></i>
          <p>Laporan Barang Masuk</p>
        </a>
      </li>
    <?php
    }

    // jika menu laporan barang keluar dipilih, menu laporan barang keluar aktif
    if ($_GET['module'] == 'laporan_barang_keluar') { ?>
      <li class="nav-item active">
        <a href="?module=laporan_barang_keluar">
          <i class="fas fa-file-export"></i>
          <p>Laporan Barang Keluar</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu laporan barang keluar tidak aktif
    else { ?>
      <li class="nav-item">
        <a href="?module=laporan_barang_keluar">
          <i class="fas fa-file-export"></i>
          <p>Laporan Barang Keluar</p>
        </a>
      </li>
    <?php
    }
  }
  // jika hak akses = Kepala Gudang, tampilkan menu
  elseif ($_SESSION['hak_akses'] == 'Kepala Gudang') {
    // pengecekan menu aktif
    // jika menu dashboard dipilih, menu dashboard aktif
    if ($_GET['module'] == 'dashboard') { ?>
      <li class="nav-item active">
        <a href="?module=dashboard">
          <i class="fas fa-home"></i>
          <p>Dashboard</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu dashboard tidak aktif
    else { ?>
      <li class="nav-item">
        <a href="?module=dashboard">
          <i class="fas fa-home"></i>
          <p>Dashboard</p>
        </a>
      </li>
    <?php
    }

    // jika menu laporan stok dipilih, menu laporan stok aktif
    if ($_GET['module'] == 'laporan_stok') { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Laporan</h4>
      </li>

      <li class="nav-item active">
        <a href="?module=laporan_stok">
          <i class="fas fa-file-signature"></i>
          <p>Laporan Stok</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu laporan stok tidak aktif
    else { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Laporan</h4>
      </li>

      <li class="nav-item">
        <a href="?module=laporan_stok">
          <i class="fas fa-file-signature"></i>
          <p>Laporan Stok</p>
        </a>
      </li>
    <?php
    }

    // jika menu laporan barang masuk dipilih, menu laporan barang masuk aktif
    if ($_GET['module'] == 'laporan_barang_masuk') { ?>
      <li class="nav-item active">
        <a href="?module=laporan_barang_masuk">
          <i class="fas fa-file-import"></i>
          <p>Laporan Barang Masuk</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu laporan barang masuk tidak aktif
    else { ?>
      <li class="nav-item">
        <a href="?module=laporan_barang_masuk">
          <i class="fas fa-file-import"></i>
          <p>Laporan Barang Masuk</p>
        </a>
      </li>
    <?php
    }

    // jika menu laporan barang keluar dipilih, menu laporan barang keluar aktif
    if ($_GET['module'] == 'laporan_barang_keluar') { ?>
      <li class="nav-item active">
        <a href="?module=laporan_barang_keluar">
          <i class="fas fa-file-export"></i>
          <p>Laporan Barang Keluar</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu laporan barang keluar tidak aktif
    else { ?>
      <li class="nav-item">
        <a href="?module=laporan_barang_keluar">
          <i class="fas fa-file-export"></i>
          <p>Laporan Barang Keluar</p>
        </a>
      </li>
<?php
    }
    echo '<li class="nav-item ' . ($_GET['module'] == 'jadwal_apd' ? 'active' : '') . '"><a href="?module=jadwal_apd"><i class="fas fa-user-shield"></i><p>Jadwal Pengambilan APD</p></a></li>';
    echo '<li class="nav-item ' . ($_GET['module'] == 'surat_jalan' ? 'active' : '') . '"><a href="?module=surat_jalan"><i class="fas fa-file-signature"></i><p>Surat Jalan Generator</p></a></li>';
    echo '<li class="nav-item ' . ($_GET['module'] == 'spp' ? 'active' : '') . '"><a href="?module=spp"><i class="fas fa-clipboard-list"></i><p>SPP</p></a></li>';
  }
}
?>