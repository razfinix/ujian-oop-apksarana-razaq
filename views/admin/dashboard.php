<?php $title = 'Dashboard Admin'; require __DIR__ . '/../component/header.php'; require __DIR__ . '/../component/user/navbar.php'; require __DIR__ . '/../component/user/sidebar.php'; ?>
<div class="main-content">

    <!-- Banner -->
    <div class="stat-card mb-4" style="background:linear-gradient(135deg,#1a1214,#7b2d3b);color:#fff;border:none;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <small class="text-uppercase" style="opacity:.7;letter-spacing:1px;">Dashboard Admin</small>
                <h4 class="mb-1 text-white">Halo, <?= htmlspecialchars($user['nama_lengkap']) ?> 👋</h4>
                <p class="mb-0" style="opacity:.85;">Pantau stok alat, kelola peminjaman, dan jaga operasional tetap rapi.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="index.php?module=peminjaman&action=index" class="btn btn-light btn-sm"><i class="fas fa-clipboard-list me-1"></i> Kelola Peminjaman</a>
                <a href="index.php?module=alat&action=index" class="btn btn-outline-light btn-sm"><i class="fas fa-tools me-1"></i> Data Alat</a>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-lg">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div><div class="text-muted small mb-1">User</div><h3 class="mb-0" style="color:#2c1e22;"><?= $totalUser ?></h3></div>
                    <div class="stat-icon" style="background:rgba(123,45,59,.12);color:#7b2d3b;"><i class="fas fa-user-shield"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div><div class="text-muted small mb-1">Peminjam</div><h3 class="mb-0" style="color:#2c1e22;"><?= $totalPeminjam ?></h3></div>
                    <div class="stat-icon" style="background:rgba(123,45,59,.08);color:#9a3a4c;"><i class="fas fa-user-tag"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div><div class="text-muted small mb-1">Alat</div><h3 class="mb-0" style="color:#2c1e22;"><?= $totalAlat ?></h3></div>
                    <div class="stat-icon" style="background:rgba(196,164,132,.2);color:#8b6914;"><i class="fas fa-tools"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div><div class="text-muted small mb-1">Dipinjam</div><h3 class="mb-0" style="color:#2c1e22;"><?= $totalDipinjam ?></h3></div>
                    <div class="stat-icon" style="background:rgba(234,179,8,.15);color:#ca8a04;"><i class="fas fa-handshake"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div><div class="text-muted small mb-1">Kategori</div><h3 class="mb-0" style="color:#2c1e22;"><?= $totalKategori ?></h3></div>
                    <div class="stat-icon" style="background:rgba(45,106,79,.12);color:#2d6a4f;"><i class="fas fa-layer-group"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Peminjaman aktif -->
    <div class="stat-card mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <small class="text-muted text-uppercase" style="letter-spacing:1px;font-size:11px;">Operasional</small>
                <h6 class="mb-0" style="color:#2c1e22;">Peminjaman Aktif</h6>
            </div>
            <a href="index.php?module=peminjaman&action=index" class="btn btn-sm btn-outline-secondary">Lihat semua</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Kode</th><th>Peminjam</th><th>Alat</th><th>Tgl Pinjam</th><th>Batas Kembali</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php if (!$aktif || mysqli_num_rows($aktif) === 0): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada peminjaman aktif.</td></tr>
                <?php else: while ($r = mysqli_fetch_assoc($aktif)): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($r['kode_peminjaman']) ?></strong></td>
                        <td><?= htmlspecialchars($r['nama_peminjam'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($r['nama_alat'] ?? '-') ?></td>
                        <td><?= $r['tanggal_pinjam'] ?></td>
                        <td><?= $r['tanggal_kembali'] ?></td>
                        <td>
                            <a href="index.php?module=peminjaman&action=kembalikan&id=<?= $r['id'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Konfirmasi pengembalian?')"><i class="fas fa-undo"></i></a>
                        </td>
                    </tr>
                <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Terlambat -->
    <div class="stat-card mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <small class="text-muted text-uppercase" style="letter-spacing:1px;font-size:11px;">Pengingat</small>
                <h6 class="mb-0" style="color:#2c1e22;">Melewati Batas Pengembalian</h6>
            </div>
            <span class="badge bg-danger"><?= $jumlahTerlambat ?> terlambat</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Kode</th><th>Peminjam</th><th>Alat</th><th>Batas Kembali</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php
                if ($terlambat) mysqli_data_seek($terlambat, 0);
                if (!$terlambat || $jumlahTerlambat === 0): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4"><i class="fas fa-check-circle text-success me-1"></i> Tidak ada yang terlambat. Bagus!</td></tr>
                <?php else: while ($r = mysqli_fetch_assoc($terlambat)): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($r['kode_peminjaman']) ?></strong></td>
                        <td><?= htmlspecialchars($r['nama_peminjam'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($r['nama_alat'] ?? '-') ?></td>
                        <td><span class="badge bg-danger"><?= $r['tanggal_kembali'] ?></span></td>
                        <td>
                            <a href="index.php?module=peminjaman&action=kembalikan&id=<?= $r['id'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Konfirmasi pengembalian?')"><i class="fas fa-undo"></i></a>
                        </td>
                    </tr>
                <?php endwhile; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php require __DIR__ . '/../component/user/footer.php'; ?>
</div>
<?php require __DIR__ . '/../component/footerjs.php'; ?>
