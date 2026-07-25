<?php
// PDO Database Connection with MySQL & SQLite Fallback
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$db_host = '127.0.0.1';
$db_name = 'pglife';
$db_user = 'root';
$db_pass = '';

$conn = null;

try {
    $dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";
    $conn = new PDO($dsn, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    try {
        $sqlite_file = __DIR__ . '/../pglife.sqlite';
        $is_new = !file_exists($sqlite_file);
        $conn = new PDO("sqlite:" . $sqlite_file);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        if ($is_new) {
            init_sqlite_db($conn);
        } else {
            // Ensure new tables exist in older databases
            migrate_sqlite_db($conn);
        }
    } catch (PDOException $ex) {
        die("Database connection failed: " . $ex->getMessage());
    }
}

/**
 * Run migrations on existing SQLite databases (add new tables if missing).
 */
function migrate_sqlite_db($conn) {
    $conn->exec("
    CREATE TABLE IF NOT EXISTS admin_users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT NOT NULL UNIQUE,
        password TEXT NOT NULL,
        full_name TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );
    INSERT OR IGNORE INTO admin_users (id, username, password, full_name)
    VALUES (1, 'admin', '" . password_hash('admin123', PASSWORD_BCRYPT) . "', 'Site Administrator');
    ");
}

/**
 * Initialize SQLite database schema and seed data.
 */
function init_sqlite_db($conn) {
    $admin_password = password_hash('admin123', PASSWORD_BCRYPT);
    $user_password  = password_hash('password123', PASSWORD_BCRYPT);

    $sql = "
    CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        full_name TEXT NOT NULL,
        phone TEXT NOT NULL,
        email TEXT NOT NULL UNIQUE,
        password TEXT NOT NULL,
        college TEXT,
        gender TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );
    CREATE TABLE IF NOT EXISTS admin_users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT NOT NULL UNIQUE,
        password TEXT NOT NULL,
        full_name TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );
    CREATE TABLE IF NOT EXISTS cities (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL UNIQUE,
        icon_url TEXT NOT NULL
    );
    CREATE TABLE IF NOT EXISTS properties (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        city_id INTEGER NOT NULL,
        name TEXT NOT NULL,
        address TEXT NOT NULL,
        description TEXT NOT NULL,
        gender TEXT NOT NULL,
        rent INTEGER NOT NULL,
        rating REAL DEFAULT 4.0,
        cleans_rating REAL DEFAULT 4.0,
        food_rating REAL DEFAULT 4.0,
        safety_rating REAL DEFAULT 4.0,
        is_active INTEGER DEFAULT 1,
        FOREIGN KEY (city_id) REFERENCES cities(id) ON DELETE CASCADE
    );
    CREATE TABLE IF NOT EXISTS property_images (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        property_id INTEGER NOT NULL,
        image_url TEXT NOT NULL,
        FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
    );
    CREATE TABLE IF NOT EXISTS amenities (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        type TEXT NOT NULL,
        icon TEXT NOT NULL
    );
    CREATE TABLE IF NOT EXISTS properties_amenities (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        property_id INTEGER NOT NULL,
        amenity_id INTEGER NOT NULL,
        FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
        FOREIGN KEY (amenity_id) REFERENCES amenities(id) ON DELETE CASCADE
    );
    CREATE TABLE IF NOT EXISTS testimonials (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        property_id INTEGER NOT NULL,
        user_name TEXT NOT NULL,
        content TEXT NOT NULL,
        rating REAL DEFAULT 4.5,
        user_image TEXT,
        FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
    );
    CREATE TABLE IF NOT EXISTS interested_users_properties (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        property_id INTEGER NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        UNIQUE(user_id, property_id),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
    );

    -- Seed Admin User
    INSERT OR IGNORE INTO admin_users (id, username, password, full_name)
    VALUES (1, 'admin', '$admin_password', 'Site Administrator');

    -- Seed Sample User
    INSERT OR IGNORE INTO users (id, full_name, phone, email, password, college, gender)
    VALUES (1, 'Rahul Kumar', '9876543210', 'rahul@example.com', '$user_password', 'Delhi University', 'male');

    -- Seed Cities
    INSERT OR IGNORE INTO cities (id, name, icon_url) VALUES
    (1, 'Delhi', 'https://images.unsplash.com/photo-1587474260584-136574528ed5?w=500&q=80'),
    (2, 'Mumbai', 'https://images.unsplash.com/photo-1570168007204-dfb528c6958f?w=500&q=80'),
    (3, 'Bengaluru', 'https://images.unsplash.com/photo-1596176530529-78163a4f7af2?w=500&q=80'),
    (4, 'Hyderabad', 'https://images.unsplash.com/photo-1605007493699-af65834f8a00?w=500&q=80'),
    (5, 'Pune', 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=500&q=80'),
    (6, 'Chennai', 'https://images.unsplash.com/photo-1596796381400-9e9b5b8b30f9?w=500&q=80');

    -- Seed Amenities
    INSERT OR IGNORE INTO amenities (id, name, type, icon) VALUES
    (1, 'High Speed Wi-Fi', 'common_area', 'fa-wifi'),
    (2, 'Air Conditioner', 'bedroom', 'fa-snowflake'),
    (3, 'Power Backup', 'building', 'fa-bolt'),
    (4, 'RO Water Purifier', 'common_area', 'fa-glass-water'),
    (5, 'CCTV & 24/7 Security', 'building', 'fa-shield-halved'),
    (6, 'Nutritious Meals', 'common_area', 'fa-utensils'),
    (7, 'Housekeeping & Cleaning', 'building', 'fa-broom'),
    (8, 'Washing Machine / Laundry', 'common_area', 'fa-shirt'),
    (9, 'Smart TV', 'common_area', 'fa-tv'),
    (10, 'Gym & Fitness Center', 'building', 'fa-dumbbell'),
    (11, 'Parking', 'building', 'fa-square-parking'),
    (12, 'Study Room', 'common_area', 'fa-book-open');

    -- Seed Properties (20 total across 6 cities)
    INSERT OR IGNORE INTO properties (id, city_id, name, address, description, gender, rent, rating, cleans_rating, food_rating, safety_rating) VALUES
    -- Mumbai (1-3)
    (1, 2, 'Saxena Student House', 'H-No 412, Near North Campus, Churchgate, Mumbai', 'Premium PG for male students and young professionals. Fully furnished rooms with high-speed internet, air conditioning, and daily housekeeping.', 'male', 12500, 4.8, 4.9, 4.6, 4.9),
    (2, 2, 'Navkar Pride Living', 'Plot 18, Opp. Mithibai College, Vile Parle West, Mumbai', 'Luxury PG residence for females offering single and twin sharing AC rooms. Complete 3-tier security, home-cooked food, and laundry facilities.', 'female', 16000, 4.6, 4.8, 4.5, 4.9),
    (3, 2, 'St. Xavier Residency', 'Building No. 5, Marine Drive, Mumbai', 'Co-living space located right in the heart of Mumbai. Ideal for university students with modern common areas, gaming zone, and study lounges.', 'unisex', 18500, 4.9, 4.9, 4.8, 5.0),
    (4, 2, 'Andheri West Comfort PG', 'Road No. 7, Lokhandwala Complex, Andheri West, Mumbai', 'Spacious PG accommodation near Andheri metro station. Twin and triple sharing rooms with meals, laundry, and 24/7 water supply.', 'male', 10500, 4.3, 4.4, 4.2, 4.5),
    (5, 2, 'Powai Lake View Girls PG', 'Hiranandani Estate, Powai, Mumbai', 'Premium girls PG with balcony lake views in Powai. Walking distance to IIT Bombay and Hiranandani IT park. Great for working women.', 'female', 19000, 4.7, 4.8, 4.7, 5.0),
    -- Delhi (6-8)
    (6, 1, 'Ganpati PG Residency', 'D-14, Hudson Lane, GTB Nagar, Delhi', 'Student-friendly PG for males near North Campus DU. Spacious ventilated rooms, nutritious veg meals 3 times a day, and fast Wi-Fi.', 'male', 9500, 4.3, 4.2, 4.5, 4.4),
    (7, 1, 'Shree Durga Comfort Stays', 'Block C, Lajpat Nagar II, New Delhi', 'Exclusive female PG accommodation with biometric access, attached balconies, high-speed fiber internet, and 24/7 security guard.', 'female', 11000, 4.7, 4.8, 4.6, 4.9),
    (8, 1, 'Cyber Hub Premier Living', 'Sector 17, Phase IV, Gurugram, Delhi NCR', 'Modern co-living near Cyber Hub for IT professionals. Rooftop terrace, high-speed fibre, daily catered meals, and prime location.', 'unisex', 16500, 4.8, 4.7, 4.8, 4.9),
    (9, 1, 'DU North Campus Boys PG', 'Chhatra Marg, North Campus, University of Delhi', 'Closest PG to Delhi University north campus. Budget-friendly rooms with study lounge, mess facility, and 24/7 power backup.', 'male', 8000, 4.1, 4.0, 4.3, 4.2),
    -- Bengaluru (10-12)
    (10, 3, 'Koramangala Tech Residency', '7th Block, 80 Feet Road, Koramangala, Bengaluru', 'Modern co-living space tailored for IT professionals and college interns. Features dedicated workstation desks, gym, and rooftop lounge.', 'unisex', 14000, 4.7, 4.7, 4.6, 4.8),
    (11, 3, 'Indiranagar Classic PG', '12th Main Rd, HAL 2nd Stage, Indiranagar, Bengaluru', 'Well-maintained PG for working men. Located within walking distance of Metro station, major IT parks, and tech hubs.', 'male', 10500, 4.4, 4.5, 4.3, 4.5),
    (12, 3, 'Whitefield IT Girls PG', 'Prestige Shantiniketan, Whitefield Main Rd, Bengaluru', 'Premium girls-only PG near all major IT parks in Whitefield — TCS, Wipro, ITPL. Shuttle facility, AC rooms, hygienic mess.', 'female', 13500, 4.6, 4.7, 4.5, 4.9),
    (13, 3, 'HSR Layout Unisex Living', '27th Main, Sector 2, HSR Layout, Bengaluru', 'Modern co-living in HSR Layout for students and professionals. Community events, Netflix lounge, and 1 Gbps fiber included.', 'unisex', 15000, 4.8, 4.8, 4.6, 4.7),
    -- Hyderabad (14-15)
    (14, 4, 'Hitech City Elite Living', 'Phase 2, Mindspace Road, Hitech City, Hyderabad', 'Premium unisex PG with modern interiors, daily cleaning, organic meals, power backup, and quiet study environment.', 'unisex', 13000, 4.8, 4.9, 4.7, 4.8),
    (15, 4, 'Banjara Hills Girls Residency', 'Road No. 12, Banjara Hills, Hyderabad', 'Elegant girls PG in Banjara Hills with security vestibule, AC single rooms, attached bathrooms, and organic meal plans.', 'female', 15500, 4.7, 4.8, 4.7, 5.0),
    (16, 4, 'JNTU Boys Hostel PG', 'Kukatpally, Near JNTU Main Gate, Hyderabad', 'Budget-friendly boys PG right next to JNTU Hyderabad. Veg meals, power backup, fast internet — everything students need.', 'male', 7500, 4.2, 4.1, 4.4, 4.3),
    -- Pune (17-18)
    (17, 5, 'Koregaon Park Co-living', '7 North Main Rd, Koregaon Park, Pune', 'Trendy co-living space in Pune''s most vibrant neighbourhood. Rooftop cafe, gaming room, fast Wi-Fi, and flexible stays.', 'unisex', 14500, 4.8, 4.7, 4.5, 4.7),
    (18, 5, 'Hinjewadi IT Girls PG', 'Phase 1, Hinjewadi IT Park Rd, Pune', 'Dedicated girls-only PG near Hinjewadi IT Park. Shuttle to tech parks, AC rooms, 3 meals, and strict security.', 'female', 11500, 4.5, 4.6, 4.5, 4.8),
    -- Chennai (19-20)
    (19, 6, 'Velachery Metro Boys PG', 'Near Phoenix Mall, Velachery, Chennai', 'Affordable boys PG near Velachery metro. Walking distance to tech parks and malls. Meals, laundry, and 24/7 security.', 'male', 9000, 4.3, 4.2, 4.5, 4.4),
    (20, 6, 'OMR Corridor Unisex PG', 'Sholinganallur, OMR IT Corridor, Chennai', 'Well-connected PG on the IT highway. Perfect for professionals at Cognizant, Infosys, TCS campuses. Great amenities and meals.', 'unisex', 12000, 4.6, 4.7, 4.5, 4.6);

    -- Seed Property Images
    INSERT OR IGNORE INTO property_images (property_id, image_url) VALUES
    (1, 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=800&q=80'),
    (1, 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?w=800&q=80'),
    (2, 'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?w=800&q=80'),
    (2, 'https://images.unsplash.com/photo-1513694203232-719a280e022f?w=800&q=80'),
    (3, 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800&q=80'),
    (4, 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&q=80'),
    (5, 'https://images.unsplash.com/photo-1484154218962-a197022b5858?w=800&q=80'),
    (6, 'https://images.unsplash.com/photo-1540518614846-7eded433c457?w=800&q=80'),
    (7, 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=800&q=80'),
    (8, 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=800&q=80'),
    (9, 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=800&q=80'),
    (10, 'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?w=800&q=80'),
    (11, 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800&q=80'),
    (12, 'https://images.unsplash.com/photo-1543489822-c49534f3271f?w=800&q=80'),
    (13, 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=800&q=80'),
    (14, 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80'),
    (15, 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=800&q=80'),
    (16, 'https://images.unsplash.com/photo-1493809842364-78817add7ffb?w=800&q=80'),
    (17, 'https://images.unsplash.com/photo-1560185007-c5ca9d2c014d?w=800&q=80'),
    (18, 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=800&q=80'),
    (19, 'https://images.unsplash.com/photo-1512918728675-ed5a9ecdebfd?w=800&q=80'),
    (20, 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?w=800&q=80');

    -- Seed Properties Amenities
    INSERT OR IGNORE INTO properties_amenities (property_id, amenity_id) VALUES
    (1, 1),(1, 2),(1, 3),(1, 4),(1, 5),(1, 6),(1, 7),
    (2, 1),(2, 2),(2, 4),(2, 5),(2, 6),(2, 7),(2, 8),
    (3, 1),(3, 2),(3, 3),(3, 4),(3, 5),(3, 6),(3, 7),(3, 8),(3, 9),(3, 10),
    (4, 1),(4, 3),(4, 4),(4, 6),(4, 7),(4, 8),
    (5, 1),(5, 2),(5, 4),(5, 5),(5, 6),(5, 7),(5, 8),(5, 9),
    (6, 1),(6, 3),(6, 4),(6, 6),(6, 7),(6, 12),
    (7, 1),(7, 2),(7, 4),(7, 5),(7, 6),(7, 7),(7, 8),
    (8, 1),(8, 2),(8, 3),(8, 5),(8, 6),(8, 7),(8, 9),(8, 10),(8, 11),
    (9, 1),(9, 3),(9, 4),(9, 6),(9, 12),
    (10, 1),(10, 2),(10, 3),(10, 5),(10, 6),(10, 7),(10, 8),(10, 9),(10, 10),
    (11, 1),(11, 3),(11, 4),(11, 6),(11, 7),(11, 11),
    (12, 1),(12, 2),(12, 4),(12, 5),(12, 6),(12, 7),(12, 8),(12, 11),
    (13, 1),(13, 2),(13, 3),(13, 5),(13, 6),(13, 7),(13, 8),(13, 9),(13, 10),
    (14, 1),(14, 2),(14, 3),(14, 4),(14, 5),(14, 6),(14, 7),(14, 8),
    (15, 1),(15, 2),(15, 4),(15, 5),(15, 6),(15, 7),(15, 8),(15, 9),
    (16, 1),(16, 3),(16, 4),(16, 6),(16, 7),
    (17, 1),(17, 2),(17, 3),(17, 5),(17, 6),(17, 7),(17, 9),(17, 10),(17, 11),
    (18, 1),(18, 2),(18, 4),(18, 5),(18, 6),(18, 7),(18, 8),(18, 11),
    (19, 1),(19, 3),(19, 4),(19, 6),(19, 7),(19, 8),
    (20, 1),(20, 2),(20, 3),(20, 4),(20, 5),(20, 6),(20, 7),(20, 8),(20, 11);

    -- Seed Testimonials
    INSERT OR IGNORE INTO testimonials (property_id, user_name, content, rating, user_image) VALUES
    (1, 'Aman Sharma', 'Staying at Saxena Student House has been an incredible experience. The food quality is top-notch and the Wi-Fi is super fast!', 5.0, 'https://i.pravatar.cc/150?img=11'),
    (1, 'Rohan Verma', 'Very clean rooms and helpful staff. Highly recommended for students in Mumbai.', 4.5, 'https://i.pravatar.cc/150?img=12'),
    (2, 'Priya Nair', 'Safety was my priority when moving to Mumbai. Navkar Pride has fantastic security and a lovely community.', 5.0, 'https://i.pravatar.cc/150?img=49'),
    (3, 'Karan Malhotra', 'The view of Marine Drive from the lounge is unmatched. Great community events every weekend!', 4.9, 'https://i.pravatar.cc/150?img=33'),
    (5, 'Meera Pillai', 'Powai Lake View is exactly as described. Stunning views and very safe environment for girls.', 5.0, 'https://i.pravatar.cc/150?img=44'),
    (8, 'Arjun Mehta', 'Cyber Hub PG is the best I have stayed in. Perfect for IT folks — close to offices, great food.', 4.8, 'https://i.pravatar.cc/150?img=22'),
    (10, 'Sneha Rao', 'Perfect co-living in Koramangala. High speed internet and great work-from-home setup.', 4.8, 'https://i.pravatar.cc/150?img=47'),
    (13, 'Deepak Singh', 'HSR Layout living is the future of PG stays. Netflix lounge, gigabit internet, great community.', 4.9, 'https://i.pravatar.cc/150?img=15'),
    (14, 'Pooja Reddy', 'Hitech City PG is absolutely premium. Organic meals and spotless rooms every single day.', 5.0, 'https://i.pravatar.cc/150?img=54'),
    (17, 'Ravi Kumar', 'Koregaon Park co-living is a vibe. Rooftop cafe is my favourite spot to work from.', 4.9, 'https://i.pravatar.cc/150?img=19');

    -- Seed Initial Favourites
    INSERT OR IGNORE INTO interested_users_properties (user_id, property_id) VALUES (1, 1), (1, 3), (1, 10);
    ";
    $conn->exec($sql);
}
