<?php
include '../database.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $conn->prepare("DELETE FROM courses WHERE course_id = ?");
    $stmt->execute([$id]);
    header("Location: ../dashboard.php");
    exit;
}

header("Location: ../dashboard.php");
exit;
