<?php $title='Riwayat'; require __DIR__.'/../component/header.php'; require __DIR__.'/../component/peminjam/navbar.php'; require __DIR__.'/../component/peminjam/sidebar.php'; ?>
<div class="main-content">
  <div class="topbar"><h5 class="mb-0 fw-bold" style="color:#2c1e22;">Riwayat Peminjaman</h5></div>
  <div class="stat-card">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>#</th><th>Kode</th><th>Alat</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Dikembalikan</th><th>Status</th></tr></thead>
        <tbody>
        <?php $no=1; if($data) while($r=mysqli_fetch_assoc($data)): ?>
          <tr>
            <td><?=$no++?></td>
            <td><?=htmlspecialchars($r['kode_peminjaman'])?></td>
            <td><?=htmlspecialchars($r['nama_alat']??'-')?></td>
            <td><?=$r['tanggal_pinjam']?></td>
            <td><?=$r['tanggal_kembali']?></td>
            <td><?=$r['tanggal_dikembalikan']??'-'?></td>
            <td><span class="badge bg-<?= $r['status']=='dipinjam'?'warning':($r['status']=='dikembalikan'?'success':'danger') ?>"><?=$r['status']?></span></td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php require __DIR__.'/../component/peminjam/footer.php'; ?>
</div>
<?php require __DIR__.'/../component/footerjs.php'; ?>
