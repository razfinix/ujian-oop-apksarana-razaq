<?php $title='Edit User'; require __DIR__.'/../component/header.php'; require __DIR__.'/../component/user/navbar.php'; require __DIR__.'/../component/user/sidebar.php'; ?>
<div class="main-content">
<div class="topbar"><div><h5 class="mb-0 fw-bold" style="color:#2c1e22;">Edit User</h5></div>
<a href="index.php?module=user&action=index" class="btn btn-sm btn-outline-secondary">Kembali</a></div>
<div class="row justify-content-center"><div class="col-lg-6"><div class="stat-card">
<form action="index.php?module=user&action=update&id=<?=$row['id']?>" method="POST">
<div class="mb-3"><label class="form-label">Username</label><input type="text" name="username" class="form-control" value="<?=htmlspecialchars($row['username'])?>" required></div>
<div class="mb-3"><label class="form-label">Password Baru</label><input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah"></div>
<div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="nama_lengkap" class="form-control" value="<?=htmlspecialchars($row['nama_lengkap'])?>" required></div>
<div class="mb-3"><label class="form-label">Role</label><select name="role" class="form-select">
<option value="petugas" <?=$row['role']=='petugas'?'selected':''?>>Petugas</option>
<option value="admin" <?=$row['role']=='admin'?'selected':''?>>Admin</option></select></div>
<button type="submit" class="btn btn-primary w-100">Update</button></form>
</div></div></div>
<?php require __DIR__.'/../component/user/footer.php';?></div>
<?php require __DIR__.'/../component/footerjs.php';?>
