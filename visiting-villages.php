<?php include 'components/header.php'; ?>

<!-- Hero Section -->
<section class="relative bg-royal-purple py-16 md:py-24 text-center overflow-hidden">
    <!-- Background Image with Ken Burns Effect -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat animate-ken-burns" 
             style="background-image: url('assets/images/Background_image.jpeg');"></div>
    </div>
    
    <div class="container mx-auto relative z-10 px-4">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Visiting Villages</h1>
        <p class="text-lg md:text-xl text-white/90 max-w-3xl mx-auto">
            Reaching vulnerable families in villages
        </p>
        <p class="mt-4 text-sm text-white/70">Home › What We Do › Visiting Villages</p>
    </div>
</section>

<!-- Main Content -->
<section class="bg-gray-50 py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <!-- Back Button -->
            <div class="mb-8">
                <a href="what-we-do.php" class="inline-flex items-center text-royal-purple hover:text-royal-purple/80 transition-colors duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to What We Do
                </a>
            </div>

            <!-- Main Image -->
            <div class="mb-12">
                <img src="assets/images/foundation-story.jpeg" 
                     alt="Village Outreach Program" 
                     class="w-full h-96 object-cover rounded-xl shadow-lg">
            </div>

            <!-- Program Overview -->
            <div class="bg-white p-8 rounded-xl shadow-lg mb-8">
                <h2 class="text-2xl font-bold text-royal-purple mb-4">Program Overview</h2>
                <p class="text-gray-700 leading-relaxed mb-6">
                    Our Village Outreach program extends our reach to remote and underserved rural communities where access to basic services and support is often limited. We believe that geographical location should not be a barrier to receiving help and hope.
                </p>
                <p class="text-gray-700 leading-relaxed">
                    Through regular village visits, we build trust relationships with community leaders and families, understanding their unique challenges and responding with targeted support. Our approach is community-driven, working alongside local leaders to identify needs and implement sustainable solutions.
                </p>
            </div>

            <!-- Impact Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl shadow-lg text-center">
                    <div class="text-3xl font-bold text-royal-purple mb-2">30+</div>
                    <div class="text-gray-600">Villages Reached</div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-lg text-center">
                    <div class="text-3xl font-bold text-royal-purple mb-2">1,200+</div>
                    <div class="text-gray-600">Families Supported</div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-lg text-center">
                    <div class="text-3xl font-bold text-royal-purple mb-2">15</div>
                    <div class="text-gray-600">Counties Served</div>
                </div>
            </div>

            <!-- Services Provided -->
            <div class="bg-white p-8 rounded-xl shadow-lg mb-8">
                <h3 class="text-xl font-bold text-royal-purple mb-6">Services Provided</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex items-start space-x-3">
                        <div class="w-6 h-6 bg-soft-gold rounded-full flex-shrink-0 mt-1"></div>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-1">Needs Assessment</h4>
                            <p class="text-gray-600 text-sm">Comprehensive evaluation of community needs and resources</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="w-6 h-6 bg-soft-gold rounded-full flex-shrink-0 mt-1"></div>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-1">Emergency Relief</h4>
                            <p class="text-gray-600 text-sm">Rapid response during droughts, floods, and other crises</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="w-6 h-6 bg-soft-gold rounded-full flex-shrink-0 mt-1"></div>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-1">Education Support</h4>
                            <p class="text-gray-600 text-sm">School supplies, uniforms, and educational assistance</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="w-6 h-6 bg-soft-gold rounded-full flex-shrink-0 mt-1"></div>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-1">Health Programs</h4>
                            <p class="text-gray-600 text-sm">Health education, screening, and medical camp coordination</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Community Impact -->
            <div class="bg-amber-50 border border-amber-200 p-8 rounded-xl mb-8">
                <h3 class="text-xl font-bold text-royal-purple mb-4">Community Transformation</h3>
                <p class="text-gray-700 leading-relaxed mb-4">
                    "Before the foundation started visiting our village, many families struggled without hope. Now, our children have school supplies, we receive regular food distributions during difficult times, and most importantly, we know we are not forgotten. The foundation has helped us start a community garden that feeds many families."
                </p>
                <p class="text-amber-800 font-semibold">- Village Elder, Rural Kenya</p>
            </div>

            <!-- How You Can Help -->
            <div class="bg-royal-purple text-white p-8 rounded-xl">
                <h3 class="text-2xl font-bold mb-4">How You Can Help</h3>
                <ul class="space-y-3 mb-6">
                    <li class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-soft-gold" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Sponsor village outreach trips</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-soft-gold" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Donate supplies for village distributions</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-soft-gold" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Support community development projects</span>
                    </li>
                </ul>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="donate.php" class="bg-white text-royal-purple px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors duration-200 text-center">
                        Support Village Outreach
                    </a>
                    <a href="contact.php" class="border-2 border-white text-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:text-royal-purple transition-all duration-200 text-center">
                        Join a Village Trip
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'components/footer.php'; ?>
