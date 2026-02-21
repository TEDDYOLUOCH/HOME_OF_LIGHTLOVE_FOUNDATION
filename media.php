<?php include 'components/header.php'; ?>

<!-- Page Intro -->
<section class="relative bg-royal-purple py-16 md:py-24 text-center overflow-hidden">
    <!-- Background Image with Ken Burns Effect -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat animate-ken-burns" style="background-image: url('assets/images/WhatsApp Image 2026-02-01 at 14.03.56.jpeg');"></div>
        <div class="absolute inset-0 bg-black/50"></div>
    </div>
    
    <div class="container mx-auto relative z-10 px-4">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Media & Moments</h1>
        <p class="text-lg md:text-xl text-white/90 max-w-3xl mx-auto">
            See the lives touched, meals shared, and hope restored.
        </p>
        <p class="mt-4 text-sm text-white/70">Home › Media</p>
    </div>
</section>

<?php
// Get media from database
$media_items = [];
$db_connected = false;
$db_error = '';

try {
    include 'config/database.php';
    $stmt = $pdo->query("SELECT * FROM media WHERE status = 'active' ORDER BY created_at DESC");
    $media_items = $stmt->fetchAll();
    $db_connected = true;
} catch (Exception $e) {
    // Database not available, use default media items
    $db_connected = false;
    $db_error = $e->getMessage();
    $media_items = [
        ['id' => 1, 'title' => 'Feeding Program', 'description' => 'Sharing warm meals with street children in Kibera', 'type' => 'photo', 'path' => 'assets/images/stories/69946b8d54b72.jpeg', 'category' => 'Feeding', 'status' => 'active'],
        ['id' => 2, 'title' => 'Widow Visit', 'description' => 'Visiting and praying with elderly widows in the community', 'type' => 'photo', 'path' => 'assets/images/stories/69946bc0622d0.jpeg', 'category' => 'Community', 'status' => 'active'],
        ['id' => 3, 'title' => 'Village Outreach', 'description' => 'Distributing food supplies to rural families', 'type' => 'photo', 'path' => 'assets/images/stories/69946c199c56d.jpeg', 'category' => 'Outreach', 'status' => 'active'],
        ['id' => 4, 'title' => 'Children\'s Home', 'description' => 'Partnering with local children\'s homes for education support', 'type' => 'photo', 'path' => 'assets/images/stories/69946d1a61b3f.jpeg', 'category' => 'Education', 'status' => 'active'],
        ['id' => 5, 'title' => 'Volunteer Team', 'description' => 'Our dedicated volunteer team serving together', 'type' => 'photo', 'path' => 'assets/images/stories/69946d5c139b1.jpeg', 'category' => 'Volunteers', 'status' => 'active'],
        ['id' => 6, 'title' => 'Prayer Meeting', 'description' => 'Community prayer and fellowship gathering', 'type' => 'photo', 'path' => 'assets/images/stories/69946d9a7ef36.jpeg', 'category' => 'Spiritual', 'status' => 'active']
    ];
}

// Debug: Show database status (remove in production)
// echo "<!-- DB Connected: " . ($db_connected ? 'YES' : 'NO') . " | Items: " . count($media_items) . " | Error: " . $db_error . " -->";

// Separate media into photos and videos
$photos = array_filter($media_items, function($item) {
    return $item['type'] === 'photo';
});

$videos = array_filter($media_items, function($item) {
    return $item['type'] === 'video';
});
?>

<!-- Photo Gallery Section -->
<?php if (!empty($photos)): ?>
<section class="bg-purple-50 py-16">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-royal-purple mb-12">Photo Gallery</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
            <?php foreach ($photos as $photo): ?>
            <div class="bg-white rounded-lg shadow-md overflow-hidden group">
                <div class="aspect-w-16 aspect-h-12 bg-gray-200 h-64 flex items-center justify-center group-hover:brightness-110 transition-all duration-300">
                    <img src="<?php echo htmlspecialchars($photo['path']); ?>" alt="<?php echo htmlspecialchars($photo['title']); ?>" class="w-full h-full object-cover">
                </div>
                <div class="p-4">
                    <p class="text-charcoal"><?php echo htmlspecialchars($photo['description'] ?? $photo['title']); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php else: ?>
