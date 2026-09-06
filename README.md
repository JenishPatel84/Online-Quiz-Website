# 📝 Online Quiz Website

An interactive **Online Quiz and Examination System** built using **PHP, MySQL, AJAX, HTML, CSS, and JavaScript**.

The application provides a complete quiz workflow where users can register, log in, select quiz categories, attempt questions, submit quizzes, view their results, and receive a certificate. It also includes an administrative workflow for managing quiz questions.

---

## 🚀 Features

### 👤 User Features

* User registration
* Secure user login
* Session-based authentication
* Quiz category selection
* Attempt quizzes
* Multiple-choice questions
* Submit quiz
* Automatic result calculation
* View quiz results
* Certificate generation

### 🛠️ Admin Features

* Admin authentication
* Add quiz questions
* Edit existing questions
* Delete questions
* Manage questions by category
* View available questions

### ⚡ Dynamic Features

* AJAX-based question loading
* Dynamic quiz questions
* Database-driven quiz content
* Server-side result processing
* Session management
* Form validation

---

# 🛠️ Technology Stack

| Technology       | Purpose                                |
| ---------------- | -------------------------------------- |
| **PHP**          | Backend/server-side application logic  |
| **MySQL**        | Database management                    |
| **AJAX**         | Asynchronous data loading              |
| **HTML5**        | Page structure                         |
| **CSS3**         | User interface and styling             |
| **JavaScript**   | Client-side interactions               |
| **MySQLi**       | PHP-MySQL database connectivity        |
| **PHP Sessions** | User authentication/session management |

The repository itself identifies PHP, AJAX, and MySQL as its primary technologies.

---

# 🏗️ Application Architecture

```text
                    ┌─────────────────────┐
                    │        User         │
                    └──────────┬──────────┘
                               │
                               ▼
                    ┌─────────────────────┐
                    │    PHP Frontend     │
                    │ HTML + CSS + JS      │
                    └──────────┬──────────┘
                               │
                               ▼
                    ┌─────────────────────┐
                    │    PHP Backend      │
                    │ Business Logic      │
                    └──────────┬──────────┘
                               │
                  ┌────────────┴────────────┐
                  │                         │
                  ▼                         ▼
          ┌───────────────┐        ┌───────────────┐
          │     AJAX      │        │    Sessions   │
          │ Requests      │        │ Authentication│
          └───────┬───────┘        └───────────────┘
                  │
                  ▼
          ┌───────────────┐
          │    MySQL      │
          │   Database    │
          └───────────────┘
```

---

# 📂 Project Structure

```text
Online-Quiz-Website/
│
├── images/
│
├── aboutUs.php
├── certificate.php
├── db.php
├── delete_question.php
├── edit.php
├── header.php
├── index.php
├── load_questions.php
├── login.php
├── quiz_dashboard.php
├── quiz_questions.php
├── register.php
├── result.php
├── save_question.php
├── submit_quiz.php
│
└── README.md
```

The current GitHub repository contains these PHP modules and an `images` directory.

---

# 🔐 Authentication System

The application provides user registration and login functionality.

During login:

```text
User
 ↓
Enter Email & Password
 ↓
PHP Validation
 ↓
Find User in MySQL
 ↓
Verify Password
 ↓
Create Session
 ↓
Quiz Dashboard
```

The login implementation validates the email, retrieves the user from MySQL, verifies the stored password using PHP's password verification functionality, and creates session variables for the authenticated user.

---

# 👨‍🎓 User Quiz Flow

The typical user workflow is:

```text
Register
   ↓
Login
   ↓
Quiz Dashboard
   ↓
Select Quiz Category
   ↓
Load Questions
   ↓
Attempt Quiz
   ↓
Submit Quiz
   ↓
Calculate Result
   ↓
View Result
   ↓
Generate Certificate
```

---

# 📚 Quiz Management

Questions are stored in the MySQL database and associated with quiz categories.

The application can dynamically retrieve questions based on a selected category.

For example:

```text
Category
   ↓
Category ID
   ↓
PHP Request
   ↓
MySQL Query
   ↓
Quiz Questions
   ↓
Display Questions
```

The `load_questions.php` module retrieves questions using the selected category ID and generates the question cards dynamically.

---

# ⚡ AJAX Integration

AJAX is used to communicate with the PHP backend without requiring a complete page reload for certain operations.

This allows the application to dynamically load quiz-related data.

```text
User Action
     ↓
JavaScript / AJAX
     ↓
PHP Endpoint
     ↓
MySQL Database
     ↓
PHP Response
     ↓
Update Web Page
```

This provides a more interactive user experience.

---

# 📝 Quiz System

The quiz module presents multiple-choice questions to the user.

Each question contains:

```text
Question
 ├── Option A
 ├── Option B
 ├── Option C
 └── Option D
```

The selected answers are submitted to the backend for processing.

The project contains dedicated modules for displaying quiz questions and processing quiz submissions.

---

# 📊 Result System

After the user submits a quiz, the backend processes the submitted answers and generates the user's result.

```text
Submitted Answers
       ↓
PHP Processing
       ↓
Compare Answers
       ↓
Calculate Score
       ↓
Generate Result
       ↓
Display Result
```

