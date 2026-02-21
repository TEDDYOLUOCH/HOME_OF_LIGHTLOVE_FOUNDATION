<?php include 'components/header.php'; ?>

<?php
// Get service type from URL parameter
$serviceType = isset($_GET['service']) ? $_GET['service'] : '';

// Service data array
$services = [
    'feeding-street-children' => [
        'title' => 'Feeding Street Children',
        'subtitle' => 'Providing meals to children living on the streets',
        'image' => 'assets/images/Street_children.png',
        'overview' => 'Our Feeding Street Children program addresses immediate hunger needs while providing dignity and care to children living on the streets. We understand that a hot meal can be the first step toward restoring hope and opening doors to further support and intervention.',
        'extended_overview' => 'Each feeding session is conducted with respect and love, ensuring children feel valued and cared for. Our trained volunteers not only provide nutritious meals but also offer emotional support, creating safe spaces where children can experience moments of normalcy and care.',
        'stats' => [
            ['number' => '500+', 'label' => 'Children Fed Monthly'],
            ['number' => '7', 'label' => 'Days Per Week'],
            ['number' => '15+', 'label' => 'Locations Served']
        ],
        'services' => [
            ['title' => 'Daily Hot Meals', 'description' => 'Nutritious, balanced meals prepared with care and served with dignity'],
            ['title' => 'Health Screening', 'description' => 'Basic health checks and referrals to medical facilities when needed'],
            ['title' => 'Emotional Support', 'description' => 'Counseling and a listening ear for children dealing with trauma'],
            ['title' => 'Emergency Relief', 'description' => 'Additional food and supplies during crisis periods']
        ],
        'details' => [
            'Nutritious meals served daily in street locations',
            'Emergency food distribution during crisis periods',
            'Partnerships with local food suppliers and restaurants',
            'Health screening and basic medical care during feeding',
            'Emotional support and counseling for vulnerable children',
            'Connection to long-term support services and shelters'
        ]
    ],
    'supporting-widows' => [
        'title' => 'Supporting Widows',
        'subtitle' => 'Visiting widows with food and support',
        'image' => 'assets/images/women_cleaning.png',
        'overview' => 'Our Supporting Widows program provides comprehensive care and support to widows in vulnerable communities. We understand that widowhood often brings not just emotional loss but also significant practical and financial challenges.',
        'extended_overview' => 'Through regular home visits, we build lasting relationships with widows, offering not just material assistance but the companionship and emotional support that comes from knowing someone cares. Our approach is holistic, addressing spiritual, emotional, and practical needs.',
        'stats' => [
            ['number' => '150+', 'label' => 'Widows Supported'],
            ['number' => '4', 'label' => 'Monthly Visits Per Widow'],
            ['number' => '25+', 'label' => 'Communities Reached']
        ],
        'services' => [
            ['title' => 'Regular Home Visits', 'description' => 'Consistent companionship and emotional support through regular visits'],
            ['title' => 'Food Assistance', 'description' => 'Regular food packages and essential supplies distribution'],
            ['title' => 'Prayer Support', 'description' => 'Spiritual encouragement and prayer partnership'],
            ['title' => 'Skills Training', 'description' => 'Income-generating skills and business training opportunities']
        ],
        'details' => [
            'Regular home visits and companionship',
            'Food assistance and essential supplies distribution',
            'Prayer and spiritual support',
            'Emotional counseling and trauma support',
            'Skills training and income-generating opportunities',
            'Connection to community support networks'
        ]
    ],
    'visiting-villages' => [
        'title' => 'Visiting Villages',
        'subtitle' => 'Reaching vulnerable families in villages',
        'image' => 'assets/images/foundation-story.jpeg',
        'overview' => 'Our Village Outreach program extends our reach to remote and underserved rural communities where access to basic services and support is often limited. We believe that geographical location should not be a barrier to receiving help and hope.',
        'extended_overview' => 'Through regular village visits, we build trust relationships with community leaders and families, understanding their unique challenges and responding with targeted support. Our approach is community-driven, working alongside local leaders to identify needs and implement sustainable solutions.',
        'stats' => [
            ['number' => '30+', 'label' => 'Villages Reached'],
            ['number' => '1,200+', 'label' => 'Families Supported'],
            ['number' => '15', 'label' => 'Counties Served']
        ],
        'services' => [
            ['title' => 'Needs Assessment', 'description' => 'Comprehensive evaluation of community needs and resources'],
            ['title' => 'Emergency Relief', 'description' => 'Rapid response during droughts, floods, and other crises'],
            ['title' => 'Education Support', 'description' => 'School supplies, uniforms, and educational assistance'],
            ['title' => 'Health Programs', 'description' => 'Health education, screening, and medical camp coordination']
        ],
        'details' => [
            'Regular village visits and needs assessment',
            'Emergency relief distribution during crises',
            'Community development project support',
            'Health and hygiene education programs',
            'School supplies and educational support',
            'Connection to government and NGO resources'
        ]
    ],
    'partnering-with-homes' => [
        'title' => 'Partnering with Homes',
        'subtitle' => 'Collaborating with existing children\'s homes',
        'image' => 'assets/images/Existing_Homes.jpeg',
        'overview' => 'Our Partnership with Children\'s Homes program strengthens existing care facilities by providing resources, training, and support. Rather than duplicating efforts, we believe in empowering and enhancing the work of established children\'s homes and care centers.',
        'extended_overview' => 'Through strategic partnerships, we help children\'s homes improve their capacity, quality of care, and sustainability. Our collaborative approach ensures that more children receive comprehensive care while building a stronger network of child welfare organizations across Kenya.',
        'stats' => [
            ['number' => '12', 'label' => 'Partner Homes'],
            ['number' => '800+', 'label' => 'Children Impacted'],
            ['number' => '50+', 'label' => 'Staff Trained']
        ],
        'services' => [
            ['title' => 'Resource Sharing', 'description' => 'Food supplies, educational materials, and essential items'],
            ['title' => 'Staff Training', 'description' => 'Professional development and capacity building programs'],
            ['title' => 'Joint Fundraising', 'description' => 'Collaborative grant applications and fundraising efforts'],
            ['title' => 'Quality Assurance', 'description' => 'Program evaluation and quality improvement support']
        ],
        'details' => [
            'Resource sharing and capacity building',
            'Staff training and development programs',
            'Joint fundraising and grant applications',
            'Volunteer coordination and management',
            'Quality assurance and program evaluation',
            'Advocacy and policy support for children\'s rights'
        ]
    ],
    'prayer-emotional-support' => [
        'title' => 'Prayer & Emotional Support',
        'subtitle' => 'Spiritual and emotional care for those in need',
        'image' => 'assets/images/Background_image.jpeg',
        'overview' => 'We believe prayer, presence, and encouragement are powerful. We walk with people through difficult seasons with compassion. Sometimes the greatest gift we can offer is someone who will listen, pray, and stand with people in their moments of need.',
        'extended_overview' => 'Our spiritual and emotional support programs provide a safe space for individuals to process their experiences, find healing, and discover hope. Through one-on-one counseling, group sessions, and prayer partnerships, we create environments where people can be vulnerable and find the support they need to move forward.',
        'stats' => [
            ['number' => '200+', 'label' => 'People Supported Monthly'],
            ['number' => '50+', 'label' => 'Prayer Partners'],
            ['number' => '10', 'label' => 'Support Groups']
        ],
        'services' => [
            ['title' => 'Personal Prayer', 'description' => 'Individual prayer and spiritual counseling sessions'],
            ['title' => 'Emotional Support', 'description' => 'Trauma counseling and emotional healing programs'],
            ['title' => 'Grief Counseling', 'description' => 'Bereavement support and grief recovery programs'],
            ['title' => 'Community Prayer', 'description' => 'Group prayer meetings and fellowship gatherings']
        ],
        'details' => [
            'Personal prayer and spiritual counseling',
            'Emotional support and trauma counseling',
            'Grief counseling and bereavement support',
            'Family reconciliation and mediation',
            'Spiritual guidance and mentorship',
            'Community prayer meetings and fellowship'
        ]
    ]
];

