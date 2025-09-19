 Staff Record Management System (PHP + MySQLi + OOP)

This is a simple CRUD (Create, Read, Update, Delete) application built with **PHP (OOP - MySQLi)** and **MySQL** to manage staff records for an organization.  
It allows you to:
- Add new staff members
- View all staff members
- Update staff details
- Delete staff records

---

 Project Structure

PHPtest1(used as folder)

db.php - Database connection class (OOP)
index.php - Main page: lists all staff + update & delete buttons
create.php - Form to add new staff
update.php - Form to edit staff details
delete.php - Script to delete staff
style.css - Stylesheet for basic UI
README.md - Project documentation (this file)

---

 Technologies used:

- PHP (OOP)
- MySQL (database)
- Web browser (Chrome)
-HTML5 and CSS3


 Setup Instructions

1.  copy this project into your web server directory:  
   - For XAMPP: place it inside `htdocs` folder  
    

2. Create the database and table:
   - Open phpMyAdmin
   - Run the following SQL:

.....sql
CREATE DATABASE organization_db;

USE organization_db;

3.CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    position VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


4.Open db.php and change the database credentials if they differ:

private $host = "localhost";
private $user = "root";
private $pass = "";
private $dbname = "organization_db";


5.Run the application:

-Start Apache & MySQL from XAMPP Control Panel

-Open your browser and visit:

http://localhost/project-folder/index.php
-Add New Staff:

-Click Add New Staff button

-Fill out the form and click Save

-View All Staff:

-The staff table will list all records in the database.

6.Update Staff Details:

-Click the Update button next to a staff record

-Edit the details and click Update


7delete staff details:
-Click the Delete button next to a staff record

-Confirm deletion in the popup

Styling

This project uses style.css for basic User Interface design:

Clean and simple layout

Table styling

Buttons for Add, Update, and Delete actions

NB:
Unique Email: The email column is set as UNIQUE.
You cannot insert two staff members with the same email address.

Database Connection: If you see connection errors, verify your MySQL username, password, and database name in db.php.

Empty Table: If no records exist, the table will be empty. Add staff first to see Update/Delete buttons.

 

Developed by: [AHURIRA LUCKY]
Role: Junior Developer
Purpose: Automating manual record-keeping for an organization










