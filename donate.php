<?php include 'components/header.php'; ?>

<style>
  /* Mobile Responsive Fixes */
  @media (max-width: 768px) {
    /* Prevent horizontal scroll on all mobile elements */
    * { max-width: 100vw; box-sizing: border-box; }
    html, body { overflow-x: hidden; }

    /* Fix background attachment for mobile browsers */
    .sticky-banner { background-attachment: scroll !important; }

    /* Ensure containers don't overflow */
    .container { max-width: 100%; padding-left: 1rem; padding-right: 1rem; }
  }
</style>

<!-- Page Intro / Hero -->
<section class="relative bg-royal-purple py-16 md:py-24 text-center overflow-hidden">
    <!-- Background Image with Ken Burns Effect -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat animate-ken-burns" style="background-image: url('assets/images/WhatsApp Image 2026-02-10 at 09.46.35.jpeg'); background-size: cover;"></div>
        <div class="absolute inset-0 bg-black/40"></div>
    </div>
    
    <div class="container mx-auto relative z-10 px-4">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Make a Donation Today</h1>
        <p class="text-lg md:text-xl text-white/90 max-w-3xl mx-auto">
            Your generosity brings hope to vulnerable children, widows, and families in need.
        </p>
        <p class="mt-4 text-sm text-white/70"><a href="index.php" class="hover:text-soft-gold transition-colors duration-200">Home</a> › Donate</p>
    </div>
</section>

<!-- Simple Donation Section -->
<section class="bg-purple-50 py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <!-- Quick Donate Options -->
            <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                <h2 class="text-2xl font-bold text-royal-purple mb-6 text-center">Quick Donate</h2>
                
                <!-- M-PESA Direct Info -->
                <div class="bg-royal-purple text-white p-6 rounded-lg mb-6">
                    <div class="text-center">
                        <h3 class="text-xl font-bold mb-3">M-PESA Donation</h3>
                        <p class="text-lg mb-4">Send directly to:</p>
                        <div class="bg-white text-royal-purple p-4 rounded-lg inline-block">
                            <p class="text-xl font-bold">+254 722 745 955</p>
                            <p class="text-sm">Elizabeth Wendot - Foundation Director</p>
                        </div>
                        <p class="mt-4 text-sm opacity-90">Your contribution helps us respond quickly to urgent needs.</p>
                    </div>
                </div>
                
                <!-- Quick Amount Buttons -->
                <div class="text-center mb-6">
                    <p class="text-lg font-semibold text-royal-purple mb-4">Or choose an amount:</p>
                    <div class="flex flex-wrap justify-center gap-3">
                        <button onclick="copyAmount('100')" class="bg-soft-gold text-royal-purple px-6 py-3 rounded-lg font-semibold hover:bg-soft-gold/90 transition-colors duration-200">KES 100</button>
                        <button onclick="copyAmount('500')" class="bg-soft-gold text-royal-purple px-6 py-3 rounded-lg font-semibold hover:bg-soft-gold/90 transition-colors duration-200">KES 500</button>
                        <button onclick="copyAmount('1000')" class="bg-soft-gold text-royal-purple px-6 py-3 rounded-lg font-semibold hover:bg-soft-gold/90 transition-colors duration-200">KES 1,000</button>
                        <button onclick="copyAmount('2000')" class="bg-soft-gold text-royal-purple px-6 py-3 rounded-lg font-semibold hover:bg-soft-gold/90 transition-colors duration-200">KES 2,000</button>
                        <button onclick="copyAmount('5000')" class="bg-soft-gold text-royal-purple px-6 py-3 rounded-lg font-semibold hover:bg-soft-gold/90 transition-colors duration-200">KES 5,000</button>
                    </div>
                </div>
                
                <div id="copyNotification" class="hidden bg-green-100 border-2 border-green-300 text-green-800 p-4 rounded-lg text-center mb-4">
                    <p class="font-semibold">Amount copied! Send to +254 722 745 955 via M-PESA</p>
                </div>
            </div>
            
            <!-- Other Ways to Help -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h2 class="text-2xl font-bold text-royal-purple mb-6 text-center">Other Ways to Help</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Food Donation -->
                    <div class="border-2 border-gray-200 rounded-lg p-6 hover:border-soft-gold transition-colors duration-200">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="w-12 h-12 bg-soft-gold rounded-full flex items-center justify-center">
                                <span class="text-xl">🌽</span>
                            </div>
                            <h3 class="text-lg font-semibold text-royal-purple">Food Donation</h3>
                        </div>
                        <p class="text-gray-600 mb-4">Donate food items to feed hungry children and families in our communities.</p>
                        <button onclick="showContactForm('food')" class="w-full bg-royal-purple text-white py-2 rounded-lg font-semibold hover:bg-royal-purple/90 transition-colors duration-200">
                            Arrange Food Drop-off
                        </button>
                    </div>
                    
                    <!-- Clothes Donation -->
                    <div class="border-2 border-gray-200 rounded-lg p-6 hover:border-soft-gold transition-colors duration-200">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="w-12 h-12 bg-soft-gold rounded-full flex items-center justify-center">
                                <span class="text-xl">👕</span>
                            </div>
                            <h3 class="text-lg font-semibold text-royal-purple">Clothes Donation</h3>
                        </div>
                        <p class="text-gray-600 mb-4">Provide clothing to vulnerable families and children in need.</p>
                        <button onclick="showContactForm('clothes')" class="w-full bg-royal-purple text-white py-2 rounded-lg font-semibold hover:bg-royal-purple/90 transition-colors duration-200">
                            Arrange Clothes Drop-off
                        </button>
                    </div>
                    
                    <!-- Partnership -->
                    <div class="border-2 border-gray-200 rounded-lg p-6 hover:border-soft-gold transition-colors duration-200">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="w-12 h-12 bg-soft-gold rounded-full flex items-center justify-center">
                                <span class="text-xl">🤝</span>
                            </div>
                            <h3 class="text-lg font-semibold text-royal-purple">Partner With Us</h3>
                        </div>
                        <p class="text-gray-600 mb-4">Join us in our mission through partnerships, volunteering, or visits.</p>
                        <button onclick="showContactForm('partner')" class="w-full bg-royal-purple text-white py-2 rounded-lg font-semibold hover:bg-royal-purple/90 transition-colors duration-200">
                            Explore Partnership
                        </button>
                    </div>
                    
                    <!-- Report Need -->
                    <div class="border-2 border-gray-200 rounded-lg p-6 hover:border-soft-gold transition-colors duration-200">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="w-12 h-12 bg-soft-gold rounded-full flex items-center justify-center">
                                <span class="text-xl">📢</span>
                            </div>
                            <h3 class="text-lg font-semibold text-royal-purple">Report Someone in Need</h3>
                        </div>
                        <p class="text-gray-600 mb-4">Help us identify and reach out to those who need urgent assistance.</p>
                        <button onclick="showContactForm('report')" class="w-full bg-royal-purple text-white py-2 rounded-lg font-semibold hover:bg-royal-purple/90 transition-colors duration-200">
                            Report a Need
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Overlay -->
<div id="modalOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden" onclick="closeModal()"></div>

