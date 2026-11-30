<?php
/**
 * Role-aware top navigation — visual links only.
 * Actual permissions are checked by protected PHP pages using auth.php.
 * header.inc starts the session before HTML output.
 */
$vfNavRole = (string) ($_SESSION['role'] ?? '');
$vfNavUserId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
$vfNavRoles = ['super_admin', 'application_admin', 'jobs_admin', 'about_admin', 'candidate'];
$vfNavLoggedIn = $vfNavUserId !== false && $vfNavUserId !== null
    && in_array($vfNavRole, $vfNavRoles, true);
$vfNavName = trim((string) ($_SESSION['username'] ?? ''));
$vfNavEsc = static fn(string $text): string => htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$vfNavRoleLabels = [
    'super_admin' => 'Super Administrator',
    'application_admin' => 'Applications Administrator',
    'jobs_admin' => 'Accounts & Jobs Administrator',
    'about_admin' => 'About & Team Administrator',
    'candidate' => 'Candidate',
];
?>
<!-- Role-aware navigation, retaining existing shared links and classes -->
<nav class="site-nav" aria-label="Main Navigation">
    <ul>
        <li><a href="index.php" <?= ($currentPage ?? '') === 'home' ? 'aria-current="page"' : '' ?>>Home</a></li>
        <li><a href="jobs.php" <?= ($currentPage ?? '') === 'jobs' ? 'aria-current="page"' : '' ?>>Jobs</a></li>
        <li><a href="apply.php" <?= ($currentPage ?? '') === 'apply' ? 'aria-current="page"' : '' ?>>Apply</a></li>
        <li><a href="about.php" <?= ($currentPage ?? '') === 'about' ? 'aria-current="page"' : '' ?>>About</a></li>
        <li class="site-nav__admin-item">
            <?php if (!$vfNavLoggedIn): ?>
                <a class="site-nav__admin" href="login.php" <?= ($currentPage ?? '') === 'login' ? 'aria-current="page"' : '' ?>>LOGIN</a>
            <?php else: ?>
                <details class="vf-account">
                    <summary class="vf-account__toggle" aria-label="My Account: <?= $vfNavEsc($vfNavName) ?>">
                        <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                        <span>MY ACCOUNT</span>
                        <svg class="vf-account__chevron" aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                    </summary>
                    <div class="vf-account__menu">
                        <p class="vf-account__hint">Signed in as</p>
                        <p class="vf-account__name"><?= $vfNavEsc($vfNavName !== '' ? $vfNavName : 'User') ?></p>
                        <p class="vf-account__role"><?= $vfNavEsc($vfNavRoleLabels[$vfNavRole]) ?></p>
                        <hr class="vf-account__divider">
                        <?php if (in_array($vfNavRole, ['super_admin', 'application_admin'], true)): ?>
                            <a class="vf-account__link" href="manage.php">EOI Dashboard <span aria-hidden="true">›</span></a>
                        <?php endif; ?>
                        <?php if (in_array($vfNavRole, ['super_admin', 'jobs_admin'], true)): ?>
                            <div class="vf-account__unavailable" aria-label="Manage candidate accounts: coming next"><span>Manage candidate accounts</span><small>Coming next</small></div>
                        <?php endif; ?>
                        <?php if (in_array($vfNavRole, ['super_admin', 'about_admin'], true)): ?>
                            <div class="vf-account__unavailable" aria-label="Manage team information: coming next"><span>Manage team information</span><small>Coming next</small></div>
                        <?php endif; ?>
                        <?php if ($vfNavRole === 'candidate'): ?>
                            <div class="vf-account__unavailable" aria-label="My applications: coming next"><span>My applications</span><small>Coming next</small></div>
                        <?php endif; ?>
                        <?php if ($vfNavRole === 'jobs_admin'): ?>
                            <a class="vf-account__link" href="jobs.php">View job listings <span aria-hidden="true">›</span></a>
                        <?php elseif ($vfNavRole === 'about_admin'): ?>
                            <a class="vf-account__link" href="about.php">View team page <span aria-hidden="true">›</span></a>
                        <?php elseif ($vfNavRole === 'candidate'): ?>
                            <a class="vf-account__link" href="jobs.php">Browse opportunities <span aria-hidden="true">›</span></a>
                        <?php endif; ?>
                        <hr class="vf-account__divider">
                        <form class="vf-account__logout" method="post" action="login.php">
                            <input type="hidden" name="vf_nav_action" value="sign_out">
                            <input type="hidden" name="csrf_token" value="<?= $vfNavEsc(vf_csrf_token()) ?>">
                            <button class="vf-account__signout" type="submit">Sign out</button>
                        </form>
                    </div>
                </details>
            <?php endif; ?>
        </li>
    </ul>
</nav>
</div>
</header>
