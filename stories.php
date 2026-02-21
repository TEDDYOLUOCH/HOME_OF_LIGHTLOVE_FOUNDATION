<?php 
// Prevent browser caching
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

// Initialize database connection
$pdo = null;
$stories = [];

try {
    include 'config/database.php';
    
    // Get story ID from URL parameter
    $storyId = isset($_GET['story']) ? intval($_GET['story']) : null;
    
    // Get stories from database
    $stmt = $pdo->query("SELECT * FROM stories WHERE is_featured = 1 ORDER BY id DESC");
    $stories = $stmt->fetchAll();
    // Reindex array for easier access
    $stories_array = [];
    foreach ($stories as $story) {
        $stories_array[$story['id']] = $story;
    }
    $stories = $stories_array;
} catch (Exception $e) {
    // If database fails, use fallback stories
    $storyId = isset($_GET['story']) ? intval($_GET['story']) : null;
    $stories = [
        1 => [
            'title' => 'Visiting Widows in Kibera',
            'date' => 'January 20, 2026',
            'location' => 'Kibera, Nairobi',
            'image' => 'assets/images/foundation-story.jpeg',
            'content' => 'On this day, we visited three widows in Kibera and shared food, prayer, and fellowship.',
            'impact' => '3 widows supported with food and fellowship',
            'full_story' => 'Our team arrived in Kibera early in the morning, carrying food packages and supplies. We first visited Mama Mary, a 72-year-old widow who has been living alone for over a decade. Her eyes lit up when she saw us, and she shared stories of her youth while we listened attentively over cups of tea. Next, we visited Mama Grace, who has been struggling with health issues. We prayed with her and provided her with nutritious food that would help her recovery. Finally, we spent time with Mama Esther, who cares for her three grandchildren. The children were thrilled to receive school supplies, and Mama Esther was grateful for the support in raising them. Each visit ended with prayers and promises to return soon.'
        ],
        2 => [
            'title' => 'Feeding Street Children in Mathare',
            'date' => 'January 18, 2026',
            'location' => 'Mathare, Nairobi',
            'image' => 'assets/images/foundation-story.jpeg',
            'content' => 'We served hot meals to 45 street children and provided them with clean drinking water.',
            'impact' => '45 children fed with hot meals and clean water',
            'full_story' => 'The Mathare outreach was one of our most impactful days this month. Our team arrived with pots of hot ugali, beans, and vegetables. The children gathered quickly, their faces showing both hunger and hope. We served each child individually, taking time to learn their names and listen to their stories. Many shared dreams of going back to school, while others simply wanted a safe place to sleep. After the meal, we distributed clean water bottles and spent time playing games with the children. The laughter and joy that filled the air was a testament to the power of simple acts of kindness.'
        ],
        3 => [
            'title' => 'Rural Village Food Distribution',
            'date' => 'January 15, 2026',
            'location' => 'Rural Kenya',
            'image' => 'assets/images/foundation-story.jpeg',
            'content' => 'Our team visited a remote village and distributed food packages to 12 vulnerable families.',
            'impact' => '12 families received food packages in remote village',
            'full_story' => 'The journey to the remote village took us three hours over rough terrain. When we arrived, the entire community came out to welcome us. Many families had not received outside help in months due to their remote location. We distributed food packages containing maize flour, beans, cooking oil, and salt to 12 families identified by the local chief as most vulnerable. Each family also received soap and other hygiene items. The village elder expressed gratitude on behalf of the community, saying our visit gave them hope that they had not been forgotten.'
        ],
        4 => [
            'title' => 'Educational Supplies for Children',
            'date' => 'January 12, 2026',
            'location' => 'Children Home',
            'image' => 'assets/images/foundation-story.jpeg',
            'content' => 'We partnered with a local children home to provide educational supplies for 30 children.',
            'impact' => '30 children received educational supplies',
            'full_story' => 'Education is the key to breaking the cycle of poverty, and this partnership was close to our hearts. We arrived at the children home with boxes filled with textbooks, exercise books, pens, pencils, and backpacks. The children excitement was contagious as they carefully selected their supplies. Many of these children had never owned new school supplies before. The home director told us that this support would enable the children to focus better on their studies without worrying about lacking basic materials. We promised to return with more supplies and to offer tutoring support.'
        ],
        5 => [
            'title' => 'Community Clothing Distribution',
            'date' => 'January 10, 2026',
            'location' => 'Kawangware, Nairobi',
            'image' => 'assets/images/foundation-story.jpeg',
            'content' => 'A group of volunteers joined us to distribute clothing to families in need.',
            'impact' => '50+ families received clothing donations',
            'full_story' => 'This was truly a community effort. Over 20 volunteers showed up early to help sort and organize clothing donations that had been collected over the past month. We set up distribution points in Kawangware, and families came throughout the day to select items they needed. Children excitedly picked out school uniforms, while adults found work clothes and warm clothing for the cold season. What made this special was seeing neighbors helping neighbors choose items and sizes. The volunteers did not just distribute clothes - they offered prayers, encouragement, and friendship to everyone who came.'
        ],
        6 => [
            'title' => 'Elderly Support and Prayer',
            'date' => 'January 8, 2026',
            'location' => 'Eastlands, Nairobi',
            'image' => 'assets/images/foundation-story.jpeg',
            'content' => 'We spent time praying with elderly community members and offering emotional support.',
            'impact' => '15 elderly members received spiritual and emotional support',
            'full_story' => 'Many elderly people in Eastlands live alone, isolated from their families and community. Our team spent the day visiting 15 elderly members, bringing not just food supplies but also companionship and prayer. We sat with each person, listening to their life stories and concerns. We prayed for healing, comfort, and peace. Several elderly members told us they had not had visitors in months, and our presence meant more to them than the food supplies we brought. We promised to make these visits a regular part of our ministry.'
        ]
    ];
}

