<?php
require_once __DIR__ . '/../includes/config.php';

$db = getDB();

// Fetch all active positions
$positions = $db->query("SELECT * FROM internship_positions WHERE is_active=1 ORDER BY type, salary_max DESC")->fetchAll();

$typeFilter = sanitize($_GET['type'] ?? 'all');
$pageTitle  = 'Internship Careers';
$metaDesc   = 'Internship opportunities at AwesomeSoftware.lk — Frontend, Backend, Cloud, UI/UX, Full Stack. Earn LKR 25,000–40,000/month.';

// Badge CSS class helper
function typeBadge(string $type): string {
    return match($type) {
        'Frontend'   => 'badge-frontend',
        'Backend'    => 'badge-backend',
        'Cloud'      => 'badge-cloud',
        'UI/UX'      => 'badge-uiux',
        'Full Stack' => 'badge-fullstack',
        default      => 'badge-frontend',
    };
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle) ?> · AwesomeSoftware.lk</title>
    <meta name="description" content="<?= h($metaDesc) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar" id="navbar">
    <a href="<?= SITE_URL ?>/index.php" class="logo">
        <div class="logo-icon"><i class="fas fa-star"></i></div>
        <span class="logo-text">AwesomeSoftware.lk</span>
    </a>
    <ul class="nav-links">
        <li><a href="<?= SITE_URL ?>/index.php">Home</a></li>
        <li><a href="<?= SITE_URL ?>/index.php#about">About</a></li>
        <li><a href="<?= SITE_URL ?>/index.php#services">Services</a></li>
        <li><a href="<?= SITE_URL ?>/index.php#portfolio">Work</a></li>
        <li><a href="<?= SITE_URL ?>/careers/index.php" class="active"><span class="nav-careers">Careers <span class="nav-badge">Hiring!</span></span></a></li>
        <li><a href="<?= SITE_URL ?>/index.php#contact">Contact</a></li>
    </ul>
    <button class="mobile-menu-btn" id="mobileMenuBtn"><i class="fas fa-bars"></i></button>
</nav>
<div class="mobile-nav" id="mobileNav">
    <a href="<?= SITE_URL ?>/index.php">Home</a>
    <a href="<?= SITE_URL ?>/index.php#about">About</a>
    <a href="<?= SITE_URL ?>/index.php#services">Services</a>
    <a href="<?= SITE_URL ?>/careers/index.php">Careers 🔥</a>
    <a href="<?= SITE_URL ?>/index.php#contact">Contact</a>
</div>

<!-- HERO -->
<div class="careers-hero">
    <h1>Build your career at<br><span>AwesomeSoftware.lk</span></h1>
    <p>Join Sri Lanka's most innovative software team. Work on real enterprise projects, get mentored by industry veterans, and launch your career with confidence.</p>
    <div style="margin-bottom:2.5rem">
        <a href="#positions" class="btn btn-primary">View open positions <i class="fas fa-arrow-down"></i></a>
        <a href="<?= SITE_URL ?>/index.php#about" class="btn btn-secondary" style="margin-left:1rem;background:rgba(255,255,255,.12);color:#fff;border-color:rgba(255,255,255,.25)">About us <i class="fas fa-external-link-alt"></i></a>
    </div>
    <div class="careers-hero-stats">
        <div class="c-stat"><div class="c-stat-number"><?= count($positions) ?></div><div class="c-stat-label">Open positions</div></div>
        <div class="c-stat"><div class="c-stat-number">LKR 40K</div><div class="c-stat-label">Top intern salary</div></div>
        <div class="c-stat"><div class="c-stat-number">3–6</div><div class="c-stat-label">Month programs</div></div>
        <div class="c-stat"><div class="c-stat-number">100%</div><div class="c-stat-label">Real projects</div></div>
    </div>
</div>

