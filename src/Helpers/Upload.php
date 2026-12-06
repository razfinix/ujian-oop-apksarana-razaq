<?php
namespace App\Helpers;

class Upload
{
    public static function fotoProfil($file, $old = null)
    {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return $old;
        }

        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
        if (!in_array($file['type'], $allowed)) {
            return false;
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            return false;
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $nama = 'profil_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . strtolower($ext);
        $dir = __DIR__ . '/../../assets/uploads/profil/';

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        if (move_uploaded_file($file['tmp_name'], $dir . $nama)) {
            if ($old && file_exists($dir . $old)) {
                @unlink($dir . $old);
            }
            return $nama;
        }
        return false;
    }
}
