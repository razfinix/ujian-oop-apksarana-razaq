<?php
namespace App\Controllers;
use App\Models\Peminjaman;
use App\Models\Peminjam;
use App\Models\Alat;

class PeminjamanController
{
    private $koneksi;
    private $model;
    private $peminjamModel;
    private $alatModel;

    public function __construct($koneksi)
    {
        $this->koneksi = $koneksi;
        $this->model = new Peminjaman($koneksi);
        $this->peminjamModel = new Peminjam($koneksi);
        $this->alatModel = new Alat($koneksi);
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?module=auth&action=login");
            exit;
        }
    }

    public function index()
    {
        $title = 'Data Peminjaman';
        $data = $this->model->tampil();
        require __DIR__ . '/../../views/peminjaman/index.php';
    }

    public function create()
    {
        $title = 'Input Peminjaman';
        $kode = $this->model->generateKode();
        $peminjam = $this->peminjamModel->tampil();
        $alat = $this->alatModel->tersedia();
        require __DIR__ . '/../../views/peminjaman/create.php';
    }

    public function store()
    {
        $idAlat = (int)($_POST['id_alat'] ?? 0);
        $data = [
            'kode_peminjaman' => trim($_POST['kode_peminjaman'] ?? ''),
            'id_peminjam' => (int)($_POST['id_peminjam'] ?? 0),
            'id_alat' => $idAlat,
            'jumlah' => (int)($_POST['jumlah'] ?? 1),
            'tanggal_pinjam' => $_POST['tanggal_pinjam'] ?? date('Y-m-d'),
            'tanggal_kembali' => $_POST['tanggal_kembali'] ?? date('Y-m-d'),
            'status' => 'dipinjam',
            'id_petugas' => $_SESSION['user']['id'],
            'keterangan' => trim($_POST['keterangan'] ?? '')
        ];

        if ($this->model->tambah($data)) {
            $this->alatModel->updateStatus($idAlat, 'dipinjam');
            $_SESSION['success'] = 'Peminjaman berhasil dicatat';
        } else {
            $_SESSION['error'] = 'Gagal mencatat peminjaman';
        }
        header("Location: index.php?module=peminjaman&action=index");
        exit;
    }

    public function kembalikan($id)
    {
        $row = $this->model->ambil($id);
        if ($row && $row['status'] === 'dipinjam') {
            $this->model->kembalikan($id, date('Y-m-d'));
            $this->alatModel->updateStatus($row['id_alat'], 'tersedia');
            $_SESSION['success'] = 'Alat berhasil dikembalikan';
        } else {
            $_SESSION['error'] = 'Data tidak valid';
        }
        header("Location: index.php?module=peminjaman&action=index");
        exit;
    }

    public function delete($id)
    {
        $row = $this->model->ambil($id);
        if ($row) {
            if ($row['status'] === 'dipinjam') {
                $this->alatModel->updateStatus($row['id_alat'], 'tersedia');
            }
            $this->model->hapus($id);
            $_SESSION['success'] = 'Data peminjaman dihapus';
        }
        header("Location: index.php?module=peminjaman&action=index");
        exit;
    }
}
