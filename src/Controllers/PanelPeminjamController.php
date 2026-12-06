<?php
namespace App\Controllers;

use App\Models\Peminjam;
use App\Models\Peminjaman;
use App\Helpers\Upload;

class PanelPeminjamController
{
    private $koneksi;
    private $model;

    public function __construct($koneksi)
    {
        $this->koneksi = $koneksi;
        $this->model = new Peminjam($koneksi);
        if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'peminjam') {
            header("Location: index.php?module=auth&action=loginPeminjam");
            exit;
        }
    }

    public function dashboard()
    {
        $title = 'Dashboard Peminjam';
        $user = $_SESSION['user'];
        $id = (int)$user['id'];

        $riwayat = mysqli_query($this->koneksi, "
            SELECT p.*, a.nama_alat, a.kode_alat
            FROM peminjaman p
            LEFT JOIN alat a ON a.id = p.id_alat
            WHERE p.id_peminjam = $id
            ORDER BY p.id DESC LIMIT 8
        ");
        $aktif = 0;
        $r = mysqli_query($this->koneksi, "SELECT COUNT(*) as c FROM peminjaman WHERE id_peminjam=$id AND status='dipinjam'");
        if ($r) $aktif = (int)mysqli_fetch_assoc($r)['c'];

        require __DIR__ . '/../../views/panel_peminjam/dashboard.php';
    }

    /** Form pinjam alat */
    public function pinjam()
    {
        $title = 'Pinjam Alat';
        $alat = mysqli_query($this->koneksi, "
            SELECT a.*, k.nama_kategori
            FROM alat a
            LEFT JOIN kategori k ON k.id = a.id_kategori
            WHERE a.status = 'tersedia' AND a.stok > 0
            ORDER BY a.nama_alat ASC
        ");
        $kode = $this->generateKode();
        require __DIR__ . '/../../views/panel_peminjam/pinjam.php';
    }

    public function storePinjam()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?module=panel_peminjam&action=pinjam");
            exit;
        }

        $idPeminjam = (int)$_SESSION['user']['id'];
        $idAlat = (int)($_POST['id_alat'] ?? 0);
        $jumlah = max(1, (int)($_POST['jumlah'] ?? 1));
        $tglPinjam = $_POST['tanggal_pinjam'] ?? date('Y-m-d');
        $tglKembali = $_POST['tanggal_kembali'] ?? date('Y-m-d', strtotime('+7 days'));
        $keterangan = trim($_POST['keterangan'] ?? '');
        $kode = trim($_POST['kode_peminjaman'] ?? $this->generateKode());

        // cek alat tersedia
        $stmt = mysqli_prepare($this->koneksi, "SELECT * FROM alat WHERE id=? AND status='tersedia' AND stok > 0");
        mysqli_stmt_bind_param($stmt, "i", $idAlat);
        mysqli_stmt_execute($stmt);
        $alat = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if (!$alat) {
            $_SESSION['error'] = "Alat tidak tersedia.";
            header("Location: index.php?module=panel_peminjam&action=pinjam");
            exit;
        }
        if ($jumlah > (int)$alat['stok']) {
            $_SESSION['error'] = "Stok tidak cukup.";
            header("Location: index.php?module=panel_peminjam&action=pinjam");
            exit;
        }

        $stmt = mysqli_prepare($this->koneksi, "
            INSERT INTO peminjaman (kode_peminjaman, id_peminjam, id_alat, jumlah, tanggal_pinjam, tanggal_kembali, status, keterangan)
            VALUES (?, ?, ?, ?, ?, ?, 'dipinjam', ?)
        ");
        mysqli_stmt_bind_param($stmt, "siiisss", $kode, $idPeminjam, $idAlat, $jumlah, $tglPinjam, $tglKembali, $keterangan);
        $ok = mysqli_stmt_execute($stmt);

        if ($ok) {
            // update status/stok alat
            $stokBaru = (int)$alat['stok'] - $jumlah;
            $status = $stokBaru <= 0 ? 'dipinjam' : 'tersedia';
            $stmt2 = mysqli_prepare($this->koneksi, "UPDATE alat SET stok=?, status=? WHERE id=?");
            mysqli_stmt_bind_param($stmt2, "isi", $stokBaru, $status, $idAlat);
            mysqli_stmt_execute($stmt2);

            $_SESSION['success'] = "Peminjaman berhasil dicatat.";
            header("Location: index.php?module=panel_peminjam&action=aktif");
            exit;
        }

        $_SESSION['error'] = "Gagal menyimpan peminjaman.";
        header("Location: index.php?module=panel_peminjam&action=pinjam");
        exit;
    }

    /** Daftar alat yang sedang dipinjam (untuk dikembalikan) */
    public function aktif()
    {
        $title = 'Kembalikan Alat';
        $id = (int)$_SESSION['user']['id'];
        $data = mysqli_query($this->koneksi, "
            SELECT p.*, a.nama_alat, a.kode_alat
            FROM peminjaman p
            LEFT JOIN alat a ON a.id = p.id_alat
            WHERE p.id_peminjam = $id AND p.status = 'dipinjam'
            ORDER BY p.tanggal_kembali ASC
        ");
        require __DIR__ . '/../../views/panel_peminjam/aktif.php';
    }

    public function kembalikan($id)
    {
        $id = (int)$id;
        $idPeminjam = (int)$_SESSION['user']['id'];

        $stmt = mysqli_prepare($this->koneksi, "SELECT * FROM peminjaman WHERE id=? AND id_peminjam=? AND status='dipinjam'");
        mysqli_stmt_bind_param($stmt, "ii", $id, $idPeminjam);
        mysqli_stmt_execute($stmt);
        $pinjam = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if (!$pinjam) {
            $_SESSION['error'] = "Data peminjaman tidak ditemukan.";
            header("Location: index.php?module=panel_peminjam&action=aktif");
            exit;
        }

        $today = date('Y-m-d');
        $stmt = mysqli_prepare($this->koneksi, "UPDATE peminjaman SET status='dikembalikan', tanggal_dikembalikan=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "si", $today, $id);
        mysqli_stmt_execute($stmt);

        // kembalikan stok alat
        $idAlat = (int)$pinjam['id_alat'];
        $jumlah = (int)$pinjam['jumlah'];
        mysqli_query($this->koneksi, "UPDATE alat SET stok = stok + $jumlah, status='tersedia' WHERE id=$idAlat");

        $_SESSION['success'] = "Alat berhasil dikembalikan.";
        header("Location: index.php?module=panel_peminjam&action=aktif");
        exit;
    }

    public function riwayat()
    {
        $title = 'Riwayat Peminjaman';
        $id = (int)$_SESSION['user']['id'];
        $data = mysqli_query($this->koneksi, "
            SELECT p.*, a.nama_alat, a.kode_alat
            FROM peminjaman p
            LEFT JOIN alat a ON a.id = p.id_alat
            WHERE p.id_peminjam = $id
            ORDER BY p.id DESC
        ");
        require __DIR__ . '/../../views/panel_peminjam/riwayat.php';
    }

    public function profil()
    {
        $title = 'Profil Saya';
        $user = $this->model->ambil($_SESSION['user']['id']);
        require __DIR__ . '/../../views/panel_peminjam/profil.php';
    }

    public function updateProfil()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?module=panel_peminjam&action=profil");
            exit;
        }
        $id = $_SESSION['user']['id'];
        $current = $this->model->ambil($id);
        $data = [
            'nama_peminjam' => trim($_POST['nama_lengkap'] ?? ''),
            'username' => trim($_POST['username'] ?? ''),
            'kelas' => trim($_POST['kelas'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'foto' => null
        ];

        $fotoBaru = null;
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $up = Upload::fotoProfil($_FILES['foto'], $current['foto'] ?? null);
            if ($up === false) {
                $_SESSION['error'] = "Upload foto gagal (jpg/png/webp max 2MB)";
                header("Location: index.php?module=panel_peminjam&action=profil");
                exit;
            }
            $fotoBaru = $up;
            $data['foto'] = $fotoBaru;
        }

        $result = $this->model->updateProfil($id, $data);
        if ($result === 'username_taken') {
            $_SESSION['error'] = "Username sudah dipakai!";
        } elseif ($result === true) {
            $_SESSION['user']['nama_lengkap'] = $data['nama_peminjam'];
            $_SESSION['user']['username'] = $data['username'];
            $_SESSION['user']['kelas'] = $data['kelas'];
            if ($fotoBaru) $_SESSION['user']['foto'] = $fotoBaru;
            $_SESSION['success'] = "Profil berhasil diperbarui!";
        } else {
            $_SESSION['error'] = "Gagal memperbarui profil!";
        }
        header("Location: index.php?module=panel_peminjam&action=profil");
        exit;
    }

    private function generateKode()
    {
        $r = mysqli_query($this->koneksi, "SELECT kode_peminjaman FROM peminjaman ORDER BY id DESC LIMIT 1");
        $row = mysqli_fetch_assoc($r);
        if ($row) {
            $num = (int) substr($row['kode_peminjaman'], 3) + 1;
            return 'PJM' . str_pad($num, 4, '0', STR_PAD_LEFT);
        }
        return 'PJM0001';
    }
}
