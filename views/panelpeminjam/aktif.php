<?php $title='Kembalikan Alat'; require __DIR__.'/../component/header.php'; require __DIR__.'/../component/peminjam/navbar.php'; require __DIR__.'/../component/peminjam/sidebar.php'; ?>
<div class="main-content">
  <div class="topbar">
    <div><h5 class="mb-0 fw-bold" style="color:#2c1e22;">Alat yang Sedang Dipinjam</h5>
    <small class="text-muted">Klik tombol kembalikan jika sudah selesai</small></div>
    <a href="index.php?module=panel_peminjam&action=pinjam" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i> Pinjam Lagi</a>
  </div>
  <?php if(isset($_SESSION['success'])):?><div class="alert alert-success"><?=$_SESSION['success'];unset($_SESSION['success']);?></div><?php endif;?>
  <?php if(isset($_SESSION['error'])):?><div class="alert alert-danger"><?=$_SESSION['error'];unset($_SESSION['error']);?></div><?php endif;?>

  <div class="stat-card">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <th>Kode</th>
            <th>Alat</th>
            <th>Jumlah</th>
            <th>Tgl Pinjam</th>
            <th>Batas Kembali</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php if(!$data || mysqli_num_rows($data)===0): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada alat yang sedang dipinjam.</td></tr>
        <?php else: while($r = mysqli_fetch_assoc($data)):
          $lewat = $r['tanggal_kembali'] < date('Y-m-d');
        ?>
          <tr>
            <td><strong><?= htmlspecialchars($r['kode_peminjaman']) ?></strong></td>
            <td><?= htmlspecialchars(($r['kode_alat']??'').' '.$r['nama_alat']) ?></td>
            <td><?= (int)$r['jumlah'] ?></td>
            <td><?= $r['tanggal_pinjam'] ?></td>
            <td>
              <?php if($lewat): ?>
                <span class="badge bg-danger"><?= $r['tanggal_kembali'] ?> (terlambat)</span>
              <?php else: ?>
                <?= $r['tanggal_kembali'] ?>
              <?php endif; ?>
            </td>
            <td>
              <a href="index.php?module=panel_peminjam&action=kembalikan&id=<?= $r['id'] ?>"
                 class="btn btn-sm btn-success"
                 onclick="return confirm('Kembalikan alat ini?')">
                <i class="fas fa-undo me-1"></i> Kembalikan
              </a>
            </td>
          </tr>
        <?php endwhile; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php require __DIR__.'/../component/peminjam/footer.php'; ?>
</div>
<?php require __DIR__.'/../component/footerjs.php'; ?>
