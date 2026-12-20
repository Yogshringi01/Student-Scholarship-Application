# ScholarBridge – Student Scholarship Application Portal

ScholarBridge is an online scholarship application and tracking
portal developed as part of the Web Programming Laboratory
(BCSL504) Programming Assignment 2.

The portal allows students to apply for scholarships, upload
sample marksheets, receive application confirmation and track
their application status.

## Live Demo

**Website:** [ScholarBridge – Live Application](https://scholarbridge-yog.rf.gd/)

## Academic Details

| Particular | Details |
|---|---|
| Student Name | Yog Shringi |
| Institution | CMR Institute of Technology |
| Department | Computer Science and Engineering |
| Subject | Web Programming Laboratory |
| Subject Code | BCSL504 |
| Assignment | Programming Assignment 2 |
| Category | Education and Academic Applications |
| Topic | Student Scholarship Application Form |
| Academic Year | 2026–2027 |

## Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Website structure |
| CSS3 | Styling and responsive design |
| JavaScript | Client-side form validation |
| jQuery | Animations and interactive effects |
| Bootstrap 5 | Responsive layout and components |
| PHP | Server-side processing |
| MySQL 8.0.45 | Local database development and testing |
| MariaDB 11.8.10 | Hosted MySQL-compatible database |
| InfinityFree | Website hosting |
| GitHub | Source code management |

## Features

- Responsive and user-friendly homepage.
- Online scholarship application form.
- Personal, academic and financial information collection.
- Multiple scholarship selection using checkboxes.
- Marksheet upload supporting PDF, JPG and PNG files.
- Maximum upload size of 2 MB.
- Client-side and server-side form validation.
- Database connectivity using PHP MySQLi.
- Database insertion using prepared statements.
- Automatic generation of application IDs.
- Styled application confirmation page.
- Printable application receipt.
- Application status tracking.
- Session-based access to application details.
- Responsive design for desktop and mobile devices.

## Available Scholarships

### Merit-Based Scholarship

For students demonstrating strong academic performance.

### Need-Based Scholarship

For students requiring financial assistance to continue
their education.

### Academic Excellence Scholarship

For students demonstrating outstanding academic achievements.

## Project Structure

```text
Student-Scholarship-Application/
│
├── index.php
├── apply.php
├── submit.php
├── success.php
├── track.php
├── db.php
├── config.sample.php
├── database.sql
├── style.css
├── script.js
├── .gitignore
├── README.md
│
└── screenshots/
    ├── homepage.png
    ├── application-form.png
    ├── submission-success.png
    ├── tracking.png
    ├── database.png
    └── hosted-database.png
```

The private database configuration file and uploaded
documents must not be included in the public repository.

## File Description

| File | Description |
|---|---|
| index.php | Homepage and scholarship information |
| apply.php | Student scholarship application form |
| submit.php | Form validation, file upload and database insertion |
| success.php | Application confirmation and submitted details |
| track.php | Application status tracking |
| db.php | Database connection |
| config.sample.php | Sample database configuration |
| database.sql | Database table structure |
| style.css | Custom website styling |
| script.js | JavaScript validation and jQuery effects |
| .gitignore | Excludes private and sensitive files |
| README.md | Project documentation |

## Application Workflow

1. Student visits the ScholarBridge homepage.
2. Student selects Apply Now.
3. Student enters personal and academic information.
4. Student selects one or more scholarship categories.
5. Student uploads a sample marksheet.
6. JavaScript validates the entered information.
7. PHP performs server-side validation.
8. Application details are inserted into the database.
9. A unique application ID is generated.
10. Submitted details are displayed on the confirmation page.
11. Student can print the application receipt.
12. Student can track the latest application in the current
    browser session.

## Database Design

**Local Database Name:** scholarship_db

**Table Name:** applications

| Column | Data Type |
|---|---|
| id | INT, Primary Key, Auto Increment |
| full_name | VARCHAR(100) |
| email | VARCHAR(100) |
| phone | VARCHAR(15) |
| dob | DATE |
| gender | VARCHAR(20) |
| college | VARCHAR(150) |
| course | VARCHAR(100) |
| cgpa | DECIMAL(4,2) |
| family_income | DECIMAL(12,2) |
| scholarship_type | VARCHAR(255) |
| marksheet | VARCHAR(255) |
| status | VARCHAR(20) |
| applied_at | TIMESTAMP |

The default application status is Pending.

The application uses SQL INSERT and SELECT operations
to store and retrieve application records.

Multiple scholarship selections are stored as
comma-separated values in the scholarship_type column.

## Local Installation and Setup

### Requirements

- PHP with MySQLi and Fileinfo extensions enabled.
- MySQL Server.
- MySQL Workbench or phpMyAdmin.
- Visual Studio Code.
- Web browser.
- Internet connection for Bootstrap and jQuery CDN resources.

### Step 1: Clone the Repository

Clone or download this repository and open the project
folder in Visual Studio Code.

### Step 2: Create the Database

Open MySQL Workbench and execute:

```sql
CREATE DATABASE IF NOT EXISTS scholarship_db;

USE scholarship_db;
```

Execute the contents of `database.sql` to create the
applications table.

### Step 3: Configure Database Connection

Create a copy of `config.sample.php` and rename it to
`config.local.php`.

Enter your own database connection details:

```php
<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'your_mysql_username');
define('DB_PASS', 'your_mysql_password');
define('DB_NAME', 'scholarship_db');
define('DB_PORT', 3306);
```

Use a database account with the required SELECT and INSERT
permissions.

Do not upload this configuration file to GitHub.

### Step 4: Configure File Upload Storage

Ensure that the upload directory specified in `submit.php`
exists and is writable by PHP.

Uploaded documents should not be publicly accessible.
For hosted environments, configure the appropriate
directory access restrictions.

Use only fictional information and sample documents
when testing the application.

### Step 5: Start the PHP Server

Open the terminal inside the project folder and run:

```bash
php -S localhost:8000
```

For Windows users with XAMPP installed:

```powershell
& "C:\xampp\php\php.exe" -S localhost:8000
```

### Step 6: Open the Website

Visit the following address in your browser:

```text
http://localhost:8000
```

Ensure that the MySQL Server service is running.

## Screenshots

### 1. Homepage

![ScholarBridge Homepage](screenshots/homepage.png)

### 2. Scholarship Application Form

![Application Form](screenshots/application-form.png)

### 3. Successful Application Submission

![Submission Confirmation](screenshots/submission-success.png)

### 4. Application Status Tracking

![Application Tracking](screenshots/tracking.png)

### 5. Local MySQL Database Records

![Local MySQL Database Records](screenshots/database.png)

Application records stored and retrieved using the local
MySQL Community Server.

### 6. Hosted Database Records

![Hosted Database Records](screenshots/hosted-database.png)

Successful application insertion and multiple scholarship
selection verified on the hosted MariaDB database using
phpMyAdmin.

## Deployment

The application is deployed on InfinityFree.

**Live Website:** https://scholarbridge-yog.rf.gd/

### Hosting Features

- PHP-based web hosting.
- Hosted relational database connectivity.
- Online application submission.
- Sample marksheet upload.
- Database insertion and retrieval.
- Application confirmation and tracking.

### Database Environment

| Environment | Database Server |
|---|---|
| Local Development | MySQL Community Server 8.0.45 |
| Cloud Deployment | MariaDB 11.8.10 |

The project was developed and tested locally using
MySQL Community Server 8.0.45.

The hosted environment uses MariaDB 11.8.10, which is
compatible with the MySQLi interface and the SQL
operations used in this project.

## Testing and Verification

The application was tested in both local and hosted
environments.

| Functionality | Result |
|---|---|
| Homepage loading | Passed |
| Application form | Passed |
| Required field validation | Passed |
| Client-side validation | Passed |
| Database connection | Passed |
| Marksheet upload | Passed |
| Application insertion | Passed |
| Multiple scholarship selection | Passed |
| Application ID generation | Passed |
| Confirmation page | Passed |
| Database retrieval | Passed |
| Application tracking | Passed |
| Hosted website access | Passed |

### Hosted Database Test Results

Two sample applications were successfully submitted
through the live website.

| Application ID | Scholarship Type | Status |
|---|---|---|
| SCH-0001 | Merit-Based | Pending |
| SCH-0002 | Merit-Based, Need-Based | Pending |

The following SQL query was executed using phpMyAdmin
to verify the stored application records:

```sql
SELECT id, scholarship_type, status, applied_at
FROM applications;
```

Both records were successfully retrieved from the
hosted database.

The second application also confirmed that multiple
scholarship selections were correctly processed
and stored.

## Security and Privacy

- Prepared statements are used for database queries.
- Form inputs are validated on the client and server.
- Uploaded files are checked for file type and size.
- Unique filenames are generated for uploaded documents.
- Private database credentials must be excluded from GitHub.
- Application details are restricted using PHP sessions.
- Tracking is limited to the latest application in the
  current browser session.
- Users should enter fictional information and upload
  only sample documents.

This project is intended for academic demonstration
and is not designed for production use.

## Learning Outcomes

Through this assignment, the following web programming
concepts were explored:

- HTML forms and input elements.
- CSS styling and responsive layouts.
- JavaScript form validation.
- jQuery animations and events.
- Bootstrap components.
- PHP form handling.
- GET and POST request handling.
- PHP sessions.
- File upload handling.
- MySQL database connectivity.
- SQL INSERT and SELECT operations.
- Multiple checkbox value processing.
- Prepared statements.
- Database verification using MySQL Workbench.
- Hosted database management using phpMyAdmin.
- Cloud hosting and deployment.
- Git and GitHub version control.
- Debugging database connection and file upload errors.

## Future Enhancements

- Student login and registration.
- Administrator dashboard.
- Scholarship eligibility verification.
- Application approval and rejection system.
- Email notifications.
- Multiple application history.
- Downloadable application receipts.

## Disclaimer

ScholarBridge is an academic demonstration project created
for the BCSL504 Web Programming Laboratory assignment.

It is not an official scholarship platform and does not
provide actual scholarships or financial assistance.

Users must not submit real personal information or
confidential academic documents.

## Author

**Yog Shringi**

Computer Science and Engineering

CMR Institute of Technology, Bengaluru

**GitHub:** https://github.com/Yogshringi01

**Live Project:** https://scholarbridge-yog.rf.gd/

---

Developed as part of BCSL504 Web Programming Laboratory.

© 2026 ScholarBridge | Academic Project