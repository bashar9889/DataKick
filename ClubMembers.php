<doctype! html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Club Members Management</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

<style>
header {
    top: 0;
    left: 0;
    width: 100%;
    padding: 20px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  header a {
    text-decoration: none;
    color: white;
    padding: 20px;
  }

.Title {
    color: white;
    user-select: none;
  }

.options button {
  background-color: black; /* black background */
  border: 1px solid black; /* black border */
  color: white; /* White text */
  padding: 10px 10px; /* Some padding */
  cursor: pointer; /* Pointer/hand icon */
  float: left; /* Float the buttons side by side */
}

.options:after {
    content: "";
  clear: both;
  display: table;
}

.options button:not(:last-child) {
  border-right: none; 
}

.options button:hover {
  background-color: red;
}

body{
    min-height: 70vh;
    display: flex;
    flex-direction: column;
    background-repeat: no-repeat;
    background-attachment: fixed;
    background-size: 100% 100%;
    background-image: url(background.webp);
  }

  .row{
    background-color: white;
    border-radius: 25px;
    border: 2px solid black;
    padding: 10px;
    padding-bottom: 50px;

    table{
        margin: 30px;
    }
  }
</style>
     <title>Club Members</title>
</head>
<body>

    <header>
        <h1 class="Title">Youth Soccer Club</h1>
        <nav class="nav">
            <a href="HomePage.php"> Home</a>
            <a href="Locations.php"> Locations</a>
            <a href="Personnel.php"> Personnel</a>
            <a href="ClubMembers.php"> ClubMembers</a>
            <a href="HomePage.php"> Team Formation</a>
            <a href="HomePage.php"> Add Others</a>
        </nav>
    </header>

<div class ="container">
    <div class="row">
    <h1>Club Member</h1>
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

        $sql = "SELECT * FROM ClubMembers";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
        // output data of each row
        while($row = $result->fetch_assoc()) {
            echo $row["SSN"]. " " . $row["clubMemberID"]. $row["gender"]. $row["status"]. "<br>";
        }
        } else {
        echo "0 results";
        }
        $conn->close();
    ?>
    <p>Please select one of the tree options below</p>
    <div class="options" style="width: 100%">
        <button onclick="addForm()" style = "width:33.3%">Add a Club Member</button>
        <button onclick="editForm()" style = "width:33.3%" >Edit a Club Member</button>
        <button onclick="deleteForm()" style = "width:33.3%">Delete a Club Member</button>
    </div>
    <br>
    <form id="addform">
        <div id="addClubMembers" style="display: none;">
            <label for="firstName">First Name </label>
                <input type="text" id="firstName" name="firstName"><br><br>
            <label for="lastName">Last Name </label>
                <input type="text" id="lastName" name="lastName"><br><br>
            <label for="dateOfBirth">Date of Birth </label>
                <input type="date" id="dateOfBirth" name="dateOfBirth"><br><br>
            <label for="email">Email </label>
                <input type="text" id="email" name="email"><br><br>
            <label for="adress">Street Address </label>
                <input type="text" id="address" name="address"><br><br>
            <label for="city">City </label>
                <input type="text" id="city" name="city"><br><br>
            <label for="postal">Postal Code </label>
                <input type="text" id="postal" name="postal"><br><br>
            <label for="province">Province </label>
                <input type="text" id="province" name="province"><br><br>
            <label for="telephone">Telephone Number </label>
                <input type="text" id="telephone" name="telephone"><br><br>
            <label for="medicare">Medicare Number </label>
                <input type="medicare" id="medicare" name="medicare"><br><br>
            <label for="ssn">SSN (required) </label>
                <input type="text" id="ssn" name="ssn"><br><br>


            <input type="submit" value="Add Club Member" onclick="addTuple()">
        </div>
        
    </form>

    <form id="editForm">
        <div id="editClubMembers" style="display: none;">
            <label for="ssn">SSN of the Club Members </label>
                <input type="text" id="ssn" name="ssn"><br><br>
            Input the new information below<br><br>
            <label for="firstName">First Name </label>
                <input type="text" id="firstName" name="firstName"><br><br>
            <label for="lastName">Last Name </label>
                <input type="text" id="lastName" name="lastName"><br><br>
            <label for="dateOfBirth">Date of Birth </label>
                <input type="date" id="dateOfBirth" name="dateOfBirth"><br><br>
            <label for="email">Email </label>
                <input type="text" id="email" name="email"><br><br>
            <label for="address">Street Address </label>
                <input type="text" id="address" name="address"><br><br>
            <label for="city">City </label>
                <input type="text" id="city" name="city"><br><br>
            <label for="postal">Postal Code </label>
                <input type="text" id="postal" name="postal"><br><br>
            <label for="province">Province </label>
                <input type="text" id="province" name="province"><br><br>
            <label for="telephone">Telephone Number </label>
                <input type="text" id="telephone" name="telephone"><br><br>
                <label for="ssn">SSN </label>
                <input type="text" id="ssn" name="ssn"><br><br>
            <label for="medicare">Medicare Number </label>
                <input type="medicare" id="medicare" name="medicare"><br><br>
            
         

            <input type="submit" value="Edit Club Member" onclick="editTuple()">
        </div>
    </form>

    <form id="deleteForm">
        <div id="deleteClubMembers" style="display: none;">
            <label for="ssn">SSN (required) </label>
                <input type="text" id="ssn" name="ssn"><br><br>
            <input type="submit" value="Delete Club Member" onclick="deleteTuple()">
        </div>
    </form>
    </div>
