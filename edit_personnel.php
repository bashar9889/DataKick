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

$ssn = $_POST['ssnEdit'];
$firstName = $_POST['firstNameEdit'];
$lastName = $_POST['lastNameEdit'];
$email = $_POST['emailEdit'];
$role = $_POST['roleEdit'];
$mandate = $_POST['mandateEdit'];
$location = $_POST['locationEdit'];

$sql = "UPDATE Personnel SET firstName='$firstName', lastName='$lastName', email='$email', role='$role', mandate='$mandate' WHERE SSN='$ssn'";
$sql2 = "UPDATE PersonnelLocation SET locationName='$location' WHERE SSN='$ssn'";

if ($conn->query($sql) === TRUE && $conn->query($sql2) === TRUE) {
    echo "Record updated successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>