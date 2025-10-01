<?php include 'header.php'; ?>
<?php
include 'config.php';
$result = $conn->query("SELECT w.name, w.role, w.salary FROM workers w");
?>
<div class="container mt-4">
    <h3>Salary Management</h3>
    <table class="table table-bordered">
        <tr><th>Name</th><th>Role</th><th>Monthly Salary</th></tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['name'] ?></td>
                <td><?= $row['role'] ?></td>
                <td>₹<?= $row['salary'] ?></td>
            </tr>
        <?php } ?>
    </table>
</div>
<?php include 'footer.php'; ?>