The repository includes a dedicated `result.php` module for displaying quiz results.

---

# 🛠️ Admin Question Management

The application also contains functionality for managing quiz questions.

Administrators can:

* Add questions
* Edit questions
* Delete questions
* Assign questions to categories
* Manage multiple-choice options
* Define the correct option

The repository includes dedicated PHP modules such as `save_question.php`, `edit.php`, and `delete_question.php` for these operations.

---

# 🗄️ Database

The application uses **MySQL** as its database.

The database connection is handled through:

```text
db.php
```

The quiz system uses database-driven information for users and quiz questions.

A simplified data relationship can be represented as:

```text
Users
  │
  └── User attempts quizzes

Categories
  │
  └── Quiz Questions
          │
          ├── Question
          ├── Option A
          ├── Option B
          ├── Option C
          ├── Option D
          └── Correct Option
```

---

# 🔑 Security Concepts

The project demonstrates several important backend concepts:

* PHP sessions
* Password hashing
* Password verification
* Server-side validation
* Database connectivity
* Authentication
* Authorization
* Form validation

The login implementation uses `password_verify()` when checking a registered user's password.

> **Production improvement:** database credentials and administrator credentials should never be hard-coded in source code. They should be moved to secure environment/server configuration, and database queries should use prepared statements.

---

# ⚙️ Requirements

Before running the project, install:

* PHP 7.4+ / PHP 8+
* MySQL
* Apache Server
* XAMPP / WAMP / Laragon
* Web Browser

For beginners, **XAMPP** is an easy option because it provides Apache and MySQL together.

---

# 🚀 Installation

## 1. Clone the Repository

```bash
git clone https://github.com/JenishPatel84/Online-Quiz-Website.git
```

## 2. Move Project to XAMPP

Copy the project into:

```text
C:\xampp\htdocs\
```

For example:

```text
C:\xampp\htdocs\Online-Quiz-Website
```

---

## 3. Start XAMPP

Open XAMPP Control Panel and start:

```text
Apache
MySQL
```

---

## 4. Create Database

Open:

```text
http://localhost/phpmyadmin
```

Create a MySQL database for the quiz application.

Then create/import the required tables based on the application's database structure.

---

## 5. Configure Database Connection

Open:

```text
db.php
```

Configure:

```php
$servername = "localhost";
$username = "root";
$password = "";
$database = "your_database_name";
```

Use the database name you created in phpMyAdmin.

---

## 6. Run the Application

Open:

```text
http://localhost/Online-Quiz-Website/
```

---

# 🧪 Application Workflow

### New User

```text
Register
   ↓
Login
   ↓
Dashboard
   ↓
Select Category
   ↓
Attempt Quiz
   ↓
Submit
   ↓
Result
```

### Administrator

```text
Admin Login
    ↓
Question Management
    ↓
Add / Edit / Delete
    ↓
Assign Category
    ↓
Questions Available for Users
```

---

# 🎯 Learning Objectives

This project helped me gain practical experience in:

### Backend Development

* PHP
* Server-side programming
* Sessions
* Authentication
* Form processing
* Database connectivity

### Database

* MySQL
* SQL queries
* CRUD operations
* Relational data

### Frontend

* HTML
* CSS
* JavaScript
* DOM manipulation
* Forms

### Asynchronous Programming

* AJAX
* Dynamic data loading
* Client-server communication

---

# 💡 Key Concepts Demonstrated

```text
HTML + CSS
     ↓
JavaScript
     ↓
AJAX
     ↓
PHP
     ↓
MySQL
     ↓
Database-driven Web Application
```

This project demonstrates how a frontend interface communicates with a server-side PHP application and database to build a complete web application.

---

# 🔮 Future Improvements

The project can be further improved by adding:

* ⏱️ Quiz timer
* 📈 User performance dashboard
* 🏆 Leaderboard
* 📊 Detailed performance analytics
* 🎯 Difficulty levels
* 🔍 Question search
* 📚 More quiz categories
* 👨‍💼 Improved admin dashboard
* 🔐 Role-based authorization
* 🛡️ CSRF protection
* 🗄️ PDO/prepared statements
* 🔒 Environment-based configuration
* 📱 Improved responsive design
* 🌐 Online deployment

---

# 📸 Screenshots

You can add screenshots of your application here:

```markdown
## Screenshots

### Home Page
![Home Page](images/home.png)

### Login Page
![Login Page](images/login.png)

### Quiz Dashboard
![Quiz Dashboard](images/dashboard.png)

### Quiz Page
![Quiz Page](images/quiz.png)

### Result Page
![Result Page](images/result.png)
```

Replace the image filenames with your actual screenshots.

---

# 📌 Project Highlights

* Complete PHP-based quiz application
* MySQL database integration
* User registration and authentication
* Session management
* Dynamic quiz questions
* AJAX integration
* Admin question management
* Automatic quiz evaluation
* Result generation
* Certificate functionality

---

# 👨‍💻 Author

**Jenish Patel**

GitHub:
https://github.com/JenishPatel84

---

# ⭐ Repository

If you find this project useful, consider giving the repository a ⭐.

Repository:

https://github.com/JenishPatel84/Online-Quiz-Website

---

# 📄 License

This project was developed for **educational and learning purposes**.
