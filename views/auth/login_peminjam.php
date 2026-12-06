<?php $title='Login Peminjam'; require __DIR__.'/../component/header.php'; ?>
<div class="login-container">
  <div class="login-card">
    <div class="text-center mb-4">
      <h4 class="fw-bold mb-1" style="color:#2c1e22;">Login Peminjam</h4>
      <p class="text-muted mb-0">Masuk dengan akun peminjam</p>
    </div>
    <?php if(isset($_SESSION['success'])):?><div class="alert alert-success"><?=$_SESSION['success'];unset($_SESSION['success']);?></div><?php endif;?>
    <?php if(isset($_SESSION['error'])):?><div class="alert alert-danger"><?=$_SESSION['error'];unset($_SESSION['error']);?></div><?php endif;?>
    <form action="index.php?module=auth&action=prosesLoginPeminjam" method="POST">
      <div class="mb-3"><label class="form-label">Username</label><input type="text" name="username" class="form-control" required autofocus></div>
      <div class="mb-4"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
      <button type="submit" class="btn btn-primary w-100 mb-3">Login</button>
    </form>
    <div class="text-center">
      <p class="mb-1 small text-muted">Belum punya akun?</p>
      <a href="index.php?module=auth&action=registerPeminjam" class="btn btn-sm btn-outline-secondary">Daftar Peminjam</a>
      <div class="mt-3"><a href="index.php?module=auth&action=login" class="text-muted text-decoration-none small">← Pilih jenis login</a></div>
    </div>
  </div>
</div>
<?php require __DIR__.'/../component/footerjs.php'; ?>
