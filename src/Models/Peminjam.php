<?php
namespace App\Models;

class Peminjam
{
    private $koneksi;

    public function __construct($koneksi)
    {
        $this->koneksi = $koneksi;
    }

    public function login($username, $password)
    {
        $stmt = mysqli_prepare($this->koneksi, "SELECT * FROM peminjam WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if ($user && !empty($user['password']) && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function daftar($data)
    {
        // cek username
        $cek = mysqli_prepare($this->koneksi, "SELECT id FROM peminjam WHERE username = ?");
        mysqli_stmt_bind_param($cek, "s", $data['username']);
        mysqli_stmt_execute($cek);
        if (mysqli_num_rows(mysqli_stmt_get_result($cek)) > 0) {
            return 'username_taken';
        }

        $kode = $this->generateKode();
        $password = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($this->koneksi, "INSERT INTO peminjam (kode_peminjam, nama_peminjam, username, password, kelas, foto) VALUES (?,?,?,?,?,?)");
        $foto = $data['foto'] ?? null;
        mysqli_stmt_bind_param($stmt, "ssssss", $kode, $data['nama_peminjam'], $data['username'], $password, $data['kelas'], $foto);
        return mysqli_stmt_execute($stmt) ? true : false;
    }

    public function tampil()
    {
        return mysqli_query($this->koneksi, "SELECT * FROM peminjam ORDER BY id DESC");
    }

    public function ambil($id)
    {
        $stmt = mysqli_prepare($this->koneksi, "SELECT * FROM peminjam WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    }

    public function tambah($data)
    {
        $password = !empty($data['password']) ? password_hash($data['password'], PASSWORD_DEFAULT) : password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($this->koneksi, "INSERT INTO peminjam (kode_peminjam, nama_peminjam, username, password, kelas, identitas, no_hp, foto, keterangan) VALUES (?,?,?,?,?,?,?,?,?)");
        $foto = $data['foto'] ?? null;
        mysqli_stmt_bind_param($stmt, "sssssssss",
            $data['kode_peminjam'], $data['nama_peminjam'], $data['username'], $password,
            $data['kelas'], $data['identitas'], $data['no_hp'], $foto, $data['keterangan']
        );
        return mysqli_stmt_execute($stmt);
    }

    public function ubah($id, $data)
    {
        if (!empty($data['password'])) {
            $password = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($this->koneksi, "UPDATE peminjam SET kode_peminjam=?, nama_peminjam=?, username=?, password=?, kelas=?, identitas=?, no_hp=?, foto=?, keterangan=? WHERE id=?");
            $foto = $data['foto'] ?? null;
            mysqli_stmt_bind_param($stmt, "sssssssssi",
                $data['kode_peminjam'], $data['nama_peminjam'], $data['username'], $password,
                $data['kelas'], $data['identitas'], $data['no_hp'], $foto, $data['keterangan'], $id
            );
        } else {
            $stmt = mysqli_prepare($this->koneksi, "UPDATE peminjam SET kode_peminjam=?, nama_peminjam=?, username=?, kelas=?, identitas=?, no_hp=?, foto=?, keterangan=? WHERE id=?");
            $foto = $data['foto'] ?? null;
            mysqli_stmt_bind_param($stmt, "ssssssssi",
                $data['kode_peminjam'], $data['nama_peminjam'], $data['username'],
                $data['kelas'], $data['identitas'], $data['no_hp'], $foto, $data['keterangan'], $id
            );
        }
        return mysqli_stmt_execute($stmt);
    }

    public function updateProfil($id, $data)
    {
        $cek = mysqli_prepare($this->koneksi, "SELECT id FROM peminjam WHERE username=? AND id!=?");
        mysqli_stmt_bind_param($cek, "si", $data['username'], $id);
        mysqli_stmt_execute($cek);
        if (mysqli_num_rows(mysqli_stmt_get_result($cek)) > 0) {
            return 'username_taken';
        }

        $foto = $data['foto'] ?? null;

        if (!empty($data['password']) && $foto !== null) {
            $stmt = mysqli_prepare($this->koneksi, "UPDATE peminjam SET nama_peminjam=?, username=?, password=?, kelas=?, foto=? WHERE id=?");
            $password = password_hash($data['password'], PASSWORD_DEFAULT);
            mysqli_stmt_bind_param($stmt, "sssssi", $data['nama_peminjam'], $data['username'], $password, $data['kelas'], $foto, $id);
        } elseif (!empty($data['password'])) {
            $stmt = mysqli_prepare($this->koneksi, "UPDATE peminjam SET nama_peminjam=?, username=?, password=?, kelas=? WHERE id=?");
            $password = password_hash($data['password'], PASSWORD_DEFAULT);
            mysqli_stmt_bind_param($stmt, "ssssi", $data['nama_peminjam'], $data['username'], $password, $data['kelas'], $id);
        } elseif ($foto !== null) {
            $stmt = mysqli_prepare($this->koneksi, "UPDATE peminjam SET nama_peminjam=?, username=?, kelas=?, foto=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "ssssi", $data['nama_peminjam'], $data['username'], $data['kelas'], $foto, $id);
        } else {
            $stmt = mysqli_prepare($this->koneksi, "UPDATE peminjam SET nama_peminjam=?, username=?, kelas=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "sssi", $data['nama_peminjam'], $data['username'], $data['kelas'], $id);
        }
        return mysqli_stmt_execute($stmt) ? true : false;
    }

    public function hapus($id)
    {
        $stmt = mysqli_prepare($this->koneksi, "DELETE FROM peminjam WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        return mysqli_stmt_execute($stmt);
    }

    public function hitung()
    {
        $r = mysqli_query($this->koneksi, "SELECT COUNT(*) as total FROM peminjam");
        return mysqli_fetch_assoc($r)['total'];
    }

    public function generateKode()
    {
        $r = mysqli_query($this->koneksi, "SELECT kode_peminjam FROM peminjam ORDER BY id DESC LIMIT 1");
        $row = mysqli_fetch_assoc($r);
        if ($row) {
            $num = (int) substr($row['kode_peminjam'], 3) + 1;
            return 'PMJ' . str_pad($num, 3, '0', STR_PAD_LEFT);
        }
        return 'PMJ001';
    }
}
