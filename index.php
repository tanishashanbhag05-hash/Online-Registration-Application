<?php
declare(strict_types=1);

$currentYear = (int) date('Y');
$todayIso = date('Y-m-d');

$statesAndTerritories = [
    'Andaman and Nicobar Islands',
    'Andhra Pradesh',
    'Arunachal Pradesh',
    'Assam',
    'Bihar',
    'Chandigarh',
    'Chhattisgarh',
    'Dadra and Nagar Haveli and Daman and Diu',
    'Delhi',
    'Goa',
    'Gujarat',
    'Haryana',
    'Himachal Pradesh',
    'Jammu and Kashmir',
    'Jharkhand',
    'Karnataka',
    'Kerala',
    'Ladakh',
    'Lakshadweep',
    'Madhya Pradesh',
    'Maharashtra',
    'Manipur',
    'Meghalaya',
    'Mizoram',
    'Nagaland',
    'Odisha',
    'Puducherry',
    'Punjab',
    'Rajasthan',
    'Sikkim',
    'Tamil Nadu',
    'Telangana',
    'Tripura',
    'Uttar Pradesh',
    'Uttarakhand',
    'West Bengal',
];

$qualifications = [
    'Secondary School (Class 10)',
    'Higher Secondary (Class 12)',
    'ITI Certificate',
    'Diploma',
    "Bachelor's Degree",
    "Master's Degree",
    'Other',
];

