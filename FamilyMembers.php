<?php

$db_host = 'ioc353.encs.concordia.ca'; // Localhost since we are tunneling
$db_port = 3306;        // The local port forwarding to the remote MySQL
$db_username = 'ioc353_1';
$db_password = 'COMP353Warmup'; // Replace with your actual password
$db_name = 'ioc353_1';

// Create connection
$conn = new mysqli($db_host, $db_username, $db_password, $db_name, $db_port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle the delete operation
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['deleteSSN'])) {
    $deleteSSN = $_POST['deleteSSN'];
    $sql = "DELETE FROM FamilyMembers WHERE SSN = '$deleteSSN'";
    if ($conn->query($sql) === TRUE) {
        echo "Record deleted successfully from FamilyMembers. ";
    } else {
        echo "Error deleting record from FamilyMembers: " . $conn->error;
    }

    $sql = "DELETE FROM Person WHERE SSN = '$deleteSSN'";
    if ($conn->query($sql) === TRUE) {
        echo "Record deleted successfully from Person. ";
    } else {
        echo "Error deleting record from Person: " . $conn->error;
    }
}

// Handle the update operation
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['updateSSN'])) {
    $updateSSN = $_POST['updateSSN'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $dateOfBirth = $_POST['dateOfBirth'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $postalCode = $_POST['postalCode'];
    $province = $_POST['province'];
    $telephoneNumber = $_POST['telephoneNumber'];
    $medicareNumber = $_POST['medicareNumber'];
    $email = $_POST['email'];

    $sql = "UPDATE Person SET firstname = '$firstname', lastname = '$lastname', dateOfBirth = '$dateOfBirth', address = '$address', city = '$city', postalCode = '$postalCode', province = '$province', telephoneNumber = '$telephoneNumber', medicareNumber = '$medicareNumber' WHERE SSN = '$updateSSN'";
    if ($conn->query($sql) === TRUE) {
        echo "Record updated successfully in Person. ";
    } else {
        echo "Error updating record in Person: " . $conn->error;
    }

    $sql = "UPDATE FamilyMembers SET email = '$email' WHERE SSN = '$updateSSN'";
    if ($conn->query($sql) === TRUE) {
        echo "Record updated successfully in FamilyMembers. ";
    } else {
        echo "Error updating record in FamilyMembers: " . $conn->error;
    }
}

// Handle the insert operation
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['SSN'])) {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $dateOfBirth = $_POST['DateOfBirth'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $postalCode = $_POST['postalCode'];
    $province = $_POST['province'];
    $telephoneNumber = $_POST['telephoneNumber'];
    $SSN = $_POST['SSN'];
    $medicareNumber = $_POST['medicareNumber'];
    // More form fields...

    $sql = "INSERT INTO Person (firstname, lastname, dateOfBirth, address, city, postalCode, province, telephoneNumber, SSN, medicareNumber)
            VALUES ('$firstname', '$lastname', '$dateOfBirth', '$address', '$city', '$postalCode', '$province', '$telephoneNumber', '$SSN', '$medicareNumber')";
    if ($conn->query($sql) === TRUE) {
        echo "New Person created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $sql = "INSERT INTO FamilyMembers (SSN, email) VALUES ('$SSN', '$email')";
    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Retrieve and display the family members
$sql = "SELECT P.*, F.email FROM Person P JOIN FamilyMembers F ON P.SSN = F.SSN";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "SSN: " . $row["SSN"]. " - Email: " . $row["email"]. "<br>";
        echo "First Name: " . $row["firstName"]. " - Last Name: " . $row["lastName"]. "<br>";
        echo "Date Of Birth: " . $row["dateOfBirth"]. " - Address: " . $row["address"]. "<br>";
        echo "City: " . $row["city"]. " - Postal Code: " . $row["postalCode"]. "<br>";
        echo "Province: " . $row["province"]. " - Telephone: " . $row["telephoneNumber"]. "<br>";
        echo "Medicare Number: " . $row["medicareNumber"]. "<br>";

        echo '<form method="post" action="FamilyMembers.php" style="display:inline;">
                <input type="hidden" name="updateSSN" value="' . $row["SSN"] . '">
                <label for="firstname">First Name:</label>
                <input type="text" name="firstname" value="' . $row["firstName"] . '" required>
                <label for="lastname">Last Name:</label>
                <input type="text" name="lastname" value="' . $row["lastName"] . '" required>
                <label for="dateOfBirth">Date Of Birth:</label>
                <input type="date" name="dateOfBirth" value="' . $row["dateOfBirth"] . '" required>
                <label for="address">Address:</label>
                <input type="text" name="address" value="' . $row["address"] . '" required>
                <label for="city">City:</label>
                <input type="text" name="city" value="' . $row["city"] . '" required>
                <label for="postalCode">Postal Code:</label>
                <input type="text" name="postalCode" value="' . $row["postalCode"] . '" required maxlength="6">
                <label for="province">Province:</label>
                <input type="text" name="province" value="' . $row["province"] . '" required>
                <label for="telephoneNumber">Telephone:</label>
                <input type="number" name="telephoneNumber" value="' . $row["telephoneNumber"] . '" required>
                <label for="medicareNumber">Medicare Number:</label>
                <input type="number" name="medicareNumber" value="' . $row["medicareNumber"] . '" required>
                <label for="email">Email:</label>
                <input type="email" name="email" value="' . $row["email"] . '" required>
                <input type="submit" value="Edit">
              </form>';
        echo '<form method="post" action="FamilyMembers.php" style="display:inline;">
                <input type="hidden" name="deleteSSN" value="' . $row["SSN"] . '">
                <input type="submit" value="Delete">
              </form>';
        echo "<br><br>";
    }
} else {
    echo "0 results";
}

$conn->close();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<h1>Register</h1>
<form method="post" action="FamilyMembers.php">
    <label for="firstname">First Name:</label>
    <input type="text" id="firstname" name="firstname" required>
    <label for="lastname">Last Name:</label>
    <input type="text" id="lastname" name="lastname" required>
    <label for="DateOfBirth">Date Of Birth:</label>
    <input type="date" id="DateOfBirth" name="DateOfBirth" required>
    <label for="address">Address:</label>
    <input type="text" id="address" name="address" required>
    <label for="city">City:</label>
    <input type="text" id="city" name="city" required>
    <label for="postalCode">Postal Code:</label>
    <input type="text" id="postalCode" name="postalCode" required
           maxlength="6">
    <label for="province">Province:</label>
    <input type="text" id="province" name="province" required>
    <label for="telephoneNumber">Telephone:</label>
    <input type="number" id="telephoneNumber" name="telephoneNumber" required>
    <label for="SSN">SSN:</label>
    <input type="number" id="SSN" name="SSN" required maxlength="9" minlength="9">
    <label for="medicareNumber">Medicare Number :</label>
    <input type="number" id="medicareNumber" name="medicareNumber" required>
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>
    <!-- More form fields... -->
    <input type="submit" value="Register">
</form>


    <h1>Delete Family Member</h1>
    <form method="post" action="FamilyMembers.php">
        <label for="deleteSSN">SSN:</label>
        <input type="number" id="deleteSSN" name="deleteSSN" required maxlength="9" minlength="9">
        <input type="submit" value="Delete">
    </form>
</body>
</html>