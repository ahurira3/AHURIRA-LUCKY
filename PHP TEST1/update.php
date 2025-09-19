<?php
require_once "db.php";
$db = new Database();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$sql = "SELECT * FROM staff WHERE id=?";
$stmt = $db->conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$staff = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $position = $_POST['position'];

    $sql = "UPDATE staff SET name=?, email=?, position=? WHERE id=?";
    $stmt = $db->conn->prepare($sql);
    $stmt->bind_param("sssi", $name, $email, $position, $id);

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
    <title>Update Staff</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Update Staff</h2>
    <form method="POST">
        <input type="text" name="name" value="<?= $staff['name']; ?>" required>
        <input type="email" name="email" value="<?= $staff['email']; ?>" required>
        <input type="text" name="position" value="<?= $staff['position']; ?>" required>
        <button type="submit">Update</button>
        <a href="index.php" class="btn">Cancel</a>
    </form>
</body>
</html>
