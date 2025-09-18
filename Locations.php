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

$sql1 = "SELECT city, province, capacity, phone, address FROM Locations"; 
$result1 = $conn->query($sql1);


?>



<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="Locations.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

    <title>Youth Soccer Club</title>
  </head>
  <body>

    <header>
        <h1 class="Title">Youth Soccer Club</h1>
        <nav class="nav">
            <a href="HomePage.php"> Home</a>
            <a href="Locations.php"> Locations</a>
            <a href="Personnel.php"> Personnel</a>
            <a href="ClubMembers.php"> ClubMembers</a>
            <a href="HomePage.php"> Add Others</a>
        </nav>
    </header>

    <div class="container">
    <div class="column">
        <div class="row">
            <h4>Our Locations:</h4>
        </div>
        <div class="row">
            <div class="col-9">
                <table border="1">
                    <tr>
                        <th>Cities</th>
                        <th>Province</th>
                        <th>Capacity</th>
                        <th>Phone</th>
                        <th>Address</th>
                    </tr>
                    <?php
                    while($row = $result1->fetch_assoc()) {
                        echo "<tr>
                                <td>" . $row["city"]. "</td>
                                <td>" . $row["province"]. "</td>
                                <td>" . $row["capacity"]. "</td>
                                <td>" . $row["phone"]. "</td>
                                <td>" . $row["address"]. "</td>
                              </tr>";
                    }
                    ?>
                </table>
                
            </div>
        </div>
        <div class="row">
          <div class="col-sm">
            <form method="post">
                <button type="submit" class="btn btn-primary mb-2" name="Clear" value="clear">Clear</button>
            </form>
          </div>
          <div class="col-sm">
            <form method="post">
              <button type="submit" class="btn btn-primary mb-2" name="Add" value="Add">Add Location (Personnel Only)</button>
            </form>
          </div>
          <div class="col-sm">
            <form method="post">
              <button type="submit" class="btn btn-primary mb-2" name="Edit" value="Edit">Edit a Location (Personnel Only)</button>
            </form>
          </div>
          <div class="col-sm">
            <form method="post">
              <button type="submit" class="btn btn-danger" name="Delete" value="Delete">Delete a Location (Personnel Only)</button>
            </form>
          </div>
        </div>

        <div class="row">
            <?php 
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                if (isset($_POST['Add'])) {
                    echo "<form method=\"post\"> 
                    <label for=\"lName\">Location Name:</label>
                    <input type=\"text\" id=\"lName\" name=\"lName\"><br>

                    <label for=\"city\">city:</label>
                    <input type=\"text\" id=\"city\" name=\"city\"><br>

                    <label for=\"province\">province:</label>
                    <input type=\"text\" id=\"province\" name=\"province\"><br>

                    <label for=\"capacity\">Capacity:</label>
                    <input type=\"text\" id=\"capacity\" name=\"capacity\"><br>

                    <label for=\"phone\">phone:</label>
                    <input type=\"text\" id=\"phone\" name=\"phone\"><br>

                    <label for=\"locationType\">location Type (Head or Branch):</label>
                    <input type=\"text\" id=\"locationType\" name=\"locationType\"><br>

                    <label for=\"address\">address:</label>
                    <input type=\"text\" id=\"address\" name=\"address\"><br>

                    <label for=\"webAddress\">web address:</label>
                    <input type=\"text\" id=\"webAddress\" name=\"webAddress\"><br>

                    <label for=\"postalCode\">postal Code:</label>
                    <input type=\"text\" id=\"postalCode\" name=\"postalCode\"><br>

                    <label for=\"manager\">manager SSN:</label>
                    <input type=\"text\" id=\"manager\" name=\"manager\"><br>

                    <button type=\"submit\" class=\"btn btn-warning btn-sm\" name=\"Submit\" value=\"submit\">Submit</button>
                    </form>";
                } 
                if (isset($_POST['Clear'])) {
                    echo "<p></p>"; 
                } 
                if (isset($_POST['Edit'])) {
                  echo "<form method=\"post\"> 
                  <label for=\"lName1\">Enter the Location Name you want to edit:</label>
                  <input type=\"text\" id=\"lName1\" name=\"lName1\"><br>

                  <label for=\"city1\">city:</label>
                  <input type=\"text\" id=\"city1\" name=\"city1\"><br>

                  <label for=\"province1\">province:</label>
                  <input type=\"text\" id=\"province1\" name=\"province1\"><br>

                  <label for=\"capacity1\">Capacity:</label>
                  <input type=\"text\" id=\"capacity1\" name=\"capacity1\"><br>

                  <label for=\"phone1\">phone:</label>
                  <input type=\"text\" id=\"phone1\" name=\"phone1\"><br>

                  <label for=\"locationType1\">location Type (Head or Branch):</label>
                  <input type=\"text\" id=\"locationType1\" name=\"locationType1\"><br>

                  <label for=\"address1\">address:</label>
                  <input type=\"text\" id=\"address1\" name=\"address1\"><br>

                  <label for=\"webAddress1\">web address:</label>
                  <input type=\"text\" id=\"webAddress1\" name=\"webAddress1\"><br>

                  <label for=\"postalCode1\">postal Code:</label>
                  <input type=\"text\" id=\"postalCode1\" name=\"postalCode1\"><br>

                  <label for=\"manager1\">manager SSN:</label>
                  <input type=\"text\" id=\"manager1\" name=\"manager1\"><br>

                  <button type=\"submit\" class=\"btn btn-warning btn-sm\" name=\"editLoc\" value=\"editLoc\">Edit location</button>
                  </form>";
              }
              if (isset($_POST['Delete'])) {
                echo "<form method=\"post\"> 
                <label for=\"lName2\">Enter the Location Name you want to delete:</label>
                <input type=\"text\" id=\"lName2\" name=\"lName2\"><br>

                <button type=\"submit\" class=\"btn btn-danger\" name=\"delLoc\" value=\"delLoc\">Delete</button>
                </form>";
            }

            }
            ?> 
        </div>

        <div class = "row">
          <?php
          if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_POST['Submit'])) {
                    $locationName =  $_POST['lName'];
                    $city =  $_POST['city'];
                    $province =  $_POST['province'];
                    $capacity =  $_POST['capacity'];
                    $phone =  $_POST['phone'];
                    $locationType =  $_POST['locationType'];
                    $address =  $_POST['address'];
                    $webAddress =  $_POST['webAddress'];
                    $postalCode =  $_POST['postalCode'];
                    $manager =  $_POST['manager'];

                    $sqlquery = mysqli_query ($conn,"INSERT INTO Locations (locationName, city, province, capacity, phone, locationType, address, webAdress, postalCode, managerSSN)values('$locationName','$city','$province','$capacity', '$phone','$locationType','$address','$webAddress','$postalCode','$manager ' )"); 
                    if($sqlquery){
                      echo"<p>added!</p>";
                    }

                }

            if (isset($_POST['editLoc'])) {
              $locationName1 = $_POST['lName1'];
               $city1 = $_POST['city1'];
               $province1 = $_POST['province1'];
               $capacity1 = $_POST['capacity1'];
               $phone1 = $_POST['phone1'];
               $locationType1 = $_POST['locationType1'];
               $address1 = $_POST['address1'];
                $webAddress1 = $_POST['webAddress1'];
               $postalCode1 = $_POST['postalCode1'];
                $manager1 = $_POST['manager1'];

                $sqlquery1 = mysqli_query ($conn, "UPDATE Locations SET 
                city = '$city1',
                province = '$province1',
                capacity = '$capacity1',
                phone = '$phone1',
                locationType = '$locationType1',
                address = '$address1',
                webAdress = '$webAddress1',
                postalCode = '$postalCode1',
                managerSSN = '$manager1'
                WHERE locationName = '$locationName1'");

                if ($sqlquery1) {
                    echo "<p>Edited!</p>";
                }

              }
              if (isset($_POST['delLoc'])) {
                $locationName2 = $_POST['lName2'];
  
                  $sqlquery2 = mysqli_query ($conn, "DELETE FROM Locations WHERE locationName = '$locationName2'");
  
                  if ($sqlquery2) {
                      echo "<p>Deleted!</p>";
                  }
  
                }


            }
              
              ?>
        </div>

    </div>
    </div>



    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>
