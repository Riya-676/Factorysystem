<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM departments WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: departments.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    header("Location: departments.php");
    exit();
}
