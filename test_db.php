<?php
// Lightweight DB connectivity test using Database class
require_once __DIR__ . '/Database.php';

try {
    $db = new Database();
    // run a simple query to confirm DB works
    $conn = $db->koneksi;
    $res = $conn->query("SELECT DATABASE() AS dbname");
    $row = $res ? $res->fetch_assoc() : null;
    echo json_encode(["status" => "ok", "db" => $row['dbname'] ?? null]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
