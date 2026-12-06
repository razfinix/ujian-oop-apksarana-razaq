<?php $title = 'Dashboard Petugas'; require __DIR__ . '/../component/header.php'; require __DIR__ . '/../component/user/navbar.php'; require __DIR__ . '/../component/user/sidebar.php'; ?>
<div class="main-content">

    <div class="stat-card mb-4" style="background:linear-gradient(135deg,#1a1214,#7b2d3b);color:#fff;border:none;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <small class="text-uppercase" style="opacity:.7;letter-spacing:1px;">Dashboard Petugas</small>
                <h4 class="mb-1 text-white">Halo, <?= htmlspecialchars($user['nama_lengkap']) ?> 👋</h4>
                <p class="mb-0" style="opacity:.85;">Input peminjaman, proses pengembalian, dan pantau alat yang sedang dipinjam.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="index.php?module=peminjaman&action=create" class="btn btn-light btn-sm"><i class="fas fa-plus me-1"></i> Input Peminjaman</a>
                <a href="index.php?module=peminjaman&action=index" class="btn btn-outline-light btn-sm"><i class="fas fa-list me-1"></i> Daftar Peminjaman</a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="stat-card"><div class="text-muted small mb-1">Total Alat</div><h3 class="mb-0" style="color:#2c1e22;"><?= $totalAlat ?></h3></div></div>
        <div class="col-md-4"><div class="stat-card"><div class="text-muted small mb-1">Sedang Dipinjam</div><h3 class="mb-0" style="color:#2c1e22;"><?= $totalDipinjam ?></h3></div></div>
        <div class="col-md-4"><div class="stat-card"><div class="text-muted small mb-1">Data Peminjam</div><h3 class="mb-0" style="color:#2c1e22;"><?= $totalPeminjam ?></h3></div></div>
    </div>

    <div class="stat-card mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0" style="color:#2c1e22;">Peminjaman Aktif</h6>
            <a href="index.php?module=peminjaman&action=index" class="btn btn-sm btn-outline-secondary">Lihat semua</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Kode</th><th>Peminjam</th><th>Alat</th><th>Batas Kembali</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php if (!$aktif || mysqli_num_rows($aktif) === 0): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada peminjaman aktif.</td></tr>
                <?php else: while ($r = mysqli_fetch_assoc($aktif)): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($r['kode_peminjaman']) ?></strong></td>
                        <td><?= htmlspecialchars($r['nama_peminjam'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($r['nama_alat'] ?? '-') ?></td>
                        <td><?= $r['tanggal_kembali'] ?></td>
                        <td><a href="index.php?module=peminjaman&action=kembalikan&id=<?= $r['id'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Konfirmasi pengembalian?')"><i class="fas fa-undo"></i></a></td>
                    </tr>
                <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="stat-card mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0" style="color:#2c1e22;">Terlambat Dikembalikan</h6>
            <span class="badge bg-danger"><?= $jumlahTerlambat ?></span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Kode</th><th>Peminjam</th><th>Alat</th><th>Batas</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php
                if ($terlambat) mysqli_data_seek($terlambat, 0);
                if (!$terlambat || $jumlahTerlambat === 0): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4"><i class="fas fa-check-circle text-success me-1"></i> Tidak ada yang terlambat.</td></tr>
                <?php else: while ($r = mysqli_fetch_assoc($terlambat)): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($r['kode_peminjaman']) ?></strong></td>
                        <td><?= htmlspecialchars($r['nama_peminjam'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($r['nama_alat'] ?? '-') ?></td>
                        <td><span class="badge bg-danger"><?= $r['tanggal_kembali'] ?></span></td>
                        <td><a href="index.php?module=peminjaman&action=kembalikan&id=<?= $r['id'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Konfirmasi pengembalian?')"><i class="fas fa-undo"></i></a></td>
                    </tr>
                <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php require __DIR__ . '/../component/user/footer.php'; ?>
</div>
<?php require __DIR__ . '/../component/footerjs.php'; ?>
