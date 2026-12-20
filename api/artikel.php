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

function cekAdmin()
{
    if (!isset($_SESSION["user"])) {
        kirimJSON(401, [
            "success" => false,
            "message" => "Silakan login terlebih dahulu."
        ]);
    }

    if (($_SESSION["user"]["role"] ?? "") !== "admin") {
        kirimJSON(403, [
            "success" => false,
            "message" => "Akses ditolak. Fitur ini hanya untuk admin."
        ]);
    }
}

function cekCSRF()
{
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
}

$method = $_SERVER["REQUEST_METHOD"];

try {
    $db = new Database();

    // GET: mengambil seluruh artikel
    if ($method === "GET") {
        $artikel = $db->getAllArticles();

        kirimJSON(200, [
            "success" => true,
            "data" => $artikel
        ]);
    }

    // Hanya PUT dan DELETE yang diperbolehkan selain GET
    if (!in_array($method, ["PUT", "DELETE"], true)) {
        kirimJSON(405, [
            "success" => false,
            "message" => "Method Not Allowed."
        ]);
    }

    // PUT dan DELETE hanya untuk admin
    cekAdmin();
    cekCSRF();

    $id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        kirimJSON(400, [
            "success" => false,
            "message" => "ID artikel tidak valid."
        ]);
    }

    // PUT: mengubah artikel
    if ($method === "PUT") {
        $input = json_decode(file_get_contents("php://input"), true);

        if (!is_array($input)) {
            kirimJSON(400, [
                "success" => false,
                "message" => "Format JSON tidak valid."
            ]);
        }

        $judul = trim($input["judul"] ?? "");
        $isi = trim($input["isi"] ?? "");

        if ($judul === "" || $isi === "") {
            kirimJSON(400, [
                "success" => false,
                "message" => "Judul dan isi artikel wajib diisi."
            ]);
        }

        if (!$db->updateArticle($id, $judul, $isi)) {
            kirimJSON(500, [
                "success" => false,
                "message" => "Artikel gagal diperbarui."
            ]);
        }

        kirimJSON(200, [
            "success" => true,
            "message" => "Artikel berhasil diperbarui."
        ]);
    }

    // DELETE: menghapus artikel
    if ($method === "DELETE") {
        if (!$db->deleteArticle($id)) {
            kirimJSON(404, [
                "success" => false,
                "message" => "Artikel tidak ditemukan atau gagal dihapus."
            ]);
        }

        kirimJSON(200, [
            "success" => true,
            "message" => "Artikel berhasil dihapus."
        ]);
    }

} catch (Throwable $e) {
    error_log($e->getMessage());

    kirimJSON(500, [
        "success" => false,
        "message" => "Terjadi kesalahan pada server."
    ]);
}
?>