<?php $title='Edit Kategori'; require __DIR__.'/../component/header.php'; require __DIR__.'/../component/user/navbar.php'; require __DIR__.'/../component/user/sidebar.php'; ?>
<div class="main-content">
<div class="topbar"><div><h5 class="mb-0 fw-bold" style="color:#2c1e22;">Edit Kategori</h5></div>
<a href="index.php?module=kategori&action=index" class="btn btn-sm btn-outline-secondary">Kembali</a></div>
<div class="row justify-content-center"><div class="col-lg-6"><div class="stat-card">
<form action="index.php?module=kategori&action=update&id=<?=$row['id']?>" method="POST">
<div class="mb-3"><label class="form-label">Nama Kategori</label><input type="text" name="nama_kategori" class="form-control" value="<?=htmlspecialchars($row['nama_kategori'])?>" required></div>
<div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="deskripsi" class="form-control" rows="3"><?=htmlspecialchars($row['deskripsi']??'')?></textarea></div>
<button type="submit" class="btn btn-primary w-100">Update</button></form>
</div></div></div>
<?php require __DIR__.'/../component/user/footer.php';?></div>
<?php require __DIR__.'/../component/footerjs.php';?>
