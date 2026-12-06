<?php $title='Login Staff'; require __DIR__.'/../component/header.php'; ?>
<div class="login-container">
  <div class="login-card">
    <div class="text-center mb-4">
      <h4 class="fw-bold mb-1" style="color:#2c1e22;">Login Staff</h4>
      <p class="text-muted mb-0">Admin & Petugas</p>
    </div>
    <?php if(isset($_SESSION['error'])):?><div class="alert alert-danger"><?=$_SESSION['error'];unset($_SESSION['error']);?></div><?php endif;?>
    <form action="index.php?module=auth&action=prosesLoginUser" method="POST">
      <div class="mb-3"><label class="form-label">Username</label><input type="text" name="username" class="form-control" required autofocus></div>
      <div class="mb-4"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
      <button type="submit" class="btn btn-primary w-100 mb-3">Login</button>
    </form>
    <div class="text-center">
      <a href="index.php?module=auth&action=login" class="text-muted text-decoration-none small">← Pilih jenis login</a>
    </div>
    <div class="mt-3 pt-3 border-top text-center"><small class="text-muted">admin / admin123 · petugas / admin123</small></div>
  </div>
</div>
<?php require __DIR__.'/../component/footerjs.php'; ?>
