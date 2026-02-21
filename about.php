<?php 
// Get leader ID from URL parameter
$leaderId = isset($_GET['leader']) ? intval($_GET['leader']) : null;

// Leadership data array
$leaders = [
    1 => [
        'name' => 'Elizabeth Wendot',
        'title' => 'Chairperson',
        'location' => 'Kenya',
        'photo' => 'assets/images/Elizabeth Wendot.png',
        'bio' => 'Elizabeth Wendot, affectionately known as "Mum Lisa," is the heart and soul of Home of Light & Love Foundation with over 20 years of experience in community service and pastoral care.',
        'background' => 'Elizabeth began her journey of service long before the foundation was formally established. As a community leader and woman of faith, she has always been drawn to helping the vulnerable, especially widows and children. Her personal experience with loss and hardship has given her unique insight into the struggles faced by those she serves.',
        'vision' => 'Elizabeth envisions a community where no one feels forgotten or alone. She believes in the power of personal relationships and hands-on support, often visiting beneficiaries in their homes to offer prayer, comfort, and practical assistance.',
        'achievements' => '• Led over 200 community outreach missions<br>• Established feeding programs for vulnerable children<br>• Created support networks for widows in 5 communities<br>• Trained 50+ volunteers in compassionate service',
        'contact' => 'elizabeth@homelightlovefoundation.org'
    ],
    2 => [
        'name' => 'Victor Kogei',
        'title' => 'Co-founder / Coordinator',
        'location' => 'Kenya',
        'photo' => 'assets/images/Victor Kemboi.png',
        'bio' => 'Victor Kemboi brings strategic leadership and operational excellence to the foundation with expertise in project management and community development.',
        'background' => 'Victor grew up in rural Kenya and witnessed firsthand the challenges faced by vulnerable communities. His education in business administration and his passion for social justice led him to co-found the foundation with Elizabeth. He has extensive experience working with international NGOs and local community organizations.',
        'vision' => 'Victor is committed to creating sustainable, scalable solutions to poverty and hopelessness. He believes in empowering local communities to become self-sufficient and is passionate about developing young leaders who can continue the foundation\'s mission for years to come.',
        'achievements' => '• Coordinated 100+ successful outreach programs<br>• Established partnerships with 15+ organizations<br>• Implemented efficient tracking and reporting systems<br>• Trained 30+ community coordinators',
        'contact' => 'victor@homelightlovefoundation.org'
    ],
    3 => [
        'name' => 'Nigel Williams',
        'title' => 'International Support & Partnerships',
        'location' => 'United Kingdom',
        'photo' => 'assets/images/Nigel Williams.png',
        'bio' => 'Nigel Williams provides crucial international connections that enable the foundation to access global resources and expertise in international development.',
        'background' => 'Nigel first connected with the foundation through a mutual friend and was immediately impressed by the work being done on the ground. With over 15 years of experience in international development, he has worked with organizations across Africa, Asia, and Europe. His expertise in fundraising, partnership development, and international relations has been invaluable.',
        'vision' => 'Nigel believes that local solutions need global support to reach their full potential. He is passionate about creating sustainable partnerships that respect local culture while bringing international best practices and resources to support the foundation\'s growth.',
        'achievements' => '• Secured partnerships with 10+ international organizations<br>• Established UK fundraising network<br>• Created international volunteer program<br>• Developed cross-cultural training materials',
        'contact' => 'nigel@homelightlovefoundation.org'
    ]
];

include 'components/header.php'; ?>
<style>body { overflow-x: hidden; }</style>

<?php if ($leaderId && isset($leaders[$leaderId])): ?>
<!-- Hero Banner -->
<section class="relative bg-royal-purple py-16 md:py-24 text-center overflow-hidden">
    <!-- Background Image with Ken Burns Effect -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat animate-ken-burns" style="background-image: url('assets/images/Street_children.png'); background-size: cover;"></div>
        <div class="absolute inset-0 bg-black/40"></div>
    </div>
    
    <div class="container mx-auto relative z-10 px-4">
        <h1 class="text-4xl font-bold text-white"><?php echo htmlspecialchars($leaders[$leaderId]['name']); ?></h1>
        <p class="mt-2 text-lg font-semibold text-white/90"><?php echo htmlspecialchars($leaders[$leaderId]['title']); ?></p>
    </div>
</section>

