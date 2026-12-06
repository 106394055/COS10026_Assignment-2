# VinFast Careers — Dynamic Recruitment Website

**Course:** COS10026 — Computing Technology Inquiry Project  
**Project:** Applied Web Project — Part 2  
**Team:** HCPS  
**Semester:** Fall 2026  
**Institution:** Swinburne University of Technology (Vietnam)

---

ACCOUNTS TO TEST LOGIN:

SUPER ADMIN
username: admin
password: admin

JOB ADMIN
username: job
password: admin

ABOUT ADMIN
username: about
password: admin


## 1. Project Overview

VinFast Careers is a dynamic recruitment website developed as part of the COS10026 Web Technology Project.

The project extends the team's initial static website into a PHP and MySQL-based web application. It provides a centralized platform for visitors to explore job opportunities, submit applications, and access recruitment-related information.

The system also includes administrative functionality for managing Expressions of Interest (EOIs), user access, and team contribution information.

This is an academic project developed for educational purposes. It is not an official VinFast recruitment platform and is not affiliated with VinFast.

## 2. Key Features

### 2.1 Public Website
- **Home Page:** Introduces the recruitment platform and provides job reference search functionality.
- **Jobs Page:** Retrieves job information from the MySQL database and supports job searching.
- **Apply Page:** Provides an application form for candidates to submit their personal information, contact details, skills, and supporting documents.
- **About Page:** Displays team information and individual project contributions using database-driven content.

### 2.2 Application Processing
- Receives application data through HTTP POST requests.
- Performs server-side validation of applicant information.
- Validates job references, personal details, contact information, Australian state and postcode combinations, and selected skills.
- Supports multiple document uploads with extension and file-size checks.
- Uses MySQLi prepared statements to insert application records into the `eoi` table.
- Generates an automatically incremented EOI number.
- Displays a submission confirmation or an error message.

### 2.3 Administrative Features
- Provides a login interface and role-based access control.
- Supports protected EOI management functionality.
- Allows authorized users to view, filter, sort, update, and delete EOI records.
- Provides team information management for authorized users.

## 3. Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Website structure and forms |
| CSS3 | Layout, styling, and responsive presentation |
| PHP | Server-side processing and dynamic content |
| MySQL | Relational database management |
| MySQLi | Database connectivity and prepared statements |
| XAMPP | Local Apache and MySQL development environment |
| GitHub | Source code management and collaboration |
| Jira Scrum | Task allocation and project progress tracking |

## 4. Project Structure

The main application files include:

```text
COS10026_Assignment-2/
│
├── index.php
├── jobs.php
├── apply.php
├── process_eoi.php
├── about.php
├── manage.php
├── manage_about.php
├── login.php
├── auth.php
│
├── settings.php
├── db_connect.php
│
├── header.inc
├── nav.inc
├── footer.inc
│
├── styles/
│   └── style.css
│
├── images/
│   └── Website image assets
│
├── database/
│   └── Database setup scripts
│
└── uploads/
    └── Uploaded application documents
```

*Note: The structure above describes the main application organization. Additional database scripts, stylesheets, and image assets should be included according to the actual repository.*

## 5. Installation and Setup

### 5.1 Requirements

Before running the project, ensure that the following software is installed:

- XAMPP
- Apache Web Server
- MySQL or MariaDB
- PHP 8.1 or later
- A modern web browser

### 5.2 Clone the Repository

Open a terminal and run:

```bash
git clone https://github.com/106394055/COS10026_Assignment-2.git
```

Alternatively, download the repository as a ZIP file from GitHub and extract it into the XAMPP `htdocs` directory.

### 5.3 Configure the Local Environment

1. Start Apache and MySQL from the XAMPP Control Panel.
2. Place the project folder inside:

```text
C:\xampp\htdocs\COS10026_Assignment-2
```

3. Open `settings.php` and check the database configuration:

```php
$host   = "localhost";
$user   = "root";
$pwd    = "";
$sql_db = "vinfast_db";
```

4. Open phpMyAdmin:

```text
http://localhost/phpmyadmin/
```

5. Create a database named `vinfast_db`.
6. Import the database setup SQL scripts included in the repository to create and populate the required tables, including `users`, `jobs`, and `about`.

The `eoi` table is initialized by the application when the EOI processing or management functionality requires it.

### 5.4 Run the Website

Open the following URL in your browser:

```text
http://localhost/COS10026_Assignment-2/index.php
```

## 6. Application Workflow

The candidate application process follows this sequence:

1. The applicant browses available positions on the Jobs page.
2. The applicant opens the Apply page and completes the application form.
3. The form submits the information to `process_eoi.php` using the POST method.
4. PHP validates the submitted information and processes any uploaded documents.
5. A prepared SQL statement inserts the application into the `eoi` database table.
6. The system retrieves the generated EOI number and displays the submission result.

## 7. Database Configuration

The project uses a centralized database configuration and connection structure:

- **`settings.php`** — Stores the local database connection variables.
- **`db_connect.php`** — Establishes the shared MySQLi connection and configures UTF-8 character encoding.
- **`eoi`** — Stores candidate Expressions of Interest.
- **`jobs`** — Stores job listing information.
- **`users`** — Stores account and role information.
- **`about`** — Stores team member details and project contributions.

The EOI records use an automatically incremented `EOInumber` as the primary key. The application status supports `New`, `Current`, and `Final`, with `New` as the default value.

## 8. Testing

The project should be tested locally to verify the following workflows:

- Public page navigation and shared layout components.
- Job listing retrieval and search functionality.
- Application form submission.
- Server-side validation for invalid or incomplete information.
- Multiple skills and document upload handling.
- Successful EOI database insertion and generated EOI number.
- Login and access restrictions for protected administrative pages.
- EOI management operations and team information retrieval.

## 9. Project Management and Collaboration

The team used GitHub for source code collaboration and Jira Scrum for task planning, allocation, and progress tracking.

**GitHub Repository:**  
https://github.com/106394055/COS10026_Assignment-2

**Jira Scrum Board:**  
https://dovukhanhquynh.atlassian.net/jira/software/projects/SCRUM/summary

## 10. Academic Disclaimer

This website was developed by Team HCPS for the COS10026 Computing Technology Inquiry Project at Swinburne University of Technology.

All recruitment content and job opportunities are provided for academic demonstration purposes only.