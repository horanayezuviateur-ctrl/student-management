=========================================================================
 STUDENT MANAGEMENT SYSTEM - Core PHP + MySQL
=========================================================================

Project folder : C:\xampp\htdocs\php_fa
Project URL    : http://localhost/php_fa/
Database name  : student_management


-------------------------------------------------------------------------
1. DESCRIPTION OF THIS SITE
-------------------------------------------------------------------------

This is a Student Management System built with core PHP (procedural coding),
MySQL, simple HTML and basic CSS. It runs directly from the XAMPP htdocs
folder and is designed to be easy to read, modify and explain.

The system is used by five roles:

  - HR        manages lecturer records and creates HOD accounts.
  - Registrar registers and manages students.
  - HOD       assigns modules to lecturers.
  - Lecturer  enters and updates marks only for modules assigned to them.
  - Student   views their own details, registered modules and marks only.

Data is stored in six MySQL tables (users, lecturers, students, modules,
assignments and marks). Login uses PHP sessions with hashed passwords and
role-based page protection. The system also supports profile picture
uploads, duplicate checks and database transactions.


-------------------------------------------------------------------------
2. HOW TO INSTALL AND RUN
-------------------------------------------------------------------------

1. Install XAMPP and start BOTH Apache and MySQL from the XAMPP Control Panel.
2. Open phpMyAdmin: http://localhost/phpmyadmin/
3. Click the "Import" tab, choose the file:
       C:\xampp\htdocs\php_fa\student_management.sql
   and click "Go".
   (You can also import it from a command prompt:
    C:\xampp\mysql\bin\mysql.exe -u root < student_management.sql)
4. Open your browser and go to: http://localhost/php_fa/
5. Log in with one of the accounts below.


-------------------------------------------------------------------------
3. INITIAL LOGIN ACCOUNTS
-------------------------------------------------------------------------

  INITIAL HR CREDENTIALS (log in with this account first):

      Username : hr
      Password : admin123
      Lands on : hr/dashboard.php

  Other initial administrator accounts inserted by the SQL file:

  Role       Username      Password        Lands on
  ---------  ------------  --------------  -----------------------
  Registrar  registrar     admin123        registrar/dashboard.php
  HOD        hod           admin123        hod/dashboard.php

For security, the login page does not display any credentials. Use the
accounts above for your first login. No demo lecturer or student accounts
are inserted: HR creates lecturer accounts and the registrar creates
student accounts through the system, so only real data that you add is
used. The SQL file inserts only the three initial administrator accounts
and the modules available for assignment (Backend Development Using PHP,
Large Network Administration, Database Development, OOP Using Java and
Configure IP Based Device).

For safety, change these passwords before using the system anywhere
other than your local XAMPP installation.


-------------------------------------------------------------------------
4. WHAT EACH ROLE CAN DO
-------------------------------------------------------------------------

HR
  - Add, view, edit and delete lecturers; upload lecturer pictures.
  - Create, view, edit and delete HOD accounts (username, password and
    optional picture). Only HR can create lecturer and HOD accounts.

Registrar
  - Register, view, edit and delete students; upload student pictures.
  - Only the registrar can create student accounts.

HOD
  - View modules and lecturers from the database.
  - Assign, edit and remove module assignments using dropdown lists.

Lecturer
  - See only modules assigned to them.
  - See students studying in the academic year of that assignment.
  - Add or update marks (0-100) only for their own assigned modules.
  - View marks they have entered.

Student
  - See their own personal details and registered modules.
  - See only their own marks and their overall marks (total and average).
  - Changing an id in the URL cannot show another student's marks.


-------------------------------------------------------------------------
5. GOOD TO KNOW (for your explanation to the lecturer)
-------------------------------------------------------------------------

- Six database tables: users, lecturers, students, modules, assignments,
  marks. Foreign keys link them together and cascading deletes remove
  related records.
- All SQL that uses user input uses mysqli prepared statements.
- Passwords are stored as hashes using password_hash() and checked with
  password_verify(). The session id is regenerated at login.
- Creating a user together with their lecturer/student record uses a
  database transaction, so an incomplete account is never left behind.
- Every page checks the session and the user's role. Deletions require a
  POST form with a JavaScript confirmation.
- Duplicate usernames, registration numbers, assignment rows and marks
  are prevented. Marks must be between 0 and 100.
- Profile pictures go into the "uploads" folder. Allowed types: JPG, PNG,
  WEBP, GIF, maximum 2 MB. Files get unique names. If no picture is
  uploaded, "default.png" is used.
- "Registered modules" for a student means the modules assigned for the
  student's academic year. The marks table links a student, a module, a
  lecturer and an academic year.


-------------------------------------------------------------------------
6. TROUBLESHOOTING
-------------------------------------------------------------------------

- "Database connection failed": make sure MySQL is started in XAMPP and
  that the database was imported with the name student_management.
- Pictures not showing: check that the uploads folder exists and that
  default.png is inside it.
- Page not found: use http://localhost/php_fa/ (not the file path).
- After changing the SQL file, re-import it in phpMyAdmin to restore the
  initial administrator accounts and modules (existing records are kept).
