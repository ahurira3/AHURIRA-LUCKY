<?php
require_once "db.php";
$db = new Database();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $position = $_POST['position'];

    $sql = "INSERT INTO staff (name, email, position) VALUES (?, ?, ?)";
    $stmt = $db->conn->prepare($sql);
    $stmt->bind_param("sss", $name, $email, $position);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $db->conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Staff</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Add New Staff</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Enter Name" required>
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="text" name="position" placeholder="Enter Position" required>
        <button type="submit">Save</button>
        <a href="index.php" class="btn">Cancel</a>
    </form>
</body>
</html>
