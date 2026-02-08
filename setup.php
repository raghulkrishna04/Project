<?php
echo "<h2>CargoConnect Setup</h2>";

// Create folders
$folders = [
    'assets/css',
    'assets/js',
    'assets/images',
    'assets/uploads',
    'includes',
    'pages',
    'auth',
    'admin'
];

foreach ($folders as $folder) {
    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
        echo "Created folder: $folder<br>";
    }
}

// Create database connection
$conn = new mysqli('localhost', 'root', '');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS cargoconnect";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select database
$conn->select_db('cargoconnect');

// Create tables
$tables = [
    "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        phone VARCHAR(20),
        user_type ENUM('shipper', 'owner', 'driver', 'admin') DEFAULT 'shipper',
        profile_image VARCHAR(255) DEFAULT 'default.jpg',
        status ENUM('active', 'inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "CREATE TABLE IF NOT EXISTS vehicles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        owner_id INT,
        vehicle_type VARCHAR(50),
        capacity DECIMAL(10,2),
        reg_number VARCHAR(20) UNIQUE,
        current_location VARCHAR(255),
        price_per_km DECIMAL(10,2),
        availability ENUM('available', 'booked', 'maintenance') DEFAULT 'available',
        vehicle_image VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (owner_id) REFERENCES users(id)
    )",
    
    "CREATE TABLE IF NOT EXISTS bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        shipper_id INT,
        vehicle_id INT,
        pickup_location VARCHAR(255),
        drop_location VARCHAR(255),
        distance DECIMAL(10,2),
        total_amount DECIMAL(10,2),
        goods_type VARCHAR(50),
        goods_weight DECIMAL(10,2),
        status ENUM('pending', 'confirmed', 'in_transit', 'delivered', 'cancelled') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (shipper_id) REFERENCES users(id),
        FOREIGN KEY (vehicle_id) REFERENCES vehicles(id)
    )",
    
    "CREATE TABLE IF NOT EXISTS payments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        booking_id INT,
        transaction_id VARCHAR(100),
        amount DECIMAL(10,2),
        payment_method VARCHAR(50),
        status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
        payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (booking_id) REFERENCES bookings(id)
    )",
    
    "CREATE TABLE IF NOT EXISTS documents (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        document_type VARCHAR(50),
        file_path VARCHAR(255),
        booking_id INT,
        uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id),
        FOREIGN KEY (booking_id) REFERENCES bookings(id)
    )",
    
    "CREATE TABLE IF NOT EXISTS tracking (
        id INT AUTO_INCREMENT PRIMARY KEY,
        booking_id INT,
        latitude DECIMAL(10,8),
        longitude DECIMAL(11,8),
        timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (booking_id) REFERENCES bookings(id)
    )"
];

foreach ($tables as $table) {
    if ($conn->query($table) === TRUE) {
        echo "Table created successfully<br>";
    } else {
        echo "Error creating table: " . $conn->error . "<br>";
    }
}

// Insert sample data
$sample_users = [
    "INSERT IGNORE INTO users (name, email, password, user_type) VALUES 
    ('Admin User', 'admin@cargoconnect.com', '" . password_hash('admin123', PASSWORD_DEFAULT) . "', 'admin'),
    ('Shipper Demo', 'shipper@demo.com', '" . password_hash('demo123', PASSWORD_DEFAULT) . "', 'shipper'),
    ('Owner Demo', 'owner@demo.com', '" . password_hash('demo123', PASSWORD_DEFAULT) . "', 'owner')"
];

foreach ($sample_users as $user) {
    $conn->query($user);
}

echo "<h3>Setup Completed!</h3>";
echo "<p>Database and tables created successfully.</p>";
echo "<p><a href='index.php'>Go to Homepage</a></p>";

$conn->close();
?>