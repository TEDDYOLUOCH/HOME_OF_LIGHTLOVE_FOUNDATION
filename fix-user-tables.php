<?php
/**
 * Fix Script: Add role_id column to admin_users table if it doesn't exist
 * This script also ensures the roles table exists with default roles
 * 
 * IMPORTANT: Update the database credentials below to match your server
 */

// Check if we're on localhost or production
if (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false) {
    // Local XAMPP configuration
    $host = "localhost";
    $dbname = "homeoflightlove_db";
    $username = "root";
    $password = "";
} else {
    // Remote server configuration (Production - lightlovefoundation.org)
    $host = "localhost";  // Remote MySQL host (usually localhost for cPanel)
    $dbname = "iwmpchao_homeoflightlove_db";  // Remote database name
    $username = "iwmpchao_lightlove";  // Remote database username
    $password = "!3vx-=wGPWs%";  // Remote database password
}

echo "<h1>Fixing User Tables...</h1>";
echo "<p>Connecting to database: $dbname</p>";

try {
    // Connect to database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if roles table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'roles'");
    $rolesTableExists = $stmt->rowCount() > 0;
    
    if (!$rolesTableExists) {
        echo "<p>Creating roles table...</p>";
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS `roles` (
              `id` int(11) NOT NULL AUTO_INCREMENT,
              `name` varchar(50) NOT NULL,
              `slug` varchar(50) NOT NULL,
              `description` text DEFAULT NULL,
              `permissions` json DEFAULT NULL,
              `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
              `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
              PRIMARY KEY (`id`),
              UNIQUE KEY `idx_slug` (`slug`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
        
        // Insert default roles
        $pdo->exec("
            INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `permissions`) VALUES
            (1, 'Super Admin', 'superadmin', 'Full access to all system features and settings', '{\"all\": true}'),
            (2, 'Admin', 'admin', 'Access to most admin features with some restrictions', '{\"dashboard\": true, \"stories\": true, \"media\": true, \"services\": true, \"contact\": true, \"partners\": true, \"needs\": true, \"donations\": true, \"inkind\": true, \"settings\": true, \"users\": true, \"roles\": false}'),
            (3, 'Editor', 'editor', 'Can manage content like stories and media', '{\"dashboard\": true, \"stories\": true, \"media\": true, \"services\": true}'),
            (4, 'Viewer', 'viewer', 'Read-only access to dashboard and reports', '{\"dashboard\": true}')
        ");
        echo "<p>Roles table created with default roles.</p>";
    } else {
        echo "<p>Roles table already exists.</p>";
    }
    
    // Check if role_id column exists in admin_users
    $stmt = $pdo->query("SHOW COLUMNS FROM admin_users LIKE 'role_id'");
    $roleIdColumnExists = $stmt->rowCount() > 0;
    
    if (!$roleIdColumnExists) {
        echo "<p>Adding role_id column to admin_users table...</p>";
        
        // Add role_id column
        $pdo->exec("ALTER TABLE `admin_users` ADD COLUMN `role_id` int(11) DEFAULT NULL AFTER `role`");
        
        // Update existing users to map to roles
        $pdo->exec("UPDATE `admin_users` SET `role_id` = 1 WHERE `role` = 'superadmin'");
        $pdo->exec("UPDATE `admin_users` SET `role_id` = 2 WHERE `role` = 'admin'");
        
        echo "<p>role_id column added and existing users mapped to roles.</p>";
    } else {
        echo "<p>role_id column already exists in admin_users.</p>";
    }
    
    // Check if user_id column exists in session (for delete prevention)
    if (!isset($_SESSION)) {
        session_start();
    }
    
    echo "<h2 style='color: green;'>Fix completed successfully!</h2>";
    echo "<p>Please refresh the admin panel and try the CRUD operations again.</p>";
    
} catch (PDOException $e) {
    echo "<h2 style='color: red;'>Error: " . $e->getMessage() . "</h2>";
}
?>
