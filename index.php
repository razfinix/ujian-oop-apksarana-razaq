<?php
session_start();
require_once 'vendor/autoload.php';
$koneksi = require 'koneksi.php';

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\AdminController;
use App\Controllers\PetugasController;
use App\Controllers\UserController;
use App\Controllers\KategoriController;
use App\Controllers\AlatController;
use App\Controllers\PeminjamController;
use App\Controllers\PeminjamanController;
use App\Controllers\PanelPeminjamController;

$module = $_GET['module'] ?? 'home';
$action = $_GET['action'] ?? 'index';
$id     = isset($_GET['id']) ? (int) $_GET['id'] : 0;

switch ($module) {

    case 'home':
        $c = new HomeController($koneksi);
        if ($action === 'fitur') $c->fitur();
        elseif ($action === 'tentang') $c->tentang();
        else $c->index();
        break;

    case 'auth':
        $c = new AuthController($koneksi);
        if ($action === 'login') $c->login();
        elseif ($action === 'loginUser') $c->loginUser();
        elseif ($action === 'prosesLoginUser') $c->prosesLoginUser();
        elseif ($action === 'loginPeminjam') $c->loginPeminjam();
        elseif ($action === 'prosesLoginPeminjam') $c->prosesLoginPeminjam();
        elseif ($action === 'registerPeminjam') $c->registerPeminjam();
        elseif ($action === 'prosesRegisterPeminjam') $c->prosesRegisterPeminjam();
        elseif ($action === 'logout') $c->logout();
        // backward compatibility
        elseif ($action === 'prosesLogin') $c->prosesLoginUser();
        else die('Aksi auth tidak ditemukan');
        break;

    case 'admin':
        $c = new AdminController($koneksi);
        if ($action === 'profil') $c->profil();
        elseif ($action === 'updateProfil') $c->updateProfil();
        else $c->dashboard();
        break;

    case 'petugas':
        $c = new PetugasController($koneksi);
        if ($action === 'profil') $c->profil();
        elseif ($action === 'updateProfil') $c->updateProfil();
        else $c->dashboard();
        break;

    case 'panel_peminjam':
        $c = new PanelPeminjamController($koneksi);
        if ($action === 'profil') $c->profil();
        elseif ($action === 'updateProfil') $c->updateProfil();
        elseif ($action === 'riwayat') $c->riwayat();
        elseif ($action === 'pinjam') $c->pinjam();
        elseif ($action === 'storePinjam') $c->storePinjam();
        elseif ($action === 'aktif') $c->aktif();
        elseif ($action === 'kembalikan') $c->kembalikan($id);
        else $c->dashboard();
        break;

    case 'user':
        $c = new UserController($koneksi);
        if ($action === 'create') $c->create();
        elseif ($action === 'store') $c->store();
        elseif ($action === 'edit') $c->edit($id);
        elseif ($action === 'update') $c->update($id);
        elseif ($action === 'delete') $c->delete($id);
        else $c->index();
        break;

    case 'kategori':
        $c = new KategoriController($koneksi);
        if ($action === 'create') $c->create();
        elseif ($action === 'store') $c->store();
        elseif ($action === 'edit') $c->edit($id);
        elseif ($action === 'update') $c->update($id);
        elseif ($action === 'delete') $c->delete($id);
        else $c->index();
        break;

    case 'alat':
        $c = new AlatController($koneksi);
        if ($action === 'create') $c->create();
        elseif ($action === 'store') $c->store();
        elseif ($action === 'edit') $c->edit($id);
        elseif ($action === 'update') $c->update($id);
        elseif ($action === 'delete') $c->delete($id);
        else $c->index();
        break;

    case 'peminjam':
        $c = new PeminjamController($koneksi);
        if ($action === 'create') $c->create();
        elseif ($action === 'store') $c->store();
        elseif ($action === 'edit') $c->edit($id);
        elseif ($action === 'update') $c->update($id);
        elseif ($action === 'delete') $c->delete($id);
        else $c->index();
        break;

    case 'peminjaman':
        $c = new PeminjamanController($koneksi);
        if ($action === 'create') $c->create();
        elseif ($action === 'store') $c->store();
        elseif ($action === 'kembalikan') $c->kembalikan($id);
        elseif ($action === 'delete') $c->delete($id);
        else $c->index();
        break;

    default:
        (new HomeController($koneksi))->index();
}
