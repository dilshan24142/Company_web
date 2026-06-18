<?php
require_once __DIR__ . '/../includes/config.php';

// Simple password protection
$ADMIN_PASS = 'awesome2026'; // CHANGE THIS!
session_start();
if ($_POST['pass'] ?? '' === $ADMIN_PASS) $_SESSION['admin'] = true;
if (!($_SESSION['admin'] ?? false)) {
    if (($_POST['pass'] ?? '') === $ADMIN_PASS) {
        $_SESSION['admin'] = true;
    } else {
        ?><!DOCTYPE html>
        <html><head><meta charset="UTF-8"><title>Admin Login</title>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
        <style>*{margin:0;padding:0;box-sizing:border-box}body{font-family:Inter,sans-serif;background:linear-gradient(145deg,#0B132B,#1a1a5e);min-height:100vh;display:flex;align-items:center;justify-content:center}.box{background:#fff;border-radius:24px;padding:3rem;width:360px;box-shadow:0 30px 60px rgba(0,0,0,.3);text-align:center}h2{margin-bottom:1.5rem;color:#1a1a5e}input{width:100%;padding:1rem;border:1.5px solid #e2e8f0;border-radius:12px;font-size:1rem;margin-bottom:1rem;font-family:inherit}button{width:100%;padding:1rem;background:linear-gradient(145deg,#1a1a5e,#4ECDC4);color:#fff;border:none;border-radius:12px;font-size:1rem;font-weight:600;cursor:pointer}</style>
        </head><body><div class="box">
        <h2>⭐ Admin Panel</h2>
        <form method="POST"><input type="password" name="pass" placeholder="Admin password" autofocus><button>Login</button></form>
        </div></body></html><?php exit;
    }
}

$db = getDB();

// Handle status update
if ($_POST['action'] ?? '' === 'update_status') {
    $db->prepare("UPDATE applications SET status=? WHERE id=?")->execute([$_POST['status'],$_POST['id']]);
    header('Location: '.$_SERVER['PHP_SELF']); exit;
}

// Filters
$status   = $_GET['status'] ?? 'all';
$type     = $_GET['type']   ?? 'all';
$search   = sanitize($_GET['q'] ?? '');

$where = ['1=1'];
$params = [];
if ($status !== 'all') { $where[] = 'a.status=?'; $params[] = $status; }
if ($type   !== 'all') { $where[] = 'ip.type=?';   $params[] = $type; }
if ($search) { $where[] = '(a.full_name LIKE ? OR a.email LIKE ? OR a.university LIKE ?)'; $params = array_merge($params,array_fill(0,3,"%$search%")); }

$sql  = "SELECT a.*, ip.type as pos_type FROM applications a LEFT JOIN internship_positions ip ON a.position_id=ip.id WHERE " . implode(' AND ',$where) . " ORDER BY a.submitted_at DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$apps = $stmt->fetchAll();

// Stats
$stats = $db->query("SELECT status,COUNT(*) as cnt FROM applications GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
$total = array_sum($stats);

function statusColor(string $s): string {
    return match($s){
        'pending'=>'#f59e0b','reviewing'=>'#3b82f6','invited'=>'#8b5cf6',
        'hired'=>'#22c55e','rejected'=>'#ef4444',default=>'#94a3b8'
    };
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Panel · AwesomeSoftware.lk</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Inter,sans-serif;background:#f0f4fa;color:#334155}
.sidebar{position:fixed;left:0;top:0;bottom:0;width:240px;background:linear-gradient(180deg,#0B132B,#1a1a5e);color:#fff;padding:2rem 1.5rem;z-index:10}
.sidebar .logo{font-size:1.1rem;font-weight:700;margin-bottom:2.5rem;display:flex;align-items:center;gap:.7rem}
.nav-item{display:flex;align-items:center;gap:.8rem;padding:.8rem 1rem;border-radius:12px;margin-bottom:.4rem;color:rgba(255,255,255,.7);font-weight:500;cursor:pointer;text-decoration:none;transition:.2s}
.nav-item:hover,.nav-item.active{background:rgba(255,255,255,.1);color:#fff}
.main{margin-left:240px;padding:2rem}
.topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem;flex-wrap:wrap;gap:1rem}
.topbar h1{font-size:1.8rem;color:#1a202c}
.stat-row{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:1.2rem;margin-bottom:2rem}
.stat-box{background:#fff;border-radius:16px;padding:1.4rem;border:1px solid rgba(26,26,94,.08);box-shadow:0 4px 12px rgba(0,0,0,.04)}
.stat-box .num{font-size:2.2rem;font-weight:800;line-height:1}
.stat-box .label{font-size:.82rem;color:#64748b;margin-top:.3rem}
.filters{background:#fff;border-radius:16px;padding:1.2rem 1.5rem;margin-bottom:1.5rem;display:flex;flex-wrap:wrap;gap:1rem;align-items:center;border:1px solid rgba(26,26,94,.08)}
.filters input,.filters select{padding:.6rem .9rem;border:1.5px solid #e2e8f0;border-radius:10px;font-family:inherit;font-size:.88rem}
.filters button{padding:.6rem 1.2rem;background:linear-gradient(135deg,#1a1a5e,#4ECDC4);color:#fff;border:none;border-radius:10px;font-weight:600;cursor:pointer;font-size:.88rem}
.table-wrap{background:#fff;border-radius:16px;border:1px solid rgba(26,26,94,.08);overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,.04)}
table{width:100%;border-collapse:collapse}
th{background:#f8fafc;padding:.9rem 1rem;text-align:left;font-size:.8rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid #e2e8f0}
td{padding:.9rem 1rem;border-bottom:1px solid #f1f5f9;font-size:.88rem;vertical-align:middle}
tr:last-child td{border-bottom:none}
tr:hover td{background:#f9fafb}
.badge{padding:.25rem .7rem;border-radius:20px;font-size:.75rem;font-weight:700;color:#fff;display:inline-block}
.score-bar{background:#e2e8f0;border-radius:10px;height:6px;width:80px;display:inline-block;vertical-align:middle;margin-right:.5rem;overflow:hidden}
.score-fill{height:100%;background:linear-gradient(90deg,#4ECDC4,#1a1a5e);border-radius:10px}
select.status-select{padding:.3rem .6rem;border:1.5px solid #e2e8f0;border-radius:8px;font-size:.82rem;font-family:inherit;cursor:pointer}
.btn-view{background:none;border:1.5px solid #e2e8f0;padding:.3rem .8rem;border-radius:8px;font-size:.8rem;cursor:pointer;color:#334155;transition:.2s}
.btn-view:hover{border-color:#1a1a5e;color:#1a1a5e}
.modal{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:100;align-items:center;justify-content:center;padding:1rem}
.modal.open{display:flex}
.modal-box{background:#fff;border-radius:20px;max-width:700px;width:100%;max-height:90vh;overflow-y:auto;padding:2.5rem}
.modal-box h2{margin-bottom:1.5rem}
.detail-grid{display:grid;grid-template-columns:1fr 1fr;gap:.6rem .8rem;margin-bottom:1.5rem}
.detail-item{font-size:.9rem}.detail-item span:first-child{color:#64748b;font-size:.8rem;display:block;font-weight:600}
@media(max-width:800px){.sidebar{width:100%;position:static;height:auto}.main{margin-left:0}}
</style>
</head>
<body>
<div class="sidebar">
    <div class="logo"><i class="fas fa-star"></i> AwesomeSoftware</div>
    <a class="nav-item active" href="admin.php"><i class="fas fa-users"></i> Applications</a>
    <a class="nav-item" href="../careers/index.php" target="_blank"><i class="fas fa-external-link-alt"></i> View Site</a>
    <a class="nav-item" href="?logout=1" onclick="<?php if(isset($_GET['logout'])){session_destroy();header('Location: admin.php');exit;}?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="main">
    <div class="topbar">
        <h1>📋 Intern Applications</h1>
        <div style="font-size:.9rem;color:#64748b"><?= date('D, d M Y') ?> · Sri Lanka Time</div>
    </div>

    <!-- Stats -->
    <div class="stat-row">
        <div class="stat-box"><div class="num" style="color:#1a1a5e"><?= $total ?></div><div class="label">Total applications</div></div>
        <div class="stat-box"><div class="num" style="color:#f59e0b"><?= $stats['pending'] ?? 0 ?></div><div class="label">Pending review</div></div>
        <div class="stat-box"><div class="num" style="color:#8b5cf6"><?= $stats['invited'] ?? 0 ?></div><div class="label">Invited to interview</div></div>
        <div class="stat-box"><div class="num" style="color:#22c55e"><?= $stats['hired'] ?? 0 ?></div><div class="label">Hired</div></div>
        <div class="stat-box"><div class="num" style="color:#ef4444"><?= $stats['rejected'] ?? 0 ?></div><div class="label">Rejected</div></div>
    </div>

    <!-- Filters -->
    <form method="GET" class="filters">
        <input type="text" name="q" placeholder="🔍 Search name / email..." value="<?= h($search) ?>">
        <select name="status">
            <option value="all">All statuses</option>
            <?php foreach(['pending','reviewing','invited','hired','rejected'] as $s): ?>
            <option value="<?= $s ?>" <?= $status===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="type">
            <option value="all">All roles</option>
            <?php foreach(['Frontend','Backend','Cloud','UI/UX','Full Stack'] as $t): ?>
            <option value="<?= h($t) ?>" <?= $type===$t?'selected':'' ?>><?= h($t) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit"><i class="fas fa-search"></i> Filter</button>
        <a href="admin.php" style="padding:.6rem 1rem;color:#64748b;font-size:.88rem">Clear</a>
    </form>

    <!-- Table -->
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th><th>Applicant</th><th>Role</th><th>University</th>
                    <th>Quiz Score</th><th>Status</th><th>Date</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!$apps): ?>
                <tr><td colspan="8" style="text-align:center;padding:3rem;color:#64748b">No applications found.</td></tr>
                <?php endif; ?>
                <?php foreach($apps as $app): 
                    $pct = $app['quiz_total'] > 0 ? round($app['quiz_score']/$app['quiz_total']*100) : 0;
                ?>
                <tr>
                    <td style="color:#94a3b8;font-size:.82rem">#<?= $app['id'] ?></td>
                    <td>
                        <div style="font-weight:600"><?= h($app['full_name']) ?></div>
                        <div style="font-size:.8rem;color:#64748b"><?= h($app['email']) ?></div>
                    </td>
                    <td>
                        <span class="badge" style="background:<?= match($app['pos_type']??''){
                            'Frontend'=>'#667eea','Backend'=>'#f5576c','Cloud'=>'#4facfe',
                            'UI/UX'=>'#43e97b','Full Stack'=>'#ff6b6b',default=>'#94a3b8'} ?>">
                            <?= h($app['pos_type'] ?? '—') ?>
                        </span>
                    </td>
                    <td style="font-size:.85rem"><?= h($app['university']) ?></td>
                    <td>
                        <div class="score-bar"><div class="score-fill" style="width:<?= $pct ?>%"></div></div>
                        <?= $app['quiz_score'] ?>/<?= $app['quiz_total'] ?> (<?= $pct ?>%)
                    </td>
                    <td>
                        <form method="POST" style="display:inline">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="id" value="<?= $app['id'] ?>">
                            <select name="status" class="status-select" onchange="this.form.submit()" style="color:<?= statusColor($app['status']) ?>">
                                <?php foreach(['pending','reviewing','invited','hired','rejected'] as $s): ?>
                                <option value="<?= $s ?>" <?= $app['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </td>
                    <td style="font-size:.8rem;color:#64748b"><?= date('d M Y', strtotime($app['submitted_at'])) ?></td>
                    <td>
                        <button class="btn-view" onclick='openModal(<?= json_encode($app) ?>)'>
                            <i class="fas fa-eye"></i> View
                        </button>
                        <?php if($app['cv_filename']): ?>
                        <a href="<?= SITE_URL ?>/uploads/<?= h($app['cv_filename']) ?>" target="_blank" class="btn-view" style="margin-left:.3rem">
                            <i class="fas fa-file-pdf"></i> CV
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Detail Modal -->
<div class="modal" id="detailModal" onclick="if(event.target===this)closeModal()">
    <div class="modal-box">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem">
            <h2 id="modalTitle">Applicant Details</h2>
            <button onclick="closeModal()" style="background:none;border:none;font-size:1.5rem;cursor:pointer;color:#64748b">×</button>
        </div>
        <div id="modalContent"></div>
    </div>
</div>

<script>
function openModal(app) {
    const pct = app.quiz_total > 0 ? Math.round(app.quiz_score/app.quiz_total*100) : 0;
    document.getElementById('modalTitle').textContent = '👤 ' + app.full_name;
    document.getElementById('modalContent').innerHTML = `
        <div class="detail-grid">
            <div class="detail-item"><span>Email</span>${app.email}</div>
            <div class="detail-item"><span>Phone</span>${app.phone||'—'}</div>
            <div class="detail-item"><span>University</span>${app.university||'—'}</div>
            <div class="detail-item"><span>Year of Study</span>${app.year_of_study||'—'}</div>
            <div class="detail-item"><span>GPA</span>${app.gpa||'—'}</div>
            <div class="detail-item"><span>Applied Position</span>${app.position_title}</div>
            <div class="detail-item"><span>Quiz Score</span>${app.quiz_score}/${app.quiz_total} (${pct}%)</div>
            <div class="detail-item"><span>Status</span>${app.status}</div>
            <div class="detail-item"><span>GitHub</span>${app.github_url?'<a href="'+app.github_url+'" target="_blank">View Profile</a>':'—'}</div>
            <div class="detail-item"><span>Portfolio</span>${app.portfolio_url?'<a href="'+app.portfolio_url+'" target="_blank">View Portfolio</a>':'—'}</div>
            <div class="detail-item"><span>LinkedIn</span>${app.linkedin_url?'<a href="'+app.linkedin_url+'" target="_blank">View Profile</a>':'—'}</div>
            <div class="detail-item"><span>Applied At</span>${app.submitted_at}</div>
        </div>
        <div style="background:#f8fafc;border-radius:12px;padding:1.2rem;margin-top:.5rem">
            <div style="font-size:.82rem;font-weight:700;color:#64748b;margin-bottom:.6rem">COVER LETTER</div>
            <p style="font-size:.92rem;line-height:1.7;white-space:pre-wrap">${app.cover_letter||'—'}</p>
        </div>
    `;
    document.getElementById('detailModal').classList.add('open');
}
function closeModal() {
    document.getElementById('detailModal').classList.remove('open');
}
</script>
<?php if(isset($_GET['logout'])){session_destroy();header('Location: admin.php');exit;} ?>
</body>
</html>
