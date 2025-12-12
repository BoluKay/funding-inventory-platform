<?php
require_once __DIR__ . '/../includes/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die("Invalid ID.");
}

$stmt = $conn->prepare("DELETE FROM funding_opportunities WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: ../index.php");
    exit;
} else {
    die("Delete failed: " . $stmt->error);
}
