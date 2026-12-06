<?php
namespace App\Controllers;
use App\Models\Kategori;

class KategoriController
{
    private $koneksi;
    private $model;

    public function __construct($koneksi)
    {
        $this->koneksi = $koneksi;
        $this->model = new Kategori($koneksi);
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?module=auth&action=login");
            exit;
        }
    }

    public function index()
    {
        $title = 'Data Kategori';
        $data = $this->model->tampil();
        require __DIR__ . '/../../views/kategori/index.php';
    }

    public function create()
    {
        $title = 'Tambah Kategori';
        require __DIR__ . '/../../views/kategori/create.php';
    }

    public function store()
    {
        $data = [
            'nama_kategori' => trim($_POST['nama_kategori'] ?? ''),
            'deskripsi' => trim($_POST['deskripsi'] ?? '')
        ];
        if ($this->model->tambah($data)) {
            $_SESSION['success'] = 'Kategori berhasil ditambahkan';
        } else {
            $_SESSION['error'] = 'Gagal menambahkan kategori';
        }
        header("Location: index.php?module=kategori&action=index");
        exit;
    }

    public function edit($id)
    {
        $title = 'Edit Kategori';
        $row = $this->model->ambil($id);
        if (!$row) { header("Location: index.php?module=kategori&action=index"); exit; }
        require __DIR__ . '/../../views/kategori/edit.php';
    }

    public function update($id)
    {
        $data = [
            'nama_kategori' => trim($_POST['nama_kategori'] ?? ''),
            'deskripsi' => trim($_POST['deskripsi'] ?? '')
        ];
        if ($this->model->ubah($id, $data)) {
            $_SESSION['success'] = 'Kategori berhasil diubah';
        } else {
            $_SESSION['error'] = 'Gagal mengubah kategori';
        }
        header("Location: index.php?module=kategori&action=index");
        exit;
    }

    public function delete($id)
    {
        if ($this->model->hapus($id)) {
            $_SESSION['success'] = 'Kategori berhasil dihapus';
        } else {
            $_SESSION['error'] = 'Gagal menghapus (mungkin masih dipakai alat)';
        }
        header("Location: index.php?module=kategori&action=index");
        exit;
    }
}
