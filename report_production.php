<?php
include 'header.php';
include 'config.php';

$result = $conn->query("SELECT * FROM production ORDER BY id ASC");
?>

<div class="container mt-4">
    <h3>Production Report</h3>
    <table class="table table-bordered table-striped">
        <tr>
            <th>ID</th>
            <th>Product</th>
            <th>Quantity</th>
            <th>Date</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['product'] ?></td>
                <td><?= $row['quantity'] ?></td>
                <td><?= $row['date'] ?></td>
            </tr>
        <?php } ?>
    </table>
    <button onclick="window.print()" class="btn btn-primary">Print Report</button>
    <a href="reports.php" class="btn btn-primary">
        Back
    </a>

</div>

<?php include 'footer.php'; ?>