<section class="bg-purple-50 py-16">
    <div class="container mx-auto px-4 text-center">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-2xl shadow-lg p-12">
                <div class="w-24 h-24 bg-soft-gold/20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-soft-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-charcoal mb-4">Photo Gallery Coming Soon</h3>
                <p class="text-gray-600 mb-6">We're currently capturing moments of hope and transformation. New photos from our community programs will be available soon.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="stories.php" class="inline-block bg-royal-purple text-white px-6 py-3 rounded-full font-semibold hover:bg-royal-purple/90 transition-colors duration-200">
                        Read Our Stories
                    </a>
                    <a href="donate.php" class="inline-block border-2 border-royal-purple text-royal-purple px-6 py-3 rounded-full font-semibold hover:bg-royal-purple hover:text-white transition-all duration-200">
                        Support Our Work
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Embedded YouTube Videos Section -->
<?php if (!empty($videos)): ?>
<section class="bg-purple-50 py-16">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-royal-purple mb-4">Watch & Learn</h2>
        <p class="text-lg text-gray-600 max-w-4xl mx-auto mb-8 text-center">
            Reaching villages with light, love, and compassion. No place is too far when love leads. Through outreach and service, we carry hope into communities that may feel forgotten, reminding every heart that they matter. Where there is need, we go. Where there is hardship, we bring encouragement. This is compassion in action — spreading light one village at a time.
        </p>
        <div class="w-24 h-1 bg-soft-gold mx-auto mb-12"></div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 max-w-6xl mx-auto">
            <?php foreach ($videos as $video): ?>
            <div class="space-y-4">
                <div class="relative pb-[56.25%] h-0 overflow-hidden rounded-lg shadow-lg bg-black">
                    <?php 
                    $video_path = $video['path'];
                    // Check if it's a YouTube URL (various formats)
                    if (strpos($video_path, 'youtube.com') !== false || strpos($video_path, 'youtu.be') !== false) {
                        // Convert various YouTube URL formats to embed URL
                        if (strpos($video_path, 'youtube.com/embed') !== false) {
                            // Already embed URL, use as is
                        } elseif (strpos($video_path, 'youtube.com/watch') !== false) {
                            // Convert watch URL to embed
                            preg_match('/v=([^&]+)/', $video_path, $matches);
                            if (!empty($matches[1])) {
                                $video_path = 'https://www.youtube.com/embed/' . $matches[1];
                            }
                        } elseif (strpos($video_path, 'youtu.be') !== false) {
                            // Convert short URL to embed
                            preg_match('/youtu\.be\/([^?]+)/', $video_path, $matches);
                            if (!empty($matches[1])) {
                                $video_path = 'https://www.youtube.com/embed/' . $matches[1];
                            }
                        } else {
                            // Try to extract video ID anyway
                            preg_match('/([a-zA-Z0-9_-]{11})/', $video_path, $matches);
                            if (!empty($matches[1])) {
                                $video_path = 'https://www.youtube.com/embed/' . $matches[1];
                            }
                        }
                    ?>
                    <iframe 
                        src="<?php echo htmlspecialchars($video_path); ?>" 
                        title="<?php echo htmlspecialchars($video['title']); ?>"
                        class="absolute top-0 left-0 w-full h-full border-0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                    </iframe>
                    <?php } else { // Local video file ?>
                    <video controls class="absolute top-0 left-0 w-full h-full">
                        <source src="<?php echo htmlspecialchars($video_path); ?>" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                    <?php } ?>
                </div>
                <p class="text-charcoal text-center">
                    <?php echo htmlspecialchars($video['description'] ?? $video['title']); ?>
                </p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- No Media Available Fallback -->
<?php if (empty($photos) && empty($videos)): ?>
<section class="bg-purple-50 py-16">
    <div class="container mx-auto px-4 text-center">
        <div class="max-w-2xl mx-auto">
            <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl shadow-lg p-12">
                <div class="w-24 h-24 bg-royal-purple/10 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-royal-purple" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-charcoal mb-4">Stay Tuned for Updates</h3>
                <p class="text-gray-600 mb-8">We believe in sharing every moment of hope, love, and transformation. New media content will be uploaded soon as we continue our mission of restoring hope daily.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="what-we-do.php" class="inline-block bg-royal-purple text-white px-6 py-3 rounded-full font-semibold hover:bg-royal-purple/90 transition-colors duration-200">
                        Learn What We Do
                    </a>
                    <a href="contact.php" class="inline-block border-2 border-royal-purple text-royal-purple px-6 py-3 rounded-full font-semibold hover:bg-royal-purple hover:text-white transition-all duration-200">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Sticky Background Banner -->
<section class="sticky-banner relative py-20 md:py-24 flex items-center justify-center min-h-[400px]" style="background-image: url('assets/images/Street_children.png'); background-size: cover; background-position: center; background-attachment: fixed; background-repeat: no-repeat;">
    <!-- No overlay - show image as is -->
    <div class="container mx-auto px-4 text-center relative z-10">
        <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-6">Every Moment Matters</h2>
        <p class="text-lg md:text-xl text-white/90 max-w-2xl mx-auto mb-8">
            See how your support creates lasting change in communities across Kenya.
        </p>
        <a href="donate.php" class="inline-block bg-soft-gold text-white px-8 py-4 rounded-lg font-semibold text-lg hover:scale-105 transition-transform duration-300 shadow-lg">
            Make a Difference
        </a>
    </div>
</section>

<?php include 'components/footer.php'; ?>