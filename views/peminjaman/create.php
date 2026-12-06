<?php $title='Input Peminjaman'; require __DIR__.'/../component/header.php'; require __DIR__.'/../component/user/navbar.php'; require __DIR__.'/../component/user/sidebar.php'; ?>
<div class="main-content">
<div class="topbar"><div><h5 class="mb-0 fw-bold" style="color:#2c1e22;">Input Peminjaman</h5></div>
<a href="index.php?module=peminjaman&action=index" class="btn btn-sm btn-outline-secondary">Kembali</a></div>
<div class="row justify-content-center"><div class="col-lg-7"><div class="stat-card">
<form action="index.php?module=peminjaman&action=store" method="POST">
<div class="mb-3"><label class="form-label">Kode Peminjaman</label><input type="text" name="kode_peminjaman" class="form-control" value="<?=$kode?>" required></div>
<div class="mb-3"><label class="form-label">Peminjam</label><select name="id_peminjam" class="form-select" required><option value="">-- Pilih Peminjam --</option>
<?php while($p=mysqli_fetch_assoc($peminjam)):?><option value="<?=$p['id']?>"><?=htmlspecialchars($p['kode_peminjam'].' - '.$p['nama_peminjam'])?></option><?php endwhile;?></select></div>
<div class="mb-3"><label class="form-label">Alat (tersedia)</label><select name="id_alat" class="form-select" required><option value="">-- Pilih Alat --</option>
<?php while($a=mysqli_fetch_assoc($alat)):?><option value="<?=$a['id']?>"><?=htmlspecialchars($a['kode_alat'].' - '.$a['nama_alat'])?></option><?php endwhile;?></select></div>
<div class="row"><div class="col-md-4 mb-3"><label class="form-label">Jumlah</label><input type="number" name="jumlah" class="form-control" value="1" min="1"></div>
<div class="col-md-4 mb-3"><label class="form-label">Tgl Pinjam</label><input type="date" name="tanggal_pinjam" class="form-control" value="<?=date('Y-m-d')?>" required></div>
<div class="col-md-4 mb-3"><label class="form-label">Tgl Kembali</label><input type="date" name="tanggal_kembali" class="form-control" value="<?=date('Y-m-d',strtotime('+7 days'))?>" required></div></div>
<div class="mb-3"><label class="form-label">Keterangan</label><textarea name="keterangan" class="form-control" rows="2"></textarea></div>
<button type="submit" class="btn btn-primary w-100">Simpan Peminjaman</button></form>
</div></div></div>
<?php require __DIR__.'/../component/user/footer.php';?></div>
<?php require __DIR__.'/../component/footerjs.php';?>
