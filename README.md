# 🏠 PG Life – Full-Stack Accommodation Platform

[![Tech Stack](https://img.shields.io/badge/Stack-HTML5%20%7C%20CSS3%20%7C%20Bootstrap5%20%7C%20PHP8%20%7C%20SQLite%2FMySQL-blue)](#tech-stack)
[![Admin Portal](https://img.shields.io/badge/Admin%20Portal-Enabled-green)](#-admin-control-panel)
[![Pre--Booking](https://img.shields.io/badge/Pre--Booking-Active-orange)](#-pre-booking-flow)

**PG Life** is a modern, responsive full-stack web application designed to simplify discovering, filtering, pre-booking, and managing Paying Guest (PG) accommodations across major tech and educational hubs in India.

---

## ✨ Core Features

### 🌐 User-Facing Platform
- **Landing Page & City Search**: Search PGs by city name or explore major tech/university cities (Delhi NCR, Mumbai, Bengaluru, Hyderabad, Pune).
- **Dynamic Property Listing**: View verified PG cards featuring image carousels, rent per month, gender badges (*Male, Female, Unisex*), and rating scores.
- **Advanced Filter & Sorting**: Sort PGs by **Rent (Low → High / High → Low)** or **Rating (Highest First)**, and filter by gender category.
- **Real-time AJAX Favourites**: Heart toggle icon allows saving/removing PGs to favourites without page reloads using asynchronous `fetch` calls.
- **Rich Property Details**: Detailed rating breakdowns (*Cleanliness, Food Quality, Safety*), complete amenities list (*AC, Wi-Fi, RO Water, Security, Meals, Housekeeping*), and resident testimonials.
- **📅 Pre-Booking Flow**: User pre-booking system allowing tenants to select a future move-in date, stay duration (1 to 12 months), and special requirements before arrival.
- **User Dashboard**: Session-protected dashboard displaying profile details (*College: Bhagwan Parshuram Institute of Technology, Phone, Gender*), active pre-booking status cards, and saved favourite properties.

### 🛡️ Admin Control Panel (`/admin`)
- **Admin Dashboard**: Overview statistics (*Total Properties, Pre-Bookings, Registered Users, Cities Listed, Top Liked Properties*).
- **Pre-Bookings Manager**: Manage incoming pre-bookings with one-click **Confirm**, **Cancel**, or **Delete** actions. Status changes reflect instantly on the user's dashboard.
- **Property Management**: Complete CRUD operations for PG properties (Add, Edit, Delete, View Live), including rent, ratings, amenities, and image URL management.
- **City & User Directory**: Add/Delete city destinations with cover photos, and view registered user accounts with saved favourite counters.
- **Testimonial Management**: Manage tenant reviews and star ratings displayed on property pages.

---

## 🛠️ Tech Stack

- **Frontend**: HTML5, CSS3 (Custom responsive design system), Bootstrap 5.3, FontAwesome 6, JavaScript (ES6), AJAX (Fetch API)
- **Backend**: PHP 8.3 (PDO Data Access Layer)
- **Database**: MySQL / SQLite3 (Automatic SQLite failover for zero-config local development)
- **Architecture**: Modular layout (`includes/`), REST-like JSON API endpoints (`api/`), and dedicated Admin suite (`admin/`)

---

## 📂 Project Structure

```
ravi sdi/
├── admin/                     # Admin Control Panel
│   ├── css/admin.css          # Admin portal styling
│   ├── includes/              # Admin header & footer partials
│   ├── add_property.php       # Add new PG form
│   ├── bookings.php           # Pre-bookings management table
│   ├── cities.php             # City management page
│   ├── dashboard.php          # Admin analytics dashboard
│   ├── edit_property.php      # Property edit form
│   ├── index.php              # Admin login page
│   ├── properties.php         # Property listing directory
│   ├── testimonials.php       # Testimonials manager
│   └── users.php              # Registered users directory
├── api/                       # Asynchronous Backend Endpoints
│   ├── login_submit.php       # User login JSON API
│   ├── prebook.php            # Pre-booking submission JSON API
│   ├── signup_submit.php      # User registration JSON API
│   └── toggle_like.php        # AJAX heart favourite toggle API
├── css/
│   └── style.css              # Main application stylesheet
├── includes/
│   ├── db_connect.php         # PDO database connector with SQLite failover
│   ├── header.php / footer.php# Global navigation layout
│   └── login_modal.php / signup_modal.php # Auth modals
├── js/
│   ├── common.js              # Global AJAX & auth scripts
│   ├── property_detail.js     # Property detail & pre-book modal JS
│   └── property_list.js       # Listing page sorting & filter JS
├── dashboard.php              # User profile & pre-bookings page
├── database.sql               # Full MySQL database schema & seed data
├── index.php                  # Home page
├── property_detail.php        # PG detail page
└── property_list.php          # PG search & filter listing page
```

---

## 🚀 Quick Start Guide

### Option 1: Standalone PHP Server (Zero Configuration)
The project includes an automatic SQLite failover mechanism (`includes/db_connect.php`). If MySQL is offline, it auto-initializes `pglife.sqlite` with seed data!

1. Open terminal in the project directory:
   ```bash
   php -S localhost:8000
   ```
2. Open **`http://localhost:8000`** in your browser.

---

### Option 2: MySQL / XAMPP Setup
1. Copy the project folder into your XAMPP `htdocs` directory.
2. Start **Apache** and **MySQL** in XAMPP Control Panel.
3. Import `database.sql` into phpMyAdmin (`http://localhost/phpmyadmin`) under a database named `pglife`.
4. Access `http://localhost/ravi sdi` (or your folder name).

---

## 🔑 Login Credentials

### 👤 Sample User Account
- **Email**: `rahul@example.com`
- **Password**: `password123`

### 🛡️ Admin Portal Account (`/admin/`)
- **Email**: `rahulrajpck@gmail.com`
- **Password**: `Ritadevi@181920`
https://pg-life-t1uq.onrender.com
