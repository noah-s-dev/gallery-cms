<?php
// Gallery CMS Installation Script

echo "<h1>Gallery CMS Installation</h1>";

// Database configuration
$host = 'localhost';
$dbname = 'gallery_cms';
$username = 'root';
$password = '';

try {
    // Create database connection without specifying database
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p>✓ Connected to MySQL server</p>";
    
    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
    echo "<p>✓ Database '$dbname' created/verified</p>";
    
    // Select the database
    $pdo->exec("USE `$dbname`");
    
    // Create tables
    $tables = [
        "CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            email VARCHAR(100),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            last_login TIMESTAMP NULL
        )",
        
        "CREATE TABLE IF NOT EXISTS images (
            id INT AUTO_INCREMENT PRIMARY KEY,
            filename VARCHAR(255) NOT NULL,
            original_name VARCHAR(255) NOT NULL,
            caption TEXT,
            file_size INT NOT NULL,
            mime_type VARCHAR(50) NOT NULL,
            width INT,
            height INT,
            uploaded_by INT,
            upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            is_active BOOLEAN DEFAULT TRUE,
            FOREIGN KEY (uploaded_by) REFERENCES admins(id) ON DELETE SET NULL
        )",
        
        "CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS image_categories (
            image_id INT,
            category_id INT,
            PRIMARY KEY (image_id, category_id),
            FOREIGN KEY (image_id) REFERENCES images(id) ON DELETE CASCADE,
            FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
        )"
    ];
    
    foreach ($tables as $sql) {
        $pdo->exec($sql);
    }
    echo "<p>✓ All tables created successfully</p>";
    
    // Insert default admin user
    $adminPassword = password_hash('admin123', PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("INSERT IGNORE INTO admins (username, password, email) VALUES (?, ?, ?)");
    $stmt->execute(['admin', $adminPassword, 'admin@gallery.com']);
    echo "<p>✓ Default admin user created (username: admin, password: admin123)</p>";
    
    // Create indexes
    $indexes = [
        "CREATE INDEX IF NOT EXISTS idx_images_upload_date ON images(upload_date)",
        "CREATE INDEX IF NOT EXISTS idx_images_active ON images(is_active)",
        "CREATE INDEX IF NOT EXISTS idx_admins_username ON admins(username)"
    ];
    
    foreach ($indexes as $sql) {
        $pdo->exec($sql);
    }
    echo "<p>✓ Database indexes created</p>";
    
    // Create uploads directory if it doesn't exist
    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
        echo "<p>✓ Uploads directory created</p>";
    } else {
        echo "<p>✓ Uploads directory already exists</p>";
    }
    
    echo "<h2>Installation Complete!</h2>";
    echo "<p>Your Gallery CMS is now ready to use.</p>";
    echo "<p><a href='index.php'>Go to Gallery</a> | <a href='admin/login.php'>Admin Login</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?> 