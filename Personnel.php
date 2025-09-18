<doctype! html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Personnel Management</title>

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
    min-height: 100vh;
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

  }
</style>
     <title>Personnel</title>
</head>
<body>

    <header>
        <h1 class="Title">Youth Soccer Club</h1>
        <nav class="nav">
            <a href="HomePage.html"> Home</a>
            <a href="Locations.php"> Locations</a>
            <a href="Personnel.php"> Personnel</a>
            <a href="HomePage.html"> Team Formation</a>
            <a href="HomePage.html"> Add Others</a>
        </nav>
    </header>

<div class ="container">
    <div class="row">
    <h1>Personnel</h1>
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

        $sql = "SELECT * FROM Personnel";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
        // output data of each row
        while($row = $result->fetch_assoc()) {
            echo $row["SSN"]. " " . $row["email"]. $row["role"]. $row["mandate"]. "<br>";
        }
        } else {
        echo "0 results";
        }
        $conn->close();
    ?>
    <p>Please select one of the tree options below</p>
    <div class="options" style="width: 100%">
        <button onclick="addForm()" style = "width:33.3%">Add a Member of Personnel</button>
        <button onclick="editForm()" style = "width:33.3%" >Edit a Member of Personnel</button>
        <button onclick="deleteForm()" style = "width:33.3%">Delete a Member of Personnel</button>
    </div>
    <br>
    <form id="addform">
        <div id="addPersonnel" style="display: none;">
            <label for="firstName">First Name </label>
                <input type="text" id="firstName" name="firstName"><br><br>
            <label for="lastName">Last Name </label>
                <input type="text" id="lastName" name="lastName"><br><br>
            <label for="dateOfBirth">Date of Birth </label>
                <input type="date" id="dateOfBirth" name="dateOfBirth"><br><br>
            <label for="email">Email </label>
                <input type="text" id="email" name="email"><br><br>
            <label for="role">Street Address </label>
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
            <label for="role">Select Role </label>
                <select id="role" name="rolelist" form="addform">
                    <option value="administrator">Administrator</option>
                    <option value="trainer">Trainer</option>
                    <option value="other">Other</option>
                </select><br><br>
            <label for="mandate">Select Mandate </label>
                <select id="mandate" name="mandatelist" form="addform">
                    <option value="salaried">Salaried</option>
                    <option value="volunteer">Volunteer</option>
                </select><br><br>
            <label for="locationName">Location</label>
                <input type="text" id="locationName" name="locationName" required><br><br>
            <input type="radio" id="managerstatus" name="managerstatus" value="ismanager">
                <label for="manager">Location Manager </label><br>
            <input type="submit" value="Add Personnel" onclick="addTuple()">
        </div>
        
    </form>

    <form id="editForm">
        <div id="editPersonnel" style="display: none;">
            <label for="ssn">SSN of the Member of Personnel </label>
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
            <label for="role">Street Address </label>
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
            <label for="role">Select Role </label>
                <select id="role" name="rolelist" form="addform">
                    <option value="administrator">Administrator</option>
                    <option value="trainer">Trainer</option>
                    <option value="other">Other</option>
                </select><br><br>
            <label for="mandate">Select Mandate </label>
                <select id="mandate" name="mandatelist" form="addform">
                    <option value="salaried">Salaried</option>
                    <option value="volunteer">Volunteer</option>
                </select><br><br>
            <label for="locationName">Location</label>
                <input type="text" id="locationName" name="locationName" required><br><br>
            <input type="radio" id="managerstatus" name="managerstatus" value="ismanager">
                <label for="manager">Location Manager </label><br>
            <input type="submit" value="Edit Personnel" onclick="editTuple()">
        </div>
    </form>

    <form id="deleteForm">
        <div id="deletePersonnel" style="display: none;">
            <label for="ssn">SSN (required) </label>
                <input type="text" id="ssn" name="ssn"><br><br>
            <input type="radio" id="managerstatus" name="managerstatus" value="ismanager">
                <label for="manager">Location Manager </label><br>
            <input type="submit" value="Delete Personnel" onclick="deleteTuple()">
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
        $role = NULL;
        $mandate = NULL;
        $locationName = NULL;
        $managerstatus = NULL;
        $action = NULL;      
    ?>

