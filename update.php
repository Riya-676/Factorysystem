<?php include 'header.php'; ?>
<?php
include 'config.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM workers WHERE id=$id");
$worker = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $salary = $_POST['salary'];

    $stmt = $conn->prepare("UPDATE workers SET name=?, role=?, salary=? WHERE id=?");
    $stmt->bind_param("ssii", $name, $role, $salary, $id);
    $stmt->execute();

    header("Location: dashboard.php");
    exit();
}
?>

<div class="container mt-4">
    <h2>Edit Worker</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="<?= $worker['name'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Role</label>
            <input type="text" name="role" class="form-control" value="<?= $worker['role'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Salary</label>
            <input type="number" name="salary" class="form-control" value="<?= $worker['salary'] ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include 'footer.php'; ?>
