<?php
include 'config.php';

$id = $_GET['id'];
$conn->query("DELETE FROM workers WHERE id=$id");

header("Location: dashboard.php");
exit();
?>
