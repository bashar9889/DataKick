--Query 3i)
SELECT 
        Locations.*, Person.firstName AS managerFirstName, Person.lastName as managerLastName, COUNT(isMemberOfClub.clubMemberID) AS numAssociatedMembers
    FROM
        (Locations
        LEFT JOIN isMemberOfClub
        	ON Locations.locationName = isMemberOfClub.locationName AND isMemberOfClub.endDate IS NULL
        JOIN PersonnelLocation
        	ON Locations.managerSSN = PersonnelLocation.SSN 
        JOIN Personnel
        	ON PersonnelLocation.SSN = Personnel.SSN
        JOIN Person
        	ON Personnel.SSN = Person.SSN
        )
    GROUP BY 
    	Locations.locationName,
    	Person.firstName,
    	Person.lastName, 
        Locations.province, 
        Locations.city
	ORDER BY 
		Locations.province ASC, Locations.city ASC;



 --Query 3ii)
 SELECT  F.locationName,
		P.firstName,
        P.lastName,
        ( SELECT count(*)
          FROM ClubMembers CM
          JOIN isRelatedTo IR ON CM.SSN = IR.ClubMemberSSN
          WHERE IR.famMemberSSN = F.famSSN
              AND CM.statusOfMember = 'active'
		) AS activeClubMembers
FROM Person P
JOIN FamilyMemberAtClub F ON P.SSN = F.famSSN;



--Query 3iii)
SELECT Person.firstname, 
       Person.lastName, 
       Person.address, 
       Person.city, 
       Person.province, 
       Person.postalCode, 
       PersonnelLocation.SSN, 
       Person.dateOfBirth, 
       Person.medicareNumber, 
       Personnel.email, 
       Personnel.role, 
       Personnel.mandate 
FROM Person, Personnel, PersonnelLocation 
WHERE PersonnelLocation.location = 'Vancouver location'
  AND PersonnelLocation.endDate IS NULL
  AND Person.SSN = Personnel.SSN
  AND Personnel.SSN = PersonnelLocation.SSN;



--Query 3iv)

Select
isMemberOfClub.locationName, ClubMembers.clubMemberID, Person.firstName,
Person.lastName, 2024-year(Person.dateOfBirth) AS BirthYear, Person.city, Person.province

From  Person, isMemberOfClub, ClubMembers
WHERE ClubMembers.SSN=Person.SSN and isMemberOfClub.clubMemberID=ClubMembers.clubMemberID 
ORDER BY isMemberOfClub.locationName, BirthYear;


--Query 3v)
SELECT 
	    isRelatedTo.*,
	    ClubMembers.clubMemberID AS clubMemberID,
	    ClubMembers.statusOfMember AS statusOfMember,
	    Person.firstName,
	    Person.lastName,
	    Person.dateOfBirth,
	    Person.address,
	    Person.city,
	    Person.postalCode,
	    Person.province,
	    Person.telephoneNumber,
	    Person.medicareNumber 
	FROM
	    (`isRelatedTo`
	    JOIN `ClubMembers` 
			ON `isRelatedTo`.`ClubMemberSSN` = `ClubMembers`.`SSN` AND `ClubMembers`.`SSN` IN (SELECT `isRelatedTo`.`ClubMemberSSN` FROM `isRelatedTo`)
	   	JOIN Person 
	   		ON ClubMembers.SSN = Person.SSN)
	WHERE isRelatedTo.famMemberSSN = 300000022;



--Query 3vi)
SELECT 
    FamilyMemberAtClub.locationName, 
    Locations.province, 
    Locations.city, 
    FamilyMemberAtClub.startDate, 
    FamilyMemberAtClub.endDate 
FROM 
    FamilyMemberAtClub, 
    Locations 
WHERE 
    FamilyMemberAtClub.famSSN = '300000021' 
    AND FamilyMemberAtClub.locationName = Locations.locationName 
ORDER BY 
    FamilyMemberAtClub.startDate ASC;


--Query 3vii)
SELECT Person.firstname, 
       Person.lastName,
	   Person.telephoneNumber
       
FROM Person, Personnel, PersonnelLocation,isRelatedTo, ClubMembers, FamilyMembers

WHERE PersonnelLocation.location = 'Vancouver location' 
  AND FamilyMembers.SSN=isRelatedTo.famMemberSSN
  And FamilyMembers.SSN=Personnel.SSN
  And ClubMembers.SSN=isRelatedTo.ClubMemberSSN
  AND ClubMembers.statusOfMember= 'active'
  AND Person.SSN = Personnel.SSN
  AND Personnel.SSN = PersonnelLocation.SSN

	

--Query 3viii)
SELECT 
    CM.clubMemberID, 
    location1.locationName AS FirstLocation, 
    location2.locationName AS SecondLocation, 
    imc1.startDate AS StartDateFirstLocation, 
    imc2.startDate AS StartDateSecondLocation
FROM 
    ClubMembers CM
JOIN 
    isMemberOfClub imc1 ON CM.clubMemberID = imc1.clubMemberID
JOIN 
    isMemberOfClub imc2 ON CM.clubMemberID = imc2.clubMemberID
JOIN 
    Locations location1 ON imc1.locationName = location1.locationName
JOIN 
    Locations location2 ON imc2.locationName = location2.locationName
JOIN 
    Person Person ON CM.SSN = Person.SSN
WHERE 
    CM.statusOfMember = 'active'
    AND imc1.locationName <> imc2.locationName
    AND imc1.startDate < imc2.startDate
    AND CM.clubMemberID IN (
        SELECT clubMemberID
        FROM isMemberOfClub
        GROUP BY clubMemberID
        HAVING COUNT(DISTINCT locationName) >= 2
    )
ORDER BY 
    Person.firstName, 
    Person.lastName, 
    imc1.startDate;
