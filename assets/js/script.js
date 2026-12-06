document.addEventListener('DOMContentLoaded', function () {
    // Konfirmasi hapus
    document.querySelectorAll('.btn-hapus').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            if (!confirm('Yakin ingin menghapus data ini?')) {
                e.preventDefault();
            }
        });
    });

    // Auto hide alert
    setTimeout(function () {
        document.querySelectorAll('.alert').forEach(function (el) {
            el.style.transition = 'opacity 0.5s';
            el.style.opacity = '0';
            setTimeout(function () { el.remove(); }, 500);
        });
    }, 4000);

    // Toggle sidebar mobile
    var toggle = document.getElementById('toggleSidebar');
    var sidebar = document.getElementById('sidebarAdmin');
    if (toggle && sidebar) {
        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('d-none');
        });
    }
});
