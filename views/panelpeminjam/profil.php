<?php $title='Profil'; require __DIR__.'/../component/header.php'; require __DIR__.'/../component/peminjam/navbar.php'; require __DIR__.'/../component/peminjam/sidebar.php'; ?>
<div class="main-content">
  <div class="topbar"><h5 class="mb-0 fw-bold" style="color:#2c1e22;">Profil Saya</h5></div>
  <div class="row justify-content-center"><div class="col-lg-6"><div class="stat-card">
    <?php if(isset($_SESSION['success'])):?><div class="alert alert-success"><?=$_SESSION['success'];unset($_SESSION['success']);?></div><?php endif;?>
    <?php if(isset($_SESSION['error'])):?><div class="alert alert-danger"><?=$_SESSION['error'];unset($_SESSION['error']);?></div><?php endif;?>
    <div class="text-center mb-3">
      <?php if(!empty($user['foto'])): ?>
        <img src="assets/uploads/profil/<?= htmlspecialchars($user['foto']) ?>" style="width:96px;height:96px;border-radius:50%;object-fit:cover;">
      <?php else: ?>
        <div style="width:96px;height:96px;border-radius:50%;background:#e8ddd5;display:inline-flex;align-items:center;justify-content:center;font-size:2rem;color:#7b2d3b;"><i class="fas fa-user"></i></div>
      <?php endif; ?>
    </div>
    <form action="index.php?module=panel_peminjam&action=updateProfil" method="POST" enctype="multipart/form-data">
      <div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="nama_lengkap" class="form-control" value="<?=htmlspecialchars($user['nama_peminjam'])?>" required></div>
      <div class="mb-3"><label class="form-label">Kelas</label><input type="text" name="kelas" class="form-control" value="<?=htmlspecialchars($user['kelas']??'')?>"></div>
      <div class="mb-3"><label class="form-label">Username</label><input type="text" name="username" class="form-control" value="<?=htmlspecialchars($user['username']??'')?>" required></div>
      <div class="mb-3"><label class="form-label">Password Baru</label><input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah"></div>
      <div class="mb-4"><label class="form-label">Foto Profil</label><input type="file" name="foto" class="form-control" accept="image/jpeg,image/png,image/webp"></div>
      <button type="submit" class="btn btn-primary w-100">Simpan</button>
    </form>
  </div></div></div>
  <?php require __DIR__.'/../component/peminjam/footer.php'; ?>
</div>
<?php require __DIR__.'/../component/footerjs.php'; ?>
