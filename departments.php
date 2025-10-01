<?php
include 'config.php';
include 'header.php';

$departments = $conn->query("SELECT * FROM departments");
?>

<div class="container mt-4">
    <h3>Department Management</h3>
    <a href="add_department.php" class="btn btn-primary mb-2">Add Department</a>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Code</th>
                <th>Manager</th>
                <th>Location</th>
                <th>Contact</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($departments->num_rows > 0) { ?>
            <?php while ($row = $departments->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['code'] ?></td>
                    <td><?= $row['manager'] ?></td>
                    <td><?= $row['location'] ?></td>
                    <td><?= $row['contact'] ?></td>
                    <td><?= $row['description'] ?></td>
                    <td>
                        <a href="edit_department.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="delete_department.php?id=<?= $row['id'] ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure you want to delete this department?');">
                           Delete
                        </a>
                    </td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="8" class="text-center">No departments found.</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>
