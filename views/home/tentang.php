<?php $title = 'Tentang'; require __DIR__ . '/../component/header.php'; require __DIR__ . '/../component/tamu/navbar.php'; ?>
<section class="page-content">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 text-center">
                <h2 class="fw-bold mb-3" style="color:#2c1e22;">Tentang Sistem</h2>
                <p class="text-muted mb-4" style="line-height:1.8;">
                    <strong style="color:#2c1e22;">Peminjaman Berbasis Web</strong> dibangun dengan PHP OOP dan MySQL
                    untuk memudahkan pengelolaan alat sarana. Dilengkapi role Admin dan Petugas.
                </p>
                <a href="index.php?module=auth&action=loginUser" class="btn btn-primary">Login ke Sistem</a>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/../component/tamu/footer.php'; require __DIR__ . '/../component/footerjs.php'; ?>
