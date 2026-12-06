<?php $title='Pilih Login'; require __DIR__.'/../component/header.php'; ?>
<div class="login-container">
  <div class="login-card" style="max-width:480px;">
    <div class="text-center mb-4">
      <h4 class="fw-bold mb-1" style="color:#2c1e22;">Raz<span style="color:#7b2d3b;">sarana</span></h4>
      <p class="text-muted mb-0">Pilih jenis login</p>
    </div>
    <div class="d-grid gap-3">
      <a href="index.php?module=auth&action=loginUser" class="btn btn-primary btn-lg">
        <i class="fas fa-user-shield me-2"></i> Login Admin / Petugas
      </a>
      <a href="index.php?module=auth&action=loginPeminjam" class="btn btn-outline-secondary btn-lg" style="border-color:#7b2d3b;color:#7b2d3b;">
        <i class="fas fa-user me-2"></i> Login Peminjam
      </a>
    </div>
    <div class="text-center mt-4">
      <a href="index.php" class="text-muted text-decoration-none small">← Kembali ke Beranda</a>
    </div>
  </div>
</div>
<?php require __DIR__.'/../component/footerjs.php'; ?>
