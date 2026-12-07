<?php
require_once __DIR__ . '/config/functions.php';
page_header('Welcome');
?>
<section class="hero">
 <div><span class="eyebrow">SMART · SIMPLE · SECURE</span><h1>Examinations,<br><span>made smarter.</span></h1>
 <p>Conduct online multiple-choice examinations, manage assessments and view results from one clean platform.</p>
 <div class="actions"><a class="btn" href="<?= BASE_URL ?>/login.php">Sign in</a><a class="btn secondary" href="<?= BASE_URL ?>/register.php">Create student account</a></div></div>
 <div class="hero-card"><div class="stat-icon">✓</div><h3>ExamPro Portal</h3><p>One place for learning assessments and performance.</p><div class="mini-row"><span>Secure login</span><b>●</b></div><div class="mini-row"><span>Timed MCQ tests</span><b>●</b></div><div class="mini-row"><span>Instant results</span><b>●</b></div></div>
</section>
<section class="grid three"><article class="card"><h3>For students</h3><p>Access published exams, answer questions and review scores.</p></article><article class="card"><h3>For administrators</h3><p>Create exams, maintain question banks and monitor results.</p></article><article class="card"><h3>Automatic evaluation</h3><p>Objective answers are checked securely on the server.</p></article></section>
<?php page_footer(); ?>
