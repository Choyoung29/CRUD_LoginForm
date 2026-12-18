<?php
require_once '../config/db.php';
require_once '../includes/auth_guard.php';

requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die('Method Not Allowed!');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) { header("Location: index.php"); exit; }

try {
    $stmt = $pdo->prepare("DELETE FROM products WHERE product_id = :id");
    $stmt->execute([':id' => $id]);
    header("Location: index.php?msg=deleted");
    exit;
} catch (PDOException $e) {
    die('មានបញ្ហាក្នុងការលុបទិន្នន័យ!');
}