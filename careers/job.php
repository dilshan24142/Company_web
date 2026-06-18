<?php
require_once __DIR__ . '/../includes/config.php';

$slug = sanitize($_GET['slug'] ?? '');
if (!$slug) redirect(SITE_URL . '/careers/index.php');

$db  = getDB();
$pos = $db->prepare("SELECT * FROM internship_positions WHERE slug=? AND is_active=1");
$pos->execute([$slug]);
$job = $pos->fetch();
if (!$job) redirect(SITE_URL . '/careers/index.php');

$pageTitle = h($job['title']);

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

$skills = array_map('trim', explode(',', $job['skills_required']));
$responsibilities = array_filter(array_map('trim', explode("\n", $job['responsibilities'])));
$requirements     = array_filter(array_map('trim', explode("\n", $job['requirements'])));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?> · Careers · AwesomeSoftware.lk</title>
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
        <li><a href="<?= SITE_URL ?>/careers/index.php" class="active"><span class="nav-careers">Careers <span class="nav-badge">Hiring!</span></span></a></li>
        <li><a href="<?= SITE_URL ?>/index.php#contact">Contact</a></li>
    </ul>
    <button class="mobile-menu-btn" id="mobileMenuBtn"><i class="fas fa-bars"></i></button>
</nav>
<div class="mobile-nav" id="mobileNav">
    <a href="<?= SITE_URL ?>/index.php">Home</a>
    <a href="<?= SITE_URL ?>/careers/index.php">← All Careers</a>
</div>

<!-- Job Hero -->
<div class="job-detail-hero">
    <div style="max-width:1300px;margin:0 auto;padding:0 6%">
        <a href="<?= SITE_URL ?>/careers/index.php" class="back-link">
            <i class="fas fa-arrow-left"></i> All open positions
        </a>
        <span class="job-type-badge <?= typeBadge($job['type']) ?>" style="display:inline-block;margin-bottom:1rem"><?= h($job['type']) ?></span>
        <h1 style="font-size:clamp(2rem,5vw,3.2rem);margin-bottom:.8rem"><?= h($job['title']) ?></h1>
        <div style="display:flex;flex-wrap:wrap;gap:1.5rem;align-items:center;opacity:.88;font-size:.95rem">
            <span><i class="fas fa-building" style="margin-right:.4rem"></i><?= h($job['department']) ?> Department</span>
            <span><i class="fas fa-clock" style="margin-right:.4rem"></i><?= h($job['duration']) ?></span>
            <span><i class="fas fa-map-marker-alt" style="margin-right:.4rem"></i>Colombo / Remote-friendly</span>
            <span><i class="fas fa-users" style="margin-right:.4rem"></i><?= $job['seats'] ?> seats available</span>
        </div>
    </div>
</div>

