<!-- Lightbox Modal -->
<div id="lightbox" class="fixed inset-0 bg-black bg-opacity-90 z-50 hidden flex items-center justify-center p-4">
    <div class="relative w-full h-full flex items-center justify-center">
        <button onclick="closeLightbox()" class="absolute top-4 right-4 text-white hover:text-gray-300 z-10">
            <i data-lucide="x" class="w-8 h-8"></i>
        </button>
        <img id="lightbox-image" src="" alt="" class="max-w-full max-h-[90vh] w-auto h-auto object-contain rounded-lg">
        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex gap-2">
            <button onclick="previousImage()" class="bg-white bg-opacity-20 text-white p-2 rounded-full hover:bg-opacity-30 transition-all">
                <i data-lucide="chevron-left" class="w-6 h-6"></i>
            </button>
            <button onclick="nextImage()" class="bg-white bg-opacity-20 text-white p-2 rounded-full hover:bg-opacity-30 transition-all">
                <i data-lucide="chevron-right" class="w-6 h-6"></i>
            </button>
        </div>
    </div>
</div>

<script>
    // Initialize Lucide icons
    lucide.createIcons();
    
    // FAQ functionality
    function toggleFaq(index) {
        const answer = document.getElementById(`faq-answer-${index}`);
        const icon = document.getElementById(`faq-icon-${index}`);
        
        if (answer.classList.contains('hidden')) {
            answer.classList.remove('hidden');
            icon.style.transform = 'rotate(180deg)';
        } else {
            answer.classList.add('hidden');
            icon.style.transform = 'rotate(0deg)';
        }
    }
    
    // Lightbox functionality
    let currentImageIndex = 0;
    const screenshots = [
        'Screenshot_1739807063.png',
        'Screenshot_1739807087.png',
        '08415f8c0815b74bee0417.jpg',
        '182915c2425bfd05a44a14.jpg',
        '4dac9f48c8d1778f2ec011.jpg',
        'b8173b256fbcd0e289ad18.jpg',
        'bc752c997b00c45e9d1113.jpg',
        'bd16fbc3ac5a13044a4b15.jpg'
    ];
      function openLightbox(imageSrc) {
        const lightbox = document.getElementById('lightbox');
        const image = document.getElementById('lightbox-image');
          // If imageSrc is a number (index), use the screenshots array
        if (typeof imageSrc === 'number') {
            currentImageIndex = imageSrc;
            image.src = `/assets/images/en/${screenshots[imageSrc]}`;
        } else {
            // If imageSrc is a URL, use it directly
            image.src = imageSrc;
            // Find the index in screenshots array for navigation
            const filename = imageSrc.split('/').pop();
            currentImageIndex = screenshots.findIndex(s => s === filename) || 0;
        }
        
        lightbox.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    
    function closeLightbox() {
        const lightbox = document.getElementById('lightbox');
        lightbox.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
      function previousImage() {
        currentImageIndex = (currentImageIndex - 1 + screenshots.length) % screenshots.length;
        const image = document.getElementById('lightbox-image');
        image.src = `/assets/images/en/${screenshots[currentImageIndex]}`;
    }
    
    function nextImage() {
        currentImageIndex = (currentImageIndex + 1) % screenshots.length;
        const image = document.getElementById('lightbox-image');
        image.src = `/assets/images/en/${screenshots[currentImageIndex]}`;
    }
    
    // Close lightbox with escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeLightbox();
        }
    });
    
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
    
    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe elements for animation
    document.addEventListener('DOMContentLoaded', function() {
        const elements = document.querySelectorAll('.group, .grid > div');
        elements.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });
    });
</script>

<style>
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    
    @keyframes float-delay {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-15px); }
    }
    
    @keyframes float-slow {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    
    .animate-float {
        animation: float 6s ease-in-out infinite;
    }
    
    .animate-float-delay {
        animation: float-delay 8s ease-in-out infinite;
        animation-delay: -2s;
    }
    
    .animate-float-slow {
        animation: float-slow 10s ease-in-out infinite;
        animation-delay: -4s;
    }
    
    .animation-delay-300 {
        animation-delay: 300ms;
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    
    ::-webkit-scrollbar-thumb {
        background: linear-gradient(to bottom, #FF6B9D, #45B7D1);
        border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(to bottom, #e55a8a, #3a9bc1);
    }
</style>
