<?php
require_once __DIR__ . '/../includes/config.php';

$slug = sanitize($_GET['slug'] ?? '');
if (!$slug) redirect(SITE_URL . '/careers/index.php');

$db  = getDB();
$pos = $db->prepare("SELECT * FROM internship_positions WHERE slug=? AND is_active=1");
$pos->execute([$slug]);
$job = $pos->fetch();
if (!$job) redirect(SITE_URL . '/careers/index.php');

// Fetch quiz questions: 5 General + 5 role-specific
$qGeneral = $db->prepare("SELECT * FROM quiz_questions WHERE position_type='General' ORDER BY sort_order LIMIT 5");
$qGeneral->execute();
$generalQs = $qGeneral->fetchAll();

$qRole = $db->prepare("SELECT * FROM quiz_questions WHERE position_type=? ORDER BY sort_order LIMIT 5");
$qRole->execute([$job['type']]);
$roleQs = $qRole->fetchAll();

$allQuestions = array_merge($generalQs, $roleQs);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Apply: <?= h($job['title']) ?> · AwesomeSoftware.lk</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
<style>
.step-dots { display:flex; gap:.6rem; justify-content:center; margin-bottom:2rem; }
.step-dot  { width:12px; height:12px; border-radius:50%; background:var(--gray-200); transition:.3s; }
.step-dot.done   { background:var(--accent); }
.step-dot.active { background:var(--primary); transform:scale(1.3); }
.quiz-timer { display:flex; align-items:center; gap:.5rem; font-weight:700; color:var(--primary); font-size:1rem; }
.timer-circle { width:46px; height:46px; border-radius:50%; background:var(--gradient-primary); color:#fff; display:flex; align-items:center; justify-content:center; font-size:.85rem; font-weight:800; }
.score-card { background:var(--gradient-primary); color:#fff; border-radius:20px; padding:2rem; text-align:center; margin-bottom:1.5rem; }
.score-big { font-size:4rem; font-weight:900; line-height:1; }
.quiz-result-item { display:flex; align-items:flex-start; gap:1rem; padding:1rem; border-radius:12px; margin-bottom:.8rem; }
.quiz-result-item.correct { background:#f0fdf4; border:1px solid #86efac; }
.quiz-result-item.wrong   { background:#fef2f2; border:1px solid #fca5a5; }
</style>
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
        <li><a href="<?= SITE_URL ?>/careers/index.php" class="active"><span class="nav-careers">Careers <span class="nav-badge">Hiring!</span></span></a></li>
        <li><a href="<?= SITE_URL ?>/index.php#contact">Contact</a></li>
    </ul>
    <button class="mobile-menu-btn" id="mobileMenuBtn"><i class="fas fa-bars"></i></button>
</nav>

<!-- Page Header -->
<div style="background:linear-gradient(145deg,#0B132B,#1a1a5e);color:#fff;padding:8rem 6% 3rem;text-align:center">
    <a href="<?= SITE_URL ?>/careers/job.php?slug=<?= h($job['slug']) ?>" style="color:rgba(255,255,255,.7);font-size:.9rem;font-weight:600;display:inline-flex;align-items:center;gap:.4rem;margin-bottom:1.5rem">
        <i class="fas fa-arrow-left"></i> Back to job detail
    </a>
    <h1 style="font-size:clamp(1.6rem,4vw,2.8rem);margin-bottom:.6rem">Apply: <?= h($job['title']) ?></h1>
    <p style="opacity:.8;font-size:1rem">Complete 3 steps · Takes about 20 minutes · LKR <?= number_format($job['salary_min']) ?>–<?= number_format($job['salary_max']) ?>/month</p>
</div>

<div class="application-section">
    <div class="application-wrap">

        <!-- Progress -->
        <div class="step-dots">
            <div class="step-dot active" id="dot1"></div>
            <div class="step-dot" id="dot2"></div>
            <div class="step-dot" id="dot3"></div>
        </div>
        <div class="progress-bar-wrap">
            <div class="progress-bar-fill" id="progressBar" style="width:33%"></div>
        </div>

        <!-- ══════════════════════════════════════════
             STEP 1 — Personal Details
        ══════════════════════════════════════════ -->
        <div class="step active" id="step1">
            <div class="app-header">
                <div class="step-title">👤 Your details</div>
                <div class="step-desc">Tell us about yourself. All fields marked <span class="required">*</span> are required.</div>
            </div>
            <div class="form-card">
                <div class="form-row">
                    <div class="form-group">
                        <label>Full Name <span class="required">*</span></label>
                        <input type="text" id="full_name" placeholder="e.g. Sachintha Dilshan" required>
                        <div class="error-msg" id="err_name"></div>
                    </div>
                    <div class="form-group">
                        <label>Email Address <span class="required">*</span></label>
                        <input type="email" id="email" placeholder="your@email.com" required>
                        <div class="error-msg" id="err_email"></div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Phone Number <span class="required">*</span></label>
                        <input type="tel" id="phone" placeholder="+94 7X XXX XXXX" required>
                        <div class="error-msg" id="err_phone"></div>
                    </div>
                    <div class="form-group">
                        <label>Year of Study <span class="required">*</span></label>
                        <select id="year_of_study" required>
                            <option value="">Select year</option>
                            <option>Year 1</option>
                            <option>Year 2</option>
                            <option>Year 3</option>
                            <option>Year 4</option>
                            <option>Graduate</option>
                            <option>Diploma Student</option>
                        </select>
                        <div class="error-msg" id="err_year"></div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>University / Institute <span class="required">*</span></label>
                        <input type="text" id="university" placeholder="e.g. University of Moratuwa" required>
                        <div class="error-msg" id="err_uni"></div>
                    </div>
                    <div class="form-group">
                        <label>Current GPA (if applicable)</label>
                        <input type="text" id="gpa" placeholder="e.g. 3.6 / 4.0">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>GitHub Profile URL</label>
                        <input type="url" id="github_url" placeholder="https://github.com/username">
                    </div>
                    <div class="form-group">
                        <label>Portfolio / Website URL</label>
                        <input type="url" id="portfolio_url" placeholder="https://yourportfolio.com">
                    </div>
                </div>
                <div class="form-group">
                    <label>LinkedIn Profile URL</label>
                    <input type="url" id="linkedin_url" placeholder="https://linkedin.com/in/username">
                </div>
                <div class="form-group">
                    <label>Upload CV / Resume <span class="required">*</span> <small style="color:var(--gray-500)">(PDF, max 5MB)</small></label>
                    <input type="file" id="cv_file" accept=".pdf,.doc,.docx" style="padding:.7rem">
                    <div class="error-msg" id="err_cv"></div>
                </div>
                <div class="form-group">
                    <label>Cover Letter / Why do you want this role? <span class="required">*</span></label>
                    <textarea id="cover_letter" rows="5" placeholder="Tell us what excites you about this position, what you'll bring to the team, and your most relevant project or achievement..." required></textarea>
                    <div class="error-msg" id="err_cover"></div>
                </div>
                <div class="step-nav">
                    <span class="step-indicator">Step 1 of 3</span>
                    <button class="btn btn-primary" onclick="goToStep2()">
                        Next: Technical Quiz <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- ══════════════════════════════════════════
             STEP 2 — Technical Quiz
        ══════════════════════════════════════════ -->
        <div class="step" id="step2">
            <div class="app-header">
                <div class="step-title">🧠 Technical Quiz</div>
                <div class="step-desc">Answer all 10 questions. Mix of general and <?= h($job['type']) ?>-specific questions.</div>
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;flex-wrap:wrap;gap:1rem">
                <div style="font-size:.95rem;color:var(--gray-500)">
                    <i class="fas fa-info-circle" style="color:var(--primary)"></i>
                    <?= count($allQuestions) ?> questions · ~15 minutes
                </div>
                <div class="quiz-timer">
                    <i class="fas fa-clock" style="color:var(--gray-400)"></i>
                    Time: <div class="timer-circle" id="timerDisplay">15:00</div>
                </div>
            </div>

            <form id="quizForm">
            <?php foreach($allQuestions as $i => $q): $n = $i+1; ?>
            <div class="quiz-question" id="qq<?= $n ?>">
                <div class="quiz-q-num">
                    <?= $n <= 5 ? 'General' : h($job['type']) ?> · Question <?= $n ?> of <?= count($allQuestions) ?>
                </div>
                <div class="quiz-q-text"><?= h($q['question']) ?></div>
                <div class="quiz-options">
                    <?php
                    $opts = ['A'=>$q['option_a'],'B'=>$q['option_b'],'C'=>$q['option_c'],'D'=>$q['option_d']];
                    foreach($opts as $letter => $text): ?>
                    <label class="quiz-option" id="opt<?= $n ?><?= $letter ?>" onclick="selectOption(<?= $n ?>,'<?= $letter ?>')">
                        <input type="radio" name="q<?= $n ?>" value="<?= $letter ?>">
                        <div class="option-letter"><?= $letter ?></div>
                        <span><?= h($text) ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
                <div class="quiz-explanation" id="exp<?= $n ?>">
                    <i class="fas fa-lightbulb" style="color:var(--accent);margin-right:.4rem"></i>
                    <strong>Explanation:</strong> <?= h($q['explanation']) ?>
                </div>
                <input type="hidden" name="correct<?= $n ?>" value="<?= h($q['correct_answer']) ?>">
            </div>
            <?php endforeach; ?>
            </form>

            <div class="step-nav">
                <button class="btn btn-secondary" onclick="goToStep(1)">
                    <i class="fas fa-arrow-left"></i> Back
                </button>
                <button class="btn btn-primary" onclick="submitQuiz()">
                    Submit Quiz &amp; Review <i class="fas fa-check"></i>
                </button>
            </div>
        </div>

        <!-- ══════════════════════════════════════════
             STEP 3 — Review & Submit
        ══════════════════════════════════════════ -->
        <div class="step" id="step3">
            <div class="app-header">
                <div class="step-title">✅ Review & Submit</div>
                <div class="step-desc">Check your quiz score and submit your final application.</div>
            </div>

            <!-- Score card injected by JS -->
            <div id="scoreDisplay"></div>

            <!-- Quiz answers review -->
            <div class="form-card" style="margin-bottom:1.5rem">
                <h3 style="margin-bottom:1.2rem;color:var(--gray-900)"><i class="fas fa-list-check" style="color:var(--primary);margin-right:.5rem"></i> Quiz Review</h3>
                <div id="quizReview"></div>
            </div>

            <!-- Final confirmation -->
            <div class="form-card">
                <h3 style="margin-bottom:1.2rem;color:var(--gray-900)"><i class="fas fa-paper-plane" style="color:var(--primary);margin-right:.5rem"></i> Ready to submit?</h3>
                <p style="color:var(--gray-500);margin-bottom:1.5rem;line-height:1.7">
                    Your application for <strong><?= h($job['title']) ?></strong> will be sent to our recruitment team.
                    Top candidates will receive a <strong>personal invitation for a live interview</strong> with senior management within 5–7 business days.
                </p>
                <div style="background:linear-gradient(135deg,rgba(26,26,94,.04),rgba(78,205,196,.06));border-radius:14px;padding:1.2rem 1.5rem;margin-bottom:1.5rem;border-left:4px solid var(--accent)">
                    <strong style="color:var(--gray-900)"><i class="fas fa-star" style="color:var(--accent)"></i> Interview with top management</strong>
                    <p style="font-size:.9rem;color:var(--gray-500);margin-top:.4rem">Shortlisted applicants will have a live interview with our CEO, CTO, or Department Head. We look for passion and potential, not perfection!</p>
                </div>
                <label style="display:flex;align-items:flex-start;gap:.8rem;cursor:pointer;margin-bottom:1.5rem">
                    <input type="checkbox" id="agreeTerms" style="margin-top:3px;width:18px;height:18px">
                    <span style="font-size:.9rem;color:var(--gray-600)">I confirm that all information provided is accurate and I agree to AwesomeSoftware.lk's recruitment process and <a href="#" style="color:var(--primary)">privacy policy</a>.</span>
                </label>
                <div class="step-nav">
                    <button class="btn btn-secondary" onclick="goToStep(2)">
                        <i class="fas fa-arrow-left"></i> Back
                    </button>
                    <button class="btn btn-primary" id="finalSubmitBtn" onclick="finalSubmit()">
                        <i class="fas fa-paper-plane"></i> Submit Application
                    </button>
                </div>
            </div>
        </div>

        <!-- ══════════════════════════════════════════
             SUCCESS SCREEN
        ══════════════════════════════════════════ -->
        <div class="step" id="stepSuccess">
            <div class="form-card">
                <div class="success-screen">
                    <div class="success-icon"><i class="fas fa-check"></i></div>
                    <h2 style="font-size:2.2rem;color:var(--gray-900);margin-bottom:.8rem">Application Submitted! 🎉</h2>
                    <p style="color:var(--gray-500);font-size:1.05rem;max-width:500px;margin:0 auto 2rem;line-height:1.8">
                        Amazing! Your application for <strong><?= h($job['title']) ?></strong> has been received.
                        We've sent a confirmation to your email.
                    </p>
                    <div style="background:linear-gradient(135deg,rgba(26,26,94,.05),rgba(78,205,196,.08));border-radius:20px;padding:2rem;margin-bottom:2rem;border:var(--border)">
                        <h3 style="color:var(--gray-900);margin-bottom:1rem"><i class="fas fa-road" style="color:var(--accent)"></i> What happens next?</h3>
                        <div style="display:flex;flex-direction:column;gap:.8rem;text-align:left">
                            <div style="display:flex;gap:1rem;align-items:flex-start">
                                <span style="background:var(--gradient-primary);color:#fff;border-radius:50%;width:28px;height:28px;display:flex;align-items:center;justify-content:center;font-size:.78rem;font-weight:700;flex-shrink:0">1</span>
                                <span style="color:var(--gray-600)">Our team reviews your profile and quiz results</span>
                            </div>
                            <div style="display:flex;gap:1rem;align-items:flex-start">
                                <span style="background:var(--gradient-primary);color:#fff;border-radius:50%;width:28px;height:28px;display:flex;align-items:center;justify-content:center;font-size:.78rem;font-weight:700;flex-shrink:0">2</span>
                                <span style="color:var(--gray-600)">Top candidates receive a <strong>personal email invitation</strong> within 5–7 business days</span>
                            </div>
                            <div style="display:flex;gap:1rem;align-items:flex-start">
                                <span style="background:var(--gradient-primary);color:#fff;border-radius:50%;width:28px;height:28px;display:flex;align-items:center;justify-content:center;font-size:.78rem;font-weight:700;flex-shrink:0">3</span>
                                <span style="color:var(--gray-600)">Live interview with our <strong>CEO, CTO, or Department Head</strong></span>
                            </div>
                            <div style="display:flex;gap:1rem;align-items:flex-start">
                                <span style="background:var(--gradient-primary);color:#fff;border-radius:50%;width:28px;height:28px;display:flex;align-items:center;justify-content:center;font-size:.78rem;font-weight:700;flex-shrink:0">4</span>
                                <span style="color:var(--gray-600)">Offer letter and start date confirmed 🚀</span>
                            </div>
                        </div>
                    </div>
                    <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap">
                        <a href="<?= SITE_URL ?>/careers/index.php" class="btn btn-secondary">
                            <i class="fas fa-briefcase"></i> View other roles
                        </a>
                        <a href="<?= SITE_URL ?>/index.php" class="btn btn-primary">
                            <i class="fas fa-home"></i> Back to home
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
<script>
const POSITION_ID    = <?= (int)$job['id'] ?>;
const POSITION_TITLE = <?= json_encode($job['title']) ?>;
const POSITION_SLUG  = <?= json_encode($job['slug']) ?>;
const SUBMIT_URL     = '<?= SITE_URL ?>/careers/submit.php';

// Quiz state
const TOTAL_Q = <?= count($allQuestions) ?>;
const CORRECT  = {};
<?php foreach($allQuestions as $i => $q): ?>
CORRECT[<?= $i+1 ?>] = '<?= $q['correct_answer'] ?>';
<?php endforeach; ?>

let userAnswers  = {};
let quizScore    = 0;
let timerInterval = null;
let timeLeft      = 15 * 60; // 15 minutes

// ── Step navigation ───────────────────────────────
function goToStep(n) {
    document.querySelectorAll('.step').forEach(s => s.classList.remove('active'));
    document.getElementById('step' + n).classList.add('active');
    document.querySelectorAll('.step-dot').forEach((d,i) => {
        d.classList.remove('active','done');
        if (i+1 < n) d.classList.add('done');
        if (i+1 === n) d.classList.add('active');
    });
    document.getElementById('progressBar').style.width = (n/3*100) + '%';
    window.scrollTo({top:0,behavior:'smooth'});
}

// ── Step 1 → Step 2 validation ────────────────────
function goToStep2() {
    let ok = true;
    const checks = [
        ['full_name','err_name','Please enter your full name'],
        ['email','err_email','Please enter a valid email'],
        ['phone','err_phone','Please enter your phone number'],
        ['year_of_study','err_year','Please select your year of study'],
        ['university','err_uni','Please enter your university'],
        ['cover_letter','err_cover','Please write a cover letter (min 50 chars)'],
    ];
    checks.forEach(([id,errId,msg]) => {
        const el  = document.getElementById(id);
        const err = document.getElementById(errId);
        const val = el.value.trim();
        if (!val || (id==='cover_letter' && val.length < 50) ||
            (id==='email' && !/\S+@\S+\.\S+/.test(val))) {
            err.textContent = msg; ok = false;
        } else { err.textContent = ''; }
    });
    if (!ok) return;
    goToStep(2);
    startTimer();
}

// ── Timer ─────────────────────────────────────────
function startTimer() {
    if (timerInterval) return;
    timerInterval = setInterval(() => {
        timeLeft--;
        const m = String(Math.floor(timeLeft/60)).padStart(2,'0');
        const s = String(timeLeft%60).padStart(2,'0');
        const display = document.getElementById('timerDisplay');
        if (display) display.textContent = m+':'+s;
        if (timeLeft <= 0) { clearInterval(timerInterval); submitQuiz(); }
    }, 1000);
}

// ── Select quiz option ────────────────────────────
function selectOption(qNum, letter) {
    userAnswers[qNum] = letter;
    const opts = ['A','B','C','D'];
    opts.forEach(l => {
        const el = document.getElementById('opt'+qNum+l);
        if (el) el.classList.remove('selected');
    });
    const sel = document.getElementById('opt'+qNum+letter);
    if (sel) sel.classList.add('selected');
}

// ── Submit quiz ───────────────────────────────────
function submitQuiz() {
    clearInterval(timerInterval);

    // Check unanswered
    let unanswered = [];
    for (let i=1; i<=TOTAL_Q; i++) {
        if (!userAnswers[i]) unanswered.push(i);
    }
    if (unanswered.length > 0 && timeLeft > 0) {
        if (!confirm(`You have ${unanswered.length} unanswered question(s). Submit anyway?`)) return;
    }

    // Calculate score
    quizScore = 0;
    for (let i=1; i<=TOTAL_Q; i++) {
        if (userAnswers[i] === CORRECT[i]) quizScore++;
    }

    // Show correct/wrong on options
    for (let i=1; i<=TOTAL_Q; i++) {
        const ua = userAnswers[i];
        const ca = CORRECT[i];
        ['A','B','C','D'].forEach(l => {
            const el = document.getElementById('opt'+i+l);
            if (!el) return;
            el.classList.remove('selected','correct','wrong');
            if (l === ca) el.classList.add('correct');
            else if (l === ua && ua !== ca) el.classList.add('wrong');
        });
        const exp = document.getElementById('exp'+i);
        if (exp) exp.classList.add('show');
    }

    buildStep3();
    goToStep(3);
}

// ── Build step 3 ──────────────────────────────────
function buildStep3() {
    const pct   = Math.round(quizScore/TOTAL_Q*100);
    const color = pct>=80?'#22c55e':pct>=60?'#f59e0b':'#ef4444';
    const msg   = pct>=80?'Excellent! 🚀':pct>=60?'Good job! 👍':'Keep learning! 📚';

    document.getElementById('scoreDisplay').innerHTML = `
        <div class="score-card" style="margin-bottom:1.5rem">
            <div class="score-big">${quizScore}/${TOTAL_Q}</div>
            <div style="font-size:1.1rem;margin:.4rem 0;opacity:.9">${pct}% · ${msg}</div>
            <div style="font-size:.85rem;opacity:.75">We evaluate your full application — not just the score. Honest answers matter!</div>
        </div>`;

    const reviewHtml = Array.from({length:TOTAL_Q},(_,i)=>{
        const n  = i+1;
        const ua = userAnswers[n] || '—';
        const ca = CORRECT[n];
        const ok = ua === ca;
        const qEl = document.getElementById('qq'+n);
        const questionText = qEl ? qEl.querySelector('.quiz-q-text').textContent : '';
        return `<div class="quiz-result-item ${ok?'correct':'wrong'}">
            <i class="fas fa-${ok?'check':'times'}-circle" style="color:${ok?'#22c55e':'#ef4444'};margin-top:3px;font-size:1.1rem;flex-shrink:0"></i>
            <div>
                <div style="font-size:.88rem;font-weight:600;color:var(--gray-900);margin-bottom:.2rem">Q${n}: ${questionText.substring(0,80)}${questionText.length>80?'...':''}</div>
                <div style="font-size:.82rem;color:var(--gray-500)">Your answer: <strong>${ua}</strong> · Correct: <strong>${ca}</strong></div>
            </div>
        </div>`;
    }).join('');
    document.getElementById('quizReview').innerHTML = reviewHtml;
}

// ── Final submit ──────────────────────────────────
async function finalSubmit() {
    if (!document.getElementById('agreeTerms').checked) {
        alert('Please agree to the terms before submitting.'); return;
    }

    const btn = document.getElementById('finalSubmitBtn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
    btn.disabled = true;

    const fd = new FormData();
    fd.append('position_id',    POSITION_ID);
    fd.append('position_title', POSITION_TITLE);
    fd.append('full_name',      document.getElementById('full_name').value);
    fd.append('email',          document.getElementById('email').value);
    fd.append('phone',          document.getElementById('phone').value);
    fd.append('year_of_study',  document.getElementById('year_of_study').value);
    fd.append('university',     document.getElementById('university').value);
    fd.append('gpa',            document.getElementById('gpa').value);
    fd.append('github_url',     document.getElementById('github_url').value);
    fd.append('portfolio_url',  document.getElementById('portfolio_url').value);
    fd.append('linkedin_url',   document.getElementById('linkedin_url').value);
    fd.append('cover_letter',   document.getElementById('cover_letter').value);
    fd.append('quiz_score',     quizScore);
    fd.append('quiz_total',     TOTAL_Q);
    fd.append('quiz_answers',   JSON.stringify(userAnswers));

    const cvFile = document.getElementById('cv_file').files[0];
    if (cvFile) fd.append('cv_file', cvFile);

    try {
        const res  = await fetch(SUBMIT_URL, {method:'POST', body:fd});
        const data = await res.json();
        if (data.success) {
            document.querySelectorAll('.step').forEach(s=>s.classList.remove('active'));
            document.getElementById('stepSuccess').classList.add('active');
            document.querySelectorAll('.step-dot').forEach(d=>d.classList.add('done'));
            document.getElementById('progressBar').style.width='100%';
            window.scrollTo({top:0,behavior:'smooth'});
        } else {
            alert('Error: ' + (data.error||'Something went wrong. Please try again.'));
            btn.innerHTML = '<i class="fas fa-paper-plane"></i> Submit Application';
            btn.disabled = false;
        }
    } catch(e) {
        alert('Network error. Please check your connection and try again.');
        btn.innerHTML = '<i class="fas fa-paper-plane"></i> Submit Application';
        btn.disabled = false;
    }
}
</script>
</body>
</html>
