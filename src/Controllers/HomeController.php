<?php

namespace App\Controllers;

class HomeController
{
    private $koneksi;

    public function __construct($koneksi)
    {
        $this->koneksi = $koneksi;
    }

    public function index()
    {
        require __DIR__ . '/../../views/home/index.php';
    }

    public function fitur()
    {
        require __DIR__ . '/../../views/home/fitur.php';
    }

    public function tentang()
    {
        require __DIR__ . '/../../views/home/tentang.php';
    }
}
