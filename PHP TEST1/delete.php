<?php
require_once "db.php";
$db = new Database();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM staff WHERE id=?";
    $stmt = $db->conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $db->conn->error;
    }
}
?>
