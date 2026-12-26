# Medical Services System (MSS)

## Project Information
- **Student Name:** Mohammed Krazem
- **Student ID:** 120210633
- **Course:** Software / Web Engineering
- **Instructor:** Dr. Abdelkareem Alashqar
- **University:** Islamic University of Gaza
- **Semester:** First Semester 2026/2027
- **Repository:** https://github.com/MohammedKrazem/medical-services-systems
- **Video Explanation:** [Add your YouTube or Google Drive link here]

## Project Description
Medical Services System (MSS) is a web-based application built with plain **PHP**, **MySQL**, **HTML**, and **CSS** (without any framework). It supports patient registration, user login, and a basic dashboard for accessing medical services.

## Project Structure
- `database.sql` - Database schema and tables
- `Database.php` - Database connection class
- `AuthController.php` - Authentication logic (Register / Login)
- `index.php` - Login page
- `register.php` - Patient registration page
- `dashboard.php` - User dashboard
- `logout.php` - Session logout
- `style.css` - Basic styling

## How to Run Locally
1. Copy the project folder into your local server directory (e.g., `htdocs` in XAMPP).
2. Open **phpMyAdmin** and import `database.sql`.
3. Verify database credentials in `Database.php`.
4. Start Apache & MySQL, then open `http://localhost/medical-services-systems/` in your browser.
