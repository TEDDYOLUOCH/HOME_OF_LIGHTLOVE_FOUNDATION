<?php 
// Database connection for fetching services
$services_db_connected = false;
$services_list = [];

try {
    include 'config/database.php';
    $stmt = $pdo->query("SELECT * FROM services WHERE status = 'active' ORDER BY sort_order ASC");
    $services_list = $stmt->fetchAll();
    $services_db_connected = true;
} catch (Exception $e) {
    $services_db_connected = false;
}

// If no database data, use fallback
if (empty($services_list)) {
    $services_list = [
        ['slug' => 'feeding-street-children', 'title' => 'Feeding Street Children', 'subtitle' => 'Providing meals to children living on the streets', 'description' => 'Our Feeding Street Children program addresses immediate hunger needs while providing dignity and care to children living on the streets.', 'image' => '/assets/images/Street_children.png', 'details_title' => 'Program Details', 'details' => 'Nutritious meals served daily|Emergency food distribution|Partnerships with local food suppliers|Health screening and basic medical care', 'stat1_value' => '500+', 'stat1_label' => 'Children Fed Monthly', 'stat2_value' => '7', 'stat2_label' => 'Days Per Week', 'stat3_value' => '15+', 'stat3_label' => 'Locations Served'],
        ['slug' => 'supporting-widows', 'title' => 'Supporting Widows', 'subtitle' => 'Visiting widows with food and support', 'description' => 'Our Supporting Widows program provides comprehensive care and support to widows in vulnerable communities.', 'image' => '/assets/images/women_cleaning.png', 'details_title' => 'Support Services', 'details' => 'Regular home visits|Food assistance distribution|Prayer and spiritual support|Counseling and trauma support', 'stat1_value' => '150+', 'stat1_label' => 'Widows Supported', 'stat2_value' => '4', 'stat2_label' => 'Monthly Visits', 'stat3_value' => '25+', 'stat3_label' => 'Communities'],
        ['slug' => 'visiting-villages', 'title' => 'Visiting Villages', 'subtitle' => 'Reaching vulnerable families in villages', 'description' => 'Our Village Outreach program extends our reach to remote and underserved rural communities.', 'image' => '/assets/images/foundation-story.jpeg', 'details_title' => 'Outreach Activities', 'details' => 'Village visits and needs assessment|Emergency relief distribution|Community development projects|Health education programs', 'stat1_value' => '30+', 'stat1_label' => 'Villages Reached', 'stat2_value' => '1,200+', 'stat2_label' => 'Families Supported', 'stat3_value' => '15', 'stat3_label' => 'Counties Served'],
        ['slug' => 'partnering-with-homes', 'title' => 'Partnering with Homes', 'subtitle' => 'Collaborating with existing children\'s homes', 'description' => 'Our Partnership with Children\'s Homes program strengthens existing care facilities.', 'image' => '/assets/images/Existing_homes.png', 'details_title' => 'Partnership Services', 'details' => 'Resource sharing and capacity building|Staff training programs|Joint fundraising|Volunteer coordination', 'stat1_value' => '12', 'stat1_label' => 'Partner Homes', 'stat2_value' => '800+', 'stat2_label' => 'Children Impacted', 'stat3_value' => '50+', 'stat3_label' => 'Staff Trained'],
        ['slug' => 'prayer-emotional-support', 'title' => 'Prayer & Emotional Support', 'subtitle' => 'Spiritual and emotional care for those in need', 'description' => 'We believe prayer, presence, and encouragement are powerful.', 'image' => '/assets/images/Background_image.jpeg', 'details_title' => 'Support Services', 'details' => 'Personal prayer and counseling|Emotional support and trauma care|Grief counseling|Family mediation', 'stat1_value' => '200+', 'stat1_label' => 'People Supported Monthly', 'stat2_value' => '50+', 'stat2_label' => 'Prayer Partners', 'stat3_value' => '10', 'stat3_label' => 'Support Groups']
    ];
}

include 'components/header.php'; 
?>

