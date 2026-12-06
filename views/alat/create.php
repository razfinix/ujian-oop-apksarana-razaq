<?php $title='Tambah Alat'; require __DIR__.'/../component/header.php'; require __DIR__.'/../component/user/navbar.php'; require __DIR__.'/../component/user/sidebar.php'; ?>
<div class="main-content">
<div class="topbar"><div><h5 class="mb-0 fw-bold" style="color:#2c1e22;">Tambah Alat</h5></div>
<a href="index.php?module=alat&action=index" class="btn btn-sm btn-outline-secondary">Kembali</a></div>
<div class="row justify-content-center"><div class="col-lg-7"><div class="stat-card">
<form action="index.php?module=alat&action=store" method="POST">
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Kode Alat</label><input type="text" name="kode_alat" class="form-control" required></div>
<div class="col-md-6 mb-3"><label class="form-label">Nama Alat</label><input type="text" name="nama_alat" class="form-control" required></div></div>
<div class="mb-3"><label class="form-label">Kategori</label><select name="id_kategori" class="form-select" required><option value="">-- Pilih --</option>
<?php while($k=mysqli_fetch_assoc($kategori)):?><option value="<?=$k['id']?>"><?=htmlspecialchars($k['nama_kategori'])?></option><?php endwhile;?></select></div>
<div class="row"><div class="col-md-4 mb-3"><label class="form-label">Kondisi</label><select name="kondisi" class="form-select"><option value="baik">Baik</option><option value="rusak_ringan">Rusak Ringan</option><option value="rusak_berat">Rusak Berat</option></select></div>
<div class="col-md-4 mb-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="tersedia">Tersedia</option><option value="maintenance">Maintenance</option></select></div>
<div class="col-md-4 mb-3"><label class="form-label">Stok</label><input type="number" name="stok" class="form-control" value="1" min="1"></div></div>
<div class="mb-3"><label class="form-label">Keterangan</label><textarea name="keterangan" class="form-control" rows="2"></textarea></div>
<button type="submit" class="btn btn-primary w-100">Simpan</button></form>
</div></div></div>
<?php require __DIR__.'/../component/user/footer.php';?></div>
<?php require __DIR__.'/../component/footerjs.php';?>
