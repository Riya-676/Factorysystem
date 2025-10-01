<?php
include 'config.php';
include 'header.php';

if (!isset($_GET['id'])) {
    header("Location: machines.php");
    exit();
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM machines WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$machine = $result->fetch_assoc();

if (!$machine) {
    echo "<div class='alert alert-danger'>Machine not found.</div>";
    include 'footer.php';
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $status = $_POST['status'];
    $location = $_POST['location'];
    $department_id = $_POST['department_id'];

    $stmt = $conn->prepare("UPDATE machines SET name=?, status=?, location=?, department_id=? WHERE id=?");
    $stmt->bind_param("sssii", $name, $status, $location, $department_id, $id);

    if ($stmt->execute()) {
        header("Location: machines.php");
        exit();
    } else {
        echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}

$departments = $conn->query("SELECT * FROM departments");
?>

<div class="container mt-4">
    <h3>Edit Machine</h3>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Machine Name</label>
            <input type="text" name="name" class="form-control" value="<?= $machine['name'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="Active" <?= $machine['status']=="Active" ? "selected" : "" ?>>Active</option>
                <option value="Inactive" <?= $machine['status']=="Inactive" ? "selected" : "" ?>>Inactive</option>
                <option value="Under Maintenance" <?= $machine['status']=="Under Maintenance" ? "selected" : "" ?>>Under Maintenance</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Location</label>
            <input type="text" name="location" class="form-control" value="<?= $machine['location'] ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Department</label>
            <select name="department_id" class="form-control">
                <option value="">Select Department</option>
                <?php while ($row = $departments->fetch_assoc()) { ?>
                    <option value="<?= $row['id'] ?>" <?= $machine['department_id']==$row['id'] ? "selected" : "" ?>>
                        <?= $row['name'] ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update Machine</button>
        <a href="machines.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include 'footer.php'; ?>
