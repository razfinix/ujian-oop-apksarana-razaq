<?php $title='Tambah User'; require __DIR__.'/../component/header.php'; require __DIR__.'/../component/user/navbar.php'; require __DIR__.'/../component/user/sidebar.php'; ?>
<div class="main-content">
<div class="topbar"><div><h5 class="mb-0 fw-bold" style="color:#2c1e22;">Tambah User</h5></div>
<a href="index.php?module=user&action=index" class="btn btn-sm btn-outline-secondary">Kembali</a></div>
<div class="row justify-content-center"><div class="col-lg-6"><div class="stat-card">
<form action="index.php?module=user&action=store" method="POST">
<div class="mb-3"><label class="form-label">Username</label><input type="text" name="username" class="form-control" required></div>
<div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
<div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="nama_lengkap" class="form-control" required></div>
<div class="mb-3"><label class="form-label">Role</label><select name="role" class="form-select"><option value="petugas">Petugas</option><option value="admin">Admin</option></select></div>
<button type="submit" class="btn btn-primary w-100">Simpan</button></form>
</div></div></div>
<?php require __DIR__.'/../component/user/footer.php';?></div>
<?php require __DIR__.'/../component/footerjs.php';?>
