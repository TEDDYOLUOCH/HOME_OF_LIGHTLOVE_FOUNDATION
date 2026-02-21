<?php 
// Fetch stories from database for the home page
$home_stories = [];
$db_connected_home = false;

try {
    include 'config/database.php';
    $stmt = $pdo->query("SELECT * FROM stories WHERE is_featured = 1 ORDER BY id DESC LIMIT 3");
    $home_stories = $stmt->fetchAll();
    $db_connected_home = true;
    $pdo = null;
} catch (Exception $e) {
    // Database not available, use empty array
    $home_stories = [];
}

include 'components/header.php'; ?>
<style>body { overflow-x: hidden; }</style>

<!-- Carousel CSS Styles -->
<style>
    /* Carousel Slide Styles */
    .carousel-slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.8s ease-in-out, visibility 0.8s;
    }
    
    .carousel-slide.active {
        opacity: 1;
        visibility: visible;
    }
    
    .carousel-slide.active .slide-title {
        animation: slideInLeft 1s ease-out forwards;
    }
    
    .carousel-slide.active .slide-description {
        animation: slideInRight 1s ease-out 0.3s forwards;
    }
    
    .carousel-slide.active .slide-buttons {
        animation: fadeInUp 1s ease-out 0.6s forwards;
    }
    
    .carousel-slide.active .slide-subtitle {
        animation: fadeIn 1s ease-out 0.2s forwards;
    }
    
    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-50px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(50px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    .slide-title {
        opacity: 0;
    }
    
    .slide-description {
        opacity: 0;
    }
    
    .slide-buttons {
        opacity: 0;
    }
    
    .slide-subtitle {
        opacity: 0;
    }
    
    .carousel-arrow {
        opacity: 0.7;
    }
    
    .carousel-arrow:hover {
        opacity: 1;
    }
    
    /* Ken Burns effect for carousel slides */
    @keyframes kenBurnsSlide1 {
        0% { transform: scale(1); }
        100% { transform: scale(1.1); }
    }
    
    @keyframes kenBurnsSlide2 {
        0% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    
    .carousel-slide.active:nth-child(1),
    .carousel-slide.active:nth-child(3) {
        animation: kenBurnsSlide1 8s ease-out forwards;
    }
    
    .carousel-slide.active:nth-child(2),
    .carousel-slide.active:nth-child(4) {
        animation: kenBurnsSlide2 8s ease-out forwards;
    }
    
    @media (max-width: 768px) {
        .carousel-arrow {
            display: none;
        }
        .slide-title {
            font-size: 2rem !important;
        }
        .slide-description {
            font-size: 1rem !important;
        }
    }
</style>

<!-- Hero Section with Carousel -->
<section class="relative overflow-hidden" style="min-height: 700px; background-color: #F3E8FF; overflow-x: hidden;">
    <!-- Carousel Background -->
    <div class="carousel-container absolute inset-0">
        <!-- Carousel Slides -->
        <div class="carousel-slides absolute inset-0">
            <!-- Slide 1: General Welcome -->
            <div class="carousel-slide active" style="background-image: url('assets/images/Background_image.jpeg'); background-size: cover; background-position: center; background-repeat: no-repeat;">
                <div class="slide-content absolute inset-0 flex items-center" style="background: rgba(0,0,0,0.5);">
                    <div class="container mx-auto px-4 md:px-12 lg:px-20">
                        <div class="max-w-2xl">
                            <p class="slide-subtitle text-soft-gold font-semibold text-sm md:text-base mb-4 tracking-widest uppercase">Welcome to Home of Light & Love</p>
                            <h1 class="slide-title text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight">Restoring Hope Daily</h1>
                            <p class="slide-description text-lg md:text-xl text-white/90 mb-8 leading-relaxed">
                                Restoring hope among vulnerable children, widows, and forgotten members of society through love, dignity, and practical support.
                            </p>
                            <p class="text-white/70 text-sm mb-8 italic">We are here to support you every step of the way</p>
                            <div class="slide-buttons flex flex-wrap gap-4">
                                <a href="donate.php" class="inline-flex items-center bg-orange-500 text-white px-8 py-4 rounded-none font-semibold hover:bg-orange-600 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2">
                                    Donate Now
                                </a>
                                <a href="about.php" class="inline-flex items-center bg-transparent border-2 border-white text-white px-8 py-4 rounded-none font-semibold hover:bg-white hover:text-royal-purple transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2">
                                    Discover More
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Slide 2: Feeding Street Children -->
            <div class="carousel-slide" style="background-image: url('assets/images/women_cleaning.png'); background-size: cover; background-position: center; background-repeat: no-repeat;">
                <div class="slide-content absolute inset-0 flex items-center" style="background: rgba(0,0,0,0.5);">
                    <div class="container mx-auto px-4 md:px-12 lg:px-20">
                        <div class="max-w-2xl">
                            <p class="slide-subtitle text-soft-gold font-semibold text-sm md:text-base mb-4 tracking-widest uppercase">Supporting Widows</p>
                            <h1 class="slide-title text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight">Empowering Widows</h1>
                            <p class="slide-description text-lg md:text-xl text-white/90 mb-8 leading-relaxed">
                                Providing comprehensive care and support to widows in vulnerable communities.
                            </p>
                            <p class="text-white/70 text-sm mb-8 italic">We are here to support you every step of the way</p>
                            <div class="slide-buttons flex flex-wrap gap-4">
                                <a href="donate.php#support" class="inline-flex items-center bg-orange-500 text-white px-8 py-4 rounded-none font-semibold hover:bg-orange-600 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2">
                                    Support a Widow
                                </a>
                                <a href="supporting-widows.php" class="inline-flex items-center bg-transparent border-2 border-white text-white px-8 py-4 rounded-none font-semibold hover:bg-white hover:text-royal-purple transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2">
                                    Discover More
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Slide 3: Visiting Villages -->
            <div class="carousel-slide" style="background-image: url('assets/images/foundation-story.jpeg'); background-size: cover; background-position: center; background-repeat: no-repeat;">
                <div class="slide-content absolute inset-0 flex items-center" style="background: rgba(0,0,0,0.5);">
                    <div class="container mx-auto px-4 md:px-12 lg:px-20">
                        <div class="max-w-2xl">
                            <p class="slide-subtitle text-soft-gold font-semibold text-sm md:text-base mb-4 tracking-widest uppercase">Visiting Villages</p>
                            <h1 class="slide-title text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight">Reaching Rural Communities</h1>
                            <p class="slide-description text-lg md:text-xl text-white/90 mb-8 leading-relaxed">
                                Bringing hope and essential resources to vulnerable families in rural villages across Kenya.
                            </p>
                            <p class="text-white/70 text-sm mb-8 italic">We are here to support you every step of the way</p>
                            <div class="slide-buttons flex flex-wrap gap-4">
                                <a href="donate.php#villages" class="inline-flex items-center bg-orange-500 text-white px-8 py-4 rounded-none font-semibold hover:bg-orange-600 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2">
                                    Support Villages
                                </a>
                                <a href="visiting-villages.php" class="inline-flex items-center bg-transparent border-2 border-white text-white px-8 py-4 rounded-none font-semibold hover:bg-white hover:text-royal-purple transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2">
                                    Discover More
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Slide 4: Partnering with Homes -->
            <div class="carousel-slide" style="background-image: url('assets/images/Street_child.png'); background-size: cover; background-position: center; background-repeat: no-repeat;">
                <div class="slide-content absolute inset-0 flex items-center" style="background: rgba(0,0,0,0.5);">
                    <div class="container mx-auto px-4 md:px-12 lg:px-20">
                        <div class="max-w-2xl">
                            <p class="slide-subtitle text-soft-gold font-semibold text-sm md:text-base mb-4 tracking-widest uppercase">Partnering with Homes</p>
                            <h1 class="slide-title text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight">Expanding Our Reach</h1>
                            <p class="slide-description text-lg md:text-xl text-white/90 mb-8 leading-relaxed">
                                Collaborating with existing children's homes to expand our impact and help more children in need.
                            </p>
                            <p class="text-white/70 text-sm mb-8 italic">We are here to support you every step of the way</p>
                            <div class="slide-buttons flex flex-wrap gap-4">
                                <a href="partner.php" class="inline-flex items-center bg-orange-500 text-white px-8 py-4 rounded-none font-semibold hover:bg-orange-600 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2">
                                    Become a Partner
                                </a>
                                <a href="partnering-with-homes.php" class="inline-flex items-center bg-transparent border-2 border-white text-white px-8 py-4 rounded-none font-semibold hover:bg-white hover:text-royal-purple transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2">
                                    Discover More
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Slide 5: Prayer & Emotional Support -->
            <div class="carousel-slide" style="background-image: url('assets/images/WhatsApp Image 2026-02-19 at 12.55.09.jpeg'); background-size: cover; background-position: center; background-repeat: no-repeat;">
                <div class="slide-content absolute inset-0 flex items-center" style="background: rgba(0,0,0,0.5);">
                    <div class="container mx-auto px-4 md:px-12 lg:px-20">
                        <div class="max-w-2xl">
                            <p class="slide-subtitle text-soft-gold font-semibold text-sm md:text-base mb-4 tracking-widest uppercase">Prayer & Emotional Support</p>
                            <h1 class="slide-title text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight">Healing Hearts</h1>
                            <p class="slide-description text-lg md:text-xl text-white/90 mb-8 leading-relaxed">
                                Providing spiritual and emotional care for those in need. Your support brings comfort and hope.
                            </p>
                            <p class="text-white/70 text-sm mb-8 italic">We are here to support you every step of the way</p>
                            <div class="slide-buttons flex flex-wrap gap-4">
                                <a href="donate.php#prayer" class="inline-flex items-center bg-orange-500 text-white px-8 py-4 rounded-none font-semibold hover:bg-orange-600 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2">
                                    Support This Mission
                                </a>
                                <a href="contact.php" class="inline-flex items-center bg-transparent border-2 border-white text-white px-8 py-4 rounded-none font-semibold hover:bg-white hover:text-royal-purple transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2">
                                    Contact Us
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Slide 6: Food Distribution -->
            <div class="carousel-slide" style="background-image: url('assets/images/WhatsApp Image 2026-02-19 at 12.56.03.jpeg'); background-size: cover; background-position: center; background-repeat: no-repeat;">
                <div class="slide-content absolute inset-0 flex items-center" style="background: rgba(0,0,0,0.5);">
                    <div class="container mx-auto px-4 md:px-12 lg:px-20">
                        <div class="max-w-2xl">
                            <p class="slide-subtitle text-soft-gold font-semibold text-sm md:text-base mb-4 tracking-widest uppercase">Food Distribution</p>
                            <h1 class="slide-title text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight">Nourishing Communities</h1>
                            <p class="slide-description text-lg md:text-xl text-white/90 mb-8 leading-relaxed">
                                Distributing nutritious meals to families in need. Join us in fighting hunger in our communities.
                            </p>
                            <p class="text-white/70 text-sm mb-8 italic">We are here to support you every step of the way</p>
                            <div class="slide-buttons flex flex-wrap gap-4">
                                <a href="donate.php#food" class="inline-flex items-center bg-orange-500 text-white px-8 py-4 rounded-none font-semibold hover:bg-orange-600 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2">
                                    Donate Food
                                </a>
                                <a href="feeding-street-children.php" class="inline-flex items-center bg-transparent border-2 border-white text-white px-8 py-4 rounded-none font-semibold hover:bg-white hover:text-royal-purple transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2">
                                    Learn More
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Slide 7: Education Support -->
            <div class="carousel-slide" style="background-image: url('assets/images/WhatsApp Image 2026-02-19 at 12.59.44.jpeg'); background-size: cover; background-position: center; background-repeat: no-repeat;">
                <div class="slide-content absolute inset-0 flex items-center" style="background: rgba(0,0,0,0.5);">
                    <div class="container mx-auto px-4 md:px-12 lg:px-20">
                        <div class="max-w-2xl">
                            <p class="slide-subtitle text-soft-gold font-semibold text-sm md:text-base mb-4 tracking-widest uppercase">Education Support</p>
                            <h1 class="slide-title text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight">Building Futures Through Education</h1>
                            <p class="slide-description text-lg md:text-xl text-white/90 mb-8 leading-relaxed">
                                Providing school supplies and educational support to children who dream of a better tomorrow.
                            </p>
                            <p class="text-white/70 text-sm mb-8 italic">We are here to support you every step of the way</p>
                            <div class="slide-buttons flex flex-wrap gap-4">
                                <a href="donate.php#education" class="inline-flex items-center bg-orange-500 text-white px-8 py-4 rounded-none font-semibold hover:bg-orange-600 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2">
                                    Support Education
                                </a>
                                <a href="about.php" class="inline-flex items-center bg-transparent border-2 border-white text-white px-8 py-4 rounded-none font-semibold hover:bg-white hover:text-royal-purple transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2">
                                    Learn More
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Slide 8: Healthcare Support -->
            <div class="carousel-slide" style="background-image: url('assets/images/WhatsApp Image 2026-02-19 at 13.14.37.jpeg'); background-size: cover; background-position: center; background-repeat: no-repeat;">
                <div class="slide-content absolute inset-0 flex items-center" style="background: rgba(0,0,0,0.5);">
                    <div class="container mx-auto px-4 md:px-12 lg:px-20">
                        <div class="max-w-2xl">
                            <p class="slide-subtitle text-soft-gold font-semibold text-sm md:text-base mb-4 tracking-widest uppercase">Healthcare Support</p>
                            <h1 class="slide-title text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight">Healthcare for All</h1>
                            <p class="slide-description text-lg md:text-xl text-white/90 mb-8 leading-relaxed">
                                Partnering with healthcare providers to ensure medical care reaches those who need it most.
                            </p>
                            <p class="text-white/70 text-sm mb-8 italic">We are here to support you every step of the way</p>
                            <div class="slide-buttons flex flex-wrap gap-4">
                                <a href="donate.php#healthcare" class="inline-flex items-center bg-orange-500 text-white px-8 py-4 rounded-none font-semibold hover:bg-orange-600 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2">
                                    Support Healthcare
                                </a>
                                <a href="contact.php" class="inline-flex items-center bg-transparent border-2 border-white text-white px-8 py-4 rounded-none font-semibold hover:bg-white hover:text-royal-purple transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2">
                                    Contact Us
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Slide 9: Emergency Relief -->
            <div class="carousel-slide" style="background-image: url('assets/images/WhatsApp Image 2026-02-19 at 13.14.40.jpeg'); background-size: cover; background-position: center; background-repeat: no-repeat;">
                <div class="slide-content absolute inset-0 flex items-center" style="background: rgba(0,0,0,0.5);">
                    <div class="container mx-auto px-4 md:px-12 lg:px-20">
                        <div class="max-w-2xl">
                            <p class="slide-subtitle text-soft-gold font-semibold text-sm md:text-base mb-4 tracking-widest uppercase">Emergency Relief</p>
                            <h1 class="slide-title text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight">Responding in Times of Crisis</h1>
                            <p class="slide-description text-lg md:text-xl text-white/90 mb-8 leading-relaxed">
                                Providing immediate assistance during emergencies. Your generosity saves lives.
                            </p>
                            <p class="text-white/70 text-sm mb-8 italic">We are here to support you every step of the way</p>
                            <div class="slide-buttons flex flex-wrap gap-4">
                                <a href="donate.php#emergency" class="inline-flex items-center bg-orange-500 text-white px-8 py-4 rounded-none font-semibold hover:bg-orange-600 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2">
                                    Support Relief Efforts
                                </a>
                                <a href="contact.php" class="inline-flex items-center bg-transparent border-2 border-white text-white px-8 py-4 rounded-none font-semibold hover:bg-white hover:text-royal-purple transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2">
                                    Learn More
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Slide 10: Volunteer -->
            <div class="carousel-slide" style="background-image: url('assets/images/WhatsApp Image 2026-02-19 at 13.14.43.jpeg'); background-size: cover; background-position: center; background-repeat: no-repeat;">
                <div class="slide-content absolute inset-0 flex items-center" style="background: rgba(0,0,0,0.5);">
                    <div class="container mx-auto px-4 md:px-12 lg:px-20">
                        <div class="max-w-2xl">
                            <p class="slide-subtitle text-soft-gold font-semibold text-sm md:text-base mb-4 tracking-widest uppercase">Get Involved</p>
                            <h1 class="slide-title text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight">Become a Volunteer</h1>
                            <p class="slide-description text-lg md:text-xl text-white/90 mb-8 leading-relaxed">
                                Join our team of dedicated volunteers and make a difference in someone's life today.
                            </p>
                            <p class="text-white/70 text-sm mb-8 italic">We are here to support you every step of the way</p>
                            <div class="slide-buttons flex flex-wrap gap-4">
                                <a href="contact.php" class="inline-flex items-center bg-orange-500 text-white px-8 py-4 rounded-none font-semibold hover:bg-orange-600 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2">
                                    Sign Up
                                </a>
                                <a href="about.php" class="inline-flex items-center bg-transparent border-2 border-white text-white px-8 py-4 rounded-none font-semibold hover:bg-white hover:text-royal-purple transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2">
                                    Learn More
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Carousel Navigation Dots -->
    <div class="carousel-dots absolute bottom-8 left-1/2 transform -translate-x-1/2 z-20 flex gap-3">
        <button class="carousel-dot active w-3 h-3 rounded-full bg-orange-500 transition-all duration-300 focus:outline-none" data-slide="0" aria-label="Go to slide 1"></button>
        <button class="carousel-dot w-3 h-3 rounded-full bg-white/60 hover:bg-orange-500 transition-all duration-300 focus:outline-none" data-slide="1" aria-label="Go to slide 2"></button>
        <button class="carousel-dot w-3 h-3 rounded-full bg-white/60 hover:bg-orange-500 transition-all duration-300 focus:outline-none" data-slide="2" aria-label="Go to slide 3"></button>
        <button class="carousel-dot w-3 h-3 rounded-full bg-white/60 hover:bg-orange-500 transition-all duration-300 focus:outline-none" data-slide="3" aria-label="Go to slide 4"></button>
        <button class="carousel-dot w-3 h-3 rounded-full bg-white/60 hover:bg-orange-500 transition-all duration-300 focus:outline-none" data-slide="4" aria-label="Go to slide 5"></button>
        <button class="carousel-dot w-3 h-3 rounded-full bg-white/60 hover:bg-orange-500 transition-all duration-300 focus:outline-none" data-slide="5" aria-label="Go to slide 6"></button>
        <button class="carousel-dot w-3 h-3 rounded-full bg-white/60 hover:bg-orange-500 transition-all duration-300 focus:outline-none" data-slide="6" aria-label="Go to slide 7"></button>
        <button class="carousel-dot w-3 h-3 rounded-full bg-white/60 hover:bg-orange-500 transition-all duration-300 focus:outline-none" data-slide="7" aria-label="Go to slide 8"></button>
        <button class="carousel-dot w-3 h-3 rounded-full bg-white/60 hover:bg-orange-500 transition-all duration-300 focus:outline-none" data-slide="8" aria-label="Go to slide 9"></button>
        <button class="carousel-dot w-3 h-3 rounded-full bg-white/60 hover:bg-orange-500 transition-all duration-300 focus:outline-none" data-slide="9" aria-label="Go to slide 10"></button>
    </div>
    
    <!-- Carousel Arrows -->
    <button class="carousel-arrow carousel-prev absolute left-4 top-1/2 -translate-y-1/2 z-20 w-12 h-12 rounded-none bg-black/30 hover:bg-black/60 flex items-center justify-center transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-orange-400" aria-label="Previous slide">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
    </button>
    <button class="carousel-arrow carousel-next absolute right-4 top-1/2 -translate-y-1/2 z-20 w-12 h-12 rounded-none bg-black/30 hover:bg-black/60 flex items-center justify-center transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-orange-400" aria-label="Next slide">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
    </button>
</section>

<!-- What We Do Summary Section -->
<section class="py-16 md:py-24 overflow-hidden" style="background-color: #F3E8FF;">
    <div class="container mx-auto px-4">
        <!-- Section Header -->
        <div class="text-center mb-12">
            <span class="inline-block text-soft-gold font-semibold text-sm tracking-wider uppercase mb-3">Making a Difference</span>
            <h2 class="text-3xl md:text-4xl font-bold text-royal-purple mb-4">What We Do</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">We are dedicated to transforming lives through comprehensive programs that address hunger, poverty, and vulnerable communities.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="services-grid">
            <!-- Service Card 1: Feeding Street Children -->
            <a href="service-detail.php?service=feeding-street-children" class="block group service-card bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="relative h-48 overflow-hidden">
                    <img src="assets/images/Street_children.png" alt="Feeding Street Children" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 w-14 h-14 bg-orange-500 rounded-full flex items-center justify-center">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 9H9a2 2 0 00-2 2v1a2 2 0 002 2v2m-2 2h6a2 2 0 002-2v-1a2 2 0 00-2-2h-2m-2-2V7a2 2 0 012-2h2a2 2 0 012 2v6m-6 0H7m4 0h4"></path>
                        </svg>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-royal-purple mb-3 group-hover:text-orange-500 transition-colors duration-200">Feeding Street Children</h3>
                    <p class="text-gray-600 mb-4 text-left">Providing nutritious meals to children on the streets, ensuring no child goes hungry.</p>
                    <span class="inline-flex items-center text-orange-500 font-semibold group-hover:text-royal-purple transition-colors duration-200">
                        Learn More
                        <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </span>
                </div>
            </a>
            
            <!-- Service Card 2: Supporting Widows -->
            <a href="service-detail.php?service=supporting-widows" class="block group service-card bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="relative h-48 overflow-hidden">
                    <img src="assets/images/women_cleaning.png" alt="Supporting Widows" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 w-14 h-14 bg-orange-500 rounded-full flex items-center justify-center">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-royal-purple mb-3 group-hover:text-orange-500 transition-colors duration-200">Supporting Widows</h3>
                    <p class="text-gray-600 mb-4 text-left">Visiting widows with food, essential supplies, and emotional support.</p>
                    <span class="inline-flex items-center text-orange-500 font-semibold group-hover:text-royal-purple transition-colors duration-200">
                        Learn More
                        <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </span>
                </div>
            </a>
            
            <!-- Service Card 3: Visiting Villages -->
            <a href="service-detail.php?service=visiting-villages" class="block group service-card bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="relative h-48 overflow-hidden">
                    <img src="assets/images/foundation-story.jpeg" alt="Visiting Villages" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 w-14 h-14 bg-orange-500 rounded-full flex items-center justify-center">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-royal-purple mb-3 group-hover:text-orange-500 transition-colors duration-200">Visiting Villages</h3>
                    <p class="text-gray-600 mb-4 text-left">Reaching vulnerable families in rural villages with essential support and resources.</p>
                    <span class="inline-flex items-center text-orange-500 font-semibold group-hover:text-royal-purple transition-colors duration-200">
                        Learn More
                        <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </span>
                </div>
            </a>
            
            <!-- Hidden services -->
            <a href="service-detail.php?service=partnering-with-homes" class="block group service-card hidden bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1" style="display: none;">
                <div class="relative h-48 overflow-hidden">
                    <img src="assets/images/Existing_Homes.jpeg" alt="Partnering with Homes" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 w-14 h-14 bg-blue-600 rounded-full flex items-center justify-center">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-royal-purple mb-3 group-hover:text-soft-gold transition-colors duration-200">Partnering with Homes</h3>
                    <p class="text-gray-600 mb-4 text-left">Collaborating with existing children's homes to expand our reach and impact.</p>
                    <span class="inline-flex items-center text-soft-gold font-semibold group-hover:text-royal-purple transition-colors duration-200">
                        Learn More
                        <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </span>
                </div>
            </a>
            
            <a href="service-detail.php?service=prayer-emotional-support" class="block group service-card hidden bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1" style="display: none;">
                <div class="relative h-48 overflow-hidden">
                    <img src="assets/images/Background_image.jpeg" alt="Prayer & Emotional Support" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 w-14 h-14 bg-pink-500 rounded-full flex items-center justify-center">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-royal-purple mb-3 group-hover:text-soft-gold transition-colors duration-200">Prayer & Emotional Support</h3>
                    <p class="text-gray-600 mb-4 text-left">Providing spiritual and emotional care for those in need.</p>
                    <span class="inline-flex items-center text-soft-gold font-semibold group-hover:text-royal-purple transition-colors duration-200">
                        Learn More
                        <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </span>
                </div>
            </a>
        </div>
        
        <div class="text-center mt-12">
            <button onclick="loadMoreServices()" id="load-more-btn" class="inline-flex items-center bg-royal-purple text-white px-8 py-3 rounded-lg font-semibold hover:bg-royal-purple/90 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-royal-purple focus:ring-offset-2 shadow-md hover:shadow-lg">
                <span>Load More</span>
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
        </div>
    </div>
</section>

<script>
function loadMoreServices() {
    const hiddenCards = document.querySelectorAll('.service-card.hidden');
    hiddenCards.forEach(card => {
        card.style.display = 'block';
        card.classList.remove('hidden');
    });
    document.getElementById('load-more-btn').style.display = 'none';
}
</script>

<!-- Sticky Background Image Section -->
<section class="sticky-banner relative py-20 md:py-32 flex items-center justify-center min-h-[400px] overflow-hidden" style="background-image: url('assets/images/foundation-story.jpeg'); background-size: cover; background-position: center; background-attachment: fixed; background-repeat: no-repeat;">
    <!-- Content -->
    <div class="container mx-auto px-4 text-center relative z-10">
        <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-12 drop-shadow-lg">Our Impact in Numbers</h2>
        
        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">
            <div class="bg-white/10 backdrop-blur-sm rounded-lg p-6 border border-white/20">
                <div class="text-4xl md:text-5xl font-bold text-soft-gold mb-2">150+</div>
                <div class="text-white text-lg font-semibold">Widows Supported</div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-lg p-6 border border-white/20">
                <div class="text-4xl md:text-5xl font-bold text-soft-gold mb-2">500+</div>
                <div class="text-white text-lg font-semibold">Children Reached Out</div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-lg p-6 border border-white/20">
                <div class="text-4xl md:text-5xl font-bold text-soft-gold mb-2">150+</div>
                <div class="text-white text-lg font-semibold">Vulnerable Members Served</div>
            </div>
        </div>
    </div>
</section>

<!-- Recent Impact Preview -->
<section class="py-16 md:py-24 overflow-hidden" style="background-color: #F3E8FF;">
    <div class="container mx-auto px-4">
        <!-- Section Header -->
        <div class="text-center mb-12">
            <span class="inline-block text-soft-gold font-semibold text-sm tracking-wider uppercase mb-3">Our Impact</span>
            <h2 class="text-3xl md:text-4xl font-bold text-royal-purple mb-4">Hope Restored Recently</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">See the stories of lives transformed through your generous support.</p>
        </div>
        <?php if (!empty($home_stories)): ?>
        <div class="grid grid-cols-1 md:grid-cols-<?php echo min(count($home_stories), 3); ?> gap-8 max-w-5xl mx-auto">
            <?php foreach ($home_stories as $story): ?>
            <div class="bg-gray-50 rounded-xl overflow-hidden hover:shadow-xl transition-all duration-300 group">
                <?php if (!empty($story['image'])): ?>
                <div class="relative h-48 overflow-hidden">
                    <img src="<?php echo htmlspecialchars($story['image']); ?>" alt="<?php echo htmlspecialchars($story['title']); ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                </div>
                <?php endif; ?>
                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-500 mb-3">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                        </svg>
                        <span><?php echo htmlspecialchars($story['date'] ?? date('F j, Y', strtotime($story['created_at']))); ?></span>
                        <?php if (!empty($story['location'])): ?>
                        <span class="mx-2">•</span>
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                        </svg>
                        <span><?php echo htmlspecialchars($story['location']); ?></span>
                        <?php endif; ?>
                    </div>
                    <h3 class="text-lg font-semibold text-charcoal mb-2 group-hover:text-royal-purple transition-colors duration-200"><?php echo htmlspecialchars($story['title']); ?></h3>
                    <p class="text-gray-600 mb-4 line-clamp-3"><?php echo htmlspecialchars($story['content'] ?? ''); ?></p>
                    <a href="stories.php?story=<?php echo $story['id']; ?>" class="inline-flex items-center text-royal-purple hover:text-soft-gold font-medium transition-colors duration-200">
                        Read More 
                        <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center text-gray-500 py-8 bg-gray-50 rounded-xl max-w-2xl mx-auto">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
            </svg>
            <p class="text-lg">No stories yet. Check back soon for updates on our impact.</p>
        </div>
        <?php endif; ?>
        <div class="text-center mt-10">
            <a href="stories.php" class="inline-flex items-center bg-royal-purple text-white px-8 py-3 rounded-lg font-semibold hover:bg-royal-purple/90 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-royal-purple focus:ring-offset-2 shadow-md hover:shadow-lg">
                <span>View All Stories</span>
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- Our Partners Section -->
<section class="py-16 md:py-20 overflow-hidden" style="background-color: white;">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <span class="inline-block text-soft-gold font-semibold text-sm tracking-wider uppercase mb-3">Our Partners</span>
            <h2 class="text-3xl md:text-4xl font-bold text-royal-purple mb-4">Working Together for Change</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">We are proud to collaborate with organizations that share our vision of restoring hope in communities.</p>
        </div>
        
        <div class="flex flex-wrap justify-center items-center gap-8 md:gap-16">
            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 w-64 text-center">
                <div class="h-24 flex items-center justify-center mb-4">
                    <img src="assets/images/bloom hospital logo.jpeg" alt="Bloom Hospital Logo" class="max-h-20 object-contain">
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 w-64 text-center">
                <div class="h-24 flex items-center justify-center mb-4">
                    <img src="assets/images/logo terbanacle.jpeg" alt="Tabernacle of Widows Logo" class="max-h-20 object-contain">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Strip -->
<section class="relative py-16 md:py-20 flex items-center justify-center min-h-[500px] overflow-hidden" style="background-image: url('assets/images/women_cleaning.png'); background-size: cover; background-position: center; background-attachment: fixed; background-repeat: no-repeat;">
    <!-- Decorative elements -->
    <div class="absolute top-0 left-0 w-64 h-64 bg-white/5 rounded-full -translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-white/5 rounded-full translate-x-1/3 translate-y-1/3"></div>
    
    <div class="container mx-auto px-4 text-center relative z-10">
        <span class="inline-block text-soft-gold font-semibold text-sm tracking-wider uppercase mb-4">Join Our Mission</span>
        <h2 class="text-2xl md:text-4xl font-bold text-white mb-6">Every small act of kindness restores hope.</h2>
        <p class="text-white/80 max-w-xl mx-auto mb-8">Your generosity can make a lasting difference. Join us in lifting others up and creating positive change in our communities.</p>
        
        <div class="flex flex-wrap justify-center gap-4">
            <a href="donate.php" class="inline-flex items-center bg-orange-500 text-white px-8 py-4 rounded-lg font-semibold hover:bg-orange-600 hover:shadow-xl transform hover:scale-105 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2 focus:ring-offset-royal-purple">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                </svg>
                Help Today
            </a>
            <a href="contact.php" class="inline-flex items-center bg-transparent border-2 border-white text-white px-8 py-4 rounded-lg font-semibold hover:bg-white hover:text-royal-purple transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-royal-purple">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                Contact Us
            </a>
        </div>
    </div>
</section>

<!-- Carousel JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.carousel-slide');
    const dots = document.querySelectorAll('.carousel-dot');
    const prevBtn = document.querySelector('.carousel-prev');
    const nextBtn = document.querySelector('.carousel-next');
    let currentSlide = 0;
    let slideInterval;
    const intervalTime = 5000; // 5 seconds

    function showSlide(index) {
        // Remove active class from all slides and dots
        slides.forEach(slide => {
            slide.classList.remove('active');
            // Reset animations by removing and re-adding elements
            const title = slide.querySelector('.slide-title');
            const desc = slide.querySelector('.slide-description');
            const buttons = slide.querySelector('.slide-buttons');
            const subtitle = slide.querySelector('.slide-subtitle');
            if(title) title.style.animation = 'none';
            if(desc) desc.style.animation = 'none';
            if(buttons) buttons.style.animation = 'none';
            if(subtitle) subtitle.style.animation = 'none';
        });
        dots.forEach(dot => {
            dot.classList.remove('active');
            dot.classList.add('bg-white/60');
            dot.classList.remove('bg-soft-gold');
        });

        // Add active class to current slide and dot
        slides[index].classList.add('active');
        dots[index].classList.add('active');
        dots[index].classList.remove('bg-white/60');
        dots[index].classList.add('bg-soft-gold');
        
        // Trigger animations after a small delay to allow CSS to recognize the class change
        setTimeout(() => {
            const activeSlide = slides[index];
            const title = activeSlide.querySelector('.slide-title');
            const desc = activeSlide.querySelector('.slide-description');
            const buttons = activeSlide.querySelector('.slide-buttons');
            const subtitle = activeSlide.querySelector('.slide-subtitle');
            if(title) title.style.animation = '';
            if(desc) desc.style.animation = '';
            if(buttons) buttons.style.animation = '';
            if(subtitle) subtitle.style.animation = '';
        }, 50);
    }

    function nextSlide() {
        currentSlide = (currentSlide + 1) % slides.length;
        showSlide(currentSlide);
    }

    function prevSlide() {
        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
        showSlide(currentSlide);
    }

    function startSlideInterval() {
        slideInterval = setInterval(nextSlide, intervalTime);
    }

    function stopSlideInterval() {
        clearInterval(slideInterval);
    }

    // Dot click navigation
    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            currentSlide = index;
            showSlide(currentSlide);
            stopSlideInterval();
            startSlideInterval();
        });
    });

    // Arrow navigation
    nextBtn.addEventListener('click', () => {
        nextSlide();
        stopSlideInterval();
        startSlideInterval();
    });

    prevBtn.addEventListener('click', () => {
        prevSlide();
        stopSlideInterval();
        startSlideInterval();
    });

    // Pause on hover
    const carouselContainer = document.querySelector('.carousel-container');
    carouselContainer.addEventListener('mouseenter', stopSlideInterval);
    carouselContainer.addEventListener('mouseleave', startSlideInterval);

    // Initialize
    showSlide(0);
    startSlideInterval();
});
</script>

<?php include 'components/footer.php'; ?>
