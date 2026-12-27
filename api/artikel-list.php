<?php
require_once __DIR__ . '/../class/Database.php';

header("Content-Type: application/json; charset=UTF-8");

try {
    $keyword = isset($_GET["q"]) && is_string($_GET["q"]) ? trim($_GET["q"]) : "";
    $page = filter_input(INPUT_GET, "page", FILTER_VALIDATE_INT) ?: 1;

    $db = new Database();
    echo json_encode(["success" => true] + $db->searchArticles($keyword, $page));
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Terjadi kesalahan saat mengambil data."]);
}
