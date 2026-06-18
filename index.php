<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Enterprise Digital Transformation';
$metaDesc  = 'AwesomeSoftware.lk — Sri Lanka\'s trusted enterprise software partner. Internship opportunities available now!';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle) ?> · AwesomeSoftware.lk</title>
    <meta name="description" content="<?= h($metaDesc) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>

<nav class="navbar" id="navbar">
    <a href="<?= SITE_URL ?>/index.php" class="logo">
        <div class="logo-icon"><i class="fas fa-star"></i></div>
        <span class="logo-text">AwesomeSoftware.lk</span>
    </a>
    <ul class="nav-links">
        <li><a href="#home">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="#portfolio">Work</a></li>
        <li><a href="<?= SITE_URL ?>/careers/index.php"><span class="nav-careers">Careers <span class="nav-badge">Hiring!</span></span></a></li>
        <li><a href="#contact">Contact</a></li>
    </ul>
    <button class="mobile-menu-btn" id="mobileMenuBtn"><i class="fas fa-bars"></i></button>
</nav>
<div class="mobile-nav" id="mobileNav">
    <a href="#home">Home</a>
    <a href="#about">About</a>
    <a href="#services">Services</a>
    <a href="#portfolio">Work</a>
    <a href="<?= SITE_URL ?>/careers/index.php">Careers 🔥</a>
    <a href="#contact">Contact</a>
</div>

<!-- HERO -->
<section class="hero" id="home">
    <div class="hero-grid"></div>
    <div class="floating-icon"><i class="fas fa-code"></i></div>
    <div class="floating-icon"><i class="fas fa-rocket"></i></div>
    <div class="floating-icon"><i class="fas fa-chart-line"></i></div>
    <div class="floating-icon"><i class="fas fa-shield-halved"></i></div>
    <div class="hero-content">
        <div class="hero-badge"><i class="fas fa-crown"></i> Sri Lanka's Trusted Tech Partner</div>
        <h1 class="hero-title">Engineering <span>digital excellence</span> since 2015</h1>
        <p class="hero-subtitle">We architect, build and scale enterprise software that drives competitive advantage. 360° digital transformation, from strategy to delivery — proudly based in Colombo, Sri Lanka.</p>
        <div class="hero-buttons">
            <a href="#services" class="btn btn-primary">Explore capabilities <i class="fas fa-arrow-right"></i></a>
            <a href="<?= SITE_URL ?>/careers/index.php" class="btn btn-secondary">🚀 We're hiring interns!</a>
        </div>
        <div class="hero-stats">
            <div class="stat-item"><span class="stat-number">180+</span><div>projects delivered</div></div>
            <div class="stat-item"><span class="stat-number">97%</span><div>client satisfaction</div></div>
            <div class="stat-item"><span class="stat-number">8</span><div>industry awards</div></div>
        </div>
    </div>
</section>

<!-- SERVICES -->
<section class="services" id="services">
    <div class="section-header animate-on-scroll">
        <span class="section-label">Exceptional services</span>
        <h2 class="section-title">End-to-end <span>software mastery</span></h2>
        <p class="section-desc">From ideation to production, we deliver bulletproof solutions with cutting-edge stack.</p>
    </div>
    <div class="services-grid">
        <div class="service-card animate-on-scroll">
            <div class="service-icon"><i class="fas fa-cubes"></i></div>
            <h3 class="service-title">Custom platforms</h3>
            <p>Scalable microservices, CRM/ERP, and industry-specific platforms built for your business.</p>
            <ul class="service-features">
                <li><i class="fas fa-check-circle"></i> Java, .NET, Node.js, Python</li>
                <li><i class="fas fa-check-circle"></i> Headless & event-driven architecture</li>
                <li><i class="fas fa-check-circle"></i> Legacy system modernization</li>
            </ul>
        </div>
        <div class="service-card animate-on-scroll">
            <div class="service-icon"><i class="fas fa-mobile-screen"></i></div>
            <h3 class="service-title">Mobile excellence</h3>
            <p>Native iOS/Android, Flutter, React Native with rock-solid backend integration.</p>
            <ul class="service-features">
                <li><i class="fas fa-check-circle"></i> App store deployment</li>
                <li><i class="fas fa-check-circle"></i> Real-time sync</li>
                <li><i class="fas fa-check-circle"></i> Biometrics & security</li>
            </ul>
        </div>
        <div class="service-card animate-on-scroll">
            <div class="service-icon"><i class="fas fa-cloud-arrow-up"></i></div>
            <h3 class="service-title">Cloud & DevOps</h3>
            <p>AWS, Azure, GCP – infrastructure as code, zero-downtime CI/CD pipelines.</p>
            <ul class="service-features">
                <li><i class="fas fa-check-circle"></i> Kubernetes & Terraform</li>
                <li><i class="fas fa-check-circle"></i> Monitoring & observability</li>
                <li><i class="fas fa-check-circle"></i> Auto-scaling & cost optimization</li>
            </ul>
        </div>
        <div class="service-card animate-on-scroll">
            <div class="service-icon"><i class="fas fa-pen-nib"></i></div>
            <h3 class="service-title">UX strategy & design</h3>
            <p>Human-centered design, design systems, and conversion-focused UI.</p>
            <ul class="service-features">
                <li><i class="fas fa-check-circle"></i> User research & flows</li>
                <li><i class="fas fa-check-circle"></i> Interactive prototyping</li>
                <li><i class="fas fa-check-circle"></i> Accessibility (WCAG 2.2)</li>
            </ul>
        </div>
        <div class="service-card animate-on-scroll">
            <div class="service-icon"><i class="fas fa-shield"></i></div>
            <h3 class="service-title">Cybersecurity & compliance</h3>
            <p>Built-in security, GDPR, HIPAA, SOC2 audits and penetration testing.</p>
            <ul class="service-features">
                <li><i class="fas fa-check-circle"></i> Threat modeling</li>
                <li><i class="fas fa-check-circle"></i> Identity & encryption</li>
                <li><i class="fas fa-check-circle"></i> DevSecOps pipeline</li>
            </ul>
        </div>
    </div>
