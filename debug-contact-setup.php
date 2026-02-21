<?php
echo "<h1>Contact Form Setup Diagnostic</h1>";

// Test 1: Check Composer/Autoload
echo "<h2>1. Composer Dependencies</h2>";
if (file_exists('vendor/autoload.php')) {
    echo "✅ vendor/autoload.php exists<br>";
    require_once 'vendor/autoload.php';
    if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
        echo "✅ PHPMailer class is available<br>";
    } else {
        echo "❌ PHPMailer class NOT found<br>";
        echo "🔧 Run: php composer.phar require phpmailer/phpmailer<br>";
    }
} else {
    echo "❌ vendor/autoload.php missing<br>";
    echo "🔧 Run: php composer.phar install<br>";
}

// Test 2: Database Connection
echo "<h2>2. Database Connection</h2>";
try {
    if (file_exists('config/database.php')) {
        require_once 'config/database.php';
        echo "✅ Database config loaded<br>";
        
        if (isset($pdo)) {
            $stmt = $pdo->query("SELECT 1");
            echo "✅ Database connection: SUCCESS<br>";
            
            // Test if contact_messages table exists
            $tableCheck = $pdo->query("SHOW TABLES LIKE 'contact_messages'");
            if ($tableCheck->rowCount() > 0) {
                echo "✅ contact_messages table exists<br>";
            } else {
                echo "❌ contact_messages table missing<br>";
                echo "🔧 Run SQL: database/contact_messages.sql<br>";
            }
        } else {
            echo "❌ Database connection: FAILED - PDO not initialized<br>";
        }
    } else {
        echo "❌ Database config file missing<br>";
    }
} catch (Exception $e) {
    echo "❌ Database connection: FAILED - " . $e->getMessage() . "<br>";
}

// Test 3: Mailer Configuration
echo "<h2>3. Mailer Configuration</h2>";
if (file_exists('config/mailer.php')) {
    echo "✅ Mailer config file exists<br>";
    
    // Check mailer config content
    $mailerContent = file_get_contents('config/mailer.php');
    if (strpos($mailerContent, 'homeoflightlovefoundation@gmail.com') !== false) {
        echo "✅ Email address found in config<br>";
    } else {
        echo "❌ Email address not found in config<br>";
    }
    
    if (strpos($mailerContent, 'rwsmxhpsmxinzpcs') !== false) {
        echo "✅ App password found in config<br>";
    } else {
        echo "❌ App password not found in config<br>";
    }
} else {
    echo "❌ Mailer config file missing<br>";
}

// Test 4: PHP Extensions
echo "<h2>4. PHP Extensions</h2>";
$requiredExtensions = ['pdo', 'pdo_mysql', 'openssl', 'mbstring'];
foreach ($requiredExtensions as $ext) {
    if (extension_loaded($ext)) {
        echo "✅ $ext extension loaded<br>";
    } else {
        echo "❌ $ext extension missing<br>";
    }
}

// Test 5: File Permissions
echo "<h2>5. File Permissions</h2>";
$files = [
    'config/database.php' => 'Database Config',
    'config/mailer.php' => 'Mailer Config',
    'handlers/contact_handler.php' => 'Contact Handler'
];

foreach ($files as $file => $name) {
    if (is_readable($file)) {
        echo "✅ $name: readable<br>";
    } else {
        echo "❌ $name: not readable<br>";
    }
}

// Test 6: Quick Mail Test
echo "<h2>6. Quick Mail Test</h2>";
if (file_exists('vendor/autoload.php') && file_exists('config/mailer.php')) {
    try {
        require_once 'vendor/autoload.php';
        require_once 'config/mailer.php';
        
        echo "🔧 Testing mail configuration...<br>";
        echo "Note: This will attempt to send a test email<br>";
        
        // Test email function
        $testSent = sendContactEmail('homelightlovefoundation@gmail.com', 'Test User', 'test@example.com', 'Test Subject', 'Test message body');
        
        if ($testSent) {
            echo "✅ Test email sent successfully<br>";
        } else {
            echo "❌ Test email failed<br>";
        }
    } catch (Exception $e) {
        echo "❌ Mail test error: " . $e->getMessage() . "<br>";
    }
} else {
    echo "⚠️ Cannot test mail - dependencies missing<br>";
}

echo "<h2>🔧 Quick Fix Commands</h2>";
echo "<pre>";
echo "# Install Composer dependencies:
cd c:/xampp32/htdocs/HOME_OF_LIGHTLOVE_FOUNDATION
php composer.phar install

# Or if composer.phar doesn't exist:
php -r \"file_put_contents('composer.phar', file_get_contents('https://getcomposer.org/download/latest-stable/composer.phar'));\"
php composer.phar install

# Create database table:
mysql -u root -p homeoflightlove_db < database/contact_messages.sql
</pre>";

echo "<p><a href='contact.php'>← Back to Contact Form</a></p>";
?>
