<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? h($pageTitle) . ' · ' : '' ?>AwesomeSoftware.lk</title>
    <meta name="description" content="<?= isset($metaDesc) ? h($metaDesc) : 'Sri Lanka\'s trusted enterprise software partner. Internship opportunities in Frontend, Backend, Cloud, UI/UX & Full Stack.' ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <?php if (isset($extraHead)) echo $extraHead; ?>
</head>
<body>
    <nav class="navbar" id="navbar">
        <a href="<?= SITE_URL ?>/index.php" class="logo">
            <div class="logo-icon"><i class="fas fa-star"></i></div>
            <span class="logo-text">AwesomeSoftware.lk</span>
        </a>
        <ul class="nav-links">
            <li><a href="<?= SITE_URL ?>/index.php#home" <?= $currentPage==='index.php'?'class="active"':'' ?>>Home</a></li>
            <li><a href="<?= SITE_URL ?>/index.php#about">About</a></li>
            <li><a href="<?= SITE_URL ?>/index.php#services">Services</a></li>
            <li><a href="<?= SITE_URL ?>/index.php#portfolio">Work</a></li>
            <li><a href="<?= SITE_URL ?>/careers/index.php" <?= strpos($currentPage,'careers')!==false||dirname($_SERVER['PHP_SELF'])==='/awesomesoftware/careers'?'class="active"':'' ?>>
                <span class="nav-careers">Careers <span class="nav-badge">Hiring!</span></span>
            </a></li>
            <li><a href="<?= SITE_URL ?>/index.php#contact">Contact</a></li>
        </ul>
        <button class="mobile-menu-btn" id="mobileMenuBtn"><i class="fas fa-bars"></i></button>
    </nav>
    <div class="mobile-nav" id="mobileNav">
        <a href="<?= SITE_URL ?>/index.php">Home</a>
        <a href="<?= SITE_URL ?>/index.php#about">About</a>
        <a href="<?= SITE_URL ?>/index.php#services">Services</a>
        <a href="<?= SITE_URL ?>/index.php#portfolio">Work</a>
        <a href="<?= SITE_URL ?>/careers/index.php">Careers 🔥</a>
        <a href="<?= SITE_URL ?>/index.php#contact">Contact</a>
    </div>
</body>
</html>
