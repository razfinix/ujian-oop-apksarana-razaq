<?php $title='Pinjam Alat'; require __DIR__.'/../component/header.php'; require __DIR__.'/../component/peminjam/navbar.php'; require __DIR__.'/../component/peminjam/sidebar.php'; ?>
<div class="main-content">
  <div class="topbar">
    <div><h5 class="mb-0 fw-bold" style="color:#2c1e22;">Pinjam Alat</h5>
    <small class="text-muted">Pilih alat yang tersedia</small></div>
  </div>
  <?php if(isset($_SESSION['error'])):?><div class="alert alert-danger"><?=$_SESSION['error'];unset($_SESSION['error']);?></div><?php endif;?>
  <?php if(isset($_SESSION['success'])):?><div class="alert alert-success"><?=$_SESSION['success'];unset($_SESSION['success']);?></div><?php endif;?>

  <div class="row justify-content-center">
    <div class="col-lg-7">
      <div class="stat-card">
        <form action="index.php?module=panel_peminjam&action=storePinjam" method="POST">
          <div class="mb-3">
            <label class="form-label">Kode Peminjaman</label>
            <input type="text" name="kode_peminjaman" class="form-control" value="<?= htmlspecialchars($kode) ?>" readonly>
          </div>
          <div class="mb-3">
            <label class="form-label">Alat</label>
            <select name="id_alat" class="form-select" required>
              <option value="">-- Pilih alat tersedia --</option>
              <?php if($alat) while($a = mysqli_fetch_assoc($alat)): ?>
                <option value="<?= $a['id'] ?>">
                  <?= htmlspecialchars($a['kode_alat'].' - '.$a['nama_alat']) ?>
                  (stok: <?= (int)$a['stok'] ?><?= !empty($a['nama_kategori']) ? ', '.$a['nama_kategori'] : '' ?>)
                </option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Jumlah</label>
              <input type="number" name="jumlah" class="form-control" value="1" min="1" required>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Tgl Pinjam</label>
              <input type="date" name="tanggal_pinjam" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Tgl Kembali</label>
              <input type="date" name="tanggal_kembali" class="form-control" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="2" placeholder="Opsional"></textarea>
          </div>
          <button type="submit" class="btn btn-primary w-100"><i class="fas fa-hand-holding me-1"></i> Ajukan Peminjaman</button>
        </form>
      </div>
    </div>
  </div>
  <?php require __DIR__.'/../component/peminjam/footer.php'; ?>
</div>
<?php require __DIR__.'/../component/footerjs.php'; ?>
