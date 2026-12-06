<?php

declare(strict_types=1);

use InternApply\ApplicationValidator;

/** @var array<string, mixed> $old */
/** @var array<string, string> $errors */
$old = $old ?? [];
$errors = $errors ?? [];

$e = static fn(?string $val): string => ApplicationValidator::escape($val);

$fieldVal = static function (string $key) use ($old, $e): string {
    $val = $old[$key] ?? '';
    return is_string($val) ? $e($val) : '';
};

$fieldErr = static function (string $key) use ($errors, $e): string {
    return isset($errors[$key]) ? $e($errors[$key]) : '';
};

$hasErrClass = static function (string $key) use ($errors): string {
    return isset($errors[$key]) ? ' is-invalid' : '';
};

$selectedSkills = static function (string $key) use ($old): array {
    $val = $old[$key] ?? [];
    return is_array($val) ? $val : [];
};

$stepFieldMap = [
    1 => ['full_name', 'dob', 'gender', 'email', 'mobile', 'address'],
    2 => ['college_name', 'university', 'degree', 'branch', 'semester', 'cgpa'],
    3 => ['programming_languages', 'frontend_technologies', 'backend_technologies', 'database_technologies'],
    4 => ['domain', 'duration', 'work_mode', 'reason'],
    5 => ['github_url', 'linkedin_url'],
];