<!-- WHY JOIN US -->
<section style="background:#fff;padding:5rem 6%">
    <div class="section-header animate-on-scroll">
        <span class="section-label">Why AwesomeSoftware</span>
        <h2 class="section-title">More than just an <span>internship</span></h2>
        <p class="section-desc">This is where your career actually begins. We invest in you.</p>
    </div>
    <div class="services-grid" style="max-width:1200px;margin:0 auto">
        <div class="service-card animate-on-scroll" style="padding:2rem">
            <div class="service-icon" style="width:60px;height:60px;font-size:1.5rem"><i class="fas fa-laptop-code"></i></div>
            <h3 style="font-size:1.3rem;margin-bottom:.6rem">Real production work</h3>
            <p style="font-size:.95rem;color:var(--gray-500)">No tea-making here. You ship real features used by hundreds of thousands of users from week one.</p>
        </div>
        <div class="service-card animate-on-scroll" style="padding:2rem">
            <div class="service-icon" style="width:60px;height:60px;font-size:1.5rem;background:linear-gradient(145deg,#FF6B6B,#1a1a5e)"><i class="fas fa-users"></i></div>
            <h3 style="font-size:1.3rem;margin-bottom:.6rem">Senior mentors</h3>
            <p style="font-size:.95rem;color:var(--gray-500)">1-on-1 mentorship from engineers with 10+ years experience at global tech companies.</p>
        </div>
        <div class="service-card animate-on-scroll" style="padding:2rem">
            <div class="service-icon" style="width:60px;height:60px;font-size:1.5rem;background:linear-gradient(145deg,#4ECDC4,#1a1a5e)"><i class="fas fa-money-bill-wave"></i></div>
            <h3 style="font-size:1.3rem;margin-bottom:.6rem">Competitive pay</h3>
            <p style="font-size:.95rem;color:var(--gray-500)">LKR 25,000–40,000/month depending on role — among the highest intern salaries in Sri Lanka.</p>
        </div>
        <div class="service-card animate-on-scroll" style="padding:2rem">
            <div class="service-icon" style="width:60px;height:60px;font-size:1.5rem;background:linear-gradient(145deg,#1a1a5e,#FF6B6B)"><i class="fas fa-certificate"></i></div>
            <h3 style="font-size:1.3rem;margin-bottom:.6rem">Certificates & references</h3>
            <p style="font-size:.95rem;color:var(--gray-500)">ISO-certified company reference letter and LinkedIn recommendation from senior management.</p>
        </div>
        <div class="service-card animate-on-scroll" style="padding:2rem">
            <div class="service-icon" style="width:60px;height:60px;font-size:1.5rem;background:linear-gradient(145deg,#FFB347,#1a1a5e)"><i class="fas fa-door-open"></i></div>
            <h3 style="font-size:1.3rem;margin-bottom:.6rem">Path to full-time</h3>
            <p style="font-size:.95rem;color:var(--gray-500)">Top performers are offered permanent positions. 60% of our junior engineers started as interns here.</p>
        </div>
        <div class="service-card animate-on-scroll" style="padding:2rem">
            <div class="service-icon" style="width:60px;height:60px;font-size:1.5rem;background:linear-gradient(145deg,#667eea,#764ba2)"><i class="fas fa-plane"></i></div>
            <h3 style="font-size:1.3rem;margin-bottom:.6rem">Global exposure</h3>
            <p style="font-size:.95rem;color:var(--gray-500)">Work with clients in Singapore and Australia. Outstanding interns may visit our Singapore office.</p>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section style="background:var(--offwhite);padding:5rem 6%">
    <div class="section-header animate-on-scroll">
        <span class="section-label">Process</span>
        <h2 class="section-title">How to <span>join us</span></h2>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:2rem;max-width:1100px;margin:0 auto">
        <?php
        $steps = [
            ['icon'=>'fa-file-alt','num'=>'01','title'=>'Apply online','desc'=>'Fill out the application form with your details, portfolio links, and cover letter.'],
            ['icon'=>'fa-brain','num'=>'02','title'=>'Technical quiz','desc'=>'Complete a 10-question technical quiz tailored to your chosen role. Takes ~15 minutes.'],
            ['icon'=>'fa-envelope','num'=>'03','title'=>'Email notification','desc'=>'We review every application. Top candidates receive a personal email invitation within 5–7 days.'],
            ['icon'=>'fa-handshake','num'=>'04','title'=>'Management interview','desc'=>'Live interview with our CEO, CTO, or Department Head. We want to know YOU, not just your code.'],
            ['icon'=>'fa-rocket','num'=>'05','title'=>'Start your journey','desc'=>'Receive your offer, sign your agreement, and start building real software on day one!'],
        ];
        foreach($steps as $step): ?>
        <div class="animate-on-scroll" style="background:#fff;border-radius:24px;border:var(--border);padding:2rem;box-shadow:var(--shadow-sm);text-align:center">
            <div style="width:56px;height:56px;background:var(--gradient-primary);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.2rem;color:#fff;font-size:1.4rem">
                <i class="fas <?= $step['icon'] ?>"></i>
            </div>
            <div style="font-size:.78rem;font-weight:700;color:var(--accent);letter-spacing:2px;margin-bottom:.4rem"><?= $step['num'] ?></div>
            <h4 style="font-size:1.1rem;margin-bottom:.6rem;color:var(--gray-900)"><?= $step['title'] ?></h4>
            <p style="font-size:.9rem;color:var(--gray-500)"><?= $step['desc'] ?></p>
        </div>
        <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:3rem;padding:2rem;background:linear-gradient(135deg,rgba(26,26,94,.05),rgba(78,205,196,.08));border-radius:20px;border:var(--border);max-width:700px;margin:3rem auto 0">
        <i class="fas fa-star" style="color:var(--secondary);font-size:1.5rem;margin-bottom:1rem;display:block"></i>
        <h3 style="color:var(--gray-900);margin-bottom:.6rem">Top candidates meet our senior management</h3>
        <p style="color:var(--gray-500)">Successful applicants are personally invited for an interview with our <strong>CEO, CTO, and department heads</strong>. This is your chance to shine and show us what you're made of!</p>
    </div>
