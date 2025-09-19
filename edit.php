<?php
require_once 'db.php';
$id = $_GET['id'];

// Fetching data to fill the form 

$stmt = $conn->prepare("SELECT * FROM savings WHERE id = ?");
$stmt->bind_param("i",$id);
$stmt->execute();
$result = $stmt->get_result();
$saving = $result->fetch_assoc();
$stmt->close();

// Updating the data after form submission
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $name = $_POST['name'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];
    $contact = $_POST['contact'];

    $stmt = $conn->prepare("UPDATE savings SET name=?, amount=?, date=?, contact=? WHERE id=?");
    $stmt->bind_param("sdssi", $name, $amount, $date, $contact, $id);

    if($stmt->execute()){
        echo "Saving updated successfully";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
    $conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Saving</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
<div class="container">
    <h2>Update/Edit Saving</h2>

    <form method="post">
        <label>Name:</label>
        <input type="text" name="name" value="<?php echo $saving['name']; ?>" required>

        <label>Amount:</label>
        <input type="number" step="0.01" name="amount" value="<?php echo $saving['amount']; ?>" required>

        <label>Date:</label>
        <input type="date" name="date" value="<?php echo $saving['date']; ?>" required>

        <label>Contact:</label>
        <input type="text" name="contact" value="<?php echo $saving['contact']; ?>" required>

        
        <input type="submit" value="Update" class="btn btn-update">
    </form>

    <a href="display.php">Back to List</a>
</div>
</body>
</html>