<!-- Profile Section -->
<section class="bg-purple-50 py-16 px-6 md:px-20">
    <div class="container mx-auto">
        <div class="grid md:grid-cols-3 gap-12">
            <!-- Left: Photo -->
            <div class="col-span-1">
                <div class="bg-gray-200 rounded-xl shadow-lg w-full h-96 flex items-center justify-center overflow-hidden">
                    <div class="w-32 h-32 bg-royal-purple rounded-full flex items-center justify-center">
                        <svg class="w-20 h-20 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                </div>
            </div>
            <!-- Right: Bio & Details -->
            <div class="col-span-2 text-gray-800">
                <h2 class="text-2xl font-semibold text-royal-purple mb-4">Professional Biography</h2>
                <p class="mb-6 leading-relaxed"><?php echo htmlspecialchars($leaders[$leaderId]['bio']); ?></p>
                
                <h3 class="text-xl font-semibold text-royal-purple mt-10 mb-2">Background</h3>
                <p class="mb-6 leading-relaxed"><?php echo htmlspecialchars($leaders[$leaderId]['background']); ?></p>
                
                <h3 class="text-xl font-semibold text-royal-purple mt-10 mb-2">Vision & Mission</h3>
                <p class="mb-6 leading-relaxed"><?php echo htmlspecialchars($leaders[$leaderId]['vision']); ?></p>
                
                <h3 class="text-xl font-semibold text-royal-purple mt-10 mb-2">Contact</h3>
                <p class="text-gray-700 mb-2">Email: <a href="mailto:<?php echo htmlspecialchars($leaders[$leaderId]['contact']); ?>" class="text-royal-purple hover:text-royal-purple/80 hover:underline"><?php echo htmlspecialchars($leaders[$leaderId]['contact']); ?></a></p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-soft-gold text-white py-10 px-5 md:py-12 md:px-6 text-center rounded-xl mt-12 md:mt-16 mx-4 md:mx-20">
    <div class="container mx-auto max-w-5xl">
        <h3 class="text-xl md:text-2xl font-semibold">Need to Connect With Our Leadership?</h3>
        <p class="mt-2 text-sm md:text-base leading-relaxed break-words">
            Get in touch with <?php echo htmlspecialchars($leaders[$leaderId]['name']); ?> or schedule a consultation with our team.
        </p>
        <div class="mt-6 flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3 sm:gap-4">
            <a href="contact.php" class="w-full sm:w-auto text-center bg-white text-royal-purple px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors duration-300">
                Schedule Consultation
            </a>
            <a href="mailto:<?php echo htmlspecialchars($leaders[$leaderId]['contact']); ?>" class="w-full sm:w-auto text-center border border-white px-6 py-3 rounded-lg hover:bg-white hover:text-royal-purple font-semibold transition-colors duration-300">
                Email <?php echo htmlspecialchars($leaders[$leaderId]['name']); ?>
            </a>
        </div>
    </div>
</section>

<!-- Back to Team Section -->
<section class="py-8 px-6 text-center">
    <div class="container mx-auto">
        <a href="about.php" class="text-royal-purple hover:text-soft-gold font-medium transition-colors duration-300">
            &larr; Back to Our Team
        </a>
    </div>
</section>

<?php else: ?>
<!-- Original About Page Content -->
<!-- Page Intro / Hero -->
<section class="relative bg-royal-purple py-16 md:py-24 text-center overflow-hidden">
    <!-- Background Image with Ken Burns Effect -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat animate-ken-burns" style="background-image: url('assets/images/Street_children.png'); background-size: cover;"></div>
        <div class="absolute inset-0 bg-black/40"></div>
    </div>
    
    <div class="container mx-auto relative z-10 px-4">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">About Us</h1>
        <p class="text-lg md:text-xl text-white/90 max-w-3xl mx-auto">
            Restoring hope among vulnerable children, widows, and forgotten members of society.
        </p>
        <p class="mt-4 text-sm text-white/70"><a href="index.php" class="hover:text-soft-gold transition-colors duration-200">Home</a> › About</p>
    </div>
</section>

<!-- Our Story -->
<section class="bg-white py-16 md:py-24">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-royal-purple mb-12">Our Story</h2>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center max-w-6xl mx-auto">
            <div class="order-2 lg:order-1">
                <div class="bg-gray-200 rounded-lg h-96 flex items-center justify-center overflow-hidden">
                    <img src="assets/images/foundation-story.jpeg" alt="Foundation Story - Home of Light & Love Foundation" class="w-full h-full object-cover">
                </div>
            </div>
            <div class="order-1 lg:order-2 space-y-4">
                <p class="text-charcoal leading-relaxed">
                    The work began long before formal registration. It started with Mum Lisa (Elizabeth Wendot) personally visiting widows and street children in her community, sharing food, prayer, and love from her own pocket.
                </p>
                <p class="text-charcoal leading-relaxed">
                    As the need grew, Victor Kemboi joined the efforts in Kenya, bringing coordination and local expertise. From across the world, Nigel Williams provided international support and partnership guidance from the UK.
                </p>
                <p class="text-charcoal leading-relaxed">
                    Together, they made the decision to formalize the work, creating Home of Light & Love Foundation to widen their reach, ensure accountability, and create sustainable impact for those they serve.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision Section -->
