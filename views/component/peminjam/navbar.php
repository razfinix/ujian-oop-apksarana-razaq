<?php
$namaUser = $_SESSION['user']['nama_lengkap'] ?? 'Peminjam';
$foto = $_SESSION['user']['foto'] ?? null;
$fotoUrl = $foto ? 'assets/uploads/profil/'.$foto : null;
?>
<nav class="navbar navbar-expand-lg navbar-dark" style="background:#1a1214;border-bottom:1px solid #3d2c31;">
  <div class="container-fluid px-3">
    <a class="navbar-brand fw-bold mb-0" href="index.php?module=panel_peminjam&action=dashboard">Raz<span style="color:#c9a0a8;">sarana</span></a>
    <div class="ms-auto d-flex align-items-center gap-2">
      <?php if($fotoUrl): ?>
        <img src="<?= htmlspecialchars($fotoUrl) ?>" alt="foto" style="width:32px;height:32px;border-radius:50%;object-fit:cover;">
      <?php else: ?>
        <span class="badge" style="background:#7b2d3b;width:32px;height:32px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;"><i class="fas fa-user"></i></span>
      <?php endif; ?>
      <span class="text-light small d-none d-md-inline"><?= htmlspecialchars($namaUser) ?></span>
      <a href="index.php?module=auth&action=logout" class="btn btn-sm btn-outline-light">Logout</a>
    </div>
  </div>
</nav>