// Legacy support - use summary if content is empty
foreach ($stories as $id => $story) {
    if (empty($story['content']) && !empty($story['summary'])) {
        $stories[$id]['content'] = $story['summary'];
    }
    if (empty($story['full_story'])) {
        $stories[$id]['full_story'] = $story['content'] ?? '';
    }
}

include 'components/header.php'; ?>

<?php if ($storyId && isset($stories[$storyId])): ?>
<!-- Single Story View -->
<section class="relative bg-royal-purple py-12 md:py-24 text-center overflow-hidden -mt-16 md:mt-0">
    <!-- Background Image with Ken Burns Effect -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat animate-ken-burns" style="background-image: url('assets/images/Existing_homes.png'); background-size: cover;"></div>
        <div class="absolute inset-0 bg-black/40"></div>
    </div>
    
    <div class="container mx-auto relative z-10 px-4">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-6"><?php echo htmlspecialchars($stories[$storyId]['title']); ?></h1>
        <p class="text-lg md:text-xl text-white/90 max-w-3xl mx-auto">
            <?php echo htmlspecialchars($stories[$storyId]['impact']); ?>
        </p>
        <p class="mt-4 text-sm text-white/70"><a href="index.php" class="hover:text-soft-gold transition-colors duration-200">Home</a> › <a href="stories.php" class="hover:text-soft-gold transition-colors duration-200">Stories</a> › <?php echo htmlspecialchars($stories[$storyId]['title']); ?></p>
    </div>
</section>

