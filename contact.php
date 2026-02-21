<?php include 'components/header.php'; ?>

<?php
// Handle feedback messages
$success = isset($_GET['success']) && $_GET['success'] == '1'; 
$error = isset($_GET['error']) && $_GET['error'] == '1';
?>

<!-- Page Intro -->
<section class="relative bg-royal-purple py-16 md:py-24 text-center overflow-hidden">
    <!-- Background Image with Ken Burns Effect -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat animate-ken-burns" 
             style="background-image: url('assets/images/WhatsApp Image 2026-02-10 at 09.46.31.jpeg');"></div>
        <div class="absolute inset-0 bg-black/40"></div>
    </div>
    
    <div class="container mx-auto relative z-10 px-4">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Contact & Reach Us</h1>
        <p class="text-lg md:text-xl text-white/90 max-w-3xl mx-auto">
            We are here to listen and respond. Get in touch with us easily.
        </p>
        <p class="mt-4 text-sm text-white/70"><a href="index.php" class="hover:text-soft-gold transition-colors duration-200">Home</a> › Contact</p>
    </div>
</section>

<!-- Contact Information Section -->
<section class="bg-purple-50 py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold text-center text-royal-purple mb-12">Get in Touch</h2>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                
                <!-- Contact Image -->
                <div class="flex items-center justify-center">
                    <img src="assets/images/WhatsApp Image 2026-02-19 at 16.56.40.jpeg" alt="Contact Image" class="w-full h-auto rounded-lg shadow-lg" style="max-height: 500px; object-fit: contain;">
                </div>

                <!-- Contact Form -->
                <div>
                    <!-- Success Message -->
                    <?php if ($success): ?>
                    <div class="mb-6 p-6 bg-green-50 border-2 border-green-200 rounded-lg">
                        <p class="text-green-800 text-center font-semibold">✅ Thank you for your message! We'll get back to you soon.</p>
                        <p class="text-green-700 text-center text-sm mt-2">Your message has been saved to our database and email notification sent to the foundation team.</p>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Error Message -->
                    <?php if ($error): ?>
                    <div class="mb-6 p-6 bg-red-50 border-2 border-red-200 rounded-lg">
                        <p class="text-red-800 text-center font-semibold">❌ Error: Message could not be sent</p>
                        <p class="text-red-700 text-center text-sm mt-2">Please try again or contact us directly at <strong>homeoflightlovefoundation@gmail.com</strong></p>
                    </div>
                    <?php endif; ?>
                    
                    <form action="handlers/contact_handler.php" method="POST" class="space-y-6">
                        <div>
                            <label class="block text-charcoal font-semibold mb-2">Name *</label>
                            <input type="text" name="name" required placeholder="Your full name" class="w-full border-2 border-gray-300 rounded-lg py-3 px-4 focus:border-royal-purple focus:outline-none">
                        </div>
                        
                        <div>
                            <label class="block text-charcoal font-semibold mb-2">Email *</label>
                            <input type="email" name="email" required placeholder="your.email@example.com" class="w-full border-2 border-gray-300 rounded-lg py-3 px-4 focus:border-royal-purple focus:outline-none">
                        </div>
                        
                        <div>
                            <label class="block text-charcoal font-semibold mb-2">Subject</label>
                            <input type="text" name="subject" placeholder="What is this about?" class="w-full border-2 border-gray-300 rounded-lg py-3 px-4 focus:border-royal-purple focus:outline-none">
                        </div>
                        
                        <div>
                            <label class="block text-charcoal font-semibold mb-2">Message *</label>
                            <textarea name="message" required placeholder="Tell us how we can help..." rows="5" class="w-full border-2 border-gray-300 rounded-lg py-3 px-4 focus:border-royal-purple focus:outline-none"></textarea>
                        </div>
                        
                        <button type="submit" class="w-full bg-royal-purple text-white py-4 rounded-lg font-semibold hover:bg-royal-purple/90 transition-colors duration-200">
                            Send Message
                        </button>
                    </form>
                    
                    <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                        <p class="text-sm text-gray-600 text-center">
                            Your details will remain private. We respect dignity and confidentiality.
                        </p>
                    </div>
                    
                    <div id="form-confirmation" class="hidden mt-6 p-6 bg-blue-50 border-2 border-blue-200 rounded-lg">
                        <p class="text-blue-800 text-center font-semibold">📤 Sending your message...</p>
                        <p class="text-blue-700 text-center text-sm mt-2">Please wait while we process your request.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form submission handler - let the form submit normally to server
    const contactForm = document.querySelector('form');
    const confirmation = document.getElementById('form-confirmation');
    
    contactForm.addEventListener('submit', function(e) {
        // Show loading message while form is being processed
        confirmation.classList.remove('hidden');
        
        // Don't prevent default - let the form submit to server
        // The server will handle success/error redirection
    });
});
</script>

<?php include 'components/footer.php'; ?>