<!-- Contact Modal -->
<div id="contactModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-8 relative">
            <button onclick="closeModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
            
            <h2 id="modalTitle" class="text-2xl font-bold text-royal-purple mb-6 text-center">Get in Touch</h2>
            <form id="modalContactForm" action="#" method="POST" class="space-y-6">
                <input type="hidden" id="modalContactType" name="contactType" value="">
                
                <div>
                    <label class="block text-charcoal font-semibold mb-2">Your Name *</label>
                    <input type="text" name="name" required placeholder="Your full name" class="w-full border-2 border-gray-300 rounded-lg py-3 px-4 focus:border-royal-purple focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-charcoal font-semibold mb-2">Email *</label>
                    <input type="email" name="email" required placeholder="your.email@example.com" class="w-full border-2 border-gray-300 rounded-lg py-3 px-4 focus:border-royal-purple focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-charcoal font-semibold mb-2">Phone Number *</label>
                    <input type="tel" name="phone" required placeholder="+254 7XX XXX XXX" class="w-full border-2 border-gray-300 rounded-lg py-3 px-4 focus:border-royal-purple focus:outline-none">
                </div>
                
                <div>
                    <label class="block text-charcoal font-semibold mb-2">Message</label>
                    <textarea name="message" rows="4" placeholder="Tell us how you'd like to help..." class="w-full border-2 border-gray-300 rounded-lg py-3 px-4 focus:border-royal-purple focus:outline-none"></textarea>
                </div>
                
                <button type="submit" class="w-full bg-royal-purple text-white py-3 rounded-lg font-semibold hover:bg-royal-purple/90 transition-colors duration-200">
                    Send Message
                </button>
            </form>
        </div>
    </div>
