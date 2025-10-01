<?php include 'header.php'; ?>
<?php
include 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM workers");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Factory Dashboard</title>
    <link rel="stylesheet" href="dashboard.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<main class="container mt-4">
    <h2>Welcome, <?php echo $_SESSION['admin']; ?></h2>
    <a href="insert.php" class="btn btn-success mb-3">Add Worker</a>
    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Role</th>
            <th>Salary</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['role'] ?></td>
                <td><?= $row['salary'] ?></td>
                <td>
                    <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this record?')">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</main>

<?php include 'footer.php'; ?>
</body>
</html>
