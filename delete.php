<?php
require_once "db.php";

$id = $_GET['id'];

// Prepared statement for delete functionality
$stmt = $conn->prepare("DELETE FROM savings WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "Record deleted successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();

// Redirecting back to the display page 
header("Location: display.php");
exit;
?>
