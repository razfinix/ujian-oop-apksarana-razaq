<?php $title='Dashboard Peminjam'; require __DIR__.'/../component/header.php'; require __DIR__.'/../component/peminjam/navbar.php'; require __DIR__.'/../component/peminjam/sidebar.php'; ?>
<div class="main-content">
  <div class="stat-card mb-4" style="background:linear-gradient(135deg,#1a1214,#7b2d3b);color:#fff;border:none;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <h4 class="mb-1 text-white">Halo, <?= htmlspecialchars($user['nama_lengkap']) ?> 👋</h4>
        <p class="mb-0" style="opacity:.85;">Pinjam alat dan kembalikan lewat menu di samping.</p>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <a href="index.php?module=panel_peminjam&action=pinjam" class="btn btn-light btn-sm"><i class="fas fa-hand-holding me-1"></i> Pinjam Alat</a>
        <a href="index.php?module=panel_peminjam&action=aktif" class="btn btn-outline-light btn-sm"><i class="fas fa-undo me-1"></i> Kembalikan</a>
      </div>
    </div>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-md-4"><div class="stat-card"><div class="text-muted small mb-1">Sedang Dipinjam</div><h3 class="mb-0" style="color:#2c1e22;"><?= $aktif ?></h3></div></div>
    <div class="col-md-4"><div class="stat-card"><div class="text-muted small mb-1">Kelas</div><h5 class="mb-0" style="color:#2c1e22;"><?= htmlspecialchars($user['kelas'] ?? '-') ?></h5></div></div>
  </div>

  <div class="stat-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h6 class="mb-0" style="color:#2c1e22;">Riwayat Terbaru</h6>
      <a href="index.php?module=panel_peminjam&action=riwayat" class="btn btn-sm btn-outline-secondary">Semua</a>
    </div>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Kode</th><th>Alat</th><th>Pinjam</th><th>Kembali</th><th>Status</th></tr></thead>
        <tbody>
        <?php if(!$riwayat || mysqli_num_rows($riwayat)==0): ?>
          <tr><td colspan="5" class="text-center text-muted py-3">Belum ada riwayat. Mulai pinjam alat yuk.</td></tr>
        <?php else: while($r=mysqli_fetch_assoc($riwayat)): ?>
          <tr>
            <td><?= htmlspecialchars($r['kode_peminjaman']) ?></td>
            <td><?= htmlspecialchars($r['nama_alat'] ?? '-') ?></td>
            <td><?= $r['tanggal_pinjam'] ?></td>
            <td><?= $r['tanggal_kembali'] ?></td>
            <td><span class="badge bg-<?= $r['status']=='dipinjam'?'warning':($r['status']=='dikembalikan'?'success':'danger') ?>"><?= $r['status'] ?></span></td>
          </tr>
        <?php endwhile; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php require __DIR__.'/../component/peminjam/footer.php'; ?>
</div>
<?php require __DIR__.'/../component/footerjs.php'; ?>
