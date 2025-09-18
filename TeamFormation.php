<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Formation</title>
    <!-- Tailwind CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- Bootstrap CSS for navigation bar -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <!-- Custom CSS for background and styling -->
    <link rel="stylesheet" href="Locations.css">
    <script>
        function toggleForm(formId) {
            var form = document.getElementById(formId);
            if (form.style.display === "none") {
                form.style.display = "block";
            } else {
                form.style.display = "none";
            }
        }
        function filterPlayers(filterType) {
            const urlParams = new URLSearchParams(window.location.search);
            urlParams.set('filter', filterType);
            window.location.search = urlParams.toString();
        }
        function clearFilter() {
            const urlParams = new URLSearchParams(window.location.search);
            urlParams.delete('filter');
            window.location.search = urlParams.toString();
        }
        function generateReport() {
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            const urlParams = new URLSearchParams(window.location.search);
            urlParams.set('report', 'true');
            urlParams.set('startDate', startDate);
            urlParams.set('endDate', endDate);
            window.location.search = urlParams.toString();
        }
        function filterGoalkeepers() {
        window.location.href = '?filter=goalkeepers';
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
        <a class="nav-link" href="ClubMembers.php">Club Members</a>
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
<div class="container mx-auto p-4">
    <!-- Filter Buttons -->
    <div class="flex justify-center mt-6">
        <button onclick="filterPlayers('both')" class="bg-green-500 text-white px-4 py-2 rounded mx-2">Show Players with Both Start and End DateTime</button>
        <button onclick="filterPlayers('startOnly')" class="bg-blue-500 text-white px-4 py-2 rounded mx-2">Show Players with Only Start DateTime</button>
        <button onclick="clearFilter()" class="bg-gray-500 text-white px-4 py-2 rounded mx-2">Show All Players</button>
        <button onclick="filterGoalkeepers()" class="bg-green-500 text-white px-4 py-2 rounded">Filter Goalkeepers</button>
    </div>
    <!-- Date Range Picker for Report -->
    <div class="flex justify-center mt-6">
        <input type="date" id="startDate" class="border border-gray-300 rounded px-4 py-2 mx-2">
        <input type="date" id="endDate" class="border border-gray-300 rounded px-4 py-2 mx-2">
        <button onclick="generateReport()" class="bg-purple-500 text-white px-4 py-2 rounded mx-2">Generate Report</button>
    </div>  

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
        // Function to check if a team exists
        function teamExists($conn, $teamName) {
            $sql = "SELECT COUNT(*) AS count FROM Team WHERE teamName='$teamName'";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();
            return $row['count'] > 0;
        }
        // Function to check gender consistency in the team formation
        function checkGenderConsistency($conn, $teamName, $memberGender) {
            $sql = "SELECT cm.gender 
                    FROM TeamFormation tf
                    JOIN ClubMembers cm ON tf.memberID = cm.clubMemberID
                    WHERE tf.teamName = '$teamName'";
            $result = $conn->query($sql);
            while ($row = $result->fetch_assoc()) {
                if ($row['gender'] !== $memberGender) {
                    return false;
                }
            }
            return true;
        }

        // Function to check time difference for the same player
        function checkTimeDifference($conn, $memberID, $joinDateTime, $endDateTime, $originalJoinDateTime = null) {
            $threeHoursBefore = date('Y-m-d H:i:s', strtotime($joinDateTime) - 3 * 3600);
            $threeHoursAfter = date('Y-m-d H:i:s', strtotime($joinDateTime) + 3 * 3600);

            $sql = "SELECT COUNT(*) AS count FROM TeamFormation 
                    WHERE memberID='$memberID' 
                    AND (
                        ('$threeHoursBefore' < endDateTime AND '$threeHoursAfter' > joinDateTime)
                    )";
            if ($originalJoinDateTime) {
                $sql .= " AND joinDateTime <> '$originalJoinDateTime'";
            }
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();
            return $row['count'] == 0;
        }

        // Function to check no conflict and gender consistency
        function checkNoConflictAndConsistency($conn, $memberID, $joinDateTime, $endDateTime, $teamName, $originalJoinDateTime = null) {
            // Get the gender of the player
            $sql = "SELECT gender FROM ClubMembers WHERE clubMemberID='$memberID'";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();
            $memberGender = $row['gender'];

            // Check gender consistency
            if (!checkGenderConsistency($conn, $teamName, $memberGender)) {
                return "Error: Team formation must be gender consistent.";
            }

            // Check time difference
            if (!checkTimeDifference($conn, $memberID, $joinDateTime, $endDateTime, $originalJoinDateTime)) {
                return "Error: At least three hours of difference is required between formations for the same player on the same day.";
            }

            return true;
        }

        // Create Operation
        if (isset($_POST['create'])) {
            $memberID = $_POST['memberID'];
            $position = $_POST['position'];
            $teamName = $_POST['teamName'];
            $joinDateTime = $_POST['joinDateTime'];
            $endDateTime = isset($_POST['endDateTime']) && !empty($_POST['endDateTime']) ? $_POST['endDateTime'] : null;

            if (teamExists($conn, $teamName)) {
                $checkResult = checkNoConflictAndConsistency($conn, $memberID, $joinDateTime, $endDateTime, $teamName);
                if ($checkResult === true) {
                    $sql = "INSERT INTO TeamFormation (memberID, position, teamName, joinDateTime";
                    if ($endDateTime) {
                        $sql .= ", endDateTime";
                    }
                    $sql .= ") VALUES ('$memberID', '$position', '$teamName', '$joinDateTime'";
                    if ($endDateTime) {
                        $sql .= ", '$endDateTime'";
                    }
                    $sql .= ")";

                    if ($conn->query($sql) === TRUE) {
                        echo "<p class='text-green-500'>New record created successfully</p>";
                    } else {
                        echo "<p class='text-red-500'>Error: " . $sql . "<br>" . $conn->error . "</p>";
                    }
                } else {
                    echo "<p class='text-red-500'>$checkResult</p>";
                }
            } else {
                echo "<p class='text-red-500'>Error: Team does not exist.</p>";
            }
        }
        

        // Update Operation
        if (isset($_POST['update'])) {
            $memberID = $_POST['memberID'];
            $position = $_POST['position'];
            $teamName = $_POST['teamName'];
            $originalJoinDateTime = $_POST['originalJoinDateTime']; // Original joinDateTime to identify the correct record
            $joinDateTime = $_POST['joinDateTime'];
            $endDateTime = $_POST['endDateTime'];

            if (teamExists($conn, $teamName)) {
                $checkResult = true;
                if ($joinDateTime && $endDateTime) {
                    $checkResult = checkNoConflictAndConsistency($conn, $memberID, $joinDateTime, $endDateTime, $teamName, $originalJoinDateTime);
                }

                if ($checkResult === true) {
                    $sql = "UPDATE TeamFormation SET position='$position', teamName='$teamName'";
                    if ($joinDateTime) {
                        $sql .= ", joinDateTime='$joinDateTime'";
                    }
                    if ($endDateTime) {
                        $sql .= ", endDateTime='$endDateTime'";
                    }
                    $sql .= " WHERE memberID='$memberID' AND joinDateTime='$originalJoinDateTime'";

                    if ($conn->query($sql) === TRUE) {
                        echo "<p class='text-green-500'>Record updated successfully</p>";
                    } else {
                        echo "<p class='text-red-500'>Error updating record: " . $conn->error . "</p>";
                    }
                } else {
                    echo "<p class='text-red-500'>$checkResult</p>";
                }
            } else {
                echo "<p class='text-red-500'>Error: Team does not exist.</p>";
            }
        }

        // Delete Operation
        if (isset($_POST['delete'])) {
            $memberID = $_POST['memberID'];
            $joinDateTime = $_POST['joinDateTime'];

            $sql = "DELETE FROM TeamFormation WHERE memberID='$memberID' AND joinDateTime='$joinDateTime'";

            if ($conn->query($sql) === TRUE) {
                echo "<p class='text-green-500'>Record deleted successfully</p>";
            } else {
                echo "<p class='text-red-500'>Error deleting record: " . $conn->error . "</p>";
            }
        }
    }

        // Check if report generation or filtering is requested
        if (isset($_GET['report']) && $_GET['report'] === 'true') {
            $startDate = $_GET['startDate'];
            $endDate = $_GET['endDate'];

            $reportSql = "SELECT 
                                t.locationName,
                                COUNT(CASE WHEN s.type = 'training session' THEN 1 END) AS totalTrainingSessions,
                                SUM(CASE WHEN s.type = 'training session' THEN (SELECT COUNT(tf.memberID) FROM TeamFormation tf WHERE tf.teamName = s.teamA OR tf.teamName = s.teamB) ELSE 0 END) AS totalTrainingPlayers,
                                COUNT(CASE WHEN s.type = 'game session' THEN 1 END) AS totalGameSessions,
                                SUM(CASE WHEN s.type = 'game session' THEN (SELECT COUNT(tf.memberID) FROM TeamFormation tf WHERE tf.teamName = s.teamA OR tf.teamName = s.teamB) ELSE 0 END) AS totalGamePlayers
                            FROM 
                                Session s
                            JOIN 
                                Team t ON s.teamA = t.teamName OR s.teamB = t.teamName
                            JOIN
                                 TeamLocation tl ON t.teamName = tl.teamName
                            JOIN
                                Locations l ON tl.location = l.locationName
                            WHERE 
                                s.dateTime BETWEEN '$startDate' AND '$endDate'
                            GROUP BY 
                                t.locationName
                            HAVING 
                                totalGameSessions >= 3
                            ORDER BY 
                                totalGameSessions DESC";

            $reportResult = $conn->query($reportSql);

            echo "<h2 class='text-2xl font-bold mb-4'>Report from $startDate to $endDate</h2>";
            if ($reportResult->num_rows > 0) {
                echo "<table class='min-w-full bg-white border border-gray-300'>
                        <thead>
                            <tr>
                                <th class='py-2 px-4 border-b'>Location Name</th>
                                <th class='py-2 px-4 border-b'>Total Training Sessions</th>
                                <th class='py-2 px-4 border-b'>Total Training Players</th>
                                <th class='py-2 px-4 border-b'>Total Game Sessions</th>
                                <th class='py-2 px-4 border-b'>Total Game Players</th>
                            </tr>
                        </thead>
                        <tbody>";
                while($row = $reportResult->fetch_assoc()) {
                    
                    $locationName = $row["locationName"];
                    $totalTrainingSessions = $row["totalTrainingSessions"];
                    $totalTrainingPlayers = $row["totalTrainingPlayers"];
                    $totalGameSessions = $row["totalGameSessions"];
                    $totalGamePlayers = $row["totalGamePlayers"];
        
                    echo "<tr>
                    <td class='py-2 px-4 border-b'>$locationName</td>
                    <td class='py-2 px-4 border-b'>$totalTrainingSessions</td>
                    <td class='py-2 px-4 border-b'>$totalTrainingPlayers</td>
                    <td class='py-2 px-4 border-b'>$totalGameSessions</td>
                    <td class='py-2 px-4 border-b'>$totalGamePlayers</td>
                  </tr>";
                }
                echo "</tbody></table>";
            } else {
                echo "<p class='text-red-500'>No results found for the specified period.</p>";
            }
        } else {
            $filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

            if ($filter === 'both') {
                $sql = "SELECT tf.memberID, tf.position, tf.teamName, tf.joinDateTime, tf.endDateTime, t.locationName, cm.gender 
                        FROM TeamFormation tf
                        JOIN Team t ON tf.teamName = t.teamName
                        JOIN ClubMembers cm ON tf.memberID = cm.clubMemberID
                        WHERE tf.endDateTime IS NOT NULL
                        ORDER BY tf.teamName ASC, tf.memberID ASC";
            } elseif ($filter === 'startOnly') {
                $sql = "SELECT tf.memberID, tf.position, tf.teamName, tf.joinDateTime, tf.endDateTime, t.locationName, cm.gender 
                        FROM TeamFormation tf
                        JOIN Team t ON tf.teamName = t.teamName
                        JOIN ClubMembers cm ON tf.memberID = cm.clubMemberID
                        WHERE tf.endDateTime IS NULL
                        ORDER BY tf.teamName ASC, tf.memberID ASC";
            } elseif ($filter === 'goalkeepers') {
                $sql = "SELECT 
                            cm.clubMemberID AS membershipNumber,
                            p.firstName,
                            p.lastName,
                            TIMESTAMPDIFF(YEAR, p.dateOfBirth, CURDATE()) AS age,
                            p.telephoneNumber AS phone,
                            t.locationName
                        FROM 
                            ClubMembers cm
                        JOIN 
                            Person p ON cm.SSN = p.SSN
                        JOIN 
                            TeamFormation tf ON cm.clubMemberID = tf.memberID
                        JOIN 
                            Team t ON tf.teamName = t.teamName
                        WHERE 
                            cm.clubMemberID IN (
                                SELECT 
                                    memberID 
                                FROM 
                                    TeamFormation 
                                GROUP BY 
                                    memberID 
                                HAVING 
                                    SUM(CASE WHEN position != 'goalkeeper' THEN 1 ELSE 0 END) = 0 
                                    AND 
                                    SUM(CASE WHEN position = 'goalkeeper' THEN 1 ELSE 0 END) > 0
                            )
                        ORDER BY 
                            t.locationName ASC, 
                            cm.clubMemberID ASC";
            } else {
                $sql = "SELECT tf.memberID, tf.position, tf.teamName, tf.joinDateTime, tf.endDateTime, t.locationName, cm.gender 
                        FROM TeamFormation tf
                        JOIN Team t ON tf.teamName = t.teamName
                        JOIN ClubMembers cm ON tf.memberID = cm.clubMemberID
                        ORDER BY tf.teamName ASC, tf.memberID ASC";
            }

            $result = $conn->query($sql);

            if ($filter === 'goalkeepers') {
                echo "<h2 class='text-2xl font-bold mb-4'>Goalkeepers Records</h2>";
                if ($result->num_rows > 0) {
                    echo "<table class='min-w-full bg-white border border-gray-300'>
                            <thead>
                                <tr>
                                    <th class='py-2 px-4 border-b'>Membership Number</th>
                                    <th class='py-2 px-4 border-b'>First Name</th>
                                    <th class='py-2 px-4 border-b'>Last Name</th>
                                    <th class='py-2 px-4 border-b'>Age</th>
                                    <th class='py-2 px-4 border-b'>Phone</th>
                                    <th class='py-2 px-4 border-b'>Location Name</th>
                                </tr>
                            </thead>
                            <tbody>";
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td class='py-2 px-4 border-b'>" . $row["membershipNumber"]. "</td>
                                <td class='py-2 px-4 border-b'>" . $row["firstName"]. "</td>
                                <td class='py-2 px-4 border-b'>" . $row["lastName"]. "</td>
                                <td class='py-2 px-4 border-b'>" . $row["age"]. "</td>
                                <td class='py-2 px-4 border-b'>" . $row["phone"]. "</td>
                                <td class='py-2 px-4 border-b'>" . $row["locationName"]. "</td>
                            </tr>";
                    }
                    echo "</tbody></table>";
                } else {
                    echo "<p class='text-red-500'>0 results</p>";
                }
            } else {
                echo "<h2 class='text-2xl font-bold mb-4'>Team Formation Records</h2>";
                if ($result->num_rows > 0) {
                    echo "<table class='min-w-full bg-white border border-gray-300'>
                            <thead>
                                <tr>
                                    <th class='py-2 px-4 border-b'>Member ID</th>
                                    <th class='py-2 px-4 border-b'>Gender</th>
                                    <th class='py-2 px-4 border-b'>Position</th>
                                    <th class='py-2 px-4 border-b'>Team Name</th>
                                    <th class='py-2 px-4 border-b'>Location</th>
                                    <th class='py-2 px-4 border-b'>Join Date</th>
                                    <th class='py-2 px-4 border-b'>End Date</th>
                                </tr>
                            </thead>
                            <tbody>";
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td class='py-2 px-4 border-b'>" . $row["memberID"]. "</td>
                                <td class='py-2 px-4 border-b'>" . $row["gender"]. "</td>
                                <td class='py-2 px-4 border-b'>" . $row["position"]. "</td>
                                <td class='py-2 px-4 border-b'>" . $row["teamName"]. "</td>
                                <td class='py-2 px-4 border-b'>" . $row["locationName"]. "</td>
                                <td class='py-2 px-4 border-b'>" . $row["joinDateTime"]. "</td>
                                <td class='py-2 px-4 border-b'>" . ($row["endDateTime"] ? $row["endDateTime"] : 'N/A'). "</td>
                            </tr>";
                    }
                    echo "</tbody></table>";
                } else {
                    echo "<p class='text-red-500'>0 results</p>";
                }
            }

            $conn->close();
        }
        ?>


    <!-- Buttons for forms -->
    <div class="mt-4">
        <button onclick="toggleForm('createForm')" class="bg-blue-500 text-white px-4 py-2 rounded">Create New Team Formation</button>
        <button onclick="toggleForm('updateForm')" class="bg-yellow-500 text-white px-4 py-2 rounded">Update Team Formation</button>
        <button onclick="toggleForm('deleteForm')" class="bg-red-500 text-white px-4 py-2 rounded">Delete Team Formation</button>
    </div>

    <!-- Create Form -->
    <div id="createForm" class="bg-white p-6 rounded shadow-md mt-6" style="display: none;">
        <h2 class="text-xl font-bold mb-4">Create a New Team Formation</h2>
        <form action="" method="post" class="space-y-4">
            <div>
                <label for="memberID" class="block font-semibold">Member ID</label>
                <input type="text" id="memberID" name="memberID" class="w-full px-4 py-2 border rounded" required>
            </div>
            <div>
                <label for="position" class="block font-semibold">Position</label>
                <select id="position" name="position" class="w-full px-4 py-2 border rounded" required>
                    <option value="goalkeeper">Goalkeeper</option>
                    <option value="defender">Defender</option>
                    <option value="midfielder">Midfielder</option>
                    <option value="forward">Forward</option>
                </select>
            </div>
            <div>
                <label for="teamName" class="block font-semibold">Team Name</label>
                <input type="text" id="teamName" name="teamName" class="w-full px-4 py-2 border rounded" required>
            </div>
            <div>
                <label for="joinDateTime" class="block font-semibold">Join DateTime</label>
                <input type="datetime-local" id="joinDateTime" name="joinDateTime" class="w-full px-4 py-2 border rounded" required>
            </div>
            <div>
                <label for="endDateTime" class="block font-semibold">End DateTime (optional)</label>
                <input type="datetime-local" id="endDateTime" name="endDateTime" class="w-full px-4 py-2 border rounded">
            </div>
            <div>
                <input type="submit" name="create" value="Create" class="bg-blue-500 text-white px-4 py-2 rounded cursor-pointer">
            </div>
        </form>
    </div>

    <!-- Update Form -->
    <div id="updateForm" class="bg-white p-6 rounded shadow-md mt-6" style="display: none;">
        <h2 class="text-xl font-bold mb-4">Update a Team Formation</h2>
        <form action="" method="post" class="space-y-4">
            <div>
                <label for="memberID" class="block font-semibold">Member ID</label>
                <input type="text" id="memberID" name="memberID" class="w-full px-4 py-2 border rounded" required>
            </div>
            <div>
                <label for="position" class="block font-semibold">Position</label>
                <select id="position" name="position" class="w-full px-4 py-2 border rounded" required>
                    <option value="goalkeeper">Goalkeeper</option>
                    <option value="defender">Defender</option>
                    <option value="midfielder">Midfielder</option>
                    <option value="forward">Forward</option>
                </select>
            </div>
            <div>
                <label for="teamName" class="block font-semibold">Team Name</label>
                <input type="text" id="teamName" name="teamName" class="w-full px-4 py-2 border rounded" required>
            </div>
            <div>
                <label for="originalJoinDateTime" class="block font-semibold">Original Join DateTime</label>
                <input type="datetime-local" id="originalJoinDateTime" name="originalJoinDateTime" class="w-full px-4 py-2 border rounded" required>
            </div>
            <div>
                <label for="joinDateTime" class="block font-semibold">New Join DateTime (optional)</label>
                <input type="datetime-local" id="joinDateTime" name="joinDateTime" class="w-full px-4 py-2 border rounded">
            </div>
            <div>
                <label for="endDateTime" class="block font-semibold">New End DateTime (optional)</label>
                <input type="datetime-local" id="endDateTime" name="endDateTime" class="w-full px-4 py-2 border rounded">
            </div>
            <div>
                <input type="submit" name="update" value="Update" class="bg-yellow-500 text-white px-4 py-2 rounded cursor-pointer">
            </div>
        </form>
    </div>

    <!-- Delete Form -->
    <div id="deleteForm" class="bg-white p-6 rounded shadow-md mt-6" style="display: none;">
        <h2 class="text-xl font-bold mb-4">Delete a Team Formation</h2>
        <form action="" method="post" class="space-y-4">
            <div>
                <label for="memberID" class="block font-semibold">Member ID</label>
                <input type="text" id="memberID" name="memberID" class="w-full px-4 py-2 border rounded" required>
            </div>
            <div>
                <label for="joinDateTime" class="block font-semibold">Join DateTime</label>
                <input type="datetime-local" id="joinDateTime" name="joinDateTime" class="w-full px-4 py-2 border rounded" required>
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
