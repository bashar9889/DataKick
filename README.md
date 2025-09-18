# DataKick

# Youth Soccer Club Management System (YSCS)

## 📌 Overview
The **Youth Soccer Club System (YSCS)** is a full-stack database application designed to manage the operations of a youth soccer organization. It supports player registrations, family associations, personnel assignments, team formations, training/game scheduling, and automated email notifications.

The system is powered by a **normalized relational database** (BCNF/3NF), accessible through a **web-based interface** that uses **HTTP, DOM manipulation, SSL, and a lightweight web server** to provide secure and interactive access for end-users.

---

## 🚀 Features
- **Member Management**
  - Register family members and children as club members
  - Track member movement across different club locations
  - Enforce age restrictions (4–10 years old for new members)

- **Personnel & Roles**
  - Store staff details (administrators, trainers, volunteers, etc.)
  - Track personnel assignments across multiple locations with time ranges
  - Enforce uniqueness (SSN, Medicare numbers)

- **Teams & Sessions**
  - Define team rosters with coaches, goalkeepers, defenders, midfielders, forwards
  - Ensure same-gender team enforcement
  - Prevent scheduling conflicts (no double-booking within 3 hours)
  - Record scores for game sessions

- **Scheduling & Notifications**
  - Automatic weekly emails to families with session details
  - Email logs stored in database (subject, body preview, sender, receiver)

- **Database Integrity**
  - BCNF-compliant schema with strict key and referential constraints
  - SQL triggers to enforce business rules (e.g., no conflicting player assignments)

---

## 🏗️ System Architecture
- **Backend:** MySQL (relational schema in BCNF, SQL triggers, stored procedures)
- **Frontend:** Web-based UI using **HTTP requests, DOM updates, and SSL for secure connections**
- **Server-side:** PHP for CRUD operations, dynamic SQL queries, and email automation
- **Web Server:** Configured to handle **HTTPS** requests and deliver dynamic content
- **Database Design:**
  - **Entities:** Person, Personnel, FamilyMembers, ClubMembers, Locations, Teams, Sessions
  - **Relationships:** isMemberOfClub, isRelatedTo, TeamFormation, TeamLocation
  - **Supporting Tables:** EmailLogs, SecondaryFamilyMembers

---

## 🔬 Technical Highlights
- **Web Technologies:** Full HTTP request/response cycle, DOM-driven UI updates, SSL-enabled communication, and a working web server environment  
- **Normalization:** All relations in BCNF (and therefore also in 3NF):contentReference[oaicite:0]{index=0}  
- **Triggers:** Prevent conflicting team assignments (e.g., double-booking players)  
- **Complex SQL Queries:**  
  - Retrieve active members across multiple locations  
  - Generate match/training reports by time period  
  - Identify undefeated players, dedicated goalkeepers, or players who covered every role  
- **Email Automation:** Weekly email generation via PHP + SMTP, with logs stored in DB:contentReference[oaicite:1]{index=1}  
- **Scalability:** Modular schema supports new locations, staff, and sessions without redesign  

---

## 🧪 Example Queries
Some of the advanced queries supported by the system include:
- Get complete details of every location with general manager and member counts  
- Retrieve all active members never assigned to any team formation  
- Identify all volunteer personnel not related to any club members  
- Report players who have only played as goalkeepers  
- Generate win/loss history for all players  
