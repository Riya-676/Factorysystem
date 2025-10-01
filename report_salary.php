<?php
include 'header.php';
include 'config.php';

$result = $conn->query("SELECT w.id, w.name, w.role, w.salary 
                        FROM workers w ORDER BY w.salary DESC");
?>

<div class="container mt-4">
    <h3>Salary Report</h3>
    <table class="table table-bordered table-striped">
        <tr>
            <th>Worker ID</th>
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