</div>
<script>
// Copy amount to clipboard
function copyAmount(amount) {
    const phoneNumber = '+254 722 745 955';
    const text = `KES ${amount} - Send to ${phoneNumber} via M-PESA`;
    
    // Copy to clipboard
    navigator.clipboard.writeText(text).then(function() {
        // Show notification
        const notification = document.getElementById('copyNotification');
        notification.classList.remove('hidden');
        
        // Hide after 5 seconds
        setTimeout(() => {
            notification.classList.add('hidden');
        }, 5000);
    }).catch(function(err) {
        // Fallback for older browsers
        const textArea = document.createElement("textarea");
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        
        try {
            document.execCommand('copy');
            const notification = document.getElementById('copyNotification');
            notification.classList.remove('hidden');
            
            setTimeout(() => {
                notification.classList.add('hidden');
            }, 5000);
        } catch (err) {
            alert('Please copy this manually: ' + text);
        }
        
        document.body.removeChild(textArea);
    });
}

// Show contact modal for specific type
function showContactForm(type) {
    const modal = document.getElementById('contactModal');
    const overlay = document.getElementById('modalOverlay');
    const modalTitle = document.getElementById('modalTitle');
    const contactTypeField = document.getElementById('modalContactType');
    
    // Set the contact type
    contactTypeField.value = type;
    
    // Set dynamic title based on type
    const titles = {
        'food': 'Arrange Food Donation',
        'clothes': 'Arrange Clothes Donation', 
        'partner': 'Explore Partnership',
        'report': 'Report Someone in Need'
    };
    
    modalTitle.textContent = titles[type] || 'Get in Touch';
    
    // Set dynamic placeholder based on type
    const messageField = modal.querySelector('textarea[name="message"]');
    const placeholders = {
        'food': 'Tell us what food items you\'d like to donate and when you can deliver...',
        'clothes': 'Tell us what clothing items you\'d like to donate and when you can deliver...',
        'partner': 'Tell us how you\'d like to partner with us...',
        'report': 'Please describe the situation and the type of help needed...'
    };
    
    messageField.placeholder = placeholders[type] || 'Tell us how you\'d like to help...';
    
    // Show the modal and overlay
    modal.classList.remove('hidden');
    overlay.classList.remove('hidden');
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
}

// Close modal
function closeModal() {
    const modal = document.getElementById('contactModal');
    const overlay = document.getElementById('modalOverlay');
    
    modal.classList.add('hidden');
    overlay.classList.add('hidden');
    
    // Restore body scroll
    document.body.style.overflow = 'auto';
    
    // Reset form
    const form = document.getElementById('modalContactForm');
    if (form) {
        form.reset();
    }
}

// Handle contact form submission
document.addEventListener('DOMContentLoaded', function() {
    const modalContactForm = document.getElementById('modalContactForm');
    
    if (modalContactForm) {
        modalContactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Show success message in modal
            const modalContent = this.parentElement;
            modalContent.innerHTML = `
                <div class="text-center py-12">
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-royal-purple mb-4">Thank You!</h3>
                    <p class="text-gray-600 mb-6">Your message has been received. We'll get back to you soon.</p>
                    <button onclick="closeModal()" class="bg-royal-purple text-white px-6 py-3 rounded-lg font-semibold hover:bg-royal-purple/90 transition-colors duration-200">
                        Close
                    </button>
                </div>
            `;
            
            // Auto-close after 3 seconds
            setTimeout(() => {
                closeModal();
            }, 3000);
        });
    }
    
    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });
});
</script>

<!-- Call to Action with Sticky Background -->
<section class="sticky-banner relative py-20 md:py-24 flex items-center justify-center min-h-[400px]" style="background-image: url('assets/images/WhatsApp Image 2026-02-10 at 09.46.45.jpeg'); background-size: cover; background-position: center; background-attachment: fixed; background-repeat: no-repeat;">
    <!-- No overlay - show image as is -->
    <div class="container mx-auto px-4 text-center relative z-10">
        <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-6">Your Gift Can Change a Life</h2>
        <p class="text-lg md:text-xl text-white/90 max-w-2xl mx-auto mb-8">
            Every donation, no matter the size, makes a real difference in the lives of vulnerable children, widows, and families in Kenya.
        </p>
        <a href="contact.php" class="inline-block bg-soft-gold text-white px-8 py-4 rounded-lg font-semibold text-lg hover:scale-105 transition-transform duration-300 shadow-lg">
            Get Involved Today
        </a>
    </div>
</section>

<?php include 'components/footer.php'; ?>
