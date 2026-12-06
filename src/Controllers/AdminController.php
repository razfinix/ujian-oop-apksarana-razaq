<?php
namespace App\Controllers;
use App\Models\User;
use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Peminjam;
use App\Models\Peminjaman;
use App\Helpers\Upload;

class AdminController
{
    private $koneksi;
    private $userModel;

    public function __construct($koneksi)
    {
        $this->koneksi = $koneksi;
        $this->userModel = new User($koneksi);
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header("Location: index.php?module=auth&action=login");
            exit;
        }
    }

    public function dashboard()
    {
        $title = 'Dashboard Admin';
        $user = $_SESSION['user'];
        $totalUser = (new User($this->koneksi))->hitung();
        $totalAlat = (new Alat($this->koneksi))->hitung();
        $totalDipinjam = (new Peminjaman($this->koneksi))->hitungAktif();
        $totalKategori = (new Kategori($this->koneksi))->hitung();
        $totalPeminjam = (new Peminjam($this->koneksi))->hitung();

        // Peminjaman aktif
        $aktif = mysqli_query($this->koneksi, "
            SELECT p.*, pm.nama_peminjam, a.nama_alat
            FROM peminjaman p
            LEFT JOIN peminjam pm ON pm.id = p.id_peminjam
            LEFT JOIN alat a ON a.id = p.id_alat
            WHERE p.status = 'dipinjam'
            ORDER BY p.tanggal_kembali ASC
            LIMIT 10
        ");

        // Terlambat
        $terlambat = mysqli_query($this->koneksi, "
            SELECT p.*, pm.nama_peminjam, a.nama_alat
            FROM peminjaman p
            LEFT JOIN peminjam pm ON pm.id = p.id_peminjam
            LEFT JOIN alat a ON a.id = p.id_alat
            WHERE p.status = 'dipinjam' AND p.tanggal_kembali < CURDATE()
            ORDER BY p.tanggal_kembali ASC
        ");
        $jumlahTerlambat = $terlambat ? mysqli_num_rows($terlambat) : 0;

        require __DIR__ . '/../../views/admin/dashboard.php';
    }

public function profil()
    {
        $title = 'Profil Admin';
        $user = $this->userModel->ambil($_SESSION['user']['id']);
        require __DIR__ . '/../../views/admin/profil.php';
    }

    public function updateProfil()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?module=admin&action=profil");
            exit;
        }
        $id = $_SESSION['user']['id'];
        $current = $this->userModel->ambil($id);
        $data = [
            'username' => trim($_POST['username'] ?? ''),
            'nama_lengkap' => trim($_POST['nama_lengkap'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'foto' => null
        ];
        if (empty($data['username']) || empty($data['nama_lengkap'])) {
            $_SESSION['error'] = "Username dan Nama wajib diisi!";
            header("Location: index.php?module=admin&action=profil");
            exit;
        }
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $up = Upload::fotoProfil($_FILES['foto'], $current['foto'] ?? null);
            if ($up === false) {
                $_SESSION['error'] = "Upload foto gagal (jpg/png/webp max 2MB)";
                header("Location: index.php?module=admin&action=profil");
                exit;
            }
            $data['foto'] = $up;
        }
        $result = $this->userModel->updateProfil($id, $data);
        if ($result === 'username_taken') {
            $_SESSION['error'] = "Username sudah digunakan!";
        } elseif ($result === true) {
            $_SESSION['user']['username'] = $data['username'];
            $_SESSION['user']['nama_lengkap'] = $data['nama_lengkap'];
            if (!empty($data['foto'])) $_SESSION['user']['foto'] = $data['foto'];
            $_SESSION['success'] = "Profil berhasil diperbarui!";
        } else {
            $_SESSION['error'] = "Gagal memperbarui profil!";
        }
        header("Location: index.php?module=admin&action=profil");
        exit;
    }
}
