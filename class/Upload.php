<?php
class Upload
{
    // Hanya menerima gambar JPG, PNG, atau WEBP maksimal 2 MB
    public static function gambar($file)
    {
        $tipe = [IMAGETYPE_JPEG => "jpg", IMAGETYPE_PNG => "png", IMAGETYPE_WEBP => "webp"];

        if ($file["error"] !== UPLOAD_ERR_OK || $file["size"] > 2 * 1024 * 1024) {
            return false;
        }

        $info = @getimagesize($file["tmp_name"]);

        if (!$info || !isset($tipe[$info[2]])) {
            return false;
        }

        $folder = __DIR__ . "/../gambar/";

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $nama = bin2hex(random_bytes(8)) . "." . $tipe[$info[2]];

        return move_uploaded_file($file["tmp_name"], $folder . $nama) ? "gambar/" . $nama : false;
    }
}
