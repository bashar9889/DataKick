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
    <link rel="stylesheet" href="HomePage.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

    <title>Youth Soccer Club</title>
  </head>
  <body>

    <header>
        <h1 class="Title">Youth Soccer Club</h1>
        <nav class="nav">
            <a href="HomePage.php"> Home</a>
            <a href="Locations.php"> Locations</a>
            <a href="Personnel.php"> Personnel</a>
            <a href="ClubMember.php"> ClubMembers</a>
            <a href="TeamFormation.php"> Team Formation</a>
            <a href="FamilyMembers.php"> Family Members</a>
           
        </nav>
    </header>

    <div class ="container">
        <div class="row">
            <h4>Welcome to the Youth Soccer club! </h4>
            <p>
                <br>
                Our aim to is provide an inclusive, fun and safe environment for kids to play soccer all over Canada. Check out our various
                locations!<br><br>

               Our Email policy: We send out reminder emails every Sunday for your child game's or trainings so you'll never miss a practice!<br><br>

                Register you child today!
            </p>

            <?php

            $today = date("Y-m-d");

            $comingSunday = date ("Y-m-d", strtotime("this sunday"));

            $nextSunday = date('Y-m-d', strtotime($comingSunday. ' + 7 days'));



            $sql = "SELECT teamA,teamB, dateTime, address, type FROM Session WHERE dateTime BETWEEN '$comingSunday' and '$nextSunday'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
              $teamA = $row['teamA'];
              $teamB = $row['teamB'];
              $gameDate = $row['dateTime'];
              $location = $row['address'];
              $type = $row['type'];

              $sqlTeamACoach = "SELECT Person.firstName, Person.lastName, Personnel.email
              FROM Person, Personnel, Team
              WHERE teamName = '$teamA' 
              AND Team.headcoach = Person.SSN 
              AND Team.headcoach = Personnel.SSN";         

              $resultTeamACoach = $conn->query($sqlTeamACoach);

              if ($resultTeamACoach->num_rows > 0) {
                  $row = $resultTeamACoach->fetch_assoc();
                  
                  // Save the results into variables
                  $TeamACoachFirstName = $row['firstName'];
                  $TeamACoachLastName = $row['lastName'];
                  $TeamACoachEmail = $row['email'];
              }

              $sqlTeamAEmails="SELECT email, Person.firstName, Person.lastName, TeamFormation.position, isMemberOfClub.locationName 
                                  FROM FamilyMembers, TeamFormation, ClubMembers, isRelatedTo, Person, isMemberOfClub 
                                  Where TeamFormation.teamName ='$teamA' AND TeamFormation.endDateTime IS NULL AND TeamFormation.memberID =ClubMembers.clubMemberID AND ClubMembers.clubMemberID = isRelatedTo.ClubMemberID 
                                  AND isRelatedTo.famMemberSSN = FamilyMembers.SSN AND ClubMembers.SSN = Person.SSN AND isRelatedTo.ClubMemberID = isMemberOfClub.clubMemberID AND isMemberOfClub.endDate IS NULL;";
              
                $resultTeamA = mysqli_query($conn, $sqlTeamAEmails);              

                while ($emailsA = $resultTeamA->fetch_assoc()) {
                    $email = $emailsA['email'];
                    $firstName = $emailsA['firstName'];
                    $lastName = $emailsA['lastName'];
                    $position = $emailsA['position'];
                    $location = $emailsA['locationName'];

                    $emailSubjectTeamA = "Youth Soccer Club Session $teamA on  $gameDate at $location";

                    $emailBody = "Your child $firstName $lastName playing position $position has a '$type' this week! Their headcoach is $TeamACoachFirstName $TeamACoachLastName and can be reached at $TeamACoachEmail ";

                    $emailBodyfirstchars = "Your child $firstName $lastName playing position $position has a $type this week! Their head";

                    $location_no_spaces = str_replace(' ', '', $location);
                    $header = $location_no_spaces . "youthsoccer@gmail.com";

                    if($today == $comingSunday){
                      $maillsentA = mail($email, $emailSubjectTeamA, $emailBody,$header);
                     
    
                        $queryemaillog = "INSERT INTO EmailLogs (dateSent, sender, receiver, subject, emailBodyPreview)
                        VALUES ('$today', '$header', '$email', '$emailSubjectTeamA', '$emailBodyfirstchars');";

                      $queryemaillogs = mysqli_query($conn, $queryemaillog);
                                 
                    }
                }

                $sqlTeamBCoach = "SELECT Person.firstName, Person.lastName, Personnel.email
                FROM Person, Personnel, Team
                WHERE teamName = '$teamB' 
                AND Team.headcoach = Person.SSN 
                AND Team.headcoach = Personnel.SSN;";
        
                $resultTeamBCoach = $conn->query($sqlTeamBCoach);
                
                if ($resultTeamBCoach->num_rows > 0) {
                    $row = $resultTeamBCoach->fetch_assoc();
                    
                    // Save the results into variables
                    $TeamBCoachFirstName = $row['firstName'];
                    $TeamBCoachLastName = $row['lastName'];
                    $TeamBCoachEmail = $row['email'];
                }
  
                $sqlTeamBEmails="SELECT email, Person.firstName, Person.lastName, TeamFormation.position, isMemberOfClub.locationName 
                                  FROM FamilyMembers, TeamFormation, ClubMembers, isRelatedTo, Person, isMemberOfClub 
                                  Where TeamFormation.teamName ='$teamB' AND TeamFormation.endDateTime IS NULL AND TeamFormation.memberID =ClubMembers.clubMemberID AND ClubMembers.clubMemberID = isRelatedTo.ClubMemberID 
                                  AND isRelatedTo.famMemberSSN = FamilyMembers.SSN AND ClubMembers.SSN = Person.SSN AND isRelatedTo.ClubMemberID = isMemberOfClub.clubMemberID AND isMemberOfClub.endDate IS NULL;";
                
                  $resultTeamB = mysqli_query($conn, $sqlTeamBEmails);
  
                  while ($emailsB = $resultTeamB->fetch_assoc()) {
                      $email = $emailsB['email'];
                      $firstName = $emailsB['firstName'];
                      $lastName = $emailsB['lastName'];
                      $position = $emailsB['position'];
                      $location = $emailsB['locationName'];
  
                      $emailSubjectTeamB = "Youth Soccer Club Session $teamB on  $gameDate at $location ";
  
                      $emailBodyB = "Your child '$firstName' '$lastName' playing position '$position' has a '$type' this week! Their heachcoach is '$TeamBCoachFirstName' '$TeamBCoachLastName' and can be reached at '$TeamBCoachEmail' ";
                      $emailBodyfirstcharsB = "Your child $firstName $lastName playing position $position has a $type this week! Their head";
                      
                      $location_no_spaces = str_replace(' ', '', $location);
                      $header = $location_no_spaces . "youthsoccer@gmail.com";
  
                      if($today == $comingSunday){
                        $mailSentB = mail($email, $emailSubjectTeamB, $emailBodyB,$header);
                        
                        $queryemaillogb = "INSERT INTO EmailLogs (dateSent, sender, receiver, subject, emailBodyPreview)
                        VALUES ('$today', '$header', '$email', '$emailSubjectTeamB', '$emailBodyfirstcharsB');";
                        
                        $queryemaillogs = mysqli_query($conn, $queryemaillogb);

                        
                      }
                  }
            }
          }

    
    ?>
        </div>
    </div>


    

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>
