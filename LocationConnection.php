
<?php
$servername = "ioc353.encs.concordia.ca"; // Remote database server
$username = "ioc353_1";
$password = "COMP353Warmup";
$dbname = "ioc353_1";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT city FROM Locations"; 
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    
    echo "<table class = \"citiesTable\">
            <tr>
                <th>cities</th>
                <td></td>
                <td>(Personel Only)</td>
                <td>(Personel Only)</td>

            </tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row["city"]. "</td>
                <td><div class=\"btn btn-primary btn-sm\">More Info</div></td>
                <td><div class=\"btn btn-primary btn-sm\">Edit</div></td>
                <td><div class=\"btn btn-primary btn-sm\">Delete Info</div></td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "0 results";
}
$conn->close();
?>