<!-- Story Content -->
<section class="bg-gray-50 py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <!-- Back Button -->
            <div class="mb-8">
                <a href="stories.php" class="inline-flex items-center text-royal-purple hover:text-royal-purple/80 transition-colors duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to All Stories
                </a>
            </div>

            <!-- Story Header -->
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-royal-purple mb-4"><?php echo htmlspecialchars($stories[$storyId]['title']); ?></h2>
                <div class="flex items-center justify-center text-gray-600 mb-6">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                    </svg>
                    <span><?php echo htmlspecialchars($stories[$storyId]['date']); ?></span>
                    <span class="mx-3">•</span>
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                    </svg>
                    <span><?php echo htmlspecialchars($stories[$storyId]['location']); ?></span>
                </div>
                <div class="w-20 h-1 bg-soft-gold mx-auto"></div>
            </div>

            <!-- Story Image -->
            <div class="mb-8">
                <img src="<?php echo htmlspecialchars($stories[$storyId]['image']); ?>" 
                     alt="<?php echo htmlspecialchars($stories[$storyId]['title']); ?>" 
                     class="w-full h-96 object-cover rounded-lg shadow-lg">
            </div>

            <!-- Story Content -->
            <div class="prose prose-lg max-w-none">
                <div class="bg-purple-50 p-6 rounded-lg mb-8">
                    <h3 class="text-xl font-semibold text-royal-purple mb-3">Story Summary</h3>
                    <p class="text-charcoal mb-4"><?php echo htmlspecialchars($stories[$storyId]['content']); ?></p>
                    <p class="text-soft-gold italic font-semibold"><?php echo htmlspecialchars($stories[$storyId]['impact']); ?></p>
                </div>

                <div class="mb-8">
                    <h3 class="text-xl font-semibold text-royal-purple mb-4">The Full Story</h3>
                    <div class="text-charcoal leading-relaxed"><?php echo $stories[$storyId]['full_story']; ?></div>
                </div>

                <!-- Impact Stats -->
                <div class="bg-royal-purple text-white p-6 rounded-lg text-center">
                    <h3 class="text-xl font-semibold mb-2">Impact Made</h3>
                    <p class="text-2xl font-bold"><?php echo htmlspecialchars($stories[$storyId]['impact']); ?></p>
                </div>
            </div>

            <!-- Share and Action Buttons -->
            <div class="mt-12 flex flex-col sm:flex-row gap-4 justify-center">
                <button onclick="shareStory()" class="bg-soft-gold text-royal-purple px-6 py-3 rounded-full font-semibold hover:bg-soft-gold/90 transition-colors duration-200">
                    Share This Story
                </button>
                <a href="donate.php" class="bg-royal-purple text-white px-6 py-3 rounded-full font-semibold hover:bg-royal-purple/90 transition-colors duration-200">
                    Support More Stories
                </a>
            </div>
        </div>
    </div>
</section>

<script>
function shareStory() {
    if (navigator.share) {
        navigator.share({
            title: '<?php echo htmlspecialchars($stories[$storyId]['title']); ?>',
            text: '<?php echo htmlspecialchars($stories[$storyId]['content']); ?>',
            url: window.location.href
        });
    } else {
        // Fallback - copy to clipboard
        navigator.clipboard.writeText(window.location.href);
        alert('Story link copied to clipboard!');
    }
}
</script>

<?php else: ?>
<!-- Original Stories Grid View -->
<!-- Page Intro -->
<section class="relative bg-royal-purple py-12 md:py-16 lg:py-24 text-center overflow-hidden -mt-16 md:mt-0">
    <!-- Background Image with Ken Burns Effect -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat animate-ken-burns" 
             style="background-image: url('assets/images/Existing_homes.png'); background-size: cover;"></div>
        <div class="absolute inset-0 bg-black/40"></div>
    </div>
    
    <div class="container mx-auto relative z-10 px-4">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Stories & Impact</h1>
        <p class="text-lg md:text-xl text-white/90 max-w-3xl mx-auto">
            Real stories of hope restored in communities across Kenya.
        </p>
        <p class="mt-4 text-sm text-white/70"><a href="index.php" class="hover:text-soft-gold transition-colors duration-200">Home</a> › Stories</p>
    </div>
</section>