<!-- Job Detail Body -->
<div class="job-detail-grid">

    <!-- Main content -->
    <div class="job-detail-main">

        <div class="job-detail-section">
            <h3><i class="fas fa-info-circle"></i> About this role</h3>
            <p style="color:var(--gray-600);line-height:1.8"><?= nl2br(h($job['description'])) ?></p>
        </div>

        <div class="job-detail-section">
            <h3><i class="fas fa-tasks"></i> What you'll do</h3>
            <ul class="responsibility-list">
                <?php foreach($responsibilities as $r): if(!$r) continue; ?>
                <li><?= h(ltrim($r, '•- ')) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="job-detail-section">
            <h3><i class="fas fa-graduation-cap"></i> What we're looking for</h3>
            <ul class="responsibility-list">
                <?php foreach($requirements as $r): if(!$r) continue; ?>
                <li><?= h(ltrim($r, '•- ')) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="job-detail-section">
            <h3><i class="fas fa-tools"></i> Skills & technologies</h3>
            <div style="display:flex;flex-wrap:wrap;gap:.5rem;margin-top:.5rem">
                <?php foreach($skills as $s): ?>
                <span class="skill-tag" style="font-size:.9rem;padding:.4rem 1rem"><?= h($s) ?></span>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="job-detail-section" style="background:linear-gradient(135deg,rgba(26,26,94,.04),rgba(78,205,196,.06));border-radius:0 0 28px 28px">
            <h3><i class="fas fa-gift"></i> What you get</h3>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;margin-top:.5rem">
                <?php
                $perks = [
                    ['icon'=>'fa-money-bill-wave','text'=>'LKR '.number_format($job['salary_min']).'–'.number_format($job['salary_max']).' /month'],
                    ['icon'=>'fa-user-graduate','text'=>'Senior mentor 1-on-1'],
                    ['icon'=>'fa-certificate','text'=>'ISO-certified reference letter'],
                    ['icon'=>'fa-laptop','text'=>'MacBook provided on-site'],
                    ['icon'=>'fa-coffee','text'=>'Free meals & drinks'],
                    ['icon'=>'fa-door-open','text'=>'Path to full-time role'],
                ];
                foreach($perks as $p): ?>
                <div style="display:flex;align-items:center;gap:.8rem;font-size:.93rem;color:var(--gray-700)">
                    <i class="fas <?= $p['icon'] ?>" style="color:var(--accent);width:20px"></i>
                    <?= $p['text'] ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div>
        <div class="sidebar-card">
            <h3>Quick summary</h3>
            <div class="sidebar-info">
                <div class="sidebar-info-item">
                    <i class="fas fa-money-bill-wave"></i>
                    <div>
                        <div style="font-weight:700;color:var(--primary);font-size:1.05rem">LKR <?= number_format($job['salary_min']) ?> – <?= number_format($job['salary_max']) ?></div>
                        <div style="font-size:.8rem;color:var(--gray-500)">per month</div>
                    </div>
                </div>
                <div class="sidebar-info-item">
                    <i class="fas fa-clock"></i>
                    <div><div style="font-weight:600"><?= h($job['duration']) ?></div><div style="font-size:.8rem;color:var(--gray-500)">Duration</div></div>
                </div>
                <div class="sidebar-info-item">
                    <i class="fas fa-users"></i>
                    <div><div style="font-weight:600"><?= $job['seats'] ?> positions</div><div style="font-size:.8rem;color:var(--gray-500)">Available seats</div></div>
                </div>
                <div class="sidebar-info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div><div style="font-weight:600">Colombo 03</div><div style="font-size:.8rem;color:var(--gray-500)">Remote-friendly</div></div>
                </div>
                <div class="sidebar-info-item">
                    <i class="fas fa-building"></i>
                    <div><div style="font-weight:600"><?= h($job['department']) ?></div><div style="font-size:.8rem;color:var(--gray-500)">Department</div></div>
                </div>
            </div>

            <a href="<?= SITE_URL ?>/careers/apply.php?slug=<?= h($job['slug']) ?>" class="btn btn-primary" style="width:100%;justify-content:center;margin-bottom:1rem">
                <i class="fas fa-paper-plane"></i> Apply for this role
            </a>
            <a href="<?= SITE_URL ?>/careers/index.php" class="btn btn-secondary" style="width:100%;justify-content:center">
                <i class="fas fa-arrow-left"></i> Back to all roles
            </a>

            <div style="margin-top:1.5rem;padding:1.2rem;background:rgba(255,107,107,.06);border:1px solid rgba(255,107,107,.2);border-radius:14px;text-align:center">
                <div style="font-size:.82rem;color:var(--gray-500);margin-bottom:.4rem"><i class="fas fa-fire" style="color:var(--secondary)"></i> High demand role</div>
                <div style="font-weight:700;color:var(--secondary)">Only <?= $job['seats'] ?> spots left!</div>
                <div style="font-size:.8rem;color:var(--gray-500);margin-top:.3rem">Applications close soon</div>
            </div>
        </div>

        <!-- Quiz notice -->
        <div class="sidebar-card" style="margin-top:1.5rem;background:linear-gradient(145deg,#1a1a5e,#3d3d99);color:#fff;border:none">
            <div style="text-align:center;margin-bottom:1rem">
                <i class="fas fa-brain" style="font-size:2.5rem;color:var(--accent);margin-bottom:.5rem;display:block"></i>
                <h3 style="color:#fff">Technical quiz included</h3>
            </div>
            <p style="opacity:.85;font-size:.9rem;line-height:1.7;text-align:center">After submitting your details, you'll complete a <strong>10-question technical quiz</strong> tailored to this role. It takes about 15 minutes.</p>
            <div style="background:rgba(255,255,255,.1);border-radius:12px;padding:1rem;margin-top:1rem;font-size:.85rem;opacity:.9">
                <div style="margin-bottom:.4rem"><i class="fas fa-check" style="color:var(--accent)"></i> Role-specific questions</div>
                <div style="margin-bottom:.4rem"><i class="fas fa-check" style="color:var(--accent)"></i> 5 general + 5 technical</div>
                <div><i class="fas fa-check" style="color:var(--accent)"></i> Score shown after submission</div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
