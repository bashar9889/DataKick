<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Club Members</title>
    <!-- Tailwind CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- Bootstrap CSS for navigation bar -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <!-- Custom CSS for background and styling -->
    <style>
        .container {
            max-width: 100%;
            margin: 0 auto;
            padding: 2rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
        }
        .text-red-500 {
            color: red;
        }
        .text-green-500 {
            color: green;
        }
    </style>
    <script>
        function toggleForm(formId) {
            var form = document.getElementById(formId);
            if (form.style.display === "none") {
                form.style.display = "block";
            } else {
                form.style.display = "none";
            }
        }
    </script>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="#">Youth Soccer Club</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
            <li class="nav-item active">
                <a class="nav-link" href="HomePage.php">Home <span class="sr-only">(current)</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="Locations.php">Locations</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="Personnel.php">Personnel</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="TeamFormation.php">Team Formation</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="HomePage.php">Add Others</a>
            </li>
        </ul>
    </div>
</nav>

<div class="container">
<?php
// Database configuration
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Create Operation
    if (isset($_POST['create'])) {
        $firstName = $_POST['firstName'];
        $lastName = $_POST['lastName'];
        $dateOfBirth = $_POST['dateOfBirth'];
        $address = $_POST['address'];
        $city = $_POST['city'];
        $postalCode = $_POST['postalCode'];
        $province = $_POST['province'];
        $telephoneNumber = $_POST['telephoneNumber'];
        $SSN = $_POST['SSN'];
        $medicareNumber = $_POST['medicareNumber'];
        $gender = $_POST['gender'];
        $statusOfMember = $_POST['statusOfMember'];

        $sqlPerson = "INSERT INTO Person (SSN, firstName, lastName, dateOfBirth, address, city, postalCode, province, telephoneNumber, medicareNumber) VALUES ('$SSN', '$firstName', '$lastName', '$dateOfBirth', '$address', '$city', '$postalCode', '$province', $telephoneNumber, $medicareNumber)";
        $sqlClubMember = "INSERT INTO ClubMembers (SSN, gender, statusOfMember) VALUES ('$SSN', '$gender', '$statusOfMember')";

        if ($conn->query($sqlPerson) === TRUE && $conn->query($sqlClubMember) === TRUE) {
            echo "<p class='text-green-500'>New club member created successfully</p>";
        } else {
            echo "<p class='text-red-500'>Error: " . $sqlPerson . "<br>" . $conn->error . "</p>";
        }
    }

    // Delete Operation
    if (isset($_POST['delete'])) {
        $clubMemberID = $_POST['clubMemberID'];

        $sql = "DELETE FROM ClubMembers WHERE clubMemberID='$clubMemberID'";

        if ($conn->query($sql) === TRUE) {
            echo "<p class='text-green-500'>Record deleted successfully</p>";
        } else {
            echo "<p class='text-red-500'>Error deleting record: " . $conn->error . "</p>";
        }
    }
}

// Fetch Club Members
$sql = "SELECT CM.clubMemberID, P.firstName, P.lastName, P.dateOfBirth, P.address, P.city, P.postalCode, P.province, P.telephoneNumber, P.SSN, P.medicareNumber, CM.gender, CM.statusOfMember
            FROM ClubMembers CM
            JOIN Person P ON CM.SSN = P.SSN
            ORDER BY CM.clubMemberID ASC";

$result = $conn->query($sql);

echo "<h2 class='text-2xl font-bold mb-4'>Club Members</h2>";
if ($result->num_rows > 0) {
    echo "<div class='overflow-x-auto'>
                <table class='min-w-full bg-white border border-gray-300'>
                <thead>
                    <tr>
                        <th class='py-2 px-4 border-b'>Club Member ID</th>
                        <th class='py-2 px-4 border-b'>First Name</th>
                        <th class='py-2 px-4 border-b'>Last Name</th>
                        <th class='py-2 px-4 border-b'>Date of Birth</th>
                        <th class='py-2 px-4 border-b'>Address</th>
                        <th class='py-2 px-4 border-b'>City</th>
                        <th class='py-2 px-4 border-b'>Postal Code</th>
                        <th class='py-2 px-4 border-b'>Province</th>
                        <th class='py-2 px-4 border-b'>Telephone Number</th>
                        <th class='py-2 px-4 border-b'>SSN</th>
                        <th class='py-2 px-4 border-b'>Medicare Number</th>
                        <th class='py-2 px-4 border-b'>Gender</th>
                        <th class='py-2 px-4 border-b'>Status</th>
                    </tr>
                </thead>
                <tbody>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                    <td class='py-2 px-4 border-b'>" . $row["clubMemberID"]. "</td>
                    <td class='py-2 px-4 border-b'>" . $row["firstName"]. "</td>
                    <td class='py-2 px-4 border-b'>" . $row["lastName"]. "</td>
                    <td class='py-2 px-4 border-b'>" . $row["dateOfBirth"]. "</td>
                    <td class='py-2 px-4 border-b'>" . $row["address"]. "</td>
                    <td class='py-2 px-4 border-b'>" . $row["city"]. "</td>
                    <td class='py-2 px-4 border-b'>" . $row["postalCode"]. "</td>
                    <td class='py-2 px-4 border-b'>" . $row["province"]. "</td>
                    <td class='py-2 px-4 border-b'>" . $row["telephoneNumber"]. "</td>
                    <td class='py-2 px-4 border-b'>" . $row["SSN"]. "</td>
                    <td class='py-2 px-4 border-b'>" . $row["medicareNumber"]. "</td>
                    <td class='py-2 px-4 border-b'>" . $row["gender"]. "</td>
                    <td class='py-2 px-4 border-b'>" . $row["statusOfMember"]. "</td>
                </tr>";
    }
    echo "</tbody></table></div>";
} else {
    echo "<p class='text-red-500'>0 results</p>";
}

