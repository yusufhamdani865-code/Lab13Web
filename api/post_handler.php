<?php
session_start();

require_once __DIR__ . '/../class/Database.php';

header("Content-Type: application/json; charset=UTF-8");

function kirimJSON($status, $data)
{
    http_response_code($status);
    echo json_encode($data);
    exit;
}

// Memastikan pengguna sudah login
if (!isset($_SESSION["user"])) {
    kirimJSON(401, [
        "success" => false,
        "message" => "Silakan login terlebih dahulu."
    ]);
}

// Memastikan metode yang digunakan adalah POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    kirimJSON(405, [
        "success" => false,
        "message" => "Method Not Allowed."
    ]);
}

// Memeriksa token CSRF
$token = $_SERVER["HTTP_X_CSRF_TOKEN"] ?? "";

if (
    !isset($_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $token)
) {
    kirimJSON(403, [
        "success" => false,
        "message" => "Token CSRF tidak valid."
    ]);
}

// Membaca data JSON
$input = json_decode(file_get_contents("php://input"), true);

if (!is_array($input)) {
    kirimJSON(400, [
        "success" => false,
        "message" => "Format JSON tidak valid."
    ]);
}

$judul = trim($input["judul"] ?? "");
$isi = trim($input["isi"] ?? "");

// Validasi input
if ($judul === "" || $isi === "") {
    kirimJSON(400, [
        "success" => false,
        "message" => "Judul dan isi artikel wajib diisi."
    ]);
}

try {
    $db = new Database();

    $id = $db->insertArticle($judul, $isi);

    if ($id === false) {
        kirimJSON(500, [
            "success" => false,
            "message" => "Artikel gagal ditambahkan."
        ]);
    }

    kirimJSON(201, [
        "success" => true,
        "message" => "Artikel berhasil ditambahkan.",
        "id" => $id
    ]);

} catch (Throwable $e) {
    error_log($e->getMessage());

    kirimJSON(500, [
        "success" => false,
        "message" => "Terjadi kesalahan pada server."
    ]);
}
?>