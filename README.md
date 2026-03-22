
Travel Planner Web Application

Project Overview

The Travel Planner Web Application is a dynamic web-based system developed using PHP, MySQL, HTML, CSS, JavaScript, and Bootstrap.
It allows users to plan trips, manage itineraries, explore destinations, and contact the system easily.


Features

User Authentication

* User Registration
* Secure Login (Password Hashing)
* Logout System
* Session Management


Trip Planner

* Add trip details:
  * Destination
  * Date
  * Activities
  * Number of participants
  * Budget
  * Notes
* Store data in database
* Display saved trips dynamically(like dashboard)


Places & Activities

* View travel destinations
* Explore things to do


Contact Form

* Users can send messages
* Stored in database (`messages` table)
* Optional email sending using PHPMailer


Technologies Used

| Technology           | Purpose           |
| -------------------- | ----------------- |
| PHP                  | Backend logic     |
| MySQL                | Database          |
| HTML                 | Structure         |
| CSS                  | Styling           |
| Bootstrap 5          | Responsive design |
| JavaScript           | Interactivity     |
| PHPMailer            | Email sending     |


Project Structure

travel-planner/
│
├── index.php
├── about.php
├── places.php
├── things-to-do.php
├── contact.php
├── plan-trip.php
│
├── auth/
│   ├── login.php
│   ├── register.php
│   ├── logout.php
│
├── includes/
│   ├── db.php
│   ├── functions.php
│
├── assets/
│   ├── css/
│   ├── images/
│
└── README.md


Database Structure

users Table

| Column   | Type                     |
| -------- | ------------------------ |
| id       | INT (PK, AUTO_INCREMENT) |
| username | VARCHAR                  |
| email    | VARCHAR                  |
| password | VARCHAR                  |

trips Table

| Column      | Type                     |
| ----------- | ------------------------ |
| id          | INT (PK, AUTO_INCREMENT) |
| destination | VARCHAR                  |
| date        | DATE                     |
| activity    | VARCHAR                  |
| people      | INT                      |
| budget      | DECIMAL                  |
| notes       | TEXT                     |
| created_at  | TIMESTAMP                |

messages Table

| Column     | Type                     |
| ---------- | ------------------------ |
| id         | INT (PK, AUTO_INCREMENT) |
| name       | VARCHAR                  |
| email      | VARCHAR                  |
| message    | TEXT                     |
| created_at | TIMESTAMP                |


Installation Guide

Install Requirements
 * Install - WAMPSERVER



Setup Project

1. Copy project folder to:

   ```
   C:\wamp64\www\
   ```
2. Start WAMP server
3. Open browser:

   ```
   http://localhost/travel-planner
   ```



Create Database

1. Open - phpMyAdmin
2. Create database:

   travel_planner

3. Create tables ('users', 'trips', 'messages')



Configure Database

Edit:

```
includes/db.php
```

```php
$conn = new mysqli("localhost", "root", "", "travel_planner");
```

---



How to Use

1. Register a new account
2. Login to the system
3. Go to Plan Trip
4. Add itinerary details
5. View saved trips
6. Use contact form to send messages



Security Features

* Password hashing (`password_hash`)
* Input validation
* SQL Injection prevention (prepared statements)
* Session authentication


Future Improvements

* Email notifications
* Admin dashboard
* Edit/Delete trips
* Google Maps integration
* Mobile app version


# travel-planner
ICT2204 Mini project Phase 03
