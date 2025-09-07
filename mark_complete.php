<?php
// mark_complete.php - Mark a task as completed
include 'config.php';

$id = $_GET['id'];

$stmt = $conn->prepare("UPDATE tasks SET completed = 1 WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>