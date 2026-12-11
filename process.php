<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Kolkata');

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function cleanInput(string $key): string
{
    $raw = $_POST[$key] ?? '';
    if (!is_string($raw)) {
        return '';
    }
    return trim($raw);
}

function isValidScore(string $score): bool
{
    if ($score === '') {
        return false;
    }

    if (preg_match('/^(\d{1,3}(?:\.\d{1,2})?)\s*%?$/', $score, $matches)) {
        $pct = (float) $matches[1];
        return $pct >= 0.0 && $pct <= 100.0;
    }

    if (preg_match('/^(\d{1,3}(?:\.\d{1,2})?)\s*\/\s*(\d{1,3}(?:\.\d{1,2})?)$/', $score, $matches)) {
        $num = (float) $matches[1];
        $scale = (float) $matches[2];
        return $scale > 0.0 && $num >= 0.0 && $num <= $scale;
    }

    return false;
}

$isPost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$errors = [];
$data = [];

if ($isPost) {
    $fields = [
        'full_name',
        'date_of_birth',
        'gender',
        'email',
        'mobile',
        'father_name',
        'mother_name',
        'address',
        'city',
        'district',
        'state',
        'pin_code',
        'qualification',
        'school',
        'course',
        'score',
        'passing_year',
        'nationality',
        'languages',
        'remarks',
    ];

    foreach ($fields as $field) {
        $data[$field] = cleanInput($field);
    }

    if (mb_strlen($data['full_name']) < 2 || mb_strlen($data['full_name']) > 120) {
        $errors[] = 'Full Name is required and must be between 2 and 120 characters.';
    }

    $dobObj = DateTimeImmutable::createFromFormat('Y-m-d', $data['date_of_birth']);
    $dobValid = $dobObj !== false && $dobObj->format('Y-m-d') === $data['date_of_birth'];
    $todayObj = new DateTimeImmutable('today');
    $minDobObj = new DateTimeImmutable('1900-01-01');
    if (!$dobValid || $dobObj < $minDobObj || $dobObj > $todayObj) {
        $errors[] = 'A valid Date of Birth between 1900-01-01 and today is required.';
    }

    if (!in_array($data['gender'], ['Male', 'Female', 'Other'], true)) {
        $errors[] = 'Please select a valid Gender option.';
    }

    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please provide a valid Email Address.';
    }

    if (!preg_match('/^[0-9]{10}$/', $data['mobile'])) {
        $errors[] = 'Mobile Number must be exactly 10 digits.';
    }

    if ($data['father_name'] === '') {
        $errors[] = "Father's Name is required.";
    }

    if ($data['mother_name'] === '') {
        $errors[] = "Mother's Name is required.";
    }

    if ($data['address'] === '' || mb_strlen($data['address']) > 500) {
        $errors[] = 'House Number / Street Address is required (max 500 characters).';
    }

    if ($data['city'] === '') {
        $errors[] = 'City / Town is required.';
    }

    if ($data['district'] === '') {
        $errors[] = 'District is required.';
    }

    if ($data['state'] === '') {
        $errors[] = 'State / Territory is required.';
    }

    if (!preg_match('/^[1-9][0-9]{5}$/', $data['pin_code'])) {
        $errors[] = 'PIN Code must be 6 digits and cannot start with 0.';
    }

    if ($data['qualification'] === '') {
        $errors[] = 'Highest Qualification is required.';
    }

    if ($data['school'] === '') {
        $errors[] = 'School / College Name is required.';
    }

    if ($data['course'] === '') {
        $errors[] = 'Course Applying For is required.';
    }

    if (!isValidScore($data['score'])) {
        $errors[] = 'Percentage / CGPA must be a valid score (e.g. 87.5% or 8.4/10).';
    }

    $currentYear = (int) date('Y');
    $passYear = filter_var($data['passing_year'], FILTER_VALIDATE_INT);
    if ($passYear === false || $passYear < 1900 || $passYear > $currentYear) {
        $errors[] = 'Passing Year must be a valid year.';
    }

    if ($data['nationality'] === '') {
        $errors[] = 'Nationality is required.';
    }

    if ($data['languages'] === '') {
        $errors[] = 'Languages Known is required.';
    }

    if (mb_strlen($data['remarks']) > 500) {
        $errors[] = 'Additional Remarks must be 500 characters or fewer.';
    }
}

