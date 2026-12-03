<?php
/**
 * COS10026 Part 2 — SCRUM-83/84: Database-driven Jobs display and search.
 * Data source: vinfast_db.jobs (the team's exported jobs.sql).
 * The markup and CSS class names intentionally match the Part 1 Jobs page.
 */
$pageTitle = 'VinFast Jobs page';
$pageDescription = 'Explore job opportunities at VinFast Digital Retail.';
$pageAuthor = 'Duong Nguyen Khoi';
$bodyClass = 'page-jobs';
$currentPage = 'jobs';


$extraHead = <<<'JOBS_MATCH_STYLES'
<style>
.page-jobs .jobs-search { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin: 18px 0 12px; }
.page-jobs .jobs-search__field { min-width: 0; }
.page-jobs .jobs-search__label { display: block; color: #0a1f4d; font-weight: 700; margin-bottom: 6px; }
.page-jobs .jobs-search__input { display: block; width: 100%; min-height: 48px; padding: 12px; border: 1px solid #96acce; border-radius: 10px; background: #fff; color: #0a1f4d; font: inherit; }
.page-jobs .jobs-search__input:focus-visible { outline: 3px solid #135cf5; outline-offset: 2px; }
.page-jobs .jobs-search__hint { display: block; margin-top: 6px; color: #405373; font-size: .82rem; }
.page-jobs .jobs-search__actions { grid-column: 1 / -1; display: flex; flex-wrap: wrap; align-items: center; gap: 15px; }
.page-jobs .jobs-search__submit { min-height: 44px; padding: 10px 22px; border: 0; border-radius: 10px; background: #0b5fff; color: #fff; font: inherit; font-weight: 700; cursor: pointer; }
.page-jobs .jobs-search__submit:hover { background: #084acb; }
.page-jobs .jobs-search__submit:focus-visible { outline: 3px solid #09275a; outline-offset: 3px; }
.page-jobs .jobs-search__clear { display: inline-flex; align-items: center; min-height: 44px; color: #0b48ae; font-weight: 600; }
.page-jobs .jobs-search__status { margin: 10px 0 14px; color: #223452; }
.page-jobs .jobs-search__error { margin-top: 10px; color: #971e27; font-weight: 700; }
.page-jobs .jobs-search__priority { margin: 8px 0 0; color: #425471; font-size: .86rem; }
.page-jobs .jobs-match-list { list-style: none; margin: 12px 0 0; padding: 0; display: grid; gap: 12px; }
.page-jobs .jobs-match-list__item { padding: 14px 16px; border: 1px solid #d5e2f7; border-radius: 13px; background: #f6f9ff; }
.page-jobs .jobs-match-list__item:first-child { border-color: #0b5fff; background: #edf4ff; }
.page-jobs .jobs-match-list__link { color: #0b48ae; font-weight: 750; text-underline-offset: 3px; }
.page-jobs .jobs-match-list__metrics { display: block; margin-top: 5px; color: #263d60; font-size: .9rem; }
.page-jobs .jobs-match-list__why { display: block; margin-top: 5px; color: #435674; font-size: .84rem; }
.page-jobs .jobs-match-list__tag { display: inline-block; padding: 3px 8px; margin-right: 8px; border-radius: 99px; background: #0b5fff; color: #fff; font-size: .75rem; font-weight: 700; }
.page-jobs .jobs-match-note { margin: 12px 0; padding: 12px 15px; border-left: 4px solid #0b5fff; background: #edf4ff; border-radius: 8px; color: #253956; }
@media (max-width: 780px) { .page-jobs .jobs-search { grid-template-columns: 1fr; } }
</style>
JOBS_MATCH_STYLES;

/** Escape database text before putting it into HTML or HTML attributes. */
function h($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Split the existing newline-separated SQL descriptions into list items. */
function job_lines($value): array {
    $lines = preg_split('/\r\n|\n|\r/', trim((string) ($value ?? '')));
    return array_values(array_filter(array_map('trim', $lines ?: []), static fn($line) => $line !== ''));
}

/** Use a safe fragment identifier for CSS :target role panels. */
function job_fragment($reference): string {
    return preg_replace('/[^a-z0-9_-]/', '', strtolower((string) $reference));
}

/** Present an ISO SQL DATE in the same format as the original Jobs page. */
function job_closing_date($value): string {
    $raw = (string) ($value ?? '');
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $raw);
    return $date && $date->format('Y-m-d') === $raw
        ? $date->format('l, d F Y')
        : $raw;
}

/** The short department introduction comes from the database role description. */
function job_intro($value): string {
    $text = trim((string) ($value ?? ''));
    return preg_match('/^(.+?[.!?])(?:\s|$)/us', $text, $matches) ? $matches[1] : $text;
}

/** Lowercase and normalize phrase boundaries; avoids matching 'R' inside other words. */
function vf_match_normalize(string $text): string {
    $text = strtolower(str_replace(['&', '’'], [' and ', "'"], $text));
    $text = (string) preg_replace('/[^a-z0-9+#]+/', ' ', $text);
    return trim((string) preg_replace('/\s+/', ' ', $text));
}

function vf_match_contains(string $text, string $phrase): bool {
    $needle = vf_match_normalize($phrase);
    return $needle !== '' && str_contains(' ' . vf_match_normalize($text) . ' ', ' ' . $needle . ' ');
}

/** Degree subjects are extracted from the database's essential requirements. */
function vf_degree_subjects(string $essential): array {
    foreach (job_lines($essential) as $line) {
        if (!preg_match('/\b(?:bachelor(?:[\'’]s)?|master(?:[\'’]s)?)\s+degree\s+in\s+(.+)/iu', $line, $matches)) {
            continue;
        }
        $subjects = preg_replace('/(?:,?\s+or\s+a\s+related\s+field).*$/iu', '', $matches[1]);
        $subjects = rtrim((string) $subjects, '. ');
        return array_values(array_filter(array_map('trim', preg_split('/,\s*|\s+or\s+/iu', $subjects) ?: [])));
    }
    return [];
}

/** Count distinct matched competencies, never repeated instances of the same word. */
function vf_keyword_hits(string $applicant, string $jobText, array $dictionary): array {
    $hits = [];
    foreach ($dictionary as $name => $aliases) {
        $applicantMatches = false;
        $jobMatches = false;
        foreach ($aliases['input'] as $term) {
            if (vf_match_contains($applicant, $term)) { $applicantMatches = true; break; }
        }
        if (!$applicantMatches) { continue; }
        foreach ($aliases['job'] as $term) {
            if (vf_match_contains($jobText, $term)) { $jobMatches = true; break; }
        }
        if ($jobMatches) { $hits[] = $name; }
    }
    return $hits;
}

/** Curated phrases occur in the existing job descriptions and essential/preferred criteria. */
function vf_skill_dictionary(): array {
    return [
        'HTML' => ['input' => ['html', 'html5'], 'job' => ['html', 'html5']],
        'CSS' => ['input' => ['css', 'css3'], 'job' => ['css', 'css3']],
        'JavaScript' => ['input' => ['javascript', 'js'], 'job' => ['javascript']],
        'Figma' => ['input' => ['figma'], 'job' => ['figma']],
        'UX/UI design' => ['input' => ['ux ui', 'ui ux', 'ux/ui', 'user experience', 'user interface', 'ux design', 'ui design', 'ux', 'ui'], 'job' => ['ux/ui', 'ui/ux', 'ux ui', 'prototypes', 'wireframes']],
        'Front-end development' => ['input' => ['front end', 'frontend', 'front-end', 'web development'], 'job' => ['front-end', 'frontend', 'front end', 'web interfaces']],
        'API integration' => ['input' => ['api', 'apis', 'api integration'], 'job' => ['apis', 'integrate interfaces with']],
        'Accessibility' => ['input' => ['accessibility', 'wcag', 'aria'], 'job' => ['accessibility', 'wcag', 'aria']],
        'React' => ['input' => ['react', 'reactjs'], 'job' => ['react']],
        'Vue' => ['input' => ['vue', 'vuejs'], 'job' => ['vue']],
        'Catalogue management' => ['input' => ['catalogue', 'catalog', 'catalogue management', 'product catalog'], 'job' => ['catalogue', 'catalog']],
        'Merchandising' => ['input' => ['merchandising'], 'job' => ['merchandising']],
        'CMS/PIM' => ['input' => ['cms', 'pim', 'content management system', 'product information management'], 'job' => ['cms', 'content management systems', 'product information management']],
        'SEO' => ['input' => ['seo', 'search engine optimization', 'search engine optimisation'], 'job' => ['seo']],
        'A/B testing' => ['input' => ['a/b testing', 'ab testing', 'a b testing'], 'job' => ['a/b tests', 'a/b testing']],
        'Data analysis' => ['input' => ['data analysis', 'data analytics', 'analytics', 'data science'], 'job' => ['data analysis', 'data analytics', 'data analyst', 'analyse digital retail data']],
        'Data visualization' => ['input' => ['data visualisation', 'data visualization', 'data viz'], 'job' => ['data visualisation', 'visualise daily', 'power bi']],
        'SQL' => ['input' => ['sql'], 'job' => ['sql']],
        'Python' => ['input' => ['python'], 'job' => ['python']],
        'R programming' => ['input' => ['r programming', 'r language', 'r'], 'job' => ['python or r', 'r for advanced']],
        'Power BI' => ['input' => ['power bi', 'powerbi'], 'job' => ['power bi']],
        'Tableau' => ['input' => ['tableau'], 'job' => ['tableau']],
        'Dashboards' => ['input' => ['dashboards', 'dashboarding', 'dashboard'], 'job' => ['dashboards', 'dashboard']],
        'CRM' => ['input' => ['crm', 'customer relationship management'], 'job' => ['crm', 'customer relationship management']],
        'Salesforce' => ['input' => ['salesforce'], 'job' => ['salesforce']],
        'HubSpot' => ['input' => ['hubspot'], 'job' => ['hubspot']],
        'Email/SMS campaigns' => ['input' => ['email marketing', 'email campaigns', 'sms campaigns', 'email automation'], 'job' => ['email and sms', 'email sequence', 'automated email']],
        'Marketing automation' => ['input' => ['marketing automation', 'automated workflows', 'marketing workflows'], 'job' => ['automated marketing workflows', 'automated communication', 'automation']],
        'Customer journey mapping' => ['input' => ['customer journey', 'journey mapping', 'customer journey mapping'], 'job' => ['customer journey maps', 'customer journey']],
        'Customer service' => ['input' => ['customer service', 'customer experience', 'customer relations'], 'job' => ['customer service', 'customer experience', 'customer relationship']],
        'E-commerce' => ['input' => ['e commerce', 'ecommerce', 'online retail'], 'job' => ['e-commerce', 'ecommerce', 'online retail']],
        'Digital marketing' => ['input' => ['marketing', 'digital marketing', 'marketing campaigns', 'promotions'], 'job' => ['promotional campaigns', 'marketing workflows', 'marketing campaigns']],
    ];
}

/** Strengths are inferred from the verbs and responsibilities in each listing. */
function vf_strength_dictionary(): array {
    return [
        'Analytical thinking' => ['input' => ['analytical', 'analytical thinking', 'critical thinking'], 'job' => ['analytical skills', 'analyse', 'data-driven', 'interpret data']],
        'Problem solving' => ['input' => ['problem solving', 'problem-solving', 'troubleshooting'], 'job' => ['identify friction', 'bottlenecks', 'optimise', 'optimize', 'data discrepancies']],
        'Creativity' => ['input' => ['creativity', 'creative', 'design thinking'], 'job' => ['visual', 'prototype', 'design', 'layouts']],
        'Communication' => ['input' => ['communication', 'communicating'], 'job' => ['communication', 'communications', 'customer interactions']],
        'Teamwork' => ['input' => ['teamwork', 'collaboration', 'collaborative', 'team player'], 'job' => ['collaborate', 'coordinate', 'teams']],
        'Attention to detail' => ['input' => ['attention to detail', 'detail oriented', 'detail-oriented', 'accuracy'], 'job' => ['accuracy', 'accurate', 'audits', 'data discrepancies']],
        'Leadership' => ['input' => ['leadership', 'leading teams'], 'job' => ['lead customer', 'manage the', 'managing', 'lead digital']],
        'Organization' => ['input' => ['organization', 'organisation', 'organizational', 'organisational'], 'job' => ['coordinate', 'maintain', 'structure catalogue']],
    ];
}

/** Database text is the job-side evidence; degree wording is excluded from skills. */
function vf_job_match(array $job, array $input): array {
    $degreeMatches = [];
    foreach (vf_degree_subjects((string) ($job['essential_requirements'] ?? '')) as $subject) {
        if (vf_match_contains($input['degree'], $subject)) { $degreeMatches[] = $subject; }
    }

    $requirements = array_values(array_filter(job_lines($job['essential_requirements'] ?? ''),
        static fn($line) => !preg_match('/\b(?:bachelor|master).*degree\s+in\b/i', $line)));
    $jobText = implode(' ', [
        $job['category'] ?? '', $job['job_title'] ?? '', $job['about_role'] ?? '',
        $job['key_responsibilities'] ?? '', implode(' ', $requirements),
        $job['preferable_criteria'] ?? '', $job['performance_goals'] ?? ''
    ]);
    $skills = vf_keyword_hits($input['skills'], $jobText, vf_skill_dictionary());
    $strengths = vf_keyword_hits($input['strengths'], $jobText, vf_strength_dictionary());

    return [
        'degree' => count($degreeMatches),
        'skills' => count($skills),
        'strengths' => count($strengths),
        'degree_names' => $degreeMatches,
        'skill_names' => $skills,
        'strength_names' => $strengths,
    ];
}

$jobs = [];
$dbError = false;
$searchError = '';
$hasSearch = array_key_exists('degree', $_GET) || array_key_exists('skills', $_GET) || array_key_exists('strengths', $_GET);
$matchInput = ['degree' => '', 'skills' => '', 'strengths' => ''];
foreach ($matchInput as $field => $unused) {
    if (isset($_GET[$field])) {
        if (!is_string($_GET[$field])) {
            $searchError = 'Please enter valid text for each field.';
        } else {
            $matchInput[$field] = trim($_GET[$field]);
            if (strlen($matchInput[$field]) > 300) {
                $searchError = 'Each field must contain 300 characters or fewer.';
            }
        }
    }
}

require_once __DIR__ . '/db_connect.php';
if (isset($conn) && $conn instanceof mysqli && $searchError === '') {
    $sql = "SELECT job_ref, category, job_title, team, reports_to, work_mode,
                   type_and_hours, salary, about_role, key_responsibilities,
                   essential_requirements, preferable_criteria, performance_goals,
                   benefits, equal_opportunity, closing_date
            FROM jobs
            WHERE TRIM(job_ref) <> '' AND TRIM(job_title) <> ''
            ORDER BY job_ref";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt && mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        if ($result !== false) {
            while ($row = mysqli_fetch_assoc($result)) { $jobs[] = $row; }
            mysqli_free_result($result);
        } else { $dbError = true; }
    } else { $dbError = true; }
    if ($stmt) { mysqli_stmt_close($stmt); }
    mysqli_close($conn);
} elseif ($searchError === '') {
    $dbError = true;
}

if (!$dbError && $searchError === '' && $hasSearch) {
    $qualified = [];
    foreach ($jobs as $job) {
        $job['match'] = vf_job_match($job, $matchInput);
        // Strengths alone cannot qualify a job; degree or skills must match.
        if ($job['match']['degree'] === 0 && $job['match']['skills'] === 0) { continue; }
        $qualified[] = $job;
    }
    // Strict priority: any degree match outranks skills-only, and skills outrank strengths.
    usort($qualified, static function (array $a, array $b): int {
        foreach (['degree', 'skills', 'strengths'] as $key) {
            $difference = $b['match'][$key] <=> $a['match'][$key];
            if ($difference !== 0) { return $difference; }
        }
        return strcmp((string) $a['job_ref'], (string) $b['job_ref']);
    });
    $jobs = $qualified;
}
if ($dbError) { error_log('Jobs page: unable to retrieve job listings from MySQL.'); }

require __DIR__ . '/header.inc';
require __DIR__ . '/nav.inc';
?>
<main id="main">
    <section class="hero" aria-labelledby="hero-title">
      <div class="container hero__grid">
        <div class="hero__content">
          <p class="hero__eyebrow">CAREERS AT VINFAST</p>
          <h1 id="hero-title" class="hero__title">Open Positions</h1>
          <p class="hero__subtitle">Build the future of digital retail with us.</p>
          <p class="hero__text"><?= count($jobs) ?> <?= count($jobs) === 1 ? 'role' : 'roles' ?> <?= $hasSearch ? 'match your qualifications.' : 'listed in digital retail.' ?><?= $jobs ? ' Explore each position below.' : '' ?></p>
          <p class="hero__deadline">Application deadlines are listed for each role.</p>
        </div>
        <div class="hero__media">
          <div class="hero-slider" role="region" aria-label="VinFast gallery slideshow">
                <div class="hero-slider">
                  <div class="hero-slider_slide" id="slide-1">
                    <img src="images/Jobs/pic1.jpg" alt="Slide 1">
                    <a href="#slide-9" aria-label="Previous slide"></a>
                    <a href="#slide-2" aria-label="Next slide"></a>
                  </div>

                  <div class="hero-slider_slide" id="slide-2">
                    <img src="images/Jobs/pic2.jpg" alt="Slide 2">
                    <a href="#slide-1" aria-label="Previous slide"></a>
                    <a href="#slide-3" aria-label="Next slide"></a>
                  </div>

                  <div class="hero-slider_slide" id="slide-3"> 
                    <img src="images/Jobs/pic3.jpg" alt="Slide 3">
                    <a href="#slide-2" aria-label="Previous slide"></a>
                    <a href="#slide-4" aria-label="Next slide"></a>
                  </div>

                  <div class="hero-slider_slide" id="slide-4"> 
                    <img src="images/Jobs/pic4.jpg" alt="Slide 4">
                    <a href="#slide-3" aria-label="Previous slide"></a>
                    <a href="#slide-5" aria-label="Next slide"></a>
                  </div>

                  <div class="hero-slider_slide" id="slide-5"> 
                    <img src="images/Jobs/pic5.jpg" alt="Slide 5">
                    <a href="#slide-4" aria-label="Previous slide"></a>
                    <a href="#slide-6" aria-label="Next slide"></a>
                  </div>

                  <div class="hero-slider_slide" id="slide-6"> 
                    <img src="images/Jobs/pic6.jpg" alt="Slide 6">
                    <a href="#slide-5" aria-label="Previous slide"></a>
                    <a href="#slide-7" aria-label="Next slide"></a>
                  </div>

                  <div class="hero-slider_slide" id="slide-7"> 
                    <img src="images/Jobs/pic7.jpg" alt="Slide 7">
                    <a href="#slide-6" aria-label="Previous slide"></a>
                    <a href="#slide-8" aria-label="Next slide"></a>
                  </div>

                  <div class="hero-slider_slide" id="slide-8"> 
                    <img src="images/Jobs/pic8.jpg" alt="Slide 8">
                    <a href="#slide-7" aria-label="Previous slide"></a>
                    <a href="#slide-9" aria-label="Next slide"></a>
                  </div>

                  <div class="hero-slider_slide" id="slide-9"> 
                    <img src="images/Jobs/pic9.jpg" alt="Slide 9">
                    <a href="#slide-8" aria-label="Previous slide"></a>
                    <a href="#slide-1" aria-label="Next slide"></a>
                  </div>

                  <!-- CSS-only slide indicators -->
                  <nav class="hero-slider__dots" aria-label="Gallery slide navigation">
                      <a class="hero-slider__dot" href="#slide-1" aria-label="Go to slide 1"></a>
                      <a class="hero-slider__dot" href="#slide-2" aria-label="Go to slide 2"></a>
                      <a class="hero-slider__dot" href="#slide-3" aria-label="Go to slide 3"></a>
                      <a class="hero-slider__dot" href="#slide-4" aria-label="Go to slide 4"></a>
                      <a class="hero-slider__dot" href="#slide-5" aria-label="Go to slide 5"></a>
                      <a class="hero-slider__dot" href="#slide-6" aria-label="Go to slide 6"></a>
                      <a class="hero-slider__dot" href="#slide-7" aria-label="Go to slide 7"></a>
                      <a class="hero-slider__dot" href="#slide-8" aria-label="Go to slide 8"></a>
                      <a class="hero-slider__dot" href="#slide-9" aria-label="Go to slide 9"></a>
                  </nav>
                                </div> <!-- Inner hero-slider -->
              </div> <!-- Outer hero-slider -->
            </div> <!-- hero__media -->
          </div> <!-- hero__grid -->
        </section>

    <!-- 2. Breadcrumb -->

<div class="container overview">
      <aside class="scam-aside" aria-labelledby="scam-heading">
        <span class="scam-aside__icon" aria-hidden="true" style="user-select: none;">!</span>
        <h2 id="scam-heading">Spot recruitment scams</h2>
        <p>Fake job offers target job seekers. Check these points before you apply.</p>
        <ul>
          <li>A real application never asks for a fee.</li>
          <li>Never share bank details or one-time codes in an application.</li>
          <li>Check that the reference number matches the job listed on this page.</li>
          <li>Report suspicious messages using the email in the footer.</li>
        </ul>
      </aside>

      <section class="panel" aria-labelledby="about-roles-heading">
        <h2 id="about-roles-heading">About these roles</h2>
        <p>Explore digital retail positions. Select a listed role to read its complete job description and application deadline.</p>
      </section>

      <nav id="role-links" class="panel" aria-label="Open a role">
        <p class="panel__label">Find jobs that match your qualifications</p>
        <form class="jobs-search" action="jobs.php#role-links" method="get" role="search">
          <div class="jobs-search__field">
            <label class="jobs-search__label" for="match-degree">Degree or field of study</label>
            <input class="jobs-search__input" type="text" id="match-degree" name="degree" value="<?= h($matchInput['degree']) ?>" maxlength="300" placeholder="e.g. Computer Science">
          </div>
          <div class="jobs-search__field">
            <label class="jobs-search__label" for="match-skills">Your skills</label>
            <input class="jobs-search__input" type="text" id="match-skills" name="skills" value="<?= h($matchInput['skills']) ?>" maxlength="300" placeholder="e.g. SQL, Python, Power BI">
            <small class="jobs-search__hint">Separate skills with commas.</small>
          </div>
          <div class="jobs-search__field">
            <label class="jobs-search__label" for="match-strengths">Your strengths</label>
            <input class="jobs-search__input" type="text" id="match-strengths" name="strengths" value="<?= h($matchInput['strengths']) ?>" maxlength="300" placeholder="e.g. Analytical, teamwork">
          </div>
          <div class="jobs-search__actions">
            <button class="jobs-search__submit" type="submit">Find your job</button>
            <?php if ($hasSearch || $searchError !== ''): ?>
              <a class="jobs-search__clear" href="jobs.php#role-links">Show all jobs</a>
            <?php endif; ?>
          </div>
        </form>
        <?php if ($searchError !== ''): ?>
          <p class="jobs-search__error" role="alert"><?= h($searchError) ?></p>
        <?php elseif ($dbError): ?>
          <p class="jobs-search__error" role="alert">Job listings are temporarily unavailable. Please try again later.</p>
        <?php elseif ($hasSearch && !$jobs): ?>
          <p class="jobs-search__status" role="status"><strong>No suitable jobs for you currently.</strong></p>
          <p class="jobs-search__priority">Try adding relevant degree subjects or specific professional skills.</p>
        <?php elseif ($jobs && $hasSearch): ?>
          <p class="jobs-search__status" role="status"><strong><?= count($jobs) ?> suitable <?= count($jobs) === 1 ? 'job' : 'jobs' ?> found.</strong> Sorted by degree matches, then skills, then strengths.</p>
          <ol class="jobs-match-list">
            <?php foreach ($jobs as $rank => $role): ?>
              <li class="jobs-match-list__item">
                <?php if ($rank === 0): ?><span class="jobs-match-list__tag">Best match</span><?php endif; ?>
                <a class="jobs-match-list__link" href="#<?= h(job_fragment($role['job_ref'])) ?>"><?= h($role['job_ref']) ?>: <?= h($role['job_title']) ?></a>
                <span class="jobs-match-list__metrics">Degree: <?= $role['match']['degree'] ?> | Skills: <?= $role['match']['skills'] ?> | Strengths: <?= $role['match']['strengths'] ?></span>
                <span class="jobs-match-list__why">Matched: <?= h(implode(', ', array_merge($role['match']['degree_names'], $role['match']['skill_names'], $role['match']['strength_names']))) ?></span>
              </li>
            <?php endforeach; ?>
          </ol>
        <?php elseif ($jobs): ?>
          <ul class="pill-list">
            <?php foreach ($jobs as $role): ?>
              <li><a class="pill" href="#<?= h(job_fragment($role['job_ref'])) ?>"><?= h($role['job_ref']) ?>: <?= h($role['category']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p class="jobs-search__status" role="status">No jobs are currently listed.</p>
        <?php endif; ?>
      </nav>

      <section class="panel how-to" aria-labelledby="how-to-apply-heading">
        <h2 id="how-to-apply-heading">How to apply</h2>
        <div class="how-to__body">
          <ol>
            <li><span>Choose a role and note its reference number.</span></li>
            <li><span>Complete the form on the Apply page.</span></li>
            <li><span>Check the closing date listed for your chosen role.</span></li>
          </ol>
          <a class="btn btn--primary how-to__cta" href="apply.php">Go to the application form &rarr;</a>
        </div>
      </section>


    <?php foreach ($jobs as $job):
        $ref = (string) $job['job_ref'];
        $fragment = job_fragment($ref);
        $roleTitleId = $fragment . '-title';
        $deadline = job_closing_date($job['closing_date']);
    ?>
    <section class="role-modal" id="<?= h($fragment) ?>" aria-labelledby="<?= h($roleTitleId) ?>">
      <a class="role-modal__backdrop" href="#role-links" tabindex="-1" aria-hidden="true"></a>
      <div class="role-modal__sheet">
        <nav class="role-tabs" aria-label="Switch role">
          <ul>
            <?php foreach ($jobs as $tab): ?>
              <li><a href="#<?= h(job_fragment($tab['job_ref'])) ?>"<?= $tab['job_ref'] === $ref ? ' aria-current="true"' : '' ?>><?= h($tab['job_ref']) ?></a></li>
            <?php endforeach; ?>
          </ul>
          <a class="role-modal__close" href="#role-links">Close</a>
        </nav>

        <header class="role-modal__head">
          <h2><?= h($job['category']) ?></h2>
          <p class="dept-text"><?= h(job_intro($job['about_role'])) ?></p>
          <div class="role-modal__title-row">
            <h3 id="<?= h($roleTitleId) ?>"><?= h($job['job_title']) ?></h3>
            <span class="ref-chip"><?= h($ref) ?></span>
            <a class="btn btn--primary" href="apply.php" aria-label="Apply for <?= h($ref) ?>: <?= h($job['job_title']) ?>">Apply for <?= h($ref) ?></a>
          </div>
        </header>

        <dl class="role-meta">
          <div><dt>Team</dt><dd><?= h($job['team']) ?></dd></div>
          <div><dt>Reports to</dt><dd><?= h($job['reports_to']) ?></dd></div>
          <div><dt>Work mode</dt><dd><?= h($job['work_mode']) ?></dd></div>
          <div><dt>Type and hours</dt><dd><?= h($job['type_and_hours']) ?></dd></div>
          <div><dt>Salary</dt><dd><?= h($job['salary']) ?></dd></div>
        </dl>

        <div class="role-grid">
          <section class="block block--wide" aria-labelledby="<?= h($fragment) ?>-about">
            <h4 id="<?= h($fragment) ?>-about">About the role</h4>
            <p class="block__context">What this role does and why it exists.</p>
            <p><?= h($job['about_role']) ?></p>
          </section>

          <section class="block block--wide" aria-labelledby="<?= h($fragment) ?>-resp">
            <h4 id="<?= h($fragment) ?>-resp">Key responsibilities</h4>
            <p class="block__context">What you will do, listed in priority order.</p>
            <ol>
              <?php foreach (job_lines($job['key_responsibilities']) as $item): ?>
                <li><?= h($item) ?></li>
              <?php endforeach; ?>
            </ol>
          </section>

          <section class="block" aria-labelledby="<?= h($fragment) ?>-ess">
            <h4 id="<?= h($fragment) ?>-ess">Essential requirements</h4>
            <p class="block__context">What you must have to be considered.</p>
            <ul>
              <?php foreach (job_lines($job['essential_requirements']) as $item): ?>
                <li><?= h($item) ?></li>
              <?php endforeach; ?>
            </ul>
          </section>

          <section class="block" aria-labelledby="<?= h($fragment) ?>-pref">
            <h4 id="<?= h($fragment) ?>-pref">Preferable criteria</h4>
            <p class="block__context">A bonus, but not required.</p>
            <ul>
              <?php foreach (job_lines($job['preferable_criteria']) as $item): ?>
                <li><?= h($item) ?></li>
              <?php endforeach; ?>
            </ul>
          </section>
        </div>

        <details class="see-more">
          <summary>See more</summary>
          <div class="role-grid">
            <section class="block block--wide" aria-labelledby="<?= h($fragment) ?>-goals">
              <h4 id="<?= h($fragment) ?>-goals">Performance goals</h4>
              <p class="block__context">What success looks like in this role.</p>
              <ul class="goal-list">
                <?php foreach (job_lines($job['performance_goals']) as $line):
                    $goalParts = explode(':', $line, 2);
                    $goalLabel = count($goalParts) === 2 ? trim($goalParts[0]) : 'Goal';
                    $goalText = count($goalParts) === 2 ? trim($goalParts[1]) : $line;
                ?>
                <li class="goal">
                  <p class="goal__label"><?= h($goalLabel) ?></p>
                  <p><?= h($goalText) ?></p>
                </li>
                <?php endforeach; ?>
              </ul>
            </section>

            <section class="block" aria-labelledby="<?= h($fragment) ?>-benefits">
              <h4 id="<?= h($fragment) ?>-benefits">Benefits</h4>
              <p class="block__context">What comes with the job.</p>
              <p><?= h($job['benefits']) ?></p>
            </section>

            <section class="block" aria-labelledby="<?= h($fragment) ?>-eeo">
              <h4 id="<?= h($fragment) ?>-eeo">Equal opportunity</h4>
              <p class="block__context">Our commitment to every applicant.</p>
              <p><?= h($job['equal_opportunity']) ?></p>
            </section>
          </div>
        </details>

        <footer class="role-modal__footer">
          <div>
            <strong>Applications close <time datetime="<?= h($job['closing_date']) ?>"><?= h($deadline) ?></time></strong>
            <p>Use reference <?= h($ref) ?> on the application form.</p>
          </div>
          <a class="btn" href="apply.php" aria-label="Apply for <?= h($ref) ?>: <?= h($job['job_title']) ?>">Apply for <?= h($ref) ?></a>
        </footer>
      </div>
    </section>
    <?php endforeach; ?>

  </div><!-- .container.overview -->
  </main>

<?php require __DIR__ . '/footer.inc'; ?>
