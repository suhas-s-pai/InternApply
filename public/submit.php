<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/ApplicationValidator.php';

use InternApply\ApplicationValidator;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Location: index.php', true, 302);
    exit;
}

$result = ApplicationValidator::validate($_POST);

if (!$result['valid']) {
    http_response_code(422);
    $old = $result['data'];
    $errors = $result['errors'];
    require __DIR__ . '/../src/views/application_form.php';
    exit;
}

$app = $result['data'];
$referenceNumber = ApplicationValidator::generateReferenceNumber();
$submittedAt = date('d M Y, h:i A');
$e = static fn(?string $val): string => ApplicationValidator::escape($val);

$formattedDob = $app['dob'];
$dobDate = \DateTimeImmutable::createFromFormat('Y-m-d', $app['dob']);
if ($dobDate !== false) {
    $formattedDob = $dobDate->format('d M Y');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Submitted (<?= $e($referenceNumber) ?>) — InternApply</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="confirmation-body">
    <header class="site-header no-print">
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
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>

            <nav class="header-nav" id="primary-nav" aria-label="Confirmation Navigation">
                <a href="index.php" class="nav-link">Home</a>
                <a href="index.php#about" class="nav-link">About</a>
                <a href="index.php#application-form" class="nav-link">Internship Application</a>
                <a href="index.php#contact" class="nav-link">Contact</a>
                <a href="index.php#application-form" class="btn btn-primary btn-sm nav-cta">Apply Now</a>
            </nav>
        </div>
    </header>

    <main class="page-main confirmation-main">
        <div class="container confirmation-container">
            <!-- Confirmation Hero -->
            <section class="confirmation-hero no-print">
                <div class="confirmation-success-icon" aria-hidden="true">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </div>
                <h1>Your Application Has Been Submitted!</h1>
                <p>
                    Thank you for applying for an internship through InternApply. Your application has been successfully received and formatted below.
                </p>

                <!-- Prominent Reference & Timestamp Card -->
                <div class="ref-banner-card">
                    <div class="ref-banner-col">
                        <span class="ref-banner-label">Application Reference Number</span>
                        <div class="ref-number-row">
                            <strong class="ref-banner-value" id="ref-number-text"><?= $e($referenceNumber) ?></strong>
                            <button type="button" class="copy-ref-btn" id="copy-ref-btn" data-ref="<?= $e($referenceNumber) ?>" title="Copy reference number" aria-label="Copy reference number">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                </svg>
                                <span id="copy-ref-label">Copy</span>
                            </button>
                        </div>
                    </div>
                    <div class="ref-banner-divider" aria-hidden="true"></div>
                    <div class="ref-banner-col">
                        <span class="ref-banner-label">Submission Date &amp; Time</span>
                        <div class="ref-date-row">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            <strong class="ref-banner-date"><?= $e($submittedAt) ?></strong>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Printable Application Summary -->
            <article class="document-sheet" id="printable-application">
                <header class="doc-print-header print-only">
                    <div class="doc-brand">
                        <span class="brand-mark" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                                <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                            </svg>
                        </span>
                        <div>
                            <h2 class="doc-title">InternApply — Application Summary</h2>
                            <p class="doc-subtitle">Official Student Internship Application Record</p>
                        </div>
                    </div>
                    <div class="doc-ref-card">
                        <span class="ref-label">Reference No.</span>
                        <strong class="ref-number"><?= $e($referenceNumber) ?></strong>
                        <span class="status-badge">Submitted &bull; <?= $e($submittedAt) ?></span>
                    </div>
                </header>

                <div class="summary-sheet-title no-print">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                    </svg>
                    <h2>Application Summary</h2>
                </div>

                <!-- 1. Personal Information -->
                <section class="doc-section">
                    <div class="doc-section-bar">
                        <h3>Personal Information</h3>
                    </div>
                    <dl class="detail-grid">
                        <div class="detail-item">
                            <dt>Full Name</dt>
                            <dd><?= $e($app['full_name']) ?></dd>
                        </div>
                        <div class="detail-item">
                            <dt>Date of Birth</dt>
                            <dd><?= $e($formattedDob) ?></dd>
                        </div>
                        <div class="detail-item">
                            <dt>Gender</dt>
                            <dd><?= $e($app['gender']) ?></dd>
                        </div>
                        <div class="detail-item">
                            <dt>Email Address</dt>
                            <dd><?= $e($app['email']) ?></dd>
                        </div>
                        <div class="detail-item">
                            <dt>Mobile Number</dt>
                            <dd><?= $e($app['mobile']) ?></dd>
                        </div>
                        <div class="detail-item">
                            <dt>Residential Address</dt>
                            <dd><?= nl2br($e($app['address'])) ?></dd>
                        </div>
                    </dl>
                </section>

                <!-- 2. Academic Details -->
                <section class="doc-section">
                    <div class="doc-section-bar">
                        <h3>Academic Details</h3>
                    </div>
                    <dl class="detail-grid">
                        <div class="detail-item">
                            <dt>College Name</dt>
                            <dd><?= $e($app['college_name']) ?></dd>
                        </div>
                        <div class="detail-item">
                            <dt>University</dt>
                            <dd><?= $e($app['university']) ?></dd>
                        </div>
                        <div class="detail-item">
                            <dt>Degree</dt>
                            <dd><?= $e($app['degree']) ?></dd>
                        </div>
                        <div class="detail-item">
                            <dt>Branch / Specialization</dt>
                            <dd><?= $e($app['branch']) ?></dd>
                        </div>
                        <div class="detail-item">
                            <dt>Current Semester</dt>
                            <dd><?= $e($app['semester']) ?></dd>
                        </div>
                        <div class="detail-item">
                            <dt>Current CGPA</dt>
                            <dd><?= $e($app['cgpa']) ?> / 10.00</dd>
                        </div>
                    </dl>
                </section>

                <!-- 3. Technical Skills -->
                <section class="doc-section">
                    <div class="doc-section-bar">
                        <h3>Technical Skills</h3>
                    </div>
                    <div class="skills-summary-grid">
                        <div class="skill-summary-block">
                            <h4>Programming Languages</h4>
                            <div class="tag-list">
                                <?php foreach ($app['programming_languages'] as $skill): ?>
                                    <span class="tag"><?= $e($skill) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="skill-summary-block">
                            <h4>Frontend Technologies</h4>
                            <div class="tag-list">
                                <?php foreach ($app['frontend_technologies'] as $skill): ?>
                                    <span class="tag"><?= $e($skill) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="skill-summary-block">
                            <h4>Backend Technologies</h4>
                            <div class="tag-list">
                                <?php foreach ($app['backend_technologies'] as $skill): ?>
                                    <span class="tag"><?= $e($skill) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="skill-summary-block">
                            <h4>Database Technologies</h4>
                            <div class="tag-list">
                                <?php foreach ($app['database_technologies'] as $skill): ?>
                                    <span class="tag"><?= $e($skill) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 4. Internship Preferences -->
                <section class="doc-section">
                    <div class="doc-section-bar">
                        <h3>Internship Preferences</h3>
                    </div>
                    <dl class="detail-grid">
                        <div class="detail-item">
                            <dt>Preferred Domain</dt>
                            <dd><?= $e($app['domain']) ?></dd>
                        </div>
                        <div class="detail-item">
                            <dt>Internship Duration</dt>
                            <dd><?= $e($app['duration']) ?></dd>
                        </div>
                        <div class="detail-item">
                            <dt>Preferred Work Mode</dt>
                            <dd><?= $e($app['work_mode']) ?></dd>
                        </div>
                        <div class="detail-item detail-item-full">
                            <dt>Reason for Applying</dt>
                            <dd class="reason-box"><?= nl2br($e($app['reason'])) ?></dd>
                        </div>
                    </dl>
                </section>

                <!-- 5. Additional Information -->
                <section class="doc-section">
                    <div class="doc-section-bar">
                        <h3>Additional Information</h3>
                    </div>
                    <dl class="detail-grid">
                        <div class="detail-item">
                            <dt>GitHub Profile</dt>
                            <dd>
                                <?php if ($app['github_url'] !== ''): ?>
                                    <a href="<?= $e($app['github_url']) ?>" target="_blank" rel="noopener noreferrer"><?= $e($app['github_url']) ?></a>
                                <?php else: ?>
                                    <span class="muted">Not provided</span>
                                <?php endif; ?>
                            </dd>
                        </div>
                        <div class="detail-item">
                            <dt>LinkedIn Profile</dt>
                            <dd>
                                <?php if ($app['linkedin_url'] !== ''): ?>
                                    <a href="<?= $e($app['linkedin_url']) ?>" target="_blank" rel="noopener noreferrer"><?= $e($app['linkedin_url']) ?></a>
                                <?php else: ?>
                                    <span class="muted">Not provided</span>
                                <?php endif; ?>
                            </dd>
                        </div>
                    </dl>
                </section>

                <footer class="doc-footer print-only">
                    <p>InternApply Student Internship Portal &bull; Reference: <strong><?= $e($referenceNumber) ?></strong></p>
                    <p>Submitted on <?= $e($submittedAt) ?></p>
                </footer>
            </article>

            <!-- Action Buttons -->
            <div class="action-toolbar action-toolbar-bottom no-print">
                <button type="button" id="print-application-btn" class="btn btn-primary btn-lg" onclick="window.print()">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                        <rect x="6" y="14" width="12" height="8"></rect>
                    </svg>
                    <span>Print Application</span>
                </button>
                <a href="index.php" class="btn btn-secondary btn-lg">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    <span>Back to Home</span>
                </a>
                <a href="index.php#application-form" class="btn btn-secondary btn-lg">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="23 4 23 10 17 10"></polyline>
                        <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path>
                    </svg>
                    <span>Submit Another Application</span>
                </a>
            </div>
        </div>
    </main>

    <footer class="site-footer no-print">
        <div class="container footer-inner">
            <div class="footer-brand">
                <strong>InternApply</strong>
                <span>Student Internship Application Portal</span>
            </div>
            <nav class="footer-links" aria-label="Footer Navigation">
                <a href="index.php">Home</a>
                <a href="index.php#about">About</a>
                <a href="index.php#application-form">Internship Application</a>
                <a href="index.php#contact">Contact</a>
            </nav>
            <p class="footer-note">&copy; <?= date('Y') ?> InternApply. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>
