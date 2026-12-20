
# ScholarBridge - Student Scholarship Application Portal

A web-based scholarship application portal that allows students to submit scholarship applications, upload sample academic documents and track their application status.

## Academic Details

- Student: Yog Shringi
- College: CMR Institute of Technology
- Department: Computer Science and Engineering
- Subject: Web Programming Lab
- Subject Code: BCSL504
- Programming Assignment: 2
- Category: Education and Academic Applications

## Live Demo

Deployment pending.

## Technologies Used

| Component | Technology |
|---|---|
| Frontend | HTML5, CSS3 |
| Styling | Bootstrap 5 |
| Client-side scripting | JavaScript, jQuery |
| Backend | PHP |
| Database | MySQL |
| Development Environment | VS Code, XAMPP |
| Database Management | MySQL Workbench |

## Features

- Responsive homepage and navigation.
- Student scholarship application form.
- Personal and academic information collection.
- Multiple scholarship selection using checkboxes.
- Client-side and server-side form validation.
- Sample marksheet upload.
- PDF, JPG and PNG support up to 2 MB.
- MySQL database integration.
- Prepared statements for database operations.
- Automatic application ID generation.
- Styled application confirmation page.
- Printable application receipt.
- Application status tracking using PHP sessions.
- Simple jQuery animations.

## Scholarship Categories

1. Merit-Based Scholarship
2. Need-Based Scholarship
3. Academic Excellence Scholarship

## Project Structure

```text
Student-Scholarship-Application/
|
|-- index.php
|-- apply.php
|-- submit.php
|-- success.php
|-- track.php
|-- db.php
|-- config.sample.php
|-- database.sql
|-- style.css
|-- script.js
|-- .gitignore
|-- README.md
|
|-- screenshots/
    |-- homepage.png
    |-- application-form.png
    |-- submission-success.png
    |-- tracking.png
    |-- database.png
```

## Application Workflow

1. The student opens the homepage.
2. The student fills in the scholarship application form.
3. JavaScript validates the entered information.
4. PHP performs server-side validation.
5. The sample document is uploaded.
6. Application details are inserted into MySQL.
7. The submitted details are displayed on a confirmation page.
8. The student can track the latest application in the current browser session.

## Database

Database name: scholarship_db

Table name: applications

The database stores student details, academic information,
scholarship preferences, uploaded document references,
application status and submission timestamps.

The database structure is provided in database.sql.

## Running Locally

1. Install PHP and MySQL Server.
2. Start the MySQL service.
3. Create a database named scholarship_db.
4. Import database.sql into the database.
5. Copy config.sample.php as config.local.php.
6. Enter your own database credentials.
7. Open the project folder in VS Code.
8. Start the PHP development server:

```powershell
& "C:\xampp\php\php.exe" -S localhost:8000
```

9. Open http://localhost:8000 in your browser.

## Screenshots

### 1. Homepage

![Homepage](screenshots/homepage.png)

### 2. Scholarship Application Form

![Application Form](screenshots/application-form.png)

### 3. Successful Application Submission

![Successful Submission](screenshots/submission-success.png)

### 4. Application Tracking

![Application Tracking](screenshots/tracking.png)

### 5. MySQL Database

The applications table after successful test submissions.

![MySQL Database](screenshots/database.png)

## Security and Privacy

- Database credentials are excluded from the GitHub repository.
- Prepared statements are used for database operations.
- Application tracking is restricted to the latest application
  in the current browser session.
- Only fictional student information and sample documents
  should be used.

## Disclaimer

This project was developed for academic demonstration
as part of the BCSL504 Web Programming Lab assignment.
No actual scholarships are offered or awarded.

## Author

Yog Shringi

Computer Science and Engineering

CMR Institute of Technology
