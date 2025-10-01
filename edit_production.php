<?php
include 'config.php';
include 'header.php';

if (!isset($_GET['id'])) {
    header("Location: production.php");
    exit();
}

$id = intval($_GET['id']);

// Fetch existing record
$stmt = $conn->prepare("SELECT * FROM production WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$record = $result->fetch_assoc();

if (!$record) {
    echo "<div class='alert alert-danger'>Record not found!</div>";
    exit();
}

// Update logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product  = trim($_POST['product']);
    $quantity = trim($_POST['quantity']);
    $date     = trim($_POST['date']);

    $stmt = $conn->prepare("UPDATE production SET product=?, quantity=?, date=? WHERE id=?");
    $stmt->bind_param("sisi", $product, $quantity, $date, $id);

    if ($stmt->execute()) {
        header("Location: production.php");
        exit();
    } else {
        echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}
?>

<div class="container mt-4">
    <h3>Edit Production Record</h3>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Product</label>
            <input type="text" name="product" class="form-control" value="<?= $record['product'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control" value="<?= $record['quantity'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control" value="<?= $record['date'] ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="production.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<?php include 'footer.php'; ?>
