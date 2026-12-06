<?php
namespace App\Controllers;

use App\Models\User;
use App\Models\Peminjam;
use App\Helpers\Upload;

class AuthController
{
    private $koneksi;

    public function __construct($koneksi)
    {
        $this->koneksi = $koneksi;
    }

    public function login()
    {
        if (isset($_SESSION['user'])) {
            $role = $_SESSION['user']['role'];
            if ($role === 'admin') { header("Location: index.php?module=admin&action=dashboard"); exit; }
            if ($role === 'petugas') { header("Location: index.php?module=petugas&action=dashboard"); exit; }
            if ($role === 'peminjam') { header("Location: index.php?module=panel_peminjam&action=dashboard"); exit; }
        }
        require __DIR__ . '/../../views/auth/login.php';
    }

    public function loginUser()
    {
        require __DIR__ . '/../../views/auth/login_user.php';
    }

    public function prosesLoginUser()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?module=auth&action=loginUser"); exit;
        }
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $user = (new User($this->koneksi))->login($username, $password);
        if ($user) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'username' => $user['username'],
                'nama_lengkap' => $user['nama_lengkap'],
                'role' => $user['role'],
                'foto' => $user['foto'] ?? null,
                'tipe' => 'user'
            ];
            header("Location: index.php?module=" . $user['role'] . "&action=dashboard"); exit;
        }
        $_SESSION['error'] = "Username atau password salah!";
        header("Location: index.php?module=auth&action=loginUser"); exit;
    }

    public function loginPeminjam()
    {
        require __DIR__ . '/../../views/auth/login_peminjam.php';
    }

    public function prosesLoginPeminjam()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?module=auth&action=loginPeminjam"); exit;
        }
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $user = (new Peminjam($this->koneksi))->login($username, $password);
        if ($user) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'username' => $user['username'],
                'nama_lengkap' => $user['nama_peminjam'],
                'role' => 'peminjam',
                'kelas' => $user['kelas'] ?? '',
                'foto' => $user['foto'] ?? null,
                'tipe' => 'peminjam'
            ];
            header("Location: index.php?module=panel_peminjam&action=dashboard"); exit;
        }
        $_SESSION['error'] = "Username atau password salah!";
        header("Location: index.php?module=auth&action=loginPeminjam"); exit;
    }

    public function registerPeminjam()
    {
        require __DIR__ . '/../../views/auth/register_peminjam.php';
    }

    public function prosesRegisterPeminjam()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?module=auth&action=registerPeminjam"); exit;
        }
        $data = [
            'nama_peminjam' => trim($_POST['nama_lengkap'] ?? ''),
            'kelas' => trim($_POST['kelas'] ?? ''),
            'username' => trim($_POST['username'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'foto' => null
        ];
        if (empty($data['nama_peminjam']) || empty($data['username']) || empty($data['password'])) {
            $_SESSION['error'] = "Nama, username, dan password wajib diisi!";
            header("Location: index.php?module=auth&action=registerPeminjam"); exit;
        }
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $upload = Upload::fotoProfil($_FILES['foto']);
            if ($upload === false) {
                $_SESSION['error'] = "Upload foto gagal (jpg/png/webp, max 2MB)";
                header("Location: index.php?module=auth&action=registerPeminjam"); exit;
            }
            if ($upload) $data['foto'] = $upload;
        }
        $result = (new Peminjam($this->koneksi))->daftar($data);
        if ($result === 'username_taken') {
            $_SESSION['error'] = "Username sudah dipakai!";
            header("Location: index.php?module=auth&action=registerPeminjam"); exit;
        }
        if ($result === true) {
            $_SESSION['success'] = "Pendaftaran berhasil! Silakan login.";
            header("Location: index.php?module=auth&action=loginPeminjam"); exit;
        }
        $_SESSION['error'] = "Gagal mendaftar.";
        header("Location: index.php?module=auth&action=registerPeminjam"); exit;
    }

    public function logout()
    {
        session_unset();
        session_destroy();
        header("Location: index.php"); exit;
    }
}