$conn->close();
?>

    <!-- Buttons for forms -->
    <div class="mt-4">
        <button onclick="toggleForm('createForm')" class="bg-blue-500 text-white px-4 py-2 rounded">Add New Club Member</button>
        <button onclick="toggleForm('deleteForm')" class="bg-red-500 text-white px-4 py-2 rounded">Delete Club Member</button>
    </div>

    <!-- Create Form -->
    <div id="createForm" class="bg-white p-6 rounded shadow-md mt-6" style="display: none;">
        <h2 class="text-xl font-bold mb-4">Create a New Club Member</h2>
        <form action="" method="post" class="space-y-4">
            <div>
                <label for="firstName" class="block font-semibold">First Name</label>
                <input type="text" id="firstName" name="firstName" class="w-full px-4 py-2 border rounded" required>
            </div>
            <div>
                <label for="lastName" class="block font-semibold">Last Name</label>
                <input type="text" id="lastName" name="lastName" class="w-full px-4 py-2 border rounded" required>
            </div>
            <div>
                <label for="dateOfBirth" class="block font-semibold">Date of Birth</label>
                <input type="date" id="dateOfBirth" name="dateOfBirth" class="w-full px-4 py-2 border rounded" required>
            </div>
            <div>
                <label for="address" class="block font-semibold">Address</label>
                <input type="text" id="address" name="address" class="w-full px-4 py-2 border rounded" required>
            </div>
            <div>
                <label for="city" class="block font-semibold">City</label>
                <input type="text" id="city" name="city" class="w-full px-4 py-2 border rounded" required>
            </div>
            <div>
                <label for="postalCode" class="block font-semibold">Postal Code</label>
                <input type="text" id="postalCode" name="postalCode" class="w-full px-4 py-2 border rounded" required>
            </div>
            <div>
                <label for="province" class="block font-semibold">Province</label>
                <input type="text" id="province" name="province" class="w-full px-4 py-2 border rounded" required>
            </div>
            <div>
                <label for="telephoneNumber" class="block font-semibold">Telephone Number</label>
                <input type="text" id="telephoneNumber" name="telephoneNumber" class="w-full px-4 py-2 border rounded" required>
            </div>
            <div>
                <label for="SSN" class="block font-semibold">SSN</label>
                <input type="text" id="SSN" name="SSN" class="w-full px-4 py-2 border rounded" required>
            </div>
            <div>
                <label for="medicareNumber" class="block font-semibold">Medicare Number</label>
                <input type="text" id="medicareNumber" name="medicareNumber" class="w-full px-4 py-2 border rounded" required>
            </div>
            <div>
                <label for="gender" class="block font-semibold">Gender</label>
                <select id="gender" name="gender" class="w-full px-4 py-2 border rounded" required>
                    <option value="M">Male</option>
                    <option value="F">Female</option>
                </select>
            </div>
            <div>
                <label for="statusOfMember" class="block font-semibold">Status</label>
                <select id="statusOfMember" name="statusOfMember" class="w-full px-4 py-2 border rounded" required>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div>
                <input type="submit" name="create" value="Create" class="bg-blue-500 text-white px-4 py-2 rounded cursor-pointer">
            </div>
        </form>
    </div>

    <!-- Delete Form -->
    <div id="deleteForm" class="bg-white p-6 rounded shadow-md mt-6" style="display: none;">
        <h2 class="text-xl font-bold mb-4">Delete a Club Member</h2>
        <form action="" method="post" class="space-y-4">
            <div>
                <label for="clubMemberID" class="block font-semibold">Club Member ID</label>
                <input type="text" id="clubMemberID" name="clubMemberID" class="w-full px-4 py-2 border rounded" required>
            </div>
            <div>
                <input type="submit" name="delete" value="Delete" class="bg-red-500 text-white px-4 py-2 rounded cursor-pointer">
            </div>
        </form>
    </div>
</div>

<!-- Optional JavaScript -->
<!-- jQuery first, then Popper.js, then Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>
</html>
