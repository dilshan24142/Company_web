<footer class="footer">
    <div class="footer-content">
        <div class="footer-brand">
            <a href="<?= SITE_URL ?>/index.php" class="logo">
                <div class="logo-icon"><i class="fas fa-star"></i></div>
                <span class="logo-text">AwesomeSoftware.lk</span>
            </a>
            <p>Excellence in software engineering · ISO 27001 · SOC2 · Proudly Sri Lankan</p>
            <div class="footer-social">
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                <a href="#"><i class="fab fa-x-twitter"></i></a>
                <a href="#"><i class="fab fa-github"></i></a>
            </div>
        </div>
        <div class="footer-links">
            <h4>Company</h4>
            <ul>
                <li><a href="<?= SITE_URL ?>/index.php#about">About</a></li>
                <li><a href="<?= SITE_URL ?>/careers/index.php">Careers</a></li>
                <li><a href="#">News</a></li>
            </ul>
        </div>
        <div class="footer-links">
            <h4>Solutions</h4>
            <ul>
                <li><a href="#">Cloud</a></li>
                <li><a href="#">Data &amp; AI</a></li>
                <li><a href="#">Security</a></li>
            </ul>
        </div>
        <div class="footer-links">
            <h4>Internships</h4>
            <ul>
                <li><a href="<?= SITE_URL ?>/careers/index.php?type=Frontend">Frontend</a></li>
                <li><a href="<?= SITE_URL ?>/careers/index.php?type=Backend">Backend</a></li>
                <li><a href="<?= SITE_URL ?>/careers/index.php?type=Cloud">Cloud</a></li>
                <li><a href="<?= SITE_URL ?>/careers/index.php?type=UI%2FUX">UI/UX</a></li>
                <li><a href="<?= SITE_URL ?>/careers/index.php?type=Full+Stack">Full Stack</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© <?= date('Y') ?> AwesomeSoftware.lk. All rights reserved. | A proud Sri Lankan enterprise.</p>
        <p><a href="<?= SITE_URL ?>/careers/index.php" style="color:var(--accent)">🚀 We are hiring interns!</a></p>
    </div>
</footer>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
<?php if (isset($extraScripts)) echo $extraScripts; ?>
