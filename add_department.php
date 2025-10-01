<?php
include 'config.php';
include 'header.php';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $code = trim($_POST['code']);
    $manager = trim($_POST['manager']);
    $location = trim($_POST['location']);
    $contact = trim($_POST['contact']);
    $description = trim($_POST['description']);

    if (!empty($name) && !empty($code)) {
        $sql = "INSERT INTO departments (name, code, manager, location, contact, description) 
                VALUES ('$name', '$code', '$manager', '$location', '$contact', '$description')";
        if ($conn->query($sql)) {
            header("Location: departments.php");
            exit();
        } else {
            echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
        }
    } else {
        echo "<div class='alert alert-warning'>Department Name and Code are required.</div>";
    }
}
?>

<div class="container mt-4">
    <h3>Add Department</h3>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Department Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Department Code</label>
            <input type="text" name="code" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Manager Name</label>
            <input type="text" name="manager" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Location</label>
            <input type="text" name="location" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Contact Number</label>
            <input type="text" name="contact" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Save Department</button>
        <a href="departments.php" class="btn btn-secondary">Back</a>
    </form>
</div>
<?php include 'footer.php'; ?>
