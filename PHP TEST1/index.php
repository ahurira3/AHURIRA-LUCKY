<?php
require_once "db.php";
$db = new Database();

$sql = "SELECT * FROM staff ORDER BY id DESC";
$result = $db->conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Staff Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Staff Record Management</h2>
    <a href="create.php" class="btn">Add New Staff</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Position</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['name']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><?= $row['position']; ?></td>
            <td>
                <a href="update.php?id=<?= $row['id']; ?>" class="edit-btn">Update</a>
                <a href="delete.php?id=<?= $row['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
