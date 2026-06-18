<?php
// ========================================================
// AwesomeSoftware.lk — Mailer (PHP mail() + headers)
// InfinityFree supports PHP mail() with Gmail relay
// For production, replace with PHPMailer + SMTP App Password
// ========================================================
require_once __DIR__ . '/config.php';

function sendApplicationNotification(array $data): bool {
    $to      = MAIL_TO;
    $subject = '[New Intern Application] ' . $data['position_title'] . ' — ' . $data['full_name'];

    $quizScore = isset($data['quiz_score'], $data['quiz_total']) && $data['quiz_total'] > 0
        ? $data['quiz_score'] . '/' . $data['quiz_total'] . ' (' . round($data['quiz_score']/$data['quiz_total']*100) . '%)'
        : 'N/A';

    $body = "
<!DOCTYPE html>
<html>
<head>
<meta charset='UTF-8'>
<style>
  body{font-family:Inter,Arial,sans-serif;background:#f0f4fa;margin:0;padding:0}
  .wrap{max-width:640px;margin:30px auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,.1)}
  .header{background:linear-gradient(145deg,#1a1a5e,#4ECDC4);padding:32px 36px;color:#fff}
  .header h1{margin:0;font-size:22px;font-weight:700}
  .header p{margin:6px 0 0;opacity:.85;font-size:14px}
  .body{padding:32px 36px}
  .badge{display:inline-block;background:#1a1a5e;color:#fff;padding:4px 14px;border-radius:30px;font-size:12px;font-weight:600;margin-bottom:20px}
  table{width:100%;border-collapse:collapse;margin-bottom:24px}
  td{padding:10px 0;border-bottom:1px solid #e8edf5;font-size:14px;vertical-align:top}
  td:first-child{color:#64748b;width:42%;font-weight:600}
  .score{background:#e8f5e9;border-radius:8px;padding:12px 16px;font-size:15px;font-weight:700;color:#2e7d32;margin-bottom:20px}
  .cover{background:#f7f9ff;border-radius:10px;padding:16px;font-size:14px;color:#334155;white-space:pre-wrap;margin-bottom:20px}
  .footer{background:#f0f4fa;padding:18px 36px;font-size:12px;color:#94a3b8;text-align:center}
  .btn{display:inline-block;background:linear-gradient(145deg,#1a1a5e,#4ECDC4);color:#fff;padding:12px 28px;border-radius:10px;text-decoration:none;font-weight:600;font-size:14px}
</style>
</head>
<body>
<div class='wrap'>
  <div class='header'>
    <h1>⭐ New Intern Application Received</h1>
    <p>AwesomeSoftware.lk — Careers Portal</p>
  </div>
  <div class='body'>
    <span class='badge'>" . h($data['position_title']) . "</span>
    <table>
      <tr><td>Full Name</td><td><strong>" . h($data['full_name']) . "</strong></td></tr>
      <tr><td>Email</td><td><a href='mailto:" . h($data['email']) . "'>" . h($data['email']) . "</a></td></tr>
      <tr><td>Phone</td><td>" . h($data['phone'] ?? '—') . "</td></tr>
      <tr><td>University</td><td>" . h($data['university'] ?? '—') . "</td></tr>
      <tr><td>Year of Study</td><td>" . h($data['year_of_study'] ?? '—') . "</td></tr>
      <tr><td>GPA</td><td>" . h($data['gpa'] ?? '—') . "</td></tr>
      <tr><td>Portfolio</td><td>" . ($data['portfolio_url'] ? "<a href='" . h($data['portfolio_url']) . "'>" . h($data['portfolio_url']) . "</a>" : '—') . "</td></tr>
      <tr><td>GitHub</td><td>" . ($data['github_url'] ? "<a href='" . h($data['github_url']) . "'>" . h($data['github_url']) . "</a>" : '—') . "</td></tr>
      <tr><td>LinkedIn</td><td>" . ($data['linkedin_url'] ? "<a href='" . h($data['linkedin_url']) . "'>" . h($data['linkedin_url']) . "</a>" : '—') . "</td></tr>
      <tr><td>CV File</td><td>" . h($data['cv_filename'] ?? 'Not uploaded') . "</td></tr>
      <tr><td>Applied At</td><td>" . date('d M Y, H:i') . " (Sri Lanka Time)</td></tr>
    </table>
    <div class='score'>📊 Quiz Score: " . $quizScore . "</div>
    <h3 style='color:#1a1a5e;margin-bottom:10px'>Cover Letter / Message:</h3>
    <div class='cover'>" . h($data['cover_letter'] ?? 'Not provided') . "</div>
  </div>
  <div class='footer'>
    AwesomeSoftware.lk · 42 Galle Road, Colombo 03 · hello@awesomesoftware.lk<br>
    This is an automated notification from the Careers Portal.
  </div>
</div>
</body>
</html>";

    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: " . MAIL_FROM_NAME . " <" . MAIL_FROM . ">\r\n";
    $headers .= "Reply-To: " . $data['email'] . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    return mail($to, $subject, $body, $headers);
}

function sendApplicantConfirmation(string $name, string $email, string $position): bool {
    $subject = 'Application Received — ' . SITE_NAME;
    $body = "
<!DOCTYPE html>
<html>
<head>
<meta charset='UTF-8'>
<style>
  body{font-family:Inter,Arial,sans-serif;background:#f0f4fa;margin:0;padding:0}
  .wrap{max-width:600px;margin:30px auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,.1)}
  .header{background:linear-gradient(145deg,#1a1a5e,#4ECDC4);padding:40px 36px;text-align:center;color:#fff}
  .header h1{margin:0;font-size:26px}
  .body{padding:36px;text-align:center}
  .body p{color:#334155;font-size:15px;line-height:1.7;margin-bottom:16px}
  .highlight{background:#f0f4fa;border-radius:12px;padding:20px;margin:24px 0;border-left:4px solid #4ECDC4}
  .footer{background:#f0f4fa;padding:18px;font-size:12px;color:#94a3b8;text-align:center}
</style>
</head>
<body>
<div class='wrap'>
  <div class='header'>
    <div style='font-size:48px;margin-bottom:12px'>🎉</div>
    <h1>Application Submitted!</h1>
  </div>
  <div class='body'>
    <p>Hi <strong>" . h($name) . "</strong>,</p>
    <p>Thank you for applying to <strong>" . h($position) . "</strong> at AwesomeSoftware.lk!</p>
    <p>We have received your application and quiz responses. Our recruitment team reviews every application personally.</p>
    <div class='highlight'>
      <strong>📅 What happens next?</strong><br><br>
      Our team will review your application and quiz performance.<br>
      <strong>Top candidates will be personally invited for a live interview with our senior management team</strong> — including our CEO, CTO, and respective department heads.<br><br>
      You will hear from us within <strong>5–7 business days</strong>.
    </div>
    <p>In the meantime, feel free to build more projects for your portfolio — it always helps! 🚀</p>
    <p style='color:#94a3b8;font-size:13px'>Questions? Email us at <a href='mailto:" . MAIL_FROM . "'>" . MAIL_FROM . "</a></p>
  </div>
  <div class='footer'>
    AwesomeSoftware.lk · 42 Galle Road, Colombo 03, Sri Lanka<br>
    © " . date('Y') . " AwesomeSoftware.lk. All rights reserved.
  </div>
</div>
</body>
</html>";

    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: " . MAIL_FROM_NAME . " <" . MAIL_FROM . ">\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    return mail($email, $subject, $body, $headers);
}
