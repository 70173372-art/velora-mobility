# Velora Mobility — Car Rental Website

A PHP and MySQL based car rental management website developed as a university project.

## Technologies Used
- HTML
- CSS
- JavaScript
- PHP
- MySQL
- XAMPP

## Website Features

### Customer Side
- Home Page
- Browse Available Cars
- Car Details
- User Registration
- User Login
- Online Car Booking
- My Bookings
- Contact Page

### Admin Panel
- Admin Login
- Admin Dashboard
- Manage Cars
- Manage Categories
- Manage Bookings
- Manage Users
- Manage Customer Messages

## Project Setup

1. Install XAMPP.
2. Copy the project folder into `C:\xampp\htdocs\carrental`.
3. Start Apache and MySQL.
4. Open phpMyAdmin.
5. Import the project database SQL backup.
6. Configure database credentials in `includes/db.php`.
7. Open the website:

`http://localhost/carrental/`

## Admin Panel

`http://localhost/carrental/admin/login.php`

## Project Structure

- `admin/` — Admin panel files
- `includes/` — Shared PHP files
- `css/` — Website stylesheets
- `js/` — JavaScript files
- `images/` — Website images
- Root PHP files — Customer website pages

## Database

The database backup is maintained separately and is not included in this repository.
The database schema and sample car data are included in database.sql.
Import this file into MySQL using phpMyAdmin.
Configure your own database credentials in includes/db.php.

## Security

- Password hashing
- Prepared SQL statements
- Session-based authentication
- CSRF protection
- Input sanitization
- Image upload validation

## Project Purpose

Velora Mobility is developed for university academic demonstration to showcase a car rental website with customer features and an administrative management system.