</section>

<!-- POSITIONS -->
<section id="positions" style="background:#fff;padding:5rem 6%">
    <div class="section-header animate-on-scroll">
        <span class="section-label">Open positions</span>
        <h2 class="section-title">Find your <span>perfect role</span></h2>
        <p class="section-desc"><?= count($positions) ?> internships open right now — all roles paid, all remote-friendly.</p>
    </div>

    <!-- Filters -->
    <div class="filter-tabs" style="margin-bottom:3rem">
        <button class="filter-tab active" data-filter="all">All Roles</button>
        <button class="filter-tab" data-filter="Frontend">Frontend</button>
        <button class="filter-tab" data-filter="Backend">Backend</button>
        <button class="filter-tab" data-filter="Cloud">Cloud</button>
        <button class="filter-tab" data-filter="UI/UX">UI/UX</button>
        <button class="filter-tab" data-filter="Full Stack">Full Stack</button>
    </div>

    <div class="jobs-grid">
        <?php foreach ($positions as $pos): 
            $skills = array_slice(explode(',', $pos['skills_required']), 0, 4);
        ?>
        <div class="job-card animate-on-scroll" data-type="<?= h($pos['type']) ?>">
            <div class="job-card-header">
                <span class="job-type-badge <?= typeBadge($pos['type']) ?>"><?= h($pos['type']) ?></span>
                <h3 class="job-title"><?= h($pos['title']) ?></h3>
                <p class="job-dept"><i class="fas fa-building" style="margin-right:.4rem"></i><?= h($pos['department']) ?> Department</p>
                <div class="job-meta">
                    <span class="job-meta-tag"><i class="fas fa-clock"></i><?= h($pos['duration']) ?></span>
                    <span class="job-meta-tag"><i class="fas fa-users"></i><?= $pos['seats'] ?> seats</span>
                    <span class="job-meta-tag"><i class="fas fa-map-marker-alt"></i>Colombo / Remote</span>
                </div>
            </div>
            <div class="job-card-body">
                <div class="job-salary">
                    LKR <?= number_format($pos['salary_min']) ?> – <?= number_format($pos['salary_max']) ?>
                    <span>/month</span>
                </div>
                <div class="job-skills">
                    <?php foreach($skills as $skill): ?>
                    <span class="skill-tag"><?= h(trim($skill)) ?></span>
                    <?php endforeach; ?>
                </div>
                <p style="font-size:.9rem;color:var(--gray-500);line-height:1.6"><?= h(mb_substr($pos['description'],0,130)) ?>...</p>
            </div>
            <div class="job-card-footer">
                <span class="seats-badge"><i class="fas fa-fire"></i> <?= $pos['seats'] ?> spots left</span>
                <a href="<?= SITE_URL ?>/careers/job.php?slug=<?= h($pos['slug']) ?>" class="btn btn-primary btn-sm">
                    Apply now <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
