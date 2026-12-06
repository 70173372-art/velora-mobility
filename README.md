# Velora Mobility Car Rental

Plain PHP + MySQL website (no framework). Works with XAMPP.

## Setup (5 steps)
1. Copy the `carrental` folder to `C:\xampp\htdocs\`
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**
3. Open http://localhost/phpmyadmin, click the **Import** tab, choose `database.sql`, click **Go**
   (this creates the database `car_rental_db` with sample data)
4. Open the website: http://localhost/carrental/
5. Open the admin panel: http://localhost/carrental/admin/login.php

## Logins
| Role  | Login | Password |
|-------|-------|----------|
| Admin | `admin` | `Admin@123` |
| Visitor | `ali@example.com` | `User@123` |

## If the database does not connect
Edit `includes/db.php`: host, user, password and database name are on one line.
XAMPP default is user `root` with an empty password.

## Folder map
- `index.php, about.php, cars.php, car-detail.php, contact.php, register.php, login.php, my-bookings.php` - public pages
- `includes/` - db.php, functions.php, header.php, footer.php, car_card.php (written once, included everywhere)
- `admin/` - login, dashboard, cars CRUD, categories CRUD, bookings, messages, customers
- `admin/includes/` - auth.php (session check), admin_header.php, admin_footer.php, car form + validation
- `css/style.css`, `js/main.js`, `images/`, `database.sql`

## Security used
- `password_hash()` / `password_verify()` for all passwords
- Prepared statements for every query that uses user input
- `htmlspecialchars()` (helper `e()`) on all printed data
- Session check (`admin/includes/auth.php`) at the top of every admin page
- CSRF token on every form, delete actions accept POST only
- Uploaded images are checked by real file type, size limited and renamed