<!-- Story Cards Grid -->
<?php if (!empty($stories)): ?>
<section class="bg-purple-50 py-16">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
            
            <?php foreach ($stories as $id => $story): ?>
            <!-- Story Card <?php echo $id; ?> -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow duration-300 cursor-pointer" onclick="window.location.href='stories.php?story=<?php echo $id; ?>'">
                <div class="flex items-center text-sm text-gray-600 mb-3">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                    </svg>
                    <span><?php echo htmlspecialchars($story['date']); ?></span>
                    <span class="mx-2">•</span>
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                    </svg>
                    <span><?php echo htmlspecialchars($story['location']); ?></span>
                </div>
                <div class="mb-4">
                    <img src="<?php echo htmlspecialchars($story['image']) . '?t=' . time(); ?> 
                         alt="<?php echo htmlspecialchars($story['title']); ?>" 
                         class="w-full h-48 object-cover rounded-lg">
                </div>
                <h3 class="text-lg font-semibold text-royal-purple mb-2"><?php echo htmlspecialchars($story['title']); ?></h3>
                <p class="text-charcoal mb-4">
                    <?php echo htmlspecialchars($story['content']); ?>
                </p>
                <p class="text-soft-gold italic"><?php echo htmlspecialchars($story['impact']); ?></p>
                <div class="mt-4 text-center">
                    <span class="text-royal-purple font-semibold hover:text-royal-purple/80 transition-colors duration-200">
                        Read Full Story →
                    </span>
                </div>
            </div>
            <?php endforeach; ?>

        </div>

        <!-- Load More Button -->
        <div class="text-center mt-12">
            <button id="loadMoreBtn" class="bg-royal-purple text-white px-8 py-3 rounded-full font-semibold hover:bg-royal-purple/90 transition-colors duration-200">
                Load More Stories
            </button>
        </div>
    </div>
</section>
<?php else: ?>
<!-- No Stories Available Fallback -->
<section class="bg-purple-50 py-16">
    <div class="container mx-auto px-4 text-center">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-2xl shadow-lg p-12">
                <div class="w-24 h-24 bg-soft-gold/20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-soft-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-charcoal mb-4">Stories Coming Soon</h3>
                <p class="text-gray-600 mb-6">We're currently documenting stories of hope, transformation, and impact from our community programs. New stories will be available soon.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="what-we-do.php" class="inline-block bg-royal-purple text-white px-6 py-3 rounded-full font-semibold hover:bg-royal-purple/90 transition-colors duration-200">
                        Learn What We Do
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    let storiesLoaded = 6;
    
    loadMoreBtn.addEventListener('click', function() {
        // Simulate loading more stories
        this.textContent = 'Loading...';
        this.disabled = true;
        
        setTimeout(() => {
            // In a real implementation, this would load more stories from the server
            // For now, we'll just show a message
            this.textContent = 'All Stories Loaded';
            this.classList.add('bg-gray-400', 'cursor-not-allowed');
            this.classList.remove('bg-royal-purple', 'hover:bg-royal-purple/90');
        }, 1000);
    });
});
</script>

<!-- Sticky Background Banner -->
<section class="sticky-banner relative py-12 md:py-24 flex items-center justify-center min-h-[300px] md:min-h-[400px]" style="background-image: url('assets/images/women_cleaning.png'); background-size: cover; background-position: center; background-attachment: fixed; background-repeat: no-repeat;">
    <!-- No overlay - show image as is -->
    <div class="container mx-auto px-4 text-center relative z-10">
        <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-6">Share in the Joy of Giving</h2>
        <p class="text-lg md:text-xl text-white/90 max-w-2xl mx-auto mb-8">
            Every story of impact starts with someone like you making a difference.
        </p>
        <a href="donate.php" class="inline-block bg-soft-gold text-white px-8 py-4 rounded-lg font-semibold text-lg hover:scale-105 transition-transform duration-300 shadow-lg">
            Be Part of the Story
        </a>
    </div>
</section>

<?php endif; ?>

<?php include 'components/footer.php'; ?>