<!-- Main Content -->
<main class="min-h-screen">
    
    <!-- Hero Section (Banner) -->
    <section class="relative bg-royal-purple py-16 md:py-24 text-center overflow-hidden">
        <!-- Background Image with Ken Burns Effect -->
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-no-repeat animate-ken-burns" 
                 style="background-image: url('assets/images/WhatsApp Image 2026-02-01 at 14.03.55.jpeg'); background-size: cover; background-position: center center;"></div>
            <div class="absolute inset-0 bg-black/60"></div>
        </div>
        
        <div class="container mx-auto relative z-10 px-4">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">What We Do</h1>
            <p class="text-lg md:text-xl text-white/90 max-w-3xl mx-auto">
                We serve people in need with practical help and love.
            </p>
            <p class="mt-4 text-sm text-white/70"><a href="index.php" class="hover:text-soft-gold transition-colors duration-200">Home</a> › What We Do</p>
        </div>
    </section>

    <!-- Services Section with Interactive Sidebar -->
    <section class="bg-purple-50 py-16">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8" x-data="{ 
                tab: window.location.hash ? window.location.hash.substring(1) : 'feeding-street-children',
                init() {
                    this.$watch('tab', (value) => {
                        window.location.hash = value;
                    });
                    // Handle direct hash navigation
                    if (window.location.hash) {
                        this.tab = window.location.hash.substring(1);
                    }
                }
            }">
                
                <!-- Sidebar Navigation -->
                <div class="col-span-1">
                    <div class="bg-gray-50 rounded-lg p-6 sticky top-8">
                        <h3 class="text-lg font-bold text-royal-purple mb-4">Our Services</h3>
                        <nav class="space-y-2">
                            <?php foreach ($services_list as $index => $service): ?>
                            <button 
                                @click="tab = '<?php echo htmlspecialchars($service['slug']); ?>'" 
                                :class="{ 'bg-royal-purple/10 border-l-4 border-royal-purple text-royal-purple font-semibold': tab === '<?php echo htmlspecialchars($service['slug']); ?>', 'text-gray-700 hover:bg-gray-100': tab !== '<?php echo htmlspecialchars($service['slug']); ?>' }" 
                                class="w-full text-left px-4 py-3 rounded-r transition-all duration-200 font-medium">
                                <?php echo htmlspecialchars($service['title']); ?>
                            </button>
                            <?php endforeach; ?>
                        </nav>
                    </div>
                </div>

                <!-- Main Content Area - FIXED: All content is now properly inside this div -->
                <div class="col-span-3 space-y-8">
                    <?php foreach ($services_list as $service): 
                        $details = isset($service['details']) ? explode('|', $service['details']) : [];
                        $image_path = $service['image'] ?? '/assets/images/Background_image.jpeg';
                        // Ensure image path starts with /
                        if (strpos($image_path, '/') !== 0) {
                            $image_path = '/' . $image_path;
                        }
                    ?>
                    <!-- <?php echo htmlspecialchars($service['title']); ?> Content -->
                    <div x-show="tab === '<?php echo htmlspecialchars($service['slug']); ?>'" 
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-4"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="space-y-6" 
                         id="<?php echo htmlspecialchars($service['slug']); ?>">
                        
                        <div>
                            <h2 class="text-2xl md:text-3xl font-bold text-royal-purple mb-4">
                                <?php echo htmlspecialchars($service['title']); ?>
                            </h2>
                            <p class="text-lg text-gray-800 font-medium mb-4">
                                <?php echo htmlspecialchars($service['subtitle'] ?? ''); ?>
                            </p>
                            <p class="text-gray-600 text-base leading-relaxed mb-6">
                                <?php echo htmlspecialchars($service['description'] ?? ''); ?>
                            </p>
                        </div>
                        
                        <img src="<?php echo htmlspecialchars($image_path); ?>" 
                             alt="<?php echo htmlspecialchars($service['title']); ?>" 
                             class="w-full rounded-xl shadow-lg transition-all duration-300 hover:shadow-2xl hover:brightness-110 hover:contrast-105 filter brightness-105 contrast-105 saturate-110"
                             style="object-fit: cover; height: auto; max-height: 400px;"
                             loading="lazy">
                        
                        <?php if (!empty($details)): ?>
                        <div class="bg-purple-50 p-6 rounded-lg border border-purple-200 shadow-sm">
                            <h3 class="uppercase text-sm text-purple-600 font-semibold mb-3"><?php echo htmlspecialchars($service['details_title'] ?? 'Details'); ?></h3>
                            <ul class="list-disc list-inside space-y-2 text-gray-700">
                                <?php foreach ($details as $detail): ?>
                                <li><?php echo htmlspecialchars(trim($detail)); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Impact Statistics -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                            <?php if (!empty($service['stat1_value'])): ?>
                            <div class="bg-white p-4 rounded-lg border border-gray-200 text-center">
                                <div class="text-2xl font-bold text-royal-purple mb-1"><?php echo htmlspecialchars($service['stat1_value']); ?></div>
                                <div class="text-sm text-gray-600"><?php echo htmlspecialchars($service['stat1_label']); ?></div>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($service['stat2_value'])): ?>
                            <div class="bg-white p-4 rounded-lg border border-gray-200 text-center">
                                <div class="text-2xl font-bold text-royal-purple mb-1"><?php echo htmlspecialchars($service['stat2_value']); ?></div>
                                <div class="text-sm text-gray-600"><?php echo htmlspecialchars($service['stat2_label']); ?></div>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($service['stat3_value'])): ?>
                            <div class="bg-white p-4 rounded-lg border border-gray-200 text-center">
                                <div class="text-2xl font-bold text-royal-purple mb-1"><?php echo htmlspecialchars($service['stat3_value']); ?></div>
                                <div class="text-sm text-gray-600"><?php echo htmlspecialchars($service['stat3_label']); ?></div>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Learn More Button -->
                        <div class="text-center mt-6">
                            <a href="service-detail.php?service=<?php echo htmlspecialchars($service['slug']); ?>" class="inline-flex items-center bg-soft-gold text-charcoal px-6 py-3 rounded-lg font-semibold hover:bg-soft-gold/90 transition-colors duration-200">
                                Learn More
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div> <!-- End of col-span-3 -->
            </div> <!-- End of grid -->
        </div>
    </section>

    <!-- Sticky Background Banner -->
    <section class="sticky-banner relative py-20 md:py-24 flex items-center justify-center min-h-[400px]" style="background-image: url('assets/images/Existing_homes.png'); background-size: cover; background-position: center; background-attachment: fixed; background-repeat: no-repeat;">
        <div class="container mx-auto px-4 text-center relative z-10">
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-6">Together, We Can Make a Difference</h2>
            <p class="text-lg md:text-xl text-white/90 max-w-2xl mx-auto mb-8">
                Join us in serving vulnerable communities across Kenya.
            </p>
            <a href="donate.php" class="inline-block bg-soft-gold text-white px-8 py-4 rounded-lg font-semibold text-lg hover:scale-105 transition-transform duration-300 shadow-lg">
                Get Involved Today
            </a>
        </div>
    </section>

</main>

<?php include 'components/footer.php'; ?>