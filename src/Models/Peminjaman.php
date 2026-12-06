<?php
namespace App\Models;

class Peminjaman
{
    private $koneksi;

    public function __construct($koneksi)
    {
        $this->koneksi = $koneksi;
    }

    public function tampil()
    {
        $q = "SELECT p.*, pm.nama_peminjam, pm.kode_peminjam, a.nama_alat, a.kode_alat, u.nama_lengkap as nama_petugas
              FROM peminjaman p
              LEFT JOIN peminjam pm ON p.id_peminjam = pm.id
              LEFT JOIN alat a ON p.id_alat = a.id
              LEFT JOIN users u ON p.id_petugas = u.id
              ORDER BY p.id DESC";
        return mysqli_query($this->koneksi, $q);
    }

    public function ambil($id)
    {
        $q = "SELECT p.*, pm.nama_peminjam, pm.kode_peminjam, pm.identitas, pm.unit, pm.no_hp,
                     a.nama_alat, a.kode_alat, u.nama_lengkap as nama_petugas
              FROM peminjaman p
              LEFT JOIN peminjam pm ON p.id_peminjam = pm.id
              LEFT JOIN alat a ON p.id_alat = a.id
              LEFT JOIN users u ON p.id_petugas = u.id
              WHERE p.id = ?";
        $stmt = mysqli_prepare($this->koneksi, $q);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    }

    public function tambah($data)
    {
        $stmt = mysqli_prepare($this->koneksi, "INSERT INTO peminjaman (kode_peminjaman, id_peminjam, id_alat, jumlah, tanggal_pinjam, tanggal_kembali, status, id_petugas, keterangan) VALUES (?,?,?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "siiisssis",
            $data['kode_peminjaman'],
            $data['id_peminjam'],
            $data['id_alat'],
            $data['jumlah'],
            $data['tanggal_pinjam'],
            $data['tanggal_kembali'],
            $data['status'],
            $data['id_petugas'],
            $data['keterangan']
        );
        return mysqli_stmt_execute($stmt);
    }

    public function kembalikan($id, $tanggal)
    {
        $stmt = mysqli_prepare($this->koneksi, "UPDATE peminjaman SET status='dikembalikan', tanggal_dikembalikan=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "si", $tanggal, $id);
        return mysqli_stmt_execute($stmt);
    }

    public function hapus($id)
    {
        $stmt = mysqli_prepare($this->koneksi, "DELETE FROM peminjaman WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        return mysqli_stmt_execute($stmt);
    }

    public function hitungAktif()
    {
        $r = mysqli_query($this->koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE status='dipinjam'");
        return mysqli_fetch_assoc($r)['total'];
    }

    public function generateKode()
    {
        $r = mysqli_query($this->koneksi, "SELECT kode_peminjaman FROM peminjaman ORDER BY id DESC LIMIT 1");
        $row = mysqli_fetch_assoc($r);
        if ($row) {
            $num = (int) substr($row['kode_peminjaman'], 3) + 1;
            return 'PJM' . str_pad($num, 3, '0', STR_PAD_LEFT);
        }
        return 'PJM001';
    }
}
