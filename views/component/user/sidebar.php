<?php
$role = $_SESSION['user']['role'] ?? '';
$mod = $_GET['module'] ?? '';
$act = $_GET['action'] ?? 'dashboard';
?>
<aside class="sidebar" id="sidebarAdmin">
    <div class="brand px-3 pt-3 pb-2"><small class="text-muted text-uppercase" style="letter-spacing:1px;font-size:11px;">Menu Utama</small></div>
    <nav class="nav flex-column">
        <a href="index.php?module=<?= $role ?>&action=dashboard" class="nav-link <?= ($mod==$role && in_array($act,['dashboard','index']))?'active':'' ?>"><i class="fas fa-home"></i> Dashboard</a>
        <?php if ($role === 'admin'): ?>
        <a href="index.php?module=user&action=index" class="nav-link <?= $mod=='user'?'active':'' ?>"><i class="fas fa-users"></i> Kelola User</a>
        <?php endif; ?>
        <a href="index.php?module=kategori&action=index" class="nav-link <?= $mod=='kategori'?'active':'' ?>"><i class="fas fa-layer-group"></i> Kategori</a>
        <a href="index.php?module=alat&action=index" class="nav-link <?= $mod=='alat'?'active':'' ?>"><i class="fas fa-tools"></i> Data Alat</a>
        <a href="index.php?module=peminjam&action=index" class="nav-link <?= $mod=='peminjam'?'active':'' ?>"><i class="fas fa-user-tag"></i> Data Peminjam</a>
        <a href="index.php?module=peminjaman&action=index" class="nav-link <?= $mod=='peminjaman'?'active':'' ?>"><i class="fas fa-handshake"></i> Peminjaman</a>
        <hr class="mx-3" style="border-color:#3d2c31;">
        <a href="index.php?module=<?= $role ?>&action=profil" class="nav-link <?= $act=='profil'?'active':'' ?>"><i class="fas fa-user-cog"></i> Profil</a>
        <a href="index.php?module=auth&action=logout" class="nav-link text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</aside>
