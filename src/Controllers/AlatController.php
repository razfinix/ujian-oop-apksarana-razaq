<?php
namespace App\Controllers;
use App\Models\Alat;
use App\Models\Kategori;

class AlatController
{
    private $koneksi;
    private $model;
    private $kategoriModel;

    public function __construct($koneksi)
    {
        $this->koneksi = $koneksi;
        $this->model = new Alat($koneksi);
        $this->kategoriModel = new Kategori($koneksi);
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?module=auth&action=login");
            exit;
        }
    }

    public function index()
    {
        $title = 'Data Alat';
        $data = $this->model->tampil();
        require __DIR__ . '/../../views/alat/index.php';
    }

    public function create()
    {
        $title = 'Tambah Alat';
        $kategori = $this->kategoriModel->tampil();
        require __DIR__ . '/../../views/alat/create.php';
    }

    public function store()
    {
        $data = [
            'kode_alat' => trim($_POST['kode_alat'] ?? ''),
            'nama_alat' => trim($_POST['nama_alat'] ?? ''),
            'id_kategori' => (int)($_POST['id_kategori'] ?? 0),
            'kondisi' => $_POST['kondisi'] ?? 'baik',
            'status' => $_POST['status'] ?? 'tersedia',
            'stok' => (int)($_POST['stok'] ?? 1),
            'keterangan' => trim($_POST['keterangan'] ?? '')
        ];
        if ($this->model->tambah($data)) {
            $_SESSION['success'] = 'Alat berhasil ditambahkan';
        } else {
            $_SESSION['error'] = 'Gagal menambahkan alat';
        }
        header("Location: index.php?module=alat&action=index");
        exit;
    }

    public function edit($id)
    {
        $title = 'Edit Alat';
        $row = $this->model->ambil($id);
        $kategori = $this->kategoriModel->tampil();
        if (!$row) { header("Location: index.php?module=alat&action=index"); exit; }
        require __DIR__ . '/../../views/alat/edit.php';
    }

    public function update($id)
    {
        $data = [
            'kode_alat' => trim($_POST['kode_alat'] ?? ''),
            'nama_alat' => trim($_POST['nama_alat'] ?? ''),
            'id_kategori' => (int)($_POST['id_kategori'] ?? 0),
            'kondisi' => $_POST['kondisi'] ?? 'baik',
            'status' => $_POST['status'] ?? 'tersedia',
            'stok' => (int)($_POST['stok'] ?? 1),
            'keterangan' => trim($_POST['keterangan'] ?? '')
        ];
        if ($this->model->ubah($id, $data)) {
            $_SESSION['success'] = 'Alat berhasil diubah';
        } else {
            $_SESSION['error'] = 'Gagal mengubah alat';
        }
        header("Location: index.php?module=alat&action=index");
        exit;
    }

    public function delete($id)
    {
        if ($this->model->hapus($id)) {
            $_SESSION['success'] = 'Alat berhasil dihapus';
        } else {
            $_SESSION['error'] = 'Gagal menghapus alat';
        }
        header("Location: index.php?module=alat&action=index");
        exit;
    }
}
