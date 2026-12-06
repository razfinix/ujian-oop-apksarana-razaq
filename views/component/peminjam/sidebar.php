<?php $act = $_GET['action'] ?? 'dashboard'; ?>
<aside class="sidebar" id="sidebarAdmin">
  <div class="brand px-3 pt-3 pb-2">
    <small class="text-muted text-uppercase" style="letter-spacing:1px;font-size:11px;">Menu Peminjam</small>
  </div>
  <nav class="nav flex-column">
    <a href="index.php?module=panel_peminjam&action=dashboard" class="nav-link <?= $act=='dashboard'?'active':'' ?>">
      <i class="fas fa-home"></i> Dashboard
    </a>
    <a href="index.php?module=panel_peminjam&action=pinjam" class="nav-link <?= $act=='pinjam'?'active':'' ?>">
      <i class="fas fa-hand-holding"></i> Pinjam Alat
    </a>
    <a href="index.php?module=panel_peminjam&action=aktif" class="nav-link <?= $act=='aktif'?'active':'' ?>">
      <i class="fas fa-undo"></i> Kembalikan Alat
    </a>
    <a href="index.php?module=panel_peminjam&action=riwayat" class="nav-link <?= $act=='riwayat'?'active':'' ?>">
      <i class="fas fa-history"></i> Riwayat
    </a>
    <a href="index.php?module=panel_peminjam&action=profil" class="nav-link <?= $act=='profil'?'active':'' ?>">
      <i class="fas fa-user-cog"></i> Profil
    </a>
    <hr class="mx-3" style="border-color:#3d2c31;">
    <a href="index.php?module=auth&action=logout" class="nav-link text-danger">
      <i class="fas fa-sign-out-alt"></i> Logout
    </a>
  </nav>
</aside>
