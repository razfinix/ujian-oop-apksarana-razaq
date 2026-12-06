<?php $title = 'Beranda'; require __DIR__ . '/../component/header.php'; require __DIR__ . '/../component/tamu/navbar.php'; ?>
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="display-5 text-white">Sistem <span>Peminjaman Alat Sarana</span></h1>
                <p class="lead mb-4">Kelola peminjaman alat sarana dengan mudah dan terorganisir. Khusus untuk Admin & Petugas.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="index.php?module=auth&action=loginUser" class="btn btn-primary btn-lg">Mulai Sekarang</a>
                    <a href="index.php?module=home&action=fitur" class="btn btn-outline-light btn-lg">Lihat Fitur</a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-center">
                <i class="fas fa-tools fa-8x" style="color:#c9a0a8;opacity:0.5;"></i>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/../component/tamu/footer.php'; require __DIR__ . '/../component/footerjs.php'; ?>
