# PG Life - Full-Stack PG Accommodation Platform

**PG Life** is a responsive full-stack web application developed using **HTML5, CSS3, Bootstrap 5, JavaScript, AJAX, PHP, and MySQL**. The platform simplifies finding Paying Guest (PG) accommodations, featuring city-wise property search, dynamic sorting/filtering, AJAX interest toggles, and a personalized user dashboard.

---

## Key Features

- **User Authentication**: Session-based registration, login, and secure logout with Bootstrap 5 modals.
- **City Search**: Case-insensitive search bar on landing page and quick city navigation (Mumbai, Delhi, Bengaluru, Hyderabad).
- **Property Listing**: Dynamic property cards displaying image carousel, ratings, rent, gender badge (Male, Female, Unisex).
- **Sorting & Filtering**: Rent (Ascending / Descending), Rating (Highest / Lowest), and Gender filters (All, Boys, Girls, Unisex).
- **AJAX Interest (Favourites) Toggle**: Real-time heart button toggle updating total interest counter without reloading.
- **Property Details View**: Full gallery carousel, detailed rating breakdown (Cleanliness, Food, Safety), amenities list, customer testimonials, and visit booking modal.
- **User Dashboard**: Displays user profile information and bookmarked favourite properties with instant live removal.

---

## Tech Stack

- **Frontend**: HTML5, CSS3 (Custom Glassmorphic Styling), Bootstrap 5, FontAwesome 6, JavaScript (ES6), AJAX (Fetch API)
- **Backend**: PHP 8 (PDO Database Abstraction)
- **Database**: MySQL / MariaDB (with automatic SQLite failover support for local testing)

---

## Quick Setup Instructions

### Option 1: Running with XAMPP (Recommended)
1. Copy or move this project folder into your XAMPP `htdocs` directory (e.g. `C:\xampp\htdocs\pg-life`).
2. Start **Apache** and **MySQL** modules from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin` in your browser.
4. Create a database named `pglife`.
5. Import `database.sql` into the `pglife` database.
6. Open `http://localhost/pg-life` in your browser.

### Option 2: Standalone PHP Server
If MySQL is not installed, the application automatically initializes an embedded SQLite database (`pglife.sqlite`) pre-populated with all seed data!
Simply run:
```bash
php -S localhost:8000
```
Then visit `http://localhost:8000` in your web browser.

---

## Sample Credentials

- **Email**: `rahul@example.com`
- **Password**: `password123`
- *Or create a new user account directly via the Signup modal on the web app!*
