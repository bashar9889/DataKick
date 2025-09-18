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

$sql = "SELECT P.SSN, P.firstName, P.lastName, P.email, P.role, P.mandate, L.locationName 
        FROM Personnel P 
        JOIN PersonnelLocation L ON P.SSN = L.SSN";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["SSN"] . "</td>";
        echo "<td>" . $row["firstName"] . "</td>";
        echo "<td>" . $row["lastName"] . "</td>";
        echo "<td>" . $row["email"] . "</td>";
        echo "<td>" . $row["role"] . "</td>";
        echo "<td>" . $row["mandate"] . "</td>";
        echo "<td>" . $row["locationName"] . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='7'>No personnel found</td></tr>";
}

$conn->close();
?>