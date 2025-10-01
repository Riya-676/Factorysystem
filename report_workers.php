<?php
include 'header.php';
include 'config.php';

$result = $conn->query("SELECT * FROM workers");
?>

<div class="container mt-4">
    <h3>Workers Report</h3>
    <table class="table table-bordered table-striped">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Role</th>
            <th>Salary</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['role'] ?></td>
            <td><?= $row['salary'] ?></td>
        </tr>
        <?php } ?>
    </table>
    <button onclick="window.print()" class="btn btn-primary">Print Report</button>
</div>

<?php include 'footer.php'; ?>
