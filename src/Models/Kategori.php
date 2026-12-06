<?php
namespace App\Models;

class Kategori
{
    private $koneksi;

    public function __construct($koneksi)
    {
        $this->koneksi = $koneksi;
    }

    public function tampil()
    {
        return mysqli_query($this->koneksi, "SELECT * FROM kategori ORDER BY id DESC");
    }

    public function ambil($id)
    {
        $stmt = mysqli_prepare($this->koneksi, "SELECT * FROM kategori WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    }

    public function tambah($data)
    {
        $stmt = mysqli_prepare($this->koneksi, "INSERT INTO kategori (nama_kategori, deskripsi) VALUES (?,?)");
        mysqli_stmt_bind_param($stmt, "ss", $data['nama_kategori'], $data['deskripsi']);
        return mysqli_stmt_execute($stmt);
    }

    public function ubah($id, $data)
    {
        $stmt = mysqli_prepare($this->koneksi, "UPDATE kategori SET nama_kategori=?, deskripsi=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssi", $data['nama_kategori'], $data['deskripsi'], $id);
        return mysqli_stmt_execute($stmt);
    }

    public function hapus($id)
    {
        $stmt = mysqli_prepare($this->koneksi, "DELETE FROM kategori WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        return mysqli_stmt_execute($stmt);
    }

    public function hitung()
    {
        $r = mysqli_query($this->koneksi, "SELECT COUNT(*) as total FROM kategori");
        return mysqli_fetch_assoc($r)['total'];
    }
}