<section class="bg-purple-50 py-16 md:py-24">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold text-center text-royal-purple mb-12">Our Mission & Vision</h2>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Mission -->
                <div class="order-2 lg:order-1">
                    <div class="bg-white p-8 rounded-lg shadow-md h-full">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-royal-purple rounded-full flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.293l-3-3a1 1 0 00-1.414 1.414L10.586 9.5H7a1 1 0 100 2h3.586l-1.293 1.293a1 1 0 101.414 1.414l3-3a1 1 0 000-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-royal-purple">Mission</h3>
                        </div>
                        <p class="text-charcoal leading-relaxed text-lg">
                            To restore hope among vulnerable children, widows, and forgotten members of society through love, dignity, and practical support, creating sustainable change in communities across Kenya.
                        </p>
                    </div>
                </div>

                <!-- Vision -->
                <div class="order-1 lg:order-2">
                    <div class="bg-white p-8 rounded-lg shadow-md h-full">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-soft-gold rounded-full flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-royal-purple">Vision</h3>
                        </div>
                        <p class="text-charcoal leading-relaxed text-lg">
                            A world where every person experiences hope, dignity, and the opportunity to thrive in a supportive community that reflects Christ's love and compassion.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Leadership Section -->
<section class="bg-white py-16 md:py-24">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-royal-purple mb-12">Our Leadership</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <?php foreach ($leaders as $id => $leader): ?>
            <div class="bg-white p-6 rounded-lg border border-gray-200 hover:shadow-lg transition-shadow duration-300 cursor-pointer" onclick="window.location.href='about.php?leader=<?php echo $id; ?>'">
                <!-- Full Photo -->
                <div class="w-full h-48 bg-gray-200 rounded-lg mb-4 flex items-center justify-center hover:scale-105 transition-transform duration-300 overflow-hidden">
                    <div class="w-24 h-24 bg-royal-purple rounded-full flex items-center justify-center">
                        <svg class="w-16 h-16 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                </div>
                
                <!-- Content -->
                <div class="text-center">
                    <h3 class="text-xl font-bold text-royal-purple mb-2"><?php echo htmlspecialchars($leader['name']); ?></h3>
                    <div class="w-16 h-0.5 bg-soft-gold mx-auto mb-3"></div>
                    <p class="text-lg text-charcoal mb-2"><?php echo htmlspecialchars($leader['title']); ?></p>
                    <div class="flex items-center justify-center text-gray-600 mb-4">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                        </svg>
                        <span><?php echo htmlspecialchars($leader['location']); ?></span>
                    </div>
                    <p class="text-charcoal mb-4"><?php echo htmlspecialchars($leader['bio']); ?></p>
                    <div class="text-center">
                        <span class="text-royal-purple font-semibold hover:text-royal-purple/80 transition-colors duration-200">
                            View Full Profile →
                        </span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Faith & Values -->
<section class="bg-purple-50 py-16 md:py-24">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-12">
                <div class="w-20 h-20 bg-soft-gold rounded-full flex items-center justify-center mx-auto mb-8">
                    <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h2 class="text-3xl md:text-4xl font-bold text-royal-purple mb-8">Faith & Values</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-8">
                    <div class="bg-white p-6 rounded-lg">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-royal-purple rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-royal-purple mb-3">Christ-Centered Mission</h3>
                                <p class="text-charcoal">Our work is rooted in Christ's love and teachings. We believe every person deserves dignity, compassion, and the opportunity to experience hope.</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-lg">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-soft-gold rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-royal-purple mb-3">Welcoming to All</h3>
                                <p class="text-charcoal">While our foundation is Christ-centered, we welcome everyone who wishes to help restore hope in our communities, regardless of background or belief.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="space-y-8">
                    <div class="bg-white p-6 rounded-lg">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-royal-purple rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-royal-purple mb-3">Commitment to Excellence</h3>
                                <p class="text-charcoal">We are committed to dignity, honesty, and service in all we do. We hold ourselves accountable to those we serve and to our supporters.</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-lg">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-soft-gold rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-royal-purple mb-3">Growing Together</h3>
                                <p class="text-charcoal">We are growing and learning as we serve. We remain humble, open to feedback, and dedicated to continuous improvement in our mission.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="relative py-16 md:py-20 flex items-center justify-center min-h-[400px] overflow-hidden" style="background-image: url('assets/images/women_cleaning.png'); background-size: cover; background-position: center; background-attachment: fixed; background-repeat: no-repeat;">
    <!-- Dark Overlay -->
    <div class="absolute inset-0 bg-black/60"></div>
    
    <div class="container mx-auto px-4 text-center relative z-10">
        <h2 class="text-2xl md:text-3xl font-bold text-white mb-6">Join Us in Restoring Hope</h2>
        <p class="text-white/90 mb-8 max-w-2xl mx-auto">
            Together, we can make a difference in the lives of vulnerable children, widows, and forgotten members of our communities. Your support brings hope where it's needed most.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="donate.php" class="inline-block bg-white text-royal-purple px-8 py-4 rounded-full font-semibold hover:bg-gray-100 transition-colors duration-200">
                Donate Now
            </a>
            <a href="partner.php" class="inline-block border-2 border-white text-white px-8 py-4 rounded-full font-semibold hover:bg-white hover:text-royal-purple transition-all duration-200">
                Partner With Us
            </a>
            <a href="contact.php" class="inline-block bg-orange-500 text-white px-8 py-4 rounded-full font-semibold hover:bg-orange-600 transition-colors duration-200">
                Get Involved
            </a>
        </div>
    </div>
</section>

<?php endif; ?>

<?php include 'components/footer.php'; ?>