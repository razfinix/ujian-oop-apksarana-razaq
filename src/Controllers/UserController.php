<?php
namespace App\Controllers;
use App\Models\User;

class UserController
{
    private $koneksi;
    private $model;

    public function __construct($koneksi)
    {
        $this->koneksi = $koneksi;
        $this->model = new User($koneksi);
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header("Location: index.php?module=auth&action=login");
            exit;
        }
    }

    public function index()
    {
        $title = 'Kelola User';
        $data = $this->model->tampil();
        require __DIR__ . '/../../views/admin/user_index.php';
    }

    public function create()
    {
        $title = 'Tambah User';
        require __DIR__ . '/../../views/admin/user_create.php';
    }

    public function store()
    {
        $data = [
            'username' => trim($_POST['username'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'nama_lengkap' => trim($_POST['nama_lengkap'] ?? ''),
            'role' => $_POST['role'] ?? 'petugas'
        ];
        if ($this->model->tambah($data)) {
            $_SESSION['success'] = 'User berhasil ditambahkan';
        } else {
            $_SESSION['error'] = 'Gagal menambah user (username mungkin sudah ada)';
        }
        header("Location: index.php?module=user&action=index");
        exit;
    }

    public function edit($id)
    {
        $title = 'Edit User';
        $row = $this->model->ambil($id);
        if (!$row) { header("Location: index.php?module=user&action=index"); exit; }
        require __DIR__ . '/../../views/admin/user_edit.php';
    }

    public function update($id)
    {
        $data = [
            'username' => trim($_POST['username'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'nama_lengkap' => trim($_POST['nama_lengkap'] ?? ''),
            'role' => $_POST['role'] ?? 'petugas'
        ];
        if ($this->model->ubah($id, $data)) {
            $_SESSION['success'] = 'User berhasil diubah';
        } else {
            $_SESSION['error'] = 'Gagal mengubah user';
        }
        header("Location: index.php?module=user&action=index");
        exit;
    }

    public function delete($id)
    {
        if ($id == $_SESSION['user']['id']) {
            $_SESSION['error'] = 'Tidak bisa menghapus akun sendiri';
        } elseif ($this->model->hapus($id)) {
            $_SESSION['success'] = 'User berhasil dihapus';
        } else {
            $_SESSION['error'] = 'Gagal menghapus user';
        }
        header("Location: index.php?module=user&action=index");
        exit;
    }
}
