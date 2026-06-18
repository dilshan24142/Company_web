// AwesomeSoftware.lk — Main JS

// Navbar scroll effect
const navbar = document.getElementById('navbar');
if (navbar) {
    window.addEventListener('scroll', () => navbar.classList.toggle('scrolled', window.scrollY > 40));
}

// Scroll animations
const animateElements = document.querySelectorAll('.animate-on-scroll');
if (animateElements.length) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => entry.isIntersecting && entry.target.classList.add('visible'));
    }, { threshold: 0.1, rootMargin: '0px 0px -10px 0px' });
    animateElements.forEach(el => observer.observe(el));
}

// Mobile menu
const mobileMenuBtn = document.getElementById('mobileMenuBtn');
const mobileNav = document.getElementById('mobileNav');
if (mobileMenuBtn && mobileNav) {
    mobileMenuBtn.addEventListener('click', () => {
        mobileNav.classList.toggle('open');
        mobileMenuBtn.querySelector('i').classList.toggle('fa-bars');
        mobileMenuBtn.querySelector('i').classList.toggle('fa-xmark');
    });
}

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth' }); }
    });
});

// Contact form on homepage
const contactForm = document.getElementById('contactForm');
if (contactForm) {
    contactForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const btn = this.querySelector('button[type=submit]');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
        btn.disabled = true;
        const fd = new FormData(this);
        try {
            const res = await fetch(this.action || 'contact-handler.php', { method: 'POST', body: fd });
            const data = await res.json();
            if (data.success) {
                btn.innerHTML = '<i class="fas fa-check"></i> Sent!';
                this.reset();
                showToast('Message sent! We\'ll reply within 48h. 🚀', 'success');
            } else {
                btn.innerHTML = '<i class="fas fa-arrow-right"></i> Send message';
                btn.disabled = false;
                showToast('Error: ' + (data.error || 'Try again'), 'error');
            }
        } catch {
            btn.innerHTML = '<i class="fas fa-arrow-right"></i> Send message';
            btn.disabled = false;
            showToast('Network error. Please try again.', 'error');
        }
    });
}

// Toast notification
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.style.cssText = `
        position:fixed; bottom:30px; right:30px; z-index:9999;
        padding:1rem 1.5rem; border-radius:14px; font-weight:600; font-size:.95rem;
        color:#fff; max-width:350px; box-shadow:0 20px 40px rgba(0,0,0,.2);
        animation:slideIn .4s ease; background:${type==='success'?'linear-gradient(135deg,#22c55e,#16a34a)':'linear-gradient(135deg,#ef4444,#dc2626)'};
    `;
    const style = document.createElement('style');
    style.textContent = '@keyframes slideIn{from{transform:translateX(120%);opacity:0}to{transform:translateX(0);opacity:1}}';
    document.head.appendChild(style);
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 4500);
}

// Job filter tabs
const filterTabs = document.querySelectorAll('.filter-tab');
const jobCards = document.querySelectorAll('.job-card');
filterTabs.forEach(tab => {
    tab.addEventListener('click', () => {
        filterTabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        const filter = tab.dataset.filter;
        jobCards.forEach(card => {
            card.style.display = filter === 'all' || card.dataset.type === filter ? '' : 'none';
        });
    });
});