</div>

    <?php
            
        $firstName = NULL;
        $lastName = NULL;
        $dateOfBirth = NULL;
        $email = NULL;
        $address = NULL;
        $city = NULL;
        $postalCode = NULL;
        $province = NULL;
        $telephoneNumber = NULL;
        $SSN = NULL;
        $medicareNumber = NULL; 

        $action = NULL;      
    ?>

<script>
    function addForm() {
        document.getElementById('addClubMembers').style.display = 'block';
        document.getElementById('editClubMembers').style.display = 'none';
        document.getElementById('deleteClubMembers').style.display = 'none';
    }
    function editForm() {
        document.getElementById('editClubMembers').style.display = 'block';
        document.getElementById('addClubMembers').style.display = 'none';
        document.getElementById('deleteClubMembers').style.display = 'none';
    }
    function deleteForm() {
        document.getElementById('deleteClubMembers').style.display = 'block';
        document.getElementById('addClubMembers').style.display = 'none';
        document.getElementById('editClubMembers').style.display = 'none';
    }

    function addTuple(){
        $firstName = document.getElementById('firstName').value;
        $lastName = document.getElementById('lastName').value;
        $dateOfBirth = document.getElementById('dateOfBirth').value;
        $email = document.getElementById('email').value;
        $address = document.getElementById('address').value;
        $city = document.getElementById('city').value;
        $postalCode = document.getElementById('postal').value;
        $province = document.getElementById('province').value;
        $telephonNumber = document.getElementById('telephone').value;
        $medicare = document.getElementById('medicare').value;
        $ssn = document.getElementById('ssn').value;

        $action = "add";
            
    }

    function editTuple() {
        $firstName = document.getElementById('firstName').value;
        $lastName = document.getElementById('lastName').value;
        $dateOfBirth = document.getElementById('dateOfBirth').value;
        $email = document.getElementById('email').value;
        $address = document.getElementById('address').value;
        $city = document.getElementById('city').value;
        $postalCode = document.getElementById('postal').value;
        $province = document.getElementById('province').value;
        $telephonNumber = document.getElementById('telephone').value;
        $medicare = document.getElementById('medicare').value;
        $ssn = document.getElementById('ssn').value;

    }

    function deleteTuple() {
        $ssn = document.getElementById('ssn').value;
    }
</script>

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

if($action == "addClubMembers") {
    $checkSSNQuery = "SELECT SSN FROM Person WHERE SSN = ?";
    $stmt = $conn->prepare($checkSSNQuery);
    $stmt->bind_param("s", $SSN);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        echo "SSN already exists in the database.";
    } else {
        // Prepare and execute the insert query
        $insertQuery = "INSERT INTO Person (firstName, lastName, dateOfBirth, address, city, postalCode, province, telephoneNumber, SSN, medicareNumber)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insertQuery);
        $stmt->bind_param("ssssssssss", $firstName, $lastName, $dateOfBirth, $address, $city, $postalCode, $province, $telephoneNumber, $ssn, $medicareNumber);
        
        if ($stmt->execute()) {
            echo "New record inserted successfully.";
        } else {
            echo "Error: " . $stmt->error;
        }
    }

        if ($conn->query($sql) === TRUE) {
            echo "New record created successfully";
        } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
        } 


        $sql = "INSERT INTO ClubMembers (SSN)
        VALUES ('$SSN')";

        if ($conn->query($sql) === TRUE) {
            echo "New record created successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }

    }
else if($action == "edit") {
    if (!empty($firstName)) $personUpdate[] = "firstName = '$firstName'";
    if (!empty($lastName)) $personUpdate[] = "lastName = '$lastName'";
    if (!empty($dateOfBirth)) $personUpdate[] = "dateOfBirth = '$dateOfBirth'";
    if (!empty($address)) $personUpdate[] = "address = '$address'";
    if (!empty($city)) $personUpdate[] = "city = '$city'";
    if (!empty($postalCode)) $personUpdate[] = "postalCode = '$postalCode'";
    if (!empty($province)) $personUpdate[] = "province = '$province'";
    if (!empty($telephoneNumber)) $personUpdate[] = "telephoneNumber = '$telephoneNumber'";
    if (!empty($medicareNumber)) $personUpdate[] = "medicareNumber = '$medicareNumber'";




    if (!empty($personUpdate)) {
        $personUpdateQuery = "UPDATE Person SET " . implode(", ", $personUpdate) . " WHERE SSN = '$SSN'";
        if ($conn->query($personUpdateQuery) === TRUE) {
            echo "Person record updated successfully<br>";
        } else {
            echo "Error: " . $personUpdateQuery . "<br>" . $conn->error . "<br>";
        }
    }

    if (!empty($clubMembersUpdate)) {
        $clubMembersUpdateQuery = "UPDATE clubMembers SET " . implode(", ", $clubMembersUpdate) . " WHERE SSN = '$SSN'";
        if ($conn->query($clubMembersUpdateQuery) === TRUE) {
            echo "Club Members record updated successfully<br>";
        } else {
            echo "Error: " . $clubMembersUpdateQuery . "<br>" . $conn->error . "<br>";
        }
    }

    }
    
else if($action == "delete") {

        $sql = "DELETE FROM ClubMembers
        WHERE SSN = $SSN";

        if ($conn->query($sql) === TRUE) {
            echo "Record deleted successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
        
}
mysqli_close($conn);
?>

</body>
</html>
