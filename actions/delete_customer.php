<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $pdo  = getDB();
    $stmt = $pdo->prepare('DELETE FROM customers WHERE id = ?');
    $stmt->execute([$id]);
    flashSet('success', 'Customer deleted successfully.');
}

header('Location: /customers.php');
exit;
