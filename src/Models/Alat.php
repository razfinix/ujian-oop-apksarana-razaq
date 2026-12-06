<?php
namespace App\Models;

class Alat
{
    private $koneksi;

    public function __construct($koneksi)
    {
        $this->koneksi = $koneksi;
    }

    public function tampil()
    {
        $q = "SELECT a.*, k.nama_kategori FROM alat a 
              LEFT JOIN kategori k ON a.id_kategori = k.id 
              ORDER BY a.id DESC";
        return mysqli_query($this->koneksi, $q);
    }

    public function ambil($id)
    {
        $stmt = mysqli_prepare($this->koneksi, "SELECT a.*, k.nama_kategori FROM alat a LEFT JOIN kategori k ON a.id_kategori=k.id WHERE a.id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    }

    public function tambah($data)
    {
        $stmt = mysqli_prepare($this->koneksi, "INSERT INTO alat (kode_alat, nama_alat, id_kategori, kondisi, status, stok, keterangan) VALUES (?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "ssissis", $data['kode_alat'], $data['nama_alat'], $data['id_kategori'], $data['kondisi'], $data['status'], $data['stok'], $data['keterangan']);
        return mysqli_stmt_execute($stmt);
    }

    public function ubah($id, $data)
    {
        $stmt = mysqli_prepare($this->koneksi, "UPDATE alat SET kode_alat=?, nama_alat=?, id_kategori=?, kondisi=?, status=?, stok=?, keterangan=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssissisi", $data['kode_alat'], $data['nama_alat'], $data['id_kategori'], $data['kondisi'], $data['status'], $data['stok'], $data['keterangan'], $id);
        return mysqli_stmt_execute($stmt);
    }

    public function hapus($id)
    {
        $stmt = mysqli_prepare($this->koneksi, "DELETE FROM alat WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        return mysqli_stmt_execute($stmt);
    }

    public function hitung()
    {
        $r = mysqli_query($this->koneksi, "SELECT COUNT(*) as total FROM alat");
        return mysqli_fetch_assoc($r)['total'];
    }

    public function hitungDipinjam()
    {
        $r = mysqli_query($this->koneksi, "SELECT COUNT(*) as total FROM alat WHERE status='dipinjam'");
        return mysqli_fetch_assoc($r)['total'];
    }

    public function updateStatus($id, $status)
    {
        $stmt = mysqli_prepare($this->koneksi, "UPDATE alat SET status=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "si", $status, $id);
        return mysqli_stmt_execute($stmt);
    }

    public function tersedia()
    {
        return mysqli_query($this->koneksi, "SELECT * FROM alat WHERE status='tersedia' AND stok > 0 ORDER BY nama_alat");
    }
}
