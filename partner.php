<?php 
// Handle form submission
$formSubmitted = false;
$formError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['partner_submit'])) {
    // Connect to database
    try {
        include 'config/database.php';
        
        // Insert partner request
        $stmt = $pdo->prepare("INSERT INTO partner_requests (name, type, email, phone, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['name'] ?? '',
            $_POST['type'] ?? 'individual',
            $_POST['contact'] ?? '',
            $_POST['phone'] ?? '',
            $_POST['message'] ?? ''
        ]);
        
        $formSubmitted = true;
        $pdo = null;
    } catch (Exception $e) {
        $formError = 'Unable to submit your request. Please try again or contact us directly.';
    }
}

include 'components/header.php'; ?>

<!-- Page Intro -->
<section class="relative bg-royal-purple py-16 md:py-24 text-center overflow-hidden">
    <!-- Background Image with Ken Burns Effect -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat animate-ken-burns" style="background-image: url('assets/images/Background_image.jpeg');"></div>
    </div>
    
    <div class="container mx-auto relative z-10 px-4">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Partner With Us</h1>
        <p class="text-lg md:text-xl text-white/90 max-w-3xl mx-auto">
            Individuals, churches, and campus groups are invited to walk with us.
        </p>
        <p class="mt-4 text-sm text-white/70">Home › Partner</p>
    </div>
</section>

<!-- How You Can Get Involved -->
<section class="bg-gray-50 py-16">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-royal-purple mb-12">How You Can Get Involved</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 max-w-6xl mx-auto">
            
            <!-- Card 1: Host an Outreach -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:bg-royal-purple/5 transition-all duration-200 group">
                <div class="w-16 h-16 bg-soft-gold rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-200">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-royal-purple mb-3 text-center">Host an Outreach</h3>
                <p class="text-charcoal text-center">
                    Organize a community event with us and impact lives directly.
                </p>
            </div>

            <!-- Card 2: Visit With Us -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:bg-royal-purple/5 transition-all duration-200 group">
                <div class="w-16 h-16 bg-soft-gold rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-200">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-royal-purple mb-3 text-center">Visit With Us</h3>
                <p class="text-charcoal text-center">
                    Join our team for a day of service and prayer.
                </p>
            </div>

            <!-- Card 3: Support Regularly -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:bg-royal-purple/5 transition-all duration-200 group">
                <div class="w-16 h-16 bg-soft-gold rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-200">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-royal-purple mb-3 text-center">Support Regularly</h3>
                <p class="text-charcoal text-center">
                    Become a monthly supporter to help sustain our mission.
                </p>
            </div>

            <!-- Card 4: Volunteer Skills -->
            <div class="bg-white rounded-lg shadow-md p-6 hover:bg-royal-purple/5 transition-all duration-200 group">
                <div class="w-16 h-16 bg-soft-gold rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-200">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                        <path d="M2 13.692V16a2 2 0 002 2h12a2 2 0 002-2v-2.308A24.974 24.974 0 0110 15c-2.796 0-5.487-.46-8-1.308z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-royal-purple mb-3 text-center">Volunteer Skills</h3>
                <p class="text-charcoal text-center">
                    Offer your talents, whether teaching, organizing, or creative support.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- Call-to-Action Strip -->
<section class="bg-royal-purple py-16">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-2xl md:text-3xl font-bold text-white mb-6">Join hands with us to restore hope today.</h2>
        <a href="#partner-form" class="inline-block bg-white text-royal-purple px-8 py-4 rounded-full font-semibold hover:bg-gray-100 transition-colors duration-200">
            Get Involved
        </a>
    </div>
</section>

<!-- Partner Form -->
<section id="partner-form" class="bg-white py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold text-center text-royal-purple mb-6">Start Your Partnership Journey</h2>
            <div class="w-16 h-1 bg-soft-gold mx-auto mb-8"></div>
            
            <form action="#partner-form" method="POST" class="space-y-6">
                <input type="hidden" name="partner_submit" value="1">
                
                <div>
                    <label class="block text-charcoal font-semibold mb-2">Name / Group Name *</label>
                    <input type="text" name="name" required placeholder="Your name or organization name" class="w-full border-2 border-gray-300 rounded-lg py-3 px-4 focus:border-royal-purple focus:outline-none">
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-charcoal font-semibold mb-2">Email Address *</label>
                        <input type="email" name="contact" required placeholder="your.email@example.com" class="w-full border-2 border-gray-300 rounded-lg py-3 px-4 focus:border-royal-purple focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-charcoal font-semibold mb-2">Phone Number</label>
                        <input type="tel" name="phone" placeholder="+254 7XX XXX XXX" class="w-full border-2 border-gray-300 rounded-lg py-3 px-4 focus:border-royal-purple focus:outline-none">
                    </div>
                </div>
                
                <div>
                    <label class="block text-charcoal font-semibold mb-2">Type *</label>
                    <select name="type" required class="w-full border-2 border-gray-300 rounded-lg py-3 px-4 focus:border-royal-purple focus:outline-none">
                        <option value="">Select your type</option>
                        <option value="individual">Individual</option>
                        <option value="church">Church</option>
                        <option value="campus">Campus Group</option>
                        <option value="business">Business</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-charcoal font-semibold mb-2">Message / Intent *</label>
                    <textarea name="message" required placeholder="Tell us how you'd like to partner with us..." rows="4" class="w-full border-2 border-gray-300 rounded-lg py-3 px-4 focus:border-royal-purple focus:outline-none"></textarea>
                </div>
                
                <button type="submit" class="w-full bg-royal-purple text-white py-4 rounded-lg font-semibold hover:bg-royal-purple/90 transition-colors duration-200">
                    Submit Partnership Request
                </button>
            </form>
            
            <?php if ($formSubmitted): ?>
            <div id="form-confirmation" class="mt-6 p-6 bg-green-50 border-2 border-green-200 rounded-lg">
                <p class="text-green-800 text-center font-semibold">Thank you for your interest! Your partnership request has been submitted. We'll be in touch with you soon.</p>
            </div>
            <?php elseif ($formError): ?>
            <div id="form-confirmation" class="mt-6 p-6 bg-red-50 border-2 border-red-200 rounded-lg">
                <p class="text-red-800 text-center font-semibold"><?php echo htmlspecialchars($formError); ?></p>
            </div>
            <?php else: ?>
            <div id="form-confirmation" class="hidden mt-6 p-6 bg-green-50 border-2 border-green-200 rounded-lg">
                <p class="text-green-800 text-center font-semibold">Thank you for your interest! We'll be in touch with you soon.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Only handle form submission via JavaScript if not a POST request
    const partnerForm = document.querySelector('#partner-form form');
    const confirmation = document.getElementById('form-confirmation');
    
    // Check if form was already submitted via PHP
    <?php if (!$formSubmitted && empty($formError)): ?>
    partnerForm.addEventListener('submit', function(e) {
        // Let PHP handle the submission, just show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.textContent = 'Submitting...';
        submitBtn.disabled = true;
    });
    <?php endif; ?>
    
    // Auto-hide confirmation message after 8 seconds
    if (confirmation && !confirmation.classList.contains('hidden')) {
        setTimeout(() => {
            confirmation.classList.add('hidden');
        }, 8000);
    }
});
</script>

<?php include 'components/footer.php'; ?>