// Get current service data
$currentService = isset($services[$serviceType]) ? $services[$serviceType] : null;

// If service not found, redirect to what-we-do.php
if (!$currentService) {
    header('Location: what-we-do.php');
    exit;
}
?>

<!-- Hero Section -->
<section class="relative bg-royal-purple py-16 md:py-24 text-center overflow-hidden">
    <!-- Background Image with Ken Burns Effect -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat animate-ken-burns" 
             style="background-image: url('assets/images/Background_image.jpeg');"></div>
    </div>
    
    <div class="container mx-auto relative z-10 px-4">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-6"><?php echo htmlspecialchars($currentService['title']); ?></h1>
        <p class="text-lg md:text-xl text-white/90 max-w-3xl mx-auto">
            <?php echo htmlspecialchars($currentService['subtitle']); ?>
        </p>
        <p class="mt-4 text-sm text-white/70"><a href="index.php" class="hover:text-soft-gold transition-colors duration-200">Home</a> › <a href="what-we-do.php" class="hover:text-soft-gold transition-colors duration-200">What We Do</a> › <?php echo htmlspecialchars($currentService['title']); ?></p>
    </div>
</section>

<!-- Main Content -->
<section class="bg-gray-50 py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <!-- Main Image -->
            <div class="mb-12">
                <img src="<?php echo htmlspecialchars($currentService['image']); ?>" 
                     alt="<?php echo htmlspecialchars($currentService['title']); ?>" 
                     class="w-full rounded-xl shadow-lg transition-all duration-300 hover:shadow-2xl hover:brightness-110 hover:contrast-105 filter brightness-105 contrast-105 saturate-110"
                     style="object-fit: cover; height: auto; max-height: 400px;"
                     loading="lazy">
            </div>

            <!-- Program Overview -->
            <div class="bg-white p-8 rounded-xl shadow-lg mb-8">
                <h2 class="text-2xl font-bold text-royal-purple mb-4">Program Overview</h2>
                <p class="text-gray-700 leading-relaxed mb-6">
                    <?php echo htmlspecialchars($currentService['overview']); ?>
                </p>
                <p class="text-gray-700 leading-relaxed">
                    <?php echo htmlspecialchars($currentService['extended_overview']); ?>
                </p>
            </div>

            <!-- Impact Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <?php foreach ($currentService['stats'] as $stat): ?>
                <div class="bg-white p-6 rounded-xl shadow-lg text-center">
                    <div class="text-3xl font-bold text-royal-purple mb-2"><?php echo htmlspecialchars($stat['number']); ?></div>
                    <div class="text-gray-600"><?php echo htmlspecialchars($stat['label']); ?></div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Services Provided -->
            <div class="bg-white p-8 rounded-xl shadow-lg mb-8">
                <h3 class="text-xl font-bold text-royal-purple mb-6">Services Provided</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?php foreach ($currentService['services'] as $service): ?>
                    <div class="flex items-start space-x-3">
                        <div class="w-6 h-6 bg-soft-gold rounded-full flex-shrink-0 mt-1"></div>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-1"><?php echo htmlspecialchars($service['title']); ?></h4>
                            <p class="text-gray-600 text-sm"><?php echo htmlspecialchars($service['description']); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Program Details -->
            <div class="bg-gray-50 p-6 rounded-lg border border-gray-200 shadow-sm mb-8">
                <h3 class="uppercase text-sm text-gray-500 font-semibold mb-3">Program Details</h3>
                <ul class="list-disc list-inside space-y-2 text-gray-700">
                    <?php foreach ($currentService['details'] as $detail): ?>
                    <li><?php echo htmlspecialchars($detail); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- How You Can Help -->
            <div class="bg-royal-purple text-white p-8 rounded-xl">
                <h3 class="text-2xl font-bold mb-4">How You Can Help</h3>
                <ul class="space-y-3 mb-6">
                    <li class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-soft-gold" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Support our <?php echo strtolower($currentService['title']); ?> program</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-soft-gold" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Volunteer your time and skills</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-soft-gold" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Donate supplies and resources</span>
                    </li>
                </ul>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="donate.php" class="bg-white text-royal-purple px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors duration-200 text-center">
                        Donate Now
                    </a>
                    <a href="contact.php" class="border-2 border-white text-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:text-royal-purple transition-all duration-200 text-center">
                        Get Involved
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Back to All Services Section -->
<section class="bg-white py-8">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center">
            <a href="what-we-do.php" class="inline-flex items-center justify-center w-full sm:w-auto bg-royal-purple text-white px-8 py-4 rounded-lg font-semibold hover:bg-royal-purple/90 transition-colors duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to All We Do
            </a>
        </div>
    </div>
</section>

<?php include 'components/footer.php'; ?>
