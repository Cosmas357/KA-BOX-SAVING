<?php
require_once"db.php";

// retrieving data from form using post method 

if ($_SERVER['REQUEST_METHOD']=="POST"){
    $name =$_POST['name'];
    $amount=$_POST['amount'];
    $date=$_POST['date'];
    $contact=$_POST['contact'];


    //use of prepared statements to prevent sql injection

$stmt = $conn->prepare("INSERT INTO savings(name, amount, date, contact) VALUES(?,?,?,?)");
$stmt->bind_param("sdss",$name,$amount,$date,$contact);

if($stmt->execute()) {
    echo "Saving recorded successfully";
} else {                  
    echo "Errr: " .$stmt->error;
}

$stmt->close();

}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Saving</title>
    <link rel="stylesheet" href="style.css">
</head> 
<body>
<div class="container">

   <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Saving</title>
    <link rel="stylesheet" href="styles.css">
</head> 
<body>
<div class="container">

    <h1>KA-BOX SAVINGS</h1>
    <h2>Add Saving</h2>

    <form method="post">
        <label>Name:</label>
        <input type="text" name="name" required>

        <label>Amount:</label>
        <input type="number" step="0.01" name="amount" required>

        <label>Date:</label>
        <input type="date" name="date" required>

        <label>Contact:</label>
        <input type="text" name="contact" required>

        
        <input type="submit" value="Add" class="btn btn-add">
    </form>

    <a href="display.php">Back to List</a>
</div>
</body>
</html>

