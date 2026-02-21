<?php
/**
 * Script to create media table and add video
 * Run this once from browser: http://localhost/HOME_OF_LIGHTLOVE_FOUNDATION/fix-video-paths.php
 */

echo "<h1>Setting Up Media Table</h1>";

try {
    include 'config/database.php';
    
    // Check if media table exists
    $tableExists = $pdo->query("SHOW TABLES LIKE 'media'")->rowCount() > 0;
    
    if (!$tableExists) {
        echo "<p>Creating media table...</p>";
        
        // Create the media table
        $sql = "CREATE TABLE `media` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `title` varchar(150) NOT NULL,
          `description` text DEFAULT NULL,
          `type` enum('photo','video') NOT NULL DEFAULT 'photo',
          `path` varchar(255) NOT NULL,
          `thumbnail` varchar(255) DEFAULT NULL,
          `category` varchar(100) DEFAULT NULL,
          `status` enum('active','inactive') NOT NULL DEFAULT 'active',
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
          PRIMARY KEY (`id`),
          KEY `idx_type` (`type`),
          KEY `idx_category` (`category`),
          KEY `idx_status` (`status`),
          KEY `idx_created_at` (`created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
        
        $pdo->exec($sql);
        echo "<p style='color: green;'>Media table created successfully!</p>";
    } else {
        echo "<p>Media table already exists.</p>";
    }
    
    // Add sample photos
    $photos = [
        ['Feeding Program', 'Sharing warm meals with street children in Kibera', 'assets/images/stories/69946b8d54b72.jpeg', 'Feeding'],
        ['Widow Visit', 'Visiting and praying with elderly widows in the community', 'assets/images/stories/69946bc0622d0.jpeg', 'Community'],
        ['Village Outreach', 'Distributing food supplies to rural families', 'assets/images/stories/69946c199c56d.jpeg', 'Outreach'],
        ['Children\'s Home', 'Partnering with local children\'s homes for education support', 'assets/images/stories/69946d1a61b3f.jpeg', 'Education'],
        ['Volunteer Team', 'Our dedicated volunteer team serving together', 'assets/images/stories/69946d5c139b1.jpeg', 'Volunteers'],
        ['Prayer Meeting', 'Community prayer and fellowship gathering', 'assets/images/stories/69946d9a7ef36.jpeg', 'Spiritual']
    ];
    
    foreach ($photos as $photo) {
        $stmt = $pdo->prepare("INSERT INTO media (title, description, type, path, category, status) VALUES (?, ?, 'photo', ?, ?, 'active')");
        $stmt->execute($photo);
    }
    echo "<p>Added " . count($photos) . " photos.</p>";
    
    // Add the video
    $videoTitle = 'Watch & Learn - Village Outreach';
    $videoDesc = 'Reaching villages with light, love, and compassion. No place is too far when love leads. Through outreach and service, we carry hope into communities that may feel forgotten, reminding every heart that they matter. Where there is need, we go. Where there is hardship, we bring encouragement. This is compassion in action — spreading light one village at a time.';
    $videoPath = 'assets/videos/village-outreach.mp4';
    
    $stmt = $pdo->prepare("INSERT INTO media (title, description, type, path, category, status) VALUES (?, ?, 'video', ?, 'Outreach', 'active')");
    $stmt->execute([$videoTitle, $videoDesc, $videoPath]);
    echo "<p style='color: green; font-weight: bold;'>Added video: " . $videoPath . "</p>";
    
    // Show all media
    $stmt = $pdo->query("SELECT id, title, type, path FROM media WHERE status = 'active' ORDER BY created_at DESC");
    $media = $stmt->fetchAll();
    
    echo "<h2>All Media Items:</h2>";
    echo "<ul>";
    foreach ($media as $item) {
        echo "<li>[{$item['type']}] {$item['title']} - {$item['path']}</li>";
    }
    echo "</ul>";
    
    echo "<p style='color: green; font-weight: bold; font-size: 18px;'>Setup complete! The video should now work on your media page.</p>";
    echo "<p><a href='media.php'>Go to Media Page</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>
