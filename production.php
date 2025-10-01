<?php
include 'config.php';
include 'header.php';

// Fetch production records in ascending order
$result = $conn->query("SELECT * FROM production ORDER BY id ASC");
?>

<div class="container mt-4">
    <h3>Production Records</h3>
    <a href="add_production.php" class="btn btn-success mb-3">Add Record</a> <!-- ✅ Add button restored -->

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['product'] ?></td>
                <td><?= $row['quantity'] ?></td>
                <td><?= $row['date'] ?></td>
                <td>
                    <a href="edit_production.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="delete_production.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Are you sure you want to delete this record?');">
                        Delete
                    </a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>
