<?php
include '../database.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $conn->prepare("DELETE FROM students WHERE student_id = ?");
    $stmt->execute([$id]);
    header("Location: ../dashboard.php");
    exit;
}

header("Location: dashboard.php");
exit;
