<?php
include 'config.php';
include 'header.php';

$machines = $conn->query("SELECT * FROM machines");
if (!$machines) { die("Query failed: " . $conn->error); }
?>

<div class="container mt-4">
    <h3>Machines</h3>
    <a href="add_machines.php" class="btn btn-primary mb-2">Add Machine</a>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th><th>Name</th><th>Status</th><th>Location</th><th>Department</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $machines->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td><?= $row['location'] ?></td>
                    <td><?= $row['department_id'] ?></td>
                    <td>
                        <a href="edit_machines.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="delete_machines.php?id=<?= $row['id'] ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure you want to delete this machine?');">
                           Delete
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>
