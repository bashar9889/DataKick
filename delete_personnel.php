<?php
$servername = "ioc353.encs.concordia.ca";
$username = "ioc353_1";
$password = "COMP353Warmup";
$dbname = "ioc353_1";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$ssn = $_POST['ssnDelete'];

$sql = "DELETE FROM Personnel WHERE SSN='$ssn'";
$sql2 = "DELETE FROM PersonnelLocation WHERE SSN='$ssn'";

if ($conn->query($sql) === TRUE && $conn->query($sql2) === TRUE) {
    echo "Record deleted successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>