$initialStep = 1;
if (count($errors) > 0) {
    foreach ($stepFieldMap as $stepNum => $fields) {
        foreach ($fields as $fieldName) {
            if (isset($errors[$fieldName])) {
                $initialStep = $stepNum;
                break 2;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InternApply — Student Internship Application Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body id="top">
    <!-- Navigation Bar -->
    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php" class="brand" aria-label="InternApply Home">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                    </svg>
                </span>
                <span class="brand-text">
                    <strong>InternApply</strong>
                    <small>Student Internship Portal</small>
                </span>
            </a>

            <button type="button" class="nav-toggle" id="nav-toggle-btn" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="primary-nav">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>

            <nav class="header-nav" id="primary-nav" aria-label="Primary Navigation">
                <a href="index.php" class="nav-link is-active">Home</a>
                <a href="#about" class="nav-link">About</a>
                <a href="#application-form" class="nav-link">Internship Application</a>
                <a href="#contact" class="nav-link">Contact</a>
                <a href="#application-form" class="btn btn-primary btn-sm nav-cta">Apply Now</a>
            </nav>
        </div>
    </header>

    <main class="page-main">
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="container hero-grid">
                <div class="hero-content">
                    <div class="hero-kicker">
                        <span>2026 – 2027 Internship Intake</span>
                    </div>
                    <h1>Launch Your Career With the <span class="text-accent">Right Internship</span></h1>
                    <p class="hero-subtitle">
                        Build your future with opportunities designed for ambitious students and emerging professionals.
                    </p>
                    <div class="hero-actions">
                        <a href="#application-form" class="btn btn-primary btn-lg">
                            <span>Apply Now</span>
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                        <a href="#how-it-works" class="btn btn-secondary btn-lg">Explore Opportunities</a>
                    </div>
                </div>

                <div class="hero-media">
                    <div class="hero-image-frame">
                        <img
                            src="assets/img/hero-student.jpg"
                            alt="University student holding a laptop ready to apply for internships"
                            class="hero-student-img"
                            width="560"
                            height="420"
                        >
                    </div>
                </div>
            </div>

            <!-- 4 Feature Cards -->
            <div class="container">
                <div class="feature-grid">
                    <article class="feature-card">
                        <div class="feature-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                            </svg>
                        </div>
                        <h3>Simple Application Process</h3>
                        <p>A guided, step-by-step application.</p>
                    </article>

                    <article class="feature-card">
                        <div class="feature-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </div>
                        <h3>Student Focused</h3>
                        <p>Designed for students across all disciplines.</p>
                    </article>

                    <article class="feature-card">
                        <div class="feature-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                                <polyline points="2 17 12 22 22 17"></polyline>
                                <polyline points="2 12 12 17 22 12"></polyline>
                            </svg>
                        </div>
                        <h3>Multiple Domains</h3>
                        <p>Apply for internships in your area of interest.</p>
                    </article>

                    <article class="feature-card">
                        <div class="feature-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                        </div>
                        <h3>Instant Confirmation</h3>
                        <p>Get an application reference after submission.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- How It Works Section -->
        <section class="how-section" id="how-it-works">
            <div class="container">
                <div class="section-heading section-heading-center">
                    <h2>How It Works</h2>
                    <p>Complete your internship application in three straightforward steps.</p>
                </div>

                <div class="how-steps-row">
                    <div class="how-step-item">
                        <div class="how-step-icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                            </svg>
                        </div>
                        <h3>1. Fill the Application</h3>
                        <p>Provide your details in a few steps</p>
                    </div>

                    <div class="how-step-arrow" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </div>

                    <div class="how-step-item">
                        <div class="how-step-icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <polyline points="9 15 11 17 15 13"></polyline>
                            </svg>
                        </div>
                        <h3>2. Review and Submit</h3>
                        <p>Check and submit your application</p>
                    </div>

                    <div class="how-step-arrow" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </div>

                    <div class="how-step-item">
                        <div class="how-step-icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                        </div>
                        <h3>3. Get Confirmation</h3>
                        <p>Receive a unique reference number</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section class="about-section" id="about">
            <div class="container">
                <div class="about-grid">
                    <div class="about-content">
                        <span class="section-label">About InternApply</span>
                        <h2>Built to Make Student Applications Effortless</h2>
                        <p>
                            InternApply provides a structured, transparent way for college and university students to submit their academic background, technical skill set, and internship preferences in one place.
                        </p>
                        <p>
                            Once your application is submitted, you immediately receive an official, print-ready confirmation summary with a unique reference number for your records.
                        </p>
                    </div>

                    <div class="about-checklist-card">
                        <h3>Before You Begin</h3>
                        <ul class="instructions-list">
                            <li>Have your college name, university, current semester, and CGPA ready.</li>
                            <li>Use an active email address and 10–15 digit mobile number.</li>
                            <li>Select at least one skill in each technical category or add custom skills.</li>
                            <li>Prepare a brief statement (at least 30 characters) on why you are applying.</li>
                        </ul>
                        <a href="#application-form" class="btn btn-primary btn-sm">Start Application</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5-Step Application Form Section -->
        <section class="form-section-wrap" id="application-form">
            <div class="container form-container">
                <div class="section-heading section-heading-center">
                    <h2>Internship Application</h2>
                    <p>Complete the application form in 5 simple steps.</p>
                </div>

                <!-- Horizontal Step Indicator & Progress -->
                <div class="stepper-card" aria-label="Application Progress">
                    <div class="stepper-meta-bar">
                        <span class="stepper-current-label" id="stepper-current-label">Step <?= $initialStep ?> of 5</span>
                        <span class="stepper-percent" id="completion-percent">0% Complete</span>
                    </div>
                    <div class="progress-track" aria-hidden="true">
                        <div class="progress-fill" id="completion-bar" style="width: 0%;"></div>
                    </div>

                    <ol class="stepper-list" id="form-stepper">
                        <li class="stepper-item<?= $initialStep === 1 ? ' is-active' : ($initialStep > 1 ? ' is-completed' : '') ?>" data-step-target="1">
                            <button type="button" class="stepper-btn" data-step-nav="1">
                                <span class="step-circle">1</span>
                                <span class="step-label">Personal<br>Information</span>
                            </button>
                        </li>
                        <li class="stepper-item<?= $initialStep === 2 ? ' is-active' : ($initialStep > 2 ? ' is-completed' : '') ?>" data-step-target="2">
                            <button type="button" class="stepper-btn" data-step-nav="2">
                                <span class="step-circle">2</span>
                                <span class="step-label">Academic<br>Details</span>
                            </button>
                        </li>
                        <li class="stepper-item<?= $initialStep === 3 ? ' is-active' : ($initialStep > 3 ? ' is-completed' : '') ?>" data-step-target="3">
                            <button type="button" class="stepper-btn" data-step-nav="3">
                                <span class="step-circle">3</span>
                                <span class="step-label">Technical<br>Skills</span>
                            </button>
                        </li>
                        <li class="stepper-item<?= $initialStep === 4 ? ' is-active' : ($initialStep > 4 ? ' is-completed' : '') ?>" data-step-target="4">
                            <button type="button" class="stepper-btn" data-step-nav="4">
                                <span class="step-circle">4</span>
                                <span class="step-label">Internship<br>Preferences</span>
                            </button>
                        </li>
                        <li class="stepper-item<?= $initialStep === 5 ? ' is-active' : '' ?>" data-step-target="5">
                            <button type="button" class="stepper-btn" data-step-nav="5">
                                <span class="step-circle">5</span>
                                <span class="step-label">Additional<br>Information</span>
                            </button>
                        </li>
                    </ol>
                </div>

                <!-- Validation Error Banner -->
                <div id="form-error-banner" class="alert-banner alert-error<?= count($errors) > 0 ? '' : ' is-hidden' ?>" role="alert">
                    <div class="alert-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                    </div>
                    <div>
                        <strong>Please review the highlighted fields</strong>
                        <p id="form-error-summary">
                            <?= count($errors) > 0
                                ? $e('Please correct the ' . count($errors) . ' highlighted field(s) below and resubmit.')
                                : 'Some required information is missing or formatted incorrectly.' ?>
                        </p>
                    </div>
                </div>

                <form id="internship-application-form" action="submit.php" method="POST" data-initial-step="<?= $initialStep ?>" novalidate>
                    <!-- Step 1: Personal Information -->
                    <article class="form-card form-step<?= $initialStep === 1 ? ' is-active' : '' ?>" id="section-personal" data-step="1">
                        <div class="card-header">
                            <div class="card-header-icon" aria-hidden="true">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </div>
                            <div>
                                <h3>Personal Information</h3>
                                <p>Provide your basic identity and contact details for internship correspondence.</p>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="full_name">Full Name <span class="req">*</span></label>
                                <input
                                    type="text"
                                    id="full_name"
                                    name="full_name"
                                    class="form-control<?= $hasErrClass('full_name') ?>"
                                    placeholder="e.g., Aarav Sharma"
                                    value="<?= $fieldVal('full_name') ?>"
                                    autocomplete="name"
                                    required
                                >
                                <span class="error-message" id="err-full_name"><?= $fieldErr('full_name') ?></span>
                            </div>

                            <div class="form-group">
                                <label for="dob">Date of Birth <span class="req">*</span></label>
                                <input
                                    type="date"
                                    id="dob"
                                    name="dob"
                                    class="form-control<?= $hasErrClass('dob') ?>"
                                    value="<?= $fieldVal('dob') ?>"
                                    required
                                >
                                <span class="error-message" id="err-dob"><?= $fieldErr('dob') ?></span>
                            </div>

                            <div class="form-group">
                                <label for="gender">Gender <span class="req">*</span></label>
                                <select
                                    id="gender"
                                    name="gender"
                                    class="form-control<?= $hasErrClass('gender') ?>"
                                    required
                                >
                                    <option value="">Select Gender</option>
                                    <?php foreach (ApplicationValidator::GENDERS as $genderOption): ?>
                                        <option value="<?= $e($genderOption) ?>" <?= ($old['gender'] ?? '') === $genderOption ? 'selected' : '' ?>>
                                            <?= $e($genderOption) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="error-message" id="err-gender"><?= $fieldErr('gender') ?></span>
                            </div>

                            <div class="form-group">
                                <label for="email">Email Address <span class="req">*</span></label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control<?= $hasErrClass('email') ?>"
                                    placeholder="e.g., aarav.sharma@college.edu"
                                    value="<?= $fieldVal('email') ?>"
                                    autocomplete="email"
                                    required
                                >
                                <span class="error-message" id="err-email"><?= $fieldErr('email') ?></span>
                            </div>

                            <div class="form-group">
                                <label for="mobile">Mobile Number <span class="req">*</span></label>
                                <input
                                    type="tel"
                                    id="mobile"
                                    name="mobile"
                                    class="form-control<?= $hasErrClass('mobile') ?>"
                                    placeholder="e.g., +91 9876543210"
                                    value="<?= $fieldVal('mobile') ?>"
                                    autocomplete="tel"
                                    required
                                >
                                <span class="field-hint">10 to 15 digits (optional country code).</span>
                                <span class="error-message" id="err-mobile"><?= $fieldErr('mobile') ?></span>
                            </div>

                            <div class="form-group">
                                <label for="address">Residential Address <span class="req">*</span></label>
                                <textarea
                                    id="address"
                                    name="address"
                                    rows="3"
                                    class="form-control<?= $hasErrClass('address') ?>"
                                    placeholder="Enter your complete address"
                                    required
                                ><?= $fieldVal('address') ?></textarea>
                                <span class="error-message" id="err-address"><?= $fieldErr('address') ?></span>
                            </div>
                        </div>

                        <div class="step-actions step-actions-end">
                            <button type="button" class="btn btn-primary btn-next-step" data-next-step="2">
                                <span>Continue</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </button>
                        </div>
                    </article>

                    <!-- Step 2: Academic Details -->
                    <article class="form-card form-step<?= $initialStep === 2 ? ' is-active' : '' ?>" id="section-academic" data-step="2">
                        <div class="card-header">
                            <div class="card-header-icon" aria-hidden="true">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                                    <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                                </svg>
                            </div>
                            <div>
                                <h3>Academic Details</h3>
                                <p>Enter your current institution, degree program, and academic standing.</p>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="college_name">College Name <span class="req">*</span></label>
                                <input
                                    type="text"
                                    id="college_name"
                                    name="college_name"
                                    class="form-control<?= $hasErrClass('college_name') ?>"
                                    placeholder="e.g., RV College of Engineering"
                                    value="<?= $fieldVal('college_name') ?>"
                                    required
                                >
                                <span class="error-message" id="err-college_name"><?= $fieldErr('college_name') ?></span>
                            </div>

                            <div class="form-group">
                                <label for="university">University <span class="req">*</span></label>
                                <input
                                    type="text"
                                    id="university"
                                    name="university"
                                    class="form-control<?= $hasErrClass('university') ?>"
                                    placeholder="e.g., Visvesvaraya Technological University"
                                    value="<?= $fieldVal('university') ?>"
                                    required
                                >
                                <span class="error-message" id="err-university"><?= $fieldErr('university') ?></span>
                            </div>

                            <div class="form-group">
                                <label for="degree">Degree <span class="req">*</span></label>
                                <select
                                    id="degree"
                                    name="degree"
                                    class="form-control<?= $hasErrClass('degree') ?>"
                                    required
                                >
                                    <option value="">Select Degree</option>
                                    <?php foreach (ApplicationValidator::DEGREES as $degreeOption): ?>
                                        <option value="<?= $e($degreeOption) ?>" <?= ($old['degree'] ?? '') === $degreeOption ? 'selected' : '' ?>>
                                            <?= $e($degreeOption) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="error-message" id="err-degree"><?= $fieldErr('degree') ?></span>
                            </div>

                            <div class="form-group">
                                <label for="branch">Branch / Specialization <span class="req">*</span></label>
                                <input
                                    type="text"
                                    id="branch"
                                    name="branch"
                                    list="branch-suggestions"
                                    class="form-control<?= $hasErrClass('branch') ?>"
                                    placeholder="e.g., Computer Science & Engineering"
                                    value="<?= $fieldVal('branch') ?>"
                                    required
                                >
                                <datalist id="branch-suggestions">
                                    <option value="Computer Science & Engineering">
                                    <option value="Information Science & Engineering">
                                    <option value="Artificial Intelligence & Machine Learning">
                                    <option value="Electronics & Communication Engineering">
                                    <option value="Computer Applications">
                                    <option value="Data Science">
                                </datalist>
                                <span class="error-message" id="err-branch"><?= $fieldErr('branch') ?></span>
                            </div>

                            <div class="form-group">
                                <label for="semester">Current Semester <span class="req">*</span></label>
                                <select
                                    id="semester"
                                    name="semester"
                                    class="form-control<?= $hasErrClass('semester') ?>"
                                    required
                                >
                                    <option value="">Select Semester</option>
                                    <?php foreach (ApplicationValidator::SEMESTERS as $semOption): ?>
                                        <option value="<?= $e($semOption) ?>" <?= ($old['semester'] ?? '') === $semOption ? 'selected' : '' ?>>
                                            <?= $e($semOption) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="error-message" id="err-semester"><?= $fieldErr('semester') ?></span>
                            </div>

                            <div class="form-group">
                                <label for="cgpa">Current CGPA (out of 10.0) <span class="req">*</span></label>
                                <input
                                    type="number"
                                    id="cgpa"
                                    name="cgpa"
                                    step="0.01"
                                    min="0"
                                    max="10"
                                    class="form-control<?= $hasErrClass('cgpa') ?>"
                                    placeholder="e.g., 8.75"
                                    value="<?= $fieldVal('cgpa') ?>"
                                    required
                                >
                                <span class="error-message" id="err-cgpa"><?= $fieldErr('cgpa') ?></span>
                            </div>
                        </div>

                        <div class="step-actions">
                            <button type="button" class="btn btn-secondary btn-prev-step" data-prev-step="1">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="19" y1="12" x2="5" y2="12"></line>
                                    <polyline points="12 19 5 12 12 5"></polyline>
                                </svg>
                                <span>Previous</span>
                            </button>
                            <button type="button" class="btn btn-primary btn-next-step" data-next-step="3">
                                <span>Continue</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </button>
                        </div>
                    </article>

                    <!-- Step 3: Technical Skills -->
                    <article class="form-card form-step<?= $initialStep === 3 ? ' is-active' : '' ?>" id="section-technical" data-step="3">
                        <div class="card-header">
                            <div class="card-header-icon" aria-hidden="true">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="16 18 22 12 16 6"></polyline>
                                    <polyline points="8 6 2 12 8 18"></polyline>
                                </svg>
                            </div>
                            <div>
                                <h3>Technical Skills</h3>
                                <p>Select the languages, frameworks, and databases you have hands-on experience with.</p>
                            </div>
                        </div>

                        <div class="skill-groups">
                            <?php
                            $skillSections = [
                                [
                                    'key' => 'programming_languages',
                                    'label' => 'Programming Languages',
                                    'options' => ApplicationValidator::PROGRAMMING_LANGUAGES,
                                    'other_placeholder' => 'Other languages (comma-separated, e.g., Kotlin, Swift)',
                                ],
                                [
                                    'key' => 'frontend_technologies',
                                    'label' => 'Frontend Technologies',
                                    'options' => ApplicationValidator::FRONTEND_TECHNOLOGIES,
                                    'other_placeholder' => 'Other frontend tools (e.g., Next.js, Sass)',
                                ],
                                [
                                    'key' => 'backend_technologies',
                                    'label' => 'Backend Technologies',
                                    'options' => ApplicationValidator::BACKEND_TECHNOLOGIES,
                                    'other_placeholder' => 'Other backend tools (e.g., FastAPI, Ruby on Rails)',
                                ],
                                [
                                    'key' => 'database_technologies',
                                    'label' => 'Database Technologies',
                                    'options' => ApplicationValidator::DATABASE_TECHNOLOGIES,
                                    'other_placeholder' => 'Other databases (e.g., DynamoDB, MariaDB)',
                                ],
                            ];
                            foreach ($skillSections as $sec):
                                $key = $sec['key'];
                                $chosen = $selectedSkills($key);
                            ?>
                                <div class="skill-group<?= $hasErrClass($key) ?>" data-skill-group="<?= $e($key) ?>">
                                    <div class="skill-group-header">
                                        <label><?= $e($sec['label']) ?> <span class="req">*</span></label>
                                        <span class="skill-count" id="count-<?= $e($key) ?>">0 selected</span>
                                    </div>
                                    <div class="pill-grid">
                                        <?php foreach ($sec['options'] as $opt): ?>
                                            <label class="skill-pill">
                                                <input
                                                    type="checkbox"
                                                    name="<?= $e($key) ?>[]"
                                                    value="<?= $e($opt) ?>"
                                                    <?= in_array($opt, $chosen, true) ? 'checked' : '' ?>
                                                >
                                                <span><?= $e($opt) ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                    <input
                                        type="text"
                                        id="<?= $e($key) ?>_other"
                                        name="<?= $e($key) ?>_other"
                                        class="form-control form-control-sm"
                                        placeholder="<?= $e($sec['other_placeholder']) ?>"
                                        value="<?= $fieldVal($key . '_other') ?>"
                                    >
                                    <span class="error-message" id="err-<?= $e($key) ?>"><?= $fieldErr($key) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="step-actions">
                            <button type="button" class="btn btn-secondary btn-prev-step" data-prev-step="2">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="19" y1="12" x2="5" y2="12"></line>
                                    <polyline points="12 19 5 12 12 5"></polyline>
                                </svg>
                                <span>Previous</span>
                            </button>
                            <button type="button" class="btn btn-primary btn-next-step" data-next-step="4">
                                <span>Continue</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </button>
                        </div>
                    </article>

                    <!-- Step 4: Internship Preferences -->
                    <article class="form-card form-step<?= $initialStep === 4 ? ' is-active' : '' ?>" id="section-preferences" data-step="4">
                        <div class="card-header">
                            <div class="card-header-icon" aria-hidden="true">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                                </svg>
                            </div>
                            <div>
                                <h3>Internship Preferences</h3>
                                <p>Specify your desired domain, availability, work mode, and motivation.</p>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="domain">Preferred Internship Domain <span class="req">*</span></label>
                                <select
                                    id="domain"
                                    name="domain"
                                    class="form-control<?= $hasErrClass('domain') ?>"
                                    required
                                >
                                    <option value="">Select Domain</option>
                                    <?php foreach (ApplicationValidator::DOMAINS as $domainOption): ?>
                                        <option value="<?= $e($domainOption) ?>" <?= ($old['domain'] ?? '') === $domainOption ? 'selected' : '' ?>>
                                            <?= $e($domainOption) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="error-message" id="err-domain"><?= $fieldErr('domain') ?></span>
                            </div>

                            <div class="form-group">
                                <label for="duration">Internship Duration <span class="req">*</span></label>
                                <select
                                    id="duration"
                                    name="duration"
                                    class="form-control<?= $hasErrClass('duration') ?>"
                                    required
                                >
                                    <option value="">Select Duration</option>
                                    <?php foreach (ApplicationValidator::DURATIONS as $durOption): ?>
                                        <option value="<?= $e($durOption) ?>" <?= ($old['duration'] ?? '') === $durOption ? 'selected' : '' ?>>
                                            <?= $e($durOption) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <span class="error-message" id="err-duration"><?= $fieldErr('duration') ?></span>
                            </div>

                            <div class="form-group form-group-full">
                                <label>Preferred Work Mode <span class="req">*</span></label>
                                <div class="radio-card-grid<?= $hasErrClass('work_mode') ?>" id="work_mode_group">
                                    <?php
                                    $modeDescriptions = [
                                        'Online' => 'Fully remote collaboration',
                                        'Offline' => 'On-site at office campus',
                                        'Hybrid' => 'Mix of remote & on-site',
                                    ];
                                    foreach (ApplicationValidator::WORK_MODES as $mode):
                                    ?>
                                        <label class="radio-card">
                                            <input
                                                type="radio"
                                                name="work_mode"
                                                value="<?= $e($mode) ?>"
                                                <?= ($old['work_mode'] ?? '') === $mode ? 'checked' : '' ?>
                                            >
                                            <span class="radio-card-body">
                                                <strong><?= $e($mode) ?></strong>
                                                <small><?= $e($modeDescriptions[$mode] ?? '') ?></small>
                                            </span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                                <span class="error-message" id="err-work_mode"><?= $fieldErr('work_mode') ?></span>
                            </div>

                            <div class="form-group form-group-full">
                                <div class="label-row">
                                    <label for="reason">Reason for Applying <span class="req">*</span></label>
                                    <span class="char-counter" id="reason-counter">0 / 1000 characters</span>
                                </div>
                                <textarea
                                    id="reason"
                                    name="reason"
                                    rows="4"
                                    maxlength="1000"
                                    class="form-control<?= $hasErrClass('reason') ?>"
                                    placeholder="Describe your interest in this domain, relevant coursework or projects, and what you hope to learn (minimum 30 characters)."
                                    required
                                ><?= $fieldVal('reason') ?></textarea>
                                <span class="error-message" id="err-reason"><?= $fieldErr('reason') ?></span>
                            </div>
                        </div>

                        <div class="step-actions">
                            <button type="button" class="btn btn-secondary btn-prev-step" data-prev-step="3">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="19" y1="12" x2="5" y2="12"></line>
                                    <polyline points="12 19 5 12 12 5"></polyline>
                                </svg>
                                <span>Previous</span>
                            </button>
                            <button type="button" class="btn btn-primary btn-next-step" data-next-step="5">
                                <span>Continue</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </button>
                        </div>
                    </article>

                    <!-- Step 5: Additional Information -->
                    <article class="form-card form-step<?= $initialStep === 5 ? ' is-active' : '' ?>" id="section-additional" data-step="5">
                        <div class="card-header">
                            <div class="card-header-icon" aria-hidden="true">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                                </svg>
                            </div>
                            <div>
                                <h3>Additional Information</h3>
                                <p>Add optional developer and professional profile links before submitting your application.</p>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="github_url">GitHub Profile</label>
                                <input
                                    type="url"
                                    id="github_url"
                                    name="github_url"
                                    class="form-control<?= $hasErrClass('github_url') ?>"
                                    placeholder="https://github.com/username"
                                    value="<?= $fieldVal('github_url') ?>"
                                >
                                <span class="field-hint">Optional — share repositories or coding projects.</span>
                                <span class="error-message" id="err-github_url"><?= $fieldErr('github_url') ?></span>
                            </div>

                            <div class="form-group">
                                <label for="linkedin_url">LinkedIn Profile</label>
                                <input
                                    type="url"
                                    id="linkedin_url"
                                    name="linkedin_url"
                                    class="form-control<?= $hasErrClass('linkedin_url') ?>"
                                    placeholder="https://linkedin.com/in/username"
                                    value="<?= $fieldVal('linkedin_url') ?>"
                                >
                                <span class="field-hint">Optional — share your academic and professional profile.</span>
                                <span class="error-message" id="err-linkedin_url"><?= $fieldErr('linkedin_url') ?></span>
                            </div>
                        </div>

                        <div class="review-notice">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="16" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12.01" y2="8"></line>
                            </svg>
                            <span>Once submitted, you will receive a unique application reference number and a printable confirmation summary.</span>
                        </div>

                        <div class="step-actions step-actions-final">
                            <div class="step-actions-left">
                                <button type="button" class="btn btn-secondary btn-prev-step" data-prev-step="4">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <line x1="19" y1="12" x2="5" y2="12"></line>
                                        <polyline points="12 19 5 12 12 5"></polyline>
                                    </svg>
                                    <span>Previous</span>
                                </button>
                                <button type="button" id="reset-form-btn" class="btn btn-ghost">Clear Form</button>
                            </div>
                            <button type="submit" id="submit-app-btn" class="btn btn-primary btn-lg">
                                <span>Submit Application</span>
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </button>
                        </div>
                    </article>
                </form>
            </div>
        </section>

        <!-- Contact / Support Section -->
        <section class="contact-section" id="contact">
            <div class="container">
                <div class="contact-card">
                    <div class="contact-info">
                        <span class="section-label">Student Support</span>
                        <h2>Need Help With Your Application?</h2>
                        <p>
                            Review the application steps above or verify your academic and contact details before submitting. Need to start fresh? You can clear and restart the form at any time.
                        </p>
                    </div>
                    <div class="contact-meta">
                        <div class="contact-meta-item">
                            <span class="contact-meta-label">Portal Support</span>
                            <strong>InternApply Student Desk</strong>
                        </div>
                        <div class="contact-meta-item">
                            <span class="contact-meta-label">Support Hours</span>
                            <strong>Monday – Friday, 9:00 AM – 6:00 PM</strong>
                        </div>
                        <div class="contact-meta-item">
                            <span class="contact-meta-label">Quick Action</span>
                            <a href="#application-form" class="contact-link">Go to Application Form &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <div class="footer-brand">
                <strong>InternApply</strong>
                <span>Student Internship Application Portal</span>
            </div>
            <nav class="footer-links" aria-label="Footer Navigation">
                <a href="#top">Home</a>
                <a href="#about">About</a>
                <a href="#how-it-works">How It Works</a>
                <a href="#application-form">Internship Application</a>
                <a href="#contact">Contact</a>
            </nav>
            <p class="footer-note">&copy; <?= date('Y') ?> InternApply. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>
