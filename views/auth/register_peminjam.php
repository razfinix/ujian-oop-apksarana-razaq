<?php $title='Daftar Peminjam'; require __DIR__.'/../component/header.php'; ?>
<div class="login-container">
  <div class="login-card" style="max-width:440px;">
    <div class="text-center mb-4">
      <h4 class="fw-bold mb-1" style="color:#2c1e22;">Daftar Akun Peminjam</h4>
      <p class="text-muted mb-0">Isi data untuk membuat akun</p>
    </div>
    <?php if(isset($_SESSION['error'])):?><div class="alert alert-danger"><?=$_SESSION['error'];unset($_SESSION['error']);?></div><?php endif;?>
    <form action="index.php?module=auth&action=prosesRegisterPeminjam" method="POST" enctype="multipart/form-data">
      <div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="nama_lengkap" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Kelas</label><input type="text" name="kelas" class="form-control" placeholder="Contoh: XII RPL 1"></div>
      <div class="mb-3"><label class="form-label">Username</label><input type="text" name="username" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
      <div class="mb-4"><label class="form-label">Foto Profil (opsional)</label><input type="file" name="foto" class="form-control" accept="image/jpeg,image/png,image/webp"></div>
      <button type="submit" class="btn btn-primary w-100 mb-3">Daftar</button>
    </form>
    <div class="text-center">
      <a href="index.php?module=auth&action=loginPeminjam" class="text-muted text-decoration-none small">Sudah punya akun? Login</a>
    </div>
  </div>
</div>
<?php require __DIR__.'/../component/footerjs.php'; ?>
