CREATE TABLE Person (
firstName VARCHAR(30),
lastName VARCHAR(30),
dateOfBirth DATE ,
address VARCHAR(255),
city VARCHAR(30),
postalCode CHAR(6),
province VARCHAR(15),
telephoneNumber BIGINT,
SSN CHAR(9) PRIMARY KEY NOT NULL UNIQUE,
medicareNumber INTEGER UNIQUE
-- SSN, medicareNumber UNIQUE
);

CREATE TABLE Locations (
name  VARCHAR(30),
city  VARCHAR(30),
province  VARCHAR(15),
capacity INTEGER,
phone BIGINT,
type VARCHAR(6),
address VARCHAR(255),
postalCode CHAR(6),
webAddress VARCHAR(255)


-- type can be head or branch shall we make it boolean?
);



CREATE TABLE Personnel (
	SSN CHAR(9),
	email VARCHAR(25),
	role ENUM('Administrator', 'Trainer', 'Other') ,
    mandate ENUM('Volunteer', 'salaried') ,
    FOREIGN KEY (SSN) REFERENCES Person(SSN)

-- make table for Personnel working location history
);



CREATE TABLE FamilyMembers (
    SSN CHAR(9) PRIMARY KEY ,
	email VARCHAR(25),
    FOREIGN KEY (SSN) REFERENCES Persons(SSN)
	-- relationWithKid ENUM('Father', 'Mother', 'GrandFather',
	-- 'GrandMother' , 'Tutor', 'Partner', 'Friend', 'Other'),
	
-- make table for famMember location history

);



CREATE TABLE ClubMembers (
    clubMemberID INTEGER PRIMARY KEY AUTO_INCREMENT,
	SSN CHAR(9),
	gender ENUM('M','F'),
	statusOfMember ENUM('active','inactive'),
    FOREIGN KEY (FirstfamilyMemberID) REFERENCES FamilyMembers(SSN),
	FOREIGN KEY (SSN) REFERENCES Person(SSN)

	-- Kid should have one famMember so make the first famMember attribute in kid?
);


CREATE TABLE PersonnelLocation (
	    location VARCHAR(30)  ,
		SSN char(9),
		startDate DATE,
		endDate DATE ,
		PRIMARY KEY (SSN , location, startDate),
		FOREIGN KEY (SSN) REFERENCES Personnel(SSN),
		FOREIGN KEY (location) REFERENCES Locations(name)
);



CREATE TABLE isMemberOfClub (
    -- contractID INTEGER PRIMARY KEY AUTO_INCREMENT,
	clubMemberID INTEGER,
	locationName VARCHAR(30) CHARACTER set utf8mb3,
	startDate DATE,
	endDate DATE ,
	FOREIGN KEY (clubMemberID) REFERENCES ClubMembers (clubMemberID),
	FOREIGN KEY (locationName) REFERENCES Locations (locationName)
-- club member (kid) is memeber in which location/club. 
);





CREATE TABLE FamilyMemberAtClub (
   -- contractID INTEGER PRIMARY KEY AUTO_INCREMENT,
	famSSN CHAR(9),
	locationName VARCHAR(30) CHARACTER SET utf8mb3,
	startDate DATE,
	endDate DATE,
	PRIMARY KEY (famSSN, locationName, startDate),
	FOREIGN KEY (famSSN) REFERENCES FamilyMembers (FamSSN),
	FOREIGN KEY (locationName) REFERENCES Locations (locationName)
-- club member (kid) is memeber in which location/club. 
);


CREATE TABLE isRelatedTo (
	famMemberSSN char(9),
	ClubMemberSSN char(9),


	relationWithKid ENUM('Father', 'Mother', 'GrandFather',
	'GrandMother' , 'Tutor', 'Partner', 'Friend', 'Other')
	

);



