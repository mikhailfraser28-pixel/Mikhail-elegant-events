# Mikhail-elegant-events
Elegant Events Grenada
Project Overview
Elegant Events Grenada is a responsive event planning website created as a final web development project. The website represents a fictional event planning company based in Grenada that provides event planning, coordination, decoration, and support services.

The website allows visitors to learn about the company, view services and event packages, and send inquiries through a contact form. It also includes a secure login system and an admin area for managing event packages.

Objectives
The main objectives of this project were to:

Create a professional and responsive business website.

Use HTML, CSS, JavaScript, PHP, and MySQL.

Create a functional navigation system between pages.

Connect the website to a MySQL database.

Create a working contact form that stores messages in the database.

Create a login system for authorized users.

Implement CRUD operations for event packages.

Practice Git and GitHub version control.

Apply basic security and validation techniques.

Business Description
Elegant Events Grenada is a fictional event planning company that helps clients organize memorable events.

The company provides services for:

Weddings

Birthday celebrations

Graduation events

Corporate events

Private celebrations

Event decoration

The website was designed to give visitors information about the company and make it easy for potential clients to contact the business.

Technologies Used
Front-End
HTML5

CSS3

JavaScript

Back-End
PHP

MySQL

MySQLi

Development Tools
Visual Studio Code

XAMPP

MySQL Workbench

Git

GitHub

GitHub Desktop

Database
The project uses a MySQL database called elegant_events.

Website Pages
Public Pages
Home (index.php) — Introduces the company and highlights its services.

Services (services.php) — Displays the event planning services offered.

Packages (packages.php) — Displays available event packages from the database.

About Us (about.php) — Provides information about the company, mission, and values.

Contact (contact.php) — Allows visitors to send inquiries.

Admin Pages
Login (login.php) — Allows authorized users to log into the system.

Dashboard (dashboard.php) — Provides access to administrative features.

Manage Packages (manage_packages.php) — Allows packages to be added and deleted.

Edit Package (edit_package.php) — Allows existing packages to be updated.

Logout (logout.php) — Ends the user's session.

Database
The website uses four main database tables:

Users
Stores authorized user account information.

users
├── id
├── name
├── email
├── password
└── created_at
Packages
Stores the event packages displayed on the website.

packages
├── id
├── name
├── description
├── price
└── created_at
Messages
Stores messages submitted through the contact form.

messages
├── id
├── name
├── email
├── subject
├── message
└── created_at
Bookings
The database also contains a bookings table for future booking functionality.

bookings
├── id
├── user_id
├── package_id
├── event_date
├── event_type
├── status
└── created_at
Main Features
Responsive Navigation
The website includes a navigation bar that allows users to move between the main pages. A JavaScript mobile menu is also included for smaller screens.

Event Packages
Packages are stored in the MySQL database and displayed dynamically on the Packages page.

The current packages include:

Essential

Signature

Luxury

Contact Form
Visitors can submit their:

Name

Email

Subject

Message

The information is validated and stored in the messages table.

Login System
The website includes a login system that checks user credentials against the database.

Passwords are stored using password hashing, and PHP sessions are used to protect administrator pages.

Package CRUD
The administrator can:

Create new packages

Read existing packages

Update packages

Delete packages

JavaScript Features
JavaScript is used for:

Mobile navigation

Contact message character counter

User interface interactions

CSS Effects
CSS transitions and hover effects are used on buttons and other website elements to improve the user experience.

Security
Several basic security techniques were used in the project.

Prepared statements are used for database INSERT, UPDATE, SELECT, and DELETE operations.

User passwords are stored using password hashing.

password_verify() is used when checking login passwords.

PHP sessions protect administrator pages.

User input is validated before being stored.

htmlspecialchars() is used when displaying database information.

Email addresses are validated using PHP's filter_var() function.

File Structure
elegant-events/
│
├── index.php
├── services.php
├── packages.php
├── about.php
├── contact.php
├── login.php
├── logout.php
├── dashboard.php
├── manage_packages.php
├── edit_package.php
│
├── css/
│   └── style.css
│
├── js/
│   └── script.js
│
├── images/
│
├── includes/
│   ├── header.php
│   ├── footer.php
│   ├── navbar.php
│   ├── db.php
│   └── auth.php
│
└── database/
    └── elegant_events.sql
Version Control
Git and GitHub were used throughout the development of the project.

The project was developed using separate commits and branches for major features.

Examples of project commits include:

Initial project structure

Add responsive services page

Add event packages page

Add About Us page

Add contact page and contact form

Add MySQL database connection

Implement contact form database submission

Add secure user login system

Add protected admin dashboard

Complete event package CRUD

Add JavaScript and UX features

Major features were developed separately and merged into the main branch using GitHub.

Testing
The website was tested locally using XAMPP.

The following features were tested:

Navigation links

Responsive navigation

Services page

Packages page

About page

Contact form

Contact form database submission

User login

Protected administrator pages

Adding packages

Editing packages

Deleting packages

Database connection

JavaScript character counter

Button hover effects

The website was also tested with the MySQL database hosted through Aiven.

Deployment
The project was prepared for online deployment using Railway.

The website was successfully deployed and the public website loaded correctly. However, an issue occurred with the PHP MySQLi extension when accessing database-dependent pages through Railway.

The local version of the website and the Aiven MySQL database were successfully tested.

Conclusion
Elegant Events Grenada demonstrates the use of front-end and back-end web development technologies to create a functional business website.

The project combines HTML, CSS, JavaScript, PHP, and MySQL to provide dynamic content, database functionality, authentication, CRUD operations, and a contact system.

This project helped develop practical skills in web development, database integration, version control, server-side programming, and website testing.

Author
Mikhail

TAMCC
Web Development Final Project