<?php include 'header.php'; ?>
<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $salary = $_POST['salary'];

    $stmt = $conn->prepare("INSERT INTO workers (name, role, salary) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $name, $role, $salary);
    $stmt->execute();

    header("Location: dashboard.php");
    exit();
}
?>

<div class="container mt-4">
    <h2>Add Worker</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Role</label>
            <input type="text" name="role" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Salary</label>
            <input type="number" name="salary" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Save</button>
        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include 'footer.php'; ?>
