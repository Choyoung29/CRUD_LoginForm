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
    $stmt = $pdo->prepare("DELETE FROM categories WHERE category_id = :id");
    $stmt->execute([':id' => $id]);
    header("Location: index.php?msg=deleted");
    exit;
} catch (PDOException $e) {
    if ($e->getCode() == '23000') {
        header("Location: index.php?err=fk");
        exit;
    }
    die('មានបញ្ហាក្នុងការលុបប្រភេទទំនិញ!');
}