<?php
namespace App\Controllers;
use App\Models\Peminjam;

class PeminjamController
{
    private $koneksi;
    private $model;

    public function __construct($koneksi)
    {
        $this->koneksi = $koneksi;
        $this->model = new Peminjam($koneksi);
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?module=auth&action=login");
            exit;
        }
    }

    public function index()
    {
        $title = 'Data Peminjam';
        $data = $this->model->tampil();
        require __DIR__ . '/../../views/peminjam/index.php';
    }

    public function create()
    {
        $title = 'Tambah Peminjam';
        $kode = $this->model->generateKode();
        require __DIR__ . '/../../views/peminjam/create.php';
    }

    public function store()
    {
        $data = [
            'kode_peminjam' => trim($_POST['kode_peminjam'] ?? ''),
            'nama_peminjam' => trim($_POST['nama_peminjam'] ?? ''),
            'username' => trim($_POST['username'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'kelas' => trim($_POST['kelas'] ?? $_POST['unit'] ?? ''),
            'identitas' => trim($_POST['identitas'] ?? ''),
            'no_hp' => trim($_POST['no_hp'] ?? ''),
            'keterangan' => trim($_POST['keterangan'] ?? ''),
            'foto' => null
        ];
        if ($this->model->tambah($data)) {
            $_SESSION['success'] = 'Peminjam berhasil ditambahkan';
        } else {
            $_SESSION['error'] = 'Gagal menambahkan peminjam';
        }
        header("Location: index.php?module=peminjam&action=index");
        exit;
    }

    public function edit($id)
    {
        $title = 'Edit Peminjam';
        $row = $this->model->ambil($id);
        if (!$row) { header("Location: index.php?module=peminjam&action=index"); exit; }
        require __DIR__ . '/../../views/peminjam/edit.php';
    }

    public function update($id)
    {
        $data = [
            'kode_peminjam' => trim($_POST['kode_peminjam'] ?? ''),
            'nama_peminjam' => trim($_POST['nama_peminjam'] ?? ''),
            'username' => trim($_POST['username'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'kelas' => trim($_POST['kelas'] ?? $_POST['unit'] ?? ''),
            'identitas' => trim($_POST['identitas'] ?? ''),
            'no_hp' => trim($_POST['no_hp'] ?? ''),
            'keterangan' => trim($_POST['keterangan'] ?? ''),
            'foto' => null
        ];
        if ($this->model->ubah($id, $data)) {
            $_SESSION['success'] = 'Peminjam berhasil diubah';
        } else {
            $_SESSION['error'] = 'Gagal mengubah peminjam';
        }
        header("Location: index.php?module=peminjam&action=index");
        exit;
    }

    public function delete($id)
    {
        if ($this->model->hapus($id)) {
            $_SESSION['success'] = 'Peminjam berhasil dihapus';
        } else {
            $_SESSION['error'] = 'Gagal menghapus (mungkin masih ada transaksi)';
        }
        header("Location: index.php?module=peminjam&action=index");
        exit;
    }
}
