<?php
include 'config.php';
include 'header.php';

if (!isset($_GET['id'])) {
    header("Location: departments.php");
    exit();
}

$id = intval($_GET['id']);

// Fetch department data
$stmt = $conn->prepare("SELECT * FROM departments WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$department = $result->fetch_assoc();

if (!$department) {
    echo "<div class='alert alert-danger'>Department not found.</div>";
    include 'footer.php';
    exit();
}

// Update logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name        = trim($_POST['name']);
    $code        = trim($_POST['code']);
    $manager     = trim($_POST['manager']);
    $location    = trim($_POST['location']);
    $contact     = trim($_POST['contact']);
    $description = trim($_POST['description']);

    $stmt = $conn->prepare("UPDATE departments SET name=?, code=?, manager=?, location=?, contact=?, description=? WHERE id=?");
    $stmt->bind_param("ssssssi", $name, $code, $manager, $location, $contact, $description, $id);

    if ($stmt->execute()) {
        header("Location: departments.php");
        exit();
    } else {
        echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}
?>

<div class="container mt-4">
    <h3>Edit Department</h3>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Department Name</label>
            <input type="text" name="name" class="form-control" value="<?= $department['name'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Department Code</label>
            <input type="text" name="code" class="form-control" value="<?= $department['code'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Manager</label>
            <input type="text" name="manager" class="form-control" value="<?= $department['manager'] ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Location</label>
            <input type="text" name="location" class="form-control" value="<?= $department['location'] ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Contact</label>
            <input type="text" name="contact" class="form-control" value="<?= $department['contact'] ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3"><?= $department['description'] ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update Department</button>
        <a href="departments.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include 'footer.php'; ?>
