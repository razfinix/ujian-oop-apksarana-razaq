<?php
namespace App\Models;

class User
{
    private $koneksi;

    public function __construct($koneksi)
    {
        $this->koneksi = $koneksi;
    }

    public function login($username, $password)
    {
        $query = "SELECT * FROM users WHERE username = ? LIMIT 1";
        $stmt = mysqli_prepare($this->koneksi, $query);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function tampil()
    {
        return mysqli_query($this->koneksi, "SELECT * FROM users ORDER BY id DESC");
    }

    public function ambil($id)
    {
        $stmt = mysqli_prepare($this->koneksi, "SELECT * FROM users WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    }

    public function tambah($data)
    {
        $stmt = mysqli_prepare($this->koneksi, "INSERT INTO users (username, password, nama_lengkap, role, foto) VALUES (?, ?, ?, ?, ?)");
        $password = password_hash($data['password'], PASSWORD_DEFAULT);
        $foto = $data['foto'] ?? null;
        mysqli_stmt_bind_param($stmt, "sssss", $data['username'], $password, $data['nama_lengkap'], $data['role'], $foto);
        return mysqli_stmt_execute($stmt);
    }

    public function ubah($id, $data)
    {
        if (!empty($data['password'])) {
            $stmt = mysqli_prepare($this->koneksi, "UPDATE users SET username=?, password=?, nama_lengkap=?, role=?, foto=? WHERE id=?");
            $password = password_hash($data['password'], PASSWORD_DEFAULT);
            $foto = $data['foto'] ?? null;
            mysqli_stmt_bind_param($stmt, "sssssi", $data['username'], $password, $data['nama_lengkap'], $data['role'], $foto, $id);
        } else {
            $stmt = mysqli_prepare($this->koneksi, "UPDATE users SET username=?, nama_lengkap=?, role=?, foto=? WHERE id=?");
            $foto = $data['foto'] ?? null;
            mysqli_stmt_bind_param($stmt, "ssssi", $data['username'], $data['nama_lengkap'], $data['role'], $foto, $id);
        }
        return mysqli_stmt_execute($stmt);
    }

    public function updateProfil($id, $data)
    {
        $stmtCek = mysqli_prepare($this->koneksi, "SELECT id FROM users WHERE username=? AND id!=?");
        mysqli_stmt_bind_param($stmtCek, "si", $data['username'], $id);
        mysqli_stmt_execute($stmtCek);
        if (mysqli_num_rows(mysqli_stmt_get_result($stmtCek)) > 0) {
            return 'username_taken';
        }

        $foto = $data['foto'] ?? null;

        if (!empty($data['password']) && $foto !== null) {
            $stmt = mysqli_prepare($this->koneksi, "UPDATE users SET username=?, password=?, nama_lengkap=?, foto=? WHERE id=?");
            $password = password_hash($data['password'], PASSWORD_DEFAULT);
            mysqli_stmt_bind_param($stmt, "ssssi", $data['username'], $password, $data['nama_lengkap'], $foto, $id);
        } elseif (!empty($data['password'])) {
            $stmt = mysqli_prepare($this->koneksi, "UPDATE users SET username=?, password=?, nama_lengkap=? WHERE id=?");
            $password = password_hash($data['password'], PASSWORD_DEFAULT);
            mysqli_stmt_bind_param($stmt, "sssi", $data['username'], $password, $data['nama_lengkap'], $id);
        } elseif ($foto !== null) {
            $stmt = mysqli_prepare($this->koneksi, "UPDATE users SET username=?, nama_lengkap=?, foto=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "sssi", $data['username'], $data['nama_lengkap'], $foto, $id);
        } else {
            $stmt = mysqli_prepare($this->koneksi, "UPDATE users SET username=?, nama_lengkap=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "ssi", $data['username'], $data['nama_lengkap'], $id);
        }
        return mysqli_stmt_execute($stmt) ? true : false;
    }

    public function hapus($id)
    {
        $stmt = mysqli_prepare($this->koneksi, "DELETE FROM users WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        return mysqli_stmt_execute($stmt);
    }

    public function hitung()
    {
        $r = mysqli_query($this->koneksi, "SELECT COUNT(*) as total FROM users");
        return mysqli_fetch_assoc($r)['total'];
    }
}