<script>
    function addForm() {
        document.getElementById('addPersonnel').style.display = 'block';
        document.getElementById('editPersonnel').style.display = 'none';
        document.getElementById('deletePersonnel').style.display = 'none';
    }
    function editForm() {
        document.getElementById('editPersonnel').style.display = 'block';
        document.getElementById('addPersonnel').style.display = 'none';
        document.getElementById('deletePersonnel').style.display = 'none';
    }
    function deleteForm() {
        document.getElementById('deletePersonnel').style.display = 'block';
        document.getElementById('addPersonnel').style.display = 'none';
        document.getElementById('editPersonnel').style.display = 'none';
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
        $role = document.getElementById('role').value;
        $mandate = document.getElementById('mandate').value;
        $locationName = document.getElementById('locationName').value;
        $managerstatus = document.getElementById('managerstatus').value;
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
        $role = document.getElementById('role').value;
        $mandate = document.getElementById('mandate').value;
        $locationName = document.getElementById('locationName').value;
        $managerstatus = document.getElementById('managerstatus').value;
    }

    function deleteTuple() {
        $ssn = document.getElementById('ssn').value;
        $managerstatus = document.getElementById('managerstatus').value;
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

if($action == "add
") {
        $sql = "INSERT INTO Person (firstName, lastName, dateOfBirth, address, city, postalCode, province, telephoneNumber, SSN, medicareNumber)
        VALUES ('$firstName', '$lastName', '$dateOfBirth', '$address', '$city', '$postalCode', '$province', '$telephoneNumber', '$SSN', '$medicareNumber')";

        if ($conn->query($sql) === TRUE) {
            echo "New record created successfully";
        } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
        } 

        $sql = "INSERT INTO Personnel (SSN, email, role, mandate)
        VALUES ('$SSN', '$role', '$mandate')";

        if ($conn->query($sql) === TRUE) {
            echo "New record created successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }

        $sql = "INSERT INTO PersonnelLocation (SSN, locationName, managerStatus)
        VALUES ('$SSN', '$locationName')";

        if ($conn->query($sql) === TRUE) {
            echo "New record created successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }

        if ($managerstatus == "ismanager") {
            $sql = "UPDATE Locations
            SET managerSSN = $SSN
                WHERE locationName = $locationName";

            if ($conn->query($sql) === TRUE) {
                echo "New record created successfully";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        } 
    }
else if($action == "edit") {
        $sql = "UPDATE Person
        SET firstName = '$firstName', lastName = '$lastName', dateOfBirth = '$dateOfBirth', address = '$address', city = '$city', postalCode = '$postalCode', province = '$province', telephoneNumber = '$telephoneNumber', medicareNumber = '$medicareNumber'
        WHERE SSN = $SSN";

        if ($conn->query($sql) === TRUE) {
            echo "Record updated successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }

        $sql = "UPDATE Personnel
        SET email = '$email', role = '$role', mandate = '$mandate'
        WHERE SSN = $SSN";

        if ($conn->query($sql) === TRUE) {
            echo "Record updated successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }

        $sql = "UPDATE PersonnelLocation
        SET locationName = $locationName
        WHERE SSN = '$SSN'";

        if ($conn->query($sql) === TRUE) {
            echo "Record updated successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }

        if ($managerstatus == "ismanager") {
            $sql = "UPDATE Locations
            SET managerSSN = $SSN
                WHERE locationName = $locationName";

            if ($conn->query($sql) === TRUE) {
                echo "New record created successfully";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }  
    }
else if($action == "delete") {
        $sql = "DELETE FROM PersonnelLocation
        WHERE SSN = $SSN";

        if ($conn->query($sql) === TRUE) {
            echo "Record deleted successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }

        $sql = "DELETE FROM Personnel
        WHERE SSN = $SSN";

        if ($conn->query($sql) === TRUE) {
            echo "Record deleted successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }

        $sql = "DELETE FROM Person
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