</section>

<!-- ABOUT -->
<section class="about" id="about">
    <div class="section-header animate-on-scroll">
        <span class="section-label">Who we are</span>
        <h2 class="section-title">Sri Lankan team, <span>global reach</span></h2>
        <p class="section-desc">We combine international innovation with reliable local delivery from our Colombo headquarters.</p>
    </div>
    <div class="about-content">
        <div class="about-text animate-on-scroll">
            <h3 style="font-size:2rem;color:var(--gray-900)">Where ambition meets technical depth</h3>
            <p style="margin:1.5rem 0;color:var(--gray-500)">AwesomeSoftware.lk was founded by senior engineers from leading global tech firms. We've built critical systems for finance, healthcare, logistics, and retail clients across Asia-Pacific — processing millions of transactions daily with 99.9% uptime.</p>
            <div class="about-features">
                <div class="about-feature"><i class="fas fa-trophy"></i><div><h4>ISO 27001</h4><p>Certified</p></div></div>
                <div class="about-feature"><i class="fas fa-globe"></i><div><h4>3 Offices</h4><p>Colombo, Singapore, Sydney</p></div></div>
                <div class="about-feature"><i class="fas fa-clock"></i><div><h4>24/7 Support</h4><p>NOC/SOC coverage</p></div></div>
                <div class="about-feature"><i class="fas fa-flask"></i><div><h4>R&D Lab</h4><p>AI/ML & blockchain</p></div></div>
            </div>
        </div>
        <div class="about-visual animate-on-scroll">
            <div class="about-image">
                <img src="https://placehold.co/600x400/1a1a5e/white?text=AwesomeSoftware+HQ" alt="AwesomeSoftware HQ Colombo">
            </div>
            <div class="experience-badge"><span class="stat-number">10+</span><div>years innovation</div></div>
        </div>
    </div>
</section>

<!-- TEAM -->
<section class="team">
    <div class="section-header animate-on-scroll">
        <span class="section-label">Leadership</span>
        <h2 class="section-title">Visionaries <span>&amp; engineers</span></h2>
    </div>
    <div class="team-grid">
        <div class="team-card animate-on-scroll">
            <div class="team-image"><img src="https://placehold.co/400x500/1a1a5e/white?text=Dimuth+K" alt="CEO"></div>
            <div class="team-info"><h3 class="team-name">Dimuth Kariyawasam</h3><p class="team-role">CEO & Founder</p><div class="team-social"><a href="#"><i class="fab fa-linkedin-in"></i></a><a href="#"><i class="fab fa-twitter"></i></a></div></div>
        </div>
        <div class="team-card animate-on-scroll">
            <div class="team-image"><img src="https://placehold.co/400x500/FF6B6B/white?text=Sanduni+P" alt="CTO"></div>
            <div class="team-info"><h3 class="team-name">Sanduni Perera</h3><p class="team-role">CTO, Cloud Architect</p><div class="team-social"><a href="#"><i class="fab fa-linkedin-in"></i></a><a href="#"><i class="fab fa-github"></i></a></div></div>
        </div>
        <div class="team-card animate-on-scroll">
            <div class="team-image"><img src="https://placehold.co/400x500/4ECDC4/white?text=Ravindu+S" alt="Design Lead"></div>
            <div class="team-info"><h3 class="team-name">Ravindu Silva</h3><p class="team-role">Head of Design</p><div class="team-social"><a href="#"><i class="fab fa-dribbble"></i></a><a href="#"><i class="fab fa-behance"></i></a></div></div>
        </div>
        <div class="team-card animate-on-scroll">
            <div class="team-image"><img src="https://placehold.co/400x500/1a1a5e/white?text=Nadeesha+F" alt="PM"></div>
            <div class="team-info"><h3 class="team-name">Nadeesha Fernando</h3><p class="team-role">Program Director</p><div class="team-social"><a href="#"><i class="fab fa-linkedin-in"></i></a><a href="#"><i class="fas fa-envelope"></i></a></div></div>
        </div>
    </div>
</section>

<!-- PORTFOLIO -->
<section class="portfolio" id="portfolio">
    <div class="section-header animate-on-scroll"><span class="section-label">Case studies</span><h2 class="section-title">Solutions that <span>speak</span></h2></div>
    <div class="portfolio-grid">
        <div class="portfolio-card animate-on-scroll">
            <img src="https://placehold.co/800x600/1a1a5e/white?text=LankaPay+Core+Banking" alt="LankaPay">
            <div class="portfolio-overlay"><span class="portfolio-category">Fintech</span><h3 class="portfolio-title">LankaPay Core Banking</h3><p class="portfolio-desc">Real-time transaction engine for 2M+ users</p></div>
        </div>
        <div class="portfolio-card animate-on-scroll">
            <img src="https://placehold.co/800x600/FF6B6B/white?text=MediLink+LK" alt="MediLink">
            <div class="portfolio-overlay"><span class="portfolio-category">Healthtech</span><h3 class="portfolio-title">MediLink LK</h3><p class="portfolio-desc">Telemedicine platform for Sri Lankan hospitals</p></div>
        </div>
        <div class="portfolio-card animate-on-scroll">
            <img src="https://placehold.co/800x600/4ECDC4/white?text=ShopLanka+Marketplace" alt="ShopLanka">
            <div class="portfolio-overlay"><span class="portfolio-category">E‑commerce</span><h3 class="portfolio-title">ShopLanka Marketplace</h3><p class="portfolio-desc">Unified inventory & multi-vendor platform</p></div>
        </div>
        <div class="portfolio-card animate-on-scroll">
            <img src="https://placehold.co/800x600/1a1a5e/white?text=CloudLanka+Mesh" alt="CloudLanka">
            <div class="portfolio-overlay"><span class="portfolio-category">Cloud Native</span><h3 class="portfolio-title">CloudLanka Mesh</h3><p class="portfolio-desc">Multi-region Kubernetes service mesh</p></div>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section class="contact" id="contact">
    <div class="section-header animate-on-scroll">
        <span class="section-label">Get in touch</span>
        <h2 class="section-title">Ready to <span>accelerate?</span></h2>
        <p class="section-desc">Let's discuss your vision – we'll provide a roadmap and estimate within 48h.</p>
    </div>
    <div class="contact-content">
        <div class="contact-info animate-on-scroll">
            <div class="contact-item"><i class="fas fa-map-pin"></i><div><h4>Colombo (HQ)</h4><p>42 Galle Road, Colombo 03, Sri Lanka</p></div></div>
            <div class="contact-item"><i class="fas fa-phone-alt"></i><div><h4>+94 11 234 5678</h4><p>Available 24/7</p></div></div>
            <div class="contact-item"><i class="fas fa-paper-plane"></i><div><h4>hello@awesomesoftware.lk</h4><p>Enterprise inquiries</p></div></div>
            <div class="contact-item"><i class="fas fa-clock"></i><div><h4>Mon–Sun, global timezones</h4><p>Follow-the-sun support</p></div></div>
        </div>
        <div class="contact-form animate-on-scroll">
            <form id="contactForm" action="<?= SITE_URL ?>/contact-handler.php" method="POST">
                <div class="form-row">
                    <div class="form-group"><input type="text" name="full_name" placeholder="Full name*" required></div>
                    <div class="form-group"><input type="email" name="email" placeholder="Work email*" required></div>
                </div>
                <div class="form-group"><input type="text" name="company" placeholder="Company / project"></div>
                <div class="form-group"><textarea name="message" rows="5" placeholder="Tell us about your goals..."></textarea></div>
                <button type="submit" class="btn btn-primary" style="width:100%"><span>Send message</span> <i class="fas fa-arrow-right"></i></button>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
