<?php $title='Tambah Peminjam'; require __DIR__.'/../component/header.php'; require __DIR__.'/../component/user/navbar.php'; require __DIR__.'/../component/user/sidebar.php'; ?>
<div class="main-content">
<div class="topbar"><div><h5 class="mb-0 fw-bold" style="color:#2c1e22;">Tambah Peminjam</h5></div>
<a href="index.php?module=peminjam&action=index" class="btn btn-sm btn-outline-secondary">Kembali</a></div>
<div class="row justify-content-center"><div class="col-lg-6"><div class="stat-card">
<form action="index.php?module=peminjam&action=store" method="POST">
<div class="mb-3"><label class="form-label">Kode</label><input type="text" name="kode_peminjam" class="form-control" value="<?= $kode ?>" required></div>
<div class="mb-3"><label class="form-label">Nama Peminjam</label><input type="text" name="nama_peminjam" class="form-control" required></div>
<div class="mb-3"><label class="form-label">Username (login)</label><input type="text" name="username" class="form-control" required></div>
<div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" placeholder="Default: admin123"></div>
<div class="mb-3"><label class="form-label">Kelas</label><input type="text" name="kelas" class="form-control"></div>
<div class="mb-3"><label class="form-label">Identitas</label><input type="text" name="identitas" class="form-control"></div>
<div class="mb-3"><label class="form-label">No HP</label><input type="text" name="no_hp" class="form-control"></div>
<div class="mb-3"><label class="form-label">Keterangan</label><textarea name="keterangan" class="form-control" rows="2"></textarea></div>
<button type="submit" class="btn btn-primary w-100">Simpan</button></form>
</div></div></div>
<?php require __DIR__.'/../component/user/footer.php';?></div>
<?php require __DIR__.'/../component/footerjs.php';?>