$isSuccess = $isPost && count($errors) === 0;
$referenceId = $isSuccess ? 'HIT-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3))) : '';
$submittedAt = date('d M Y, h:i A');
$formattedDob = ($isSuccess && isset($dobObj) && $dobObj instanceof DateTimeImmutable)
    ? $dobObj->format('d M Y')
    : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $isSuccess ? 'Registration Receipt | Horizon Institute of Technology' : 'Application Status | Horizon Institute of Technology' ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="topbar">
    <div class="container topbar-inner">
      <a href="index.php" class="brand-link">
        <span class="brand-mark" aria-hidden="true">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 3L2 9l10 6 10-6-10-6z"/>
            <path d="M2 15l10 6 10-6"/>
          </svg>
        </span>
        <span class="brand-text">
          <span class="brand-title">Horizon Institute of Technology</span>
          <span class="brand-subtitle">Online Admissions Portal</span>
        </span>
      </a>

      <div class="topbar-actions">
        <a href="index.php" class="guide-btn">New Application</a>
      </div>
    </div>
  </header>

  <main class="main-section">
    <div class="container receipt-wrapper">
      <?php if (!$isPost): ?>
        <div class="error-state-card">
          <h1>No Application Submitted</h1>
          <p>This page displays your formatted registration receipt after submitting the online application form.</p>
          <a href="index.php" class="btn btn-primary">Go to Registration Form</a>
        </div>
      <?php elseif (!$isSuccess): ?>
        <div class="error-state-card">
          <h1>Unable to Process Application</h1>
          <p>Please fix the following validation issues and submit your application again:</p>
          <ul class="error-state-list">
            <?php foreach ($errors as $error): ?>
              <li><?= h($error) ?></li>
            <?php endforeach; ?>
          </ul>
          <button type="button" class="btn btn-primary" id="go-back-btn">Return to Form</button>
        </div>
      <?php else: ?>
        <div class="receipt-banner">
          <div class="receipt-banner-left">
            <div class="receipt-check" aria-hidden="true">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"/>
              </svg>
            </div>
            <div>
              <h1>Application Submitted Successfully</h1>
              <p>Your registration details have been recorded and formatted below.</p>
            </div>
          </div>

          <div class="receipt-ref-box">
            <span class="receipt-ref-label">Application Reference</span>
            <span class="receipt-ref-code"><?= h($referenceId) ?></span>
          </div>
        </div>

        <div class="receipt-toolbar">
          <div class="receipt-toolbar-group">
            <button type="button" class="btn btn-secondary" id="go-back-btn">Edit Details</button>
            <a href="index.php" class="btn btn-secondary">Submit Another Application</a>
          </div>
          <div class="receipt-toolbar-group">
            <button type="button" class="btn btn-copper" id="save-pdf-btn">Save as PDF</button>
            <button type="button" class="btn btn-primary" id="print-receipt-btn">Print Receipt</button>
          </div>
        </div>

        <article class="receipt-sheet" aria-label="Official Registration Receipt">
          <div class="receipt-sheet-head">
            <div>
              <h2>Horizon Institute of Technology — Registration Summary</h2>
              <span>Academic Session 2026–2027 &middot; Submitted on <?= h($submittedAt) ?></span>
            </div>
            <div class="receipt-meta-tags">
              <span class="meta-tag">Ref: <?= h($referenceId) ?></span>
              <span class="meta-tag">Program: <?= h($data['course']) ?></span>
            </div>
          </div>

          <div class="receipt-sheet-body">
            <section>
              <h3 class="summary-section-title"><span>01</span> Personal Information</h3>
              <div class="summary-grid">
                <div class="summary-item">
                  <span class="summary-label">Full Name</span>
                  <span class="summary-value"><?= h($data['full_name']) ?></span>
                </div>
                <div class="summary-item">
                  <span class="summary-label">Date of Birth</span>
                  <span class="summary-value"><?= h($formattedDob) ?></span>
                </div>
                <div class="summary-item">
                  <span class="summary-label">Gender</span>
                  <span class="summary-value"><?= h($data['gender']) ?></span>
                </div>
                <div class="summary-item">
                  <span class="summary-label">Email Address</span>
                  <span class="summary-value"><?= h($data['email']) ?></span>
                </div>
                <div class="summary-item">
                  <span class="summary-label">Mobile Number</span>
                  <span class="summary-value">+91 <?= h($data['mobile']) ?></span>
                </div>
                <div class="summary-item">
                  <span class="summary-label">Father's Name</span>
                  <span class="summary-value"><?= h($data['father_name']) ?></span>
                </div>
                <div class="summary-item full-span">
                  <span class="summary-label">Mother's Name</span>
                  <span class="summary-value"><?= h($data['mother_name']) ?></span>
                </div>
              </div>
            </section>

            <section>
              <h3 class="summary-section-title"><span>02</span> Residential Address</h3>
              <div class="summary-grid">
                <div class="summary-item full-span">
                  <span class="summary-label">House Number / Street</span>
                  <span class="summary-value"><?= nl2br(h($data['address'])) ?></span>
                </div>
                <div class="summary-item">
                  <span class="summary-label">City / Town</span>
                  <span class="summary-value"><?= h($data['city']) ?></span>
                </div>
                <div class="summary-item">
                  <span class="summary-label">District</span>
                  <span class="summary-value"><?= h($data['district']) ?></span>
                </div>
                <div class="summary-item">
                  <span class="summary-label">State / Territory</span>
                  <span class="summary-value"><?= h($data['state']) ?></span>
                </div>
                <div class="summary-item">
                  <span class="summary-label">PIN Code</span>
                  <span class="summary-value"><?= h($data['pin_code']) ?></span>
                </div>
              </div>
            </section>

            <section>
              <h3 class="summary-section-title"><span>03</span> Educational Details</h3>
              <div class="summary-grid">
                <div class="summary-item">
                  <span class="summary-label">Highest Qualification</span>
                  <span class="summary-value"><?= h($data['qualification']) ?></span>
                </div>
                <div class="summary-item">
                  <span class="summary-label">School / College Name</span>
                  <span class="summary-value"><?= h($data['school']) ?></span>
                </div>
                <div class="summary-item">
                  <span class="summary-label">Course Applying For</span>
                  <span class="summary-value"><?= h($data['course']) ?></span>
                </div>
                <div class="summary-item">
                  <span class="summary-label">Percentage / CGPA</span>
                  <span class="summary-value"><?= h($data['score']) ?></span>
                </div>
                <div class="summary-item full-span">
                  <span class="summary-label">Passing Year</span>
                  <span class="summary-value"><?= h($data['passing_year']) ?></span>
                </div>
              </div>
            </section>

            <section>
              <h3 class="summary-section-title"><span>04</span> Additional Information</h3>
              <div class="summary-grid">
                <div class="summary-item">
                  <span class="summary-label">Nationality</span>
                  <span class="summary-value"><?= h($data['nationality']) ?></span>
                </div>
                <div class="summary-item">
                  <span class="summary-label">Languages Known</span>
                  <span class="summary-value"><?= h($data['languages']) ?></span>
                </div>
                <div class="summary-item full-span">
                  <span class="summary-label">Additional Remarks</span>
                  <span class="summary-value"><?= $data['remarks'] !== '' ? nl2br(h($data['remarks'])) : 'None provided' ?></span>
                </div>
              </div>
            </section>

            <div class="receipt-declaration">
              <strong>Applicant Declaration:</strong> I hereby confirm that all information provided in this application (Reference <strong><?= h($referenceId) ?></strong>) is accurate and complete to the best of my knowledge.
            </div>
          </div>
        </article>
      <?php endif; ?>
    </div>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <span><strong>Horizon Institute of Technology</strong> &middot; Online Admissions Portal</span>
      <span>Academic Registration Web Application</span>
    </div>
  </footer>

  <script src="js/jquery-3.7.1.min.js"></script>
  <script src="js/app.js"></script>
</body>
</html>
