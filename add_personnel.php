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

$ssn = $_POST['ssn'];
$firstName = $_POST['firstName'];
$lastName = $_POST['lastName'];
$email = $_POST['email'];
$role = $_POST['role'];
$mandate = $_POST['mandate'];
$location = $_POST['location'];

$sql = "INSERT INTO Personnel (SSN, firstName, lastName, email, role, mandate) VALUES ('$ssn', '$firstName', '$lastName', '$email', '$role', '$mandate')";
$sql2 = "INSERT INTO PersonnelLocation (SSN, locationName) VALUES ('$ssn', '$location')";

if ($conn->query($sql) === TRUE && $conn->query($sql2) === TRUE) {
    echo "New record created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>