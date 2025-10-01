<?php
include 'config.php';
include 'header.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product  = trim($_POST['product']);
    $quantity = trim($_POST['quantity']);
    $date     = trim($_POST['date']);

    if (!empty($product) && !empty($quantity) && !empty($date)) {
        $sql = "INSERT INTO production (product, quantity, date) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sis", $product, $quantity, $date);

        if ($stmt->execute()) {
            header("Location: production.php");
            exit();
        } else {
            echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
        }
    } else {
        echo "<div class='alert alert-warning'>All fields are required.</div>";
    }
}
?>

<div class="container mt-4">
    <h3>Add Production Record</h3>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Product</label>
            <input type="text" name="product" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Save Record</button>
        <a href="production.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<?php include 'footer.php'; ?>