$courses = [
    'B.A. English Literature',
    'B.Com. Honours',
    'B.Sc. Computer Science',
    'B.Sc. Mathematics',
    'BBA (Business Administration)',
    'BCA (Computer Applications)',
    'B.Tech. Software Engineering',
    'M.Sc. Computer Science',
    'MBA (Master of Business Administration)',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online Registration | Horizon Institute of Technology</title>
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
        <div class="status-pill" id="header-progress-pill" aria-live="polite">
          <span class="status-dot" aria-hidden="true"></span>
          <span id="header-progress-text">0% Complete</span>
        </div>

        <button
          type="button"
          class="guide-btn"
          id="guide-toggle-btn"
          aria-expanded="false"
          aria-controls="guide-popover"
        >
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"/>
            <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
            <line x1="12" y1="17" x2="12.01" y2="17"/>
          </svg>
          <span>Form Guide</span>
        </button>

        <div class="guide-popover" id="guide-popover" role="dialog" aria-label="Application guidelines" hidden>
          <div class="guide-popover-head">
            <h2>Quick Guidelines</h2>
            <button type="button" class="guide-close-btn" id="guide-close-btn" aria-label="Close guidelines">&times;</button>
          </div>
          <ul class="guide-list">
            <li><strong>Mobile Number:</strong> Enter a 10-digit number without <code>+91</code> or spaces.</li>
            <li><strong>PIN Code:</strong> Must be 6 digits and cannot begin with <code>0</code>.</li>
            <li><strong>Score / CGPA:</strong> Enter a percentage like <code>88.5%</code> or CGPA like <code>8.6/10</code>.</li>
            <li><strong>Receipt:</strong> Upon submission, an official formatted receipt opens for printing or PDF download.</li>
          </ul>
        </div>
      </div>
    </div>
  </header>

  <section class="hero-banner">
    <div class="container hero-inner">
      <div class="hero-copy">
        <div class="hero-badge">Academic Session 2026–2027</div>
        <h1>Student Application &amp; Registration</h1>
        <p>Complete your personal, residential, academic, and background details below to submit your application to Horizon Institute of Technology.</p>
        <div class="hero-highlights">
          <span class="hero-chip">4 Guided Sections</span>
          <span class="hero-chip">Real-time jQuery Validation</span>
          <span class="hero-chip">Instant Printable Receipt</span>
        </div>
      </div>
    </div>
  </section>

  <main class="main-section">
    <div class="container workspace-grid">
      <aside class="rail-sidebar" aria-label="Application navigation and progress">
        <div class="rail-card">
          <div class="rail-card-header">
            <h2>Progress Tracker</h2>
            <span class="progress-percent" id="progress-percent">0%</span>
          </div>
          <div class="progress-track" id="progress-track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
            <div class="progress-fill" id="progress-fill"></div>
          </div>
          <p class="progress-caption" id="progress-caption">0 of 4 sections complete</p>

          <nav aria-label="Form sections">
            <ul class="step-nav">
              <li>
                <a href="#personal" class="step-nav-link is-active" data-section-link="personal">
                  <span class="step-badge"><span>01</span></span>
                  <span>Personal Details</span>
                </a>
              </li>
              <li>
                <a href="#address" class="step-nav-link" data-section-link="address">
                  <span class="step-badge"><span>02</span></span>
                  <span>Residential Address</span>
                </a>
              </li>
              <li>
                <a href="#education" class="step-nav-link" data-section-link="education">
                  <span class="step-badge"><span>03</span></span>
                  <span>Educational Details</span>
                </a>
              </li>
              <li>
                <a href="#additional" class="step-nav-link" data-section-link="additional">
                  <span class="step-badge"><span>04</span></span>
                  <span>Additional Info</span>
                </a>
              </li>
            </ul>
          </nav>
        </div>

        <div class="rail-card rail-note">
          <h3>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
              <polyline points="14 2 14 8 20 8"/>
              <line x1="16" y1="13" x2="8" y2="13"/>
              <line x1="16" y1="17" x2="8" y2="17"/>
            </svg>
            <span>Instant Confirmation</span>
          </h3>
          <p>After clicking <strong>Submit Application</strong>, your verified registration details will appear as a styled receipt with Print &amp; Save as PDF options.</p>
        </div>
      </aside>

      <div class="form-column">
        <div class="form-legend-bar">
          <span>Please enter accurate details matching your official certificates.</span>
          <span>Fields marked <span class="required-star">*</span> are required.</span>
        </div>

        <div class="error-summary" id="form-error-summary" role="alert" tabindex="-1" hidden>
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="8" x2="12" y2="12"/>
            <line x1="12" y1="16" x2="12.01" y2="16"/>
          </svg>
          <div>
            <strong>Please review your application</strong>
            <p id="form-error-summary-text">Some required fields need attention before submission.</p>
          </div>
        </div>

        <form id="registration-form" action="process.php" method="POST" novalidate>
          <!-- Section 01: Personal Information -->
          <section class="section-card" id="personal" data-section="personal">
            <div class="section-header">
              <span class="section-num">01</span>
              <div>
                <h2>Personal Information</h2>
                <p>Use your legal name exactly as printed on your academic records.</p>
              </div>
            </div>

            <div class="fields-grid">
              <div class="field-group">
                <label for="full_name">Full Name <span class="required-star">*</span></label>
                <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" maxlength="120" autocomplete="name" required>
                <span class="field-error" id="full_name-error" hidden></span>
              </div>

              <div class="field-group">
                <label for="date_of_birth">Date of Birth <span class="required-star">*</span></label>
                <input type="date" id="date_of_birth" name="date_of_birth" min="1900-01-01" max="<?= htmlspecialchars($todayIso, ENT_QUOTES, 'UTF-8') ?>" autocomplete="bday" required>
                <span class="field-error" id="date_of_birth-error" hidden></span>
              </div>

              <div class="field-group full-span">
                <fieldset class="radio-fieldset" id="gender-fieldset">
                  <legend class="field-label">Gender <span class="required-star">*</span></legend>
                  <div class="radio-pills">
                    <label class="radio-pill" for="gender_male">
                      <input type="radio" id="gender_male" name="gender" value="Male" required>
                      <span>Male</span>
                    </label>
                    <label class="radio-pill" for="gender_female">
                      <input type="radio" id="gender_female" name="gender" value="Female">
                      <span>Female</span>
                    </label>
                    <label class="radio-pill" for="gender_other">
                      <input type="radio" id="gender_other" name="gender" value="Other">
                      <span>Other</span>
                    </label>
                  </div>
                </fieldset>
                <span class="field-error" id="gender-error" hidden></span>
              </div>

              <div class="field-group">
                <label for="email">Email Address <span class="required-star">*</span></label>
                <input type="email" id="email" name="email" placeholder="you@example.com" maxlength="254" autocomplete="email" required>
                <span class="field-hint">Format: name@example.com</span>
                <span class="field-error" id="email-error" hidden></span>
              </div>

              <div class="field-group">
                <label for="mobile">Mobile Number <span class="required-star">*</span></label>
                <input type="tel" id="mobile" name="mobile" placeholder="Enter 10 digits" maxlength="10" inputmode="numeric" pattern="[0-9]{10}" autocomplete="tel-national" required>
                <span class="field-hint">10-digit number without country code</span>
                <span class="field-error" id="mobile-error" hidden></span>
              </div>

              <div class="field-group">
                <label for="father_name">Father's Name <span class="required-star">*</span></label>
                <input type="text" id="father_name" name="father_name" placeholder="Enter father's full name" maxlength="120" required>
                <span class="field-error" id="father_name-error" hidden></span>
              </div>

              <div class="field-group">
                <label for="mother_name">Mother's Name <span class="required-star">*</span></label>
                <input type="text" id="mother_name" name="mother_name" placeholder="Enter mother's full name" maxlength="120" required>
                <span class="field-error" id="mother_name-error" hidden></span>
              </div>
            </div>
          </section>

          <!-- Section 02: Address Information -->
          <section class="section-card" id="address" data-section="address">
            <div class="section-header">
              <span class="section-num">02</span>
              <div>
                <h2>Residential Address</h2>
                <p>Provide your current postal address for official correspondence.</p>
              </div>
            </div>

            <div class="fields-grid">
              <div class="field-group full-span">
                <label for="house_address">House Number / Street <span class="required-star">*</span></label>
                <textarea id="house_address" name="address" rows="2" placeholder="House or flat number, street, and locality" maxlength="500" autocomplete="street-address" required></textarea>
                <span class="field-error" id="house_address-error" hidden></span>
              </div>

              <div class="field-group">
                <label for="city">City / Town <span class="required-star">*</span></label>
                <input type="text" id="city" name="city" placeholder="Enter your city or town" maxlength="120" autocomplete="address-level2" required>
                <span class="field-error" id="city-error" hidden></span>
              </div>

              <div class="field-group">
                <label for="district">District <span class="required-star">*</span></label>
                <input type="text" id="district" name="district" placeholder="Enter your district" maxlength="120" autocomplete="address-level3" required>
                <span class="field-error" id="district-error" hidden></span>
              </div>

              <div class="field-group">
                <label for="state">State / Territory <span class="required-star">*</span></label>
                <select id="state" name="state" autocomplete="address-level1" required>
                  <option value="">Select state or territory</option>
                  <?php foreach ($statesAndTerritories as $st): ?>
                    <option value="<?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?></option>
                  <?php endforeach; ?>
                </select>
                <span class="field-error" id="state-error" hidden></span>
              </div>

              <div class="field-group">
                <label for="pin_code">PIN Code <span class="required-star">*</span></label>
                <input type="text" id="pin_code" name="pin_code" placeholder="Enter 6-digit PIN code" maxlength="6" inputmode="numeric" pattern="[1-9][0-9]{5}" autocomplete="postal-code" required>
                <span class="field-hint">6 digits, cannot start with 0</span>
                <span class="field-error" id="pin_code-error" hidden></span>
              </div>
            </div>
          </section>

          <!-- Section 03: Educational Information -->
          <section class="section-card" id="education" data-section="education">
            <div class="section-header">
              <span class="section-num">03</span>
              <div>
                <h2>Educational Details</h2>
                <p>Provide details from your highest completed academic qualification.</p>
              </div>
            </div>

            <div class="fields-grid">
              <div class="field-group">
                <label for="qualification">Highest Qualification <span class="required-star">*</span></label>
                <select id="qualification" name="qualification" required>
                  <option value="">Select qualification</option>
                  <?php foreach ($qualifications as $qual): ?>
                    <option value="<?= htmlspecialchars($qual, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($qual, ENT_QUOTES, 'UTF-8') ?></option>
                  <?php endforeach; ?>
                </select>
                <span class="field-error" id="qualification-error" hidden></span>
              </div>

              <div class="field-group">
                <label for="school">School / College Name <span class="required-star">*</span></label>
                <input type="text" id="school" name="school" placeholder="Enter institution name" maxlength="160" required>
                <span class="field-error" id="school-error" hidden></span>
              </div>

              <div class="field-group">
                <label for="course">Course Applying For <span class="required-star">*</span></label>
                <select id="course" name="course" required>
                  <option value="">Select course</option>
                  <?php foreach ($courses as $course): ?>
                    <option value="<?= htmlspecialchars($course, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($course, ENT_QUOTES, 'UTF-8') ?></option>
                  <?php endforeach; ?>
                </select>
                <span class="field-error" id="course-error" hidden></span>
              </div>

              <div class="field-group">
                <label for="score">Percentage / CGPA <span class="required-star">*</span></label>
                <input type="text" id="score" name="score" placeholder="e.g. 87.5% or 8.4/10" maxlength="24" required>
                <span class="field-hint">Examples: 87.5% or 8.4/10 or 3.7/4</span>
                <span class="field-error" id="score-error" hidden></span>
              </div>

              <div class="field-group">
                <label for="passing_year">Passing Year <span class="required-star">*</span></label>
                <select id="passing_year" name="passing_year" required>
                  <option value="">Select passing year</option>
                  <?php for ($y = $currentYear; $y >= 1900; $y--): ?>
                    <option value="<?= $y ?>"><?= $y ?></option>
                  <?php endfor; ?>
                </select>
                <span class="field-error" id="passing_year-error" hidden></span>
              </div>
            </div>
          </section>

          <!-- Section 04: Additional Information -->
          <section class="section-card" id="additional" data-section="additional">
            <div class="section-header">
              <span class="section-num">04</span>
              <div>
                <h2>Additional Information</h2>
                <p>Share your nationality, languages spoken, and optional remarks.</p>
              </div>
            </div>

            <div class="fields-grid">
              <div class="field-group">
                <label for="nationality">Nationality <span class="required-star">*</span></label>
                <input type="text" id="nationality" name="nationality" placeholder="e.g. Indian" maxlength="120" autocomplete="country-name" required>
                <span class="field-error" id="nationality-error" hidden></span>
              </div>

              <div class="field-group">
                <label for="languages">Languages Known <span class="required-star">*</span></label>
                <input type="text" id="languages" name="languages" placeholder="e.g. English, Hindi, Kannada" maxlength="160" required>
                <span class="field-hint">Separate multiple languages with commas</span>
                <span class="field-error" id="languages-error" hidden></span>
              </div>

              <div class="field-group full-span">
                <div class="field-label-row">
                  <label for="remarks">Additional Remarks (optional)</label>
                  <span class="char-counter" id="remarks-counter">0 / 500</span>
                </div>
                <textarea id="remarks" name="remarks" rows="3" placeholder="Share extracurricular achievements, academic interests, or special notes" maxlength="500"></textarea>
                <span class="field-error" id="remarks-error" hidden></span>
              </div>
            </div>
          </section>

          <div class="form-actions-bar">
            <button type="reset" class="btn btn-secondary" id="reset-form-btn">Reset Form</button>
            <button type="submit" class="btn btn-primary" id="submit-btn">
              <span id="submit-btn-label">Submit Application</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="5" y1="12" x2="19" y2="12"/>
                <polyline points="12 5 19 12 12 19"/>
              </svg>
            </button>
          </div>
        </form>
      </div>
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
