<?php
/**
 * Team HCPS member-contribution manager.
 * Role restriction: about_admin (Dai) and super_admin (Quynh) only.
 * Uses the existing MySQL about table and shared project layout.
 */
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
$viewer = vf_require_permission('manage_about');
// vf_current_user() in auth.php opens the shared MySQLi connection.
require_once __DIR__ . '/db_connect.php';
header('Cache-Control: private, no-store, max-age=0');

function about_escape(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$aboutFields = [
    'student_id'          => ['label' => 'Student ID', 'length' => 30, 'required' => true,  'textarea' => false],
    'full_name'           => ['label' => 'Full name', 'length' => 150, 'required' => true, 'textarea' => false],
    'initials'            => ['label' => 'Initials', 'length' => 12, 'required' => true,   'textarea' => false],
    'role_title'          => ['label' => 'Role / responsibility', 'length' => 150, 'required' => true, 'textarea' => false],
    'photo_path'          => ['label' => 'Photo path (optional, images/... only)', 'length' => 255, 'required' => false, 'textarea' => false],
    'photo_alt'           => ['label' => 'Photo alternative text', 'length' => 255, 'required' => false, 'textarea' => false],
    'contribution_part1'  => ['label' => 'Part 1 contribution', 'length' => 5000, 'required' => true, 'textarea' => true],
    'contribution_part2'  => ['label' => 'Part 2 contribution', 'length' => 5000, 'required' => true, 'textarea' => true],
    'quote_vi'            => ['label' => 'Vietnamese quote', 'length' => 4000, 'required' => true, 'textarea' => true],
    'quote_en'            => ['label' => 'English translation', 'length' => 4000, 'required' => true, 'textarea' => true],
];

$error = '';
$notice = ($_GET['saved'] ?? '') === '1' ? 'Team information saved successfully.' : '';
$members = [];
$tableReady = false;
$submitted = null;
$submittedMemberId = null;

// We deliberately do not create or modify schema during a normal page visit.
if (isset($conn) && $conn instanceof mysqli) {
    $result = mysqli_query($conn,
        'SELECT member_id, student_id, full_name, initials, photo_path, photo_alt,
                role_title, contribution_part1, contribution_part2, quote_vi, quote_en, display_order
         FROM about ORDER BY display_order ASC, member_id ASC'
    );
    if ($result) {
        $tableReady = true;
        while ($member = mysqli_fetch_assoc($result)) {
            $members[] = $member;
        }
        mysqli_free_result($result);
    } else {
        error_log('manage_about.php: cannot read about table: ' . mysqli_error($conn));
        $error = 'The about table is unavailable. Create it using the about table definition in database/database.sql.';
    }
} else {
    $error = 'Database connection is unavailable.';
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $notice = '';
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    $memberId = filter_var($_POST['member_id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $submittedMemberId = $memberId === false ? null : $memberId;
    $submitted = [];

    if (!$tableReady) {
        // Do not overwrite the more useful missing-table error.
    } elseif (!vf_verify_csrf(is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : null)) {
        $error = 'Security token expired. Refresh this page and try again.';
    } elseif (!in_array($action, ['create', 'update'], true)) {
        $error = 'Unknown action.';
    } elseif ($action === 'update' && $memberId === false) {
        $error = 'Invalid member ID.';
    } elseif ($action === 'create' && count($members) >= 4) {
        $error = 'This group already has four members. Edit an existing record instead.';
    } else {
        foreach ($aboutFields as $key => $meta) {
            if (!is_string($_POST[$key] ?? null)) {
                $error = 'Invalid form input.';
                break;
            }
            $value = trim($_POST[$key]);
            $submitted[$key] = $value;
            if ($meta['required'] && $value === '') {
                $error = $meta['label'] . ' cannot be empty.';
                break;
            }
            if (strlen($value) > $meta['length']) {
                $error = $meta['label'] . ' is too long.';
                break;
            }
        }
        $order = filter_var($_POST['display_order'] ?? null, FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1, 'max_range' => 4]]);
        if ($error === '' && $order === false) {
            $error = 'Display order must be an integer between 1 and 4.';
        }
        $submitted['display_order'] = $order === false ? '' : $order;
        $photo = $submitted['photo_path'] ?? '';
        if ($error === '' && $photo !== '' && !preg_match('~^images/[A-Za-z0-9_./-]+\\.(?:png|jpe?g|webp|gif)$~i', $photo)) {
            $error = 'Photo must be a local file such as images/About/member.jpg.';
        }
        if ($error === '' && $photo !== '' && str_contains($photo, '..')) {
            $error = 'Photo path cannot contain ..';
        }

        if ($error === '') {
            // Same ten fields used in the public about.php SELECT, plus display order.
            $values = [
                $submitted['student_id'], $submitted['full_name'], $submitted['initials'],
                $submitted['photo_path'], $submitted['photo_alt'], $submitted['role_title'],
                $submitted['contribution_part1'], $submitted['contribution_part2'],
                $submitted['quote_vi'], $submitted['quote_en'], $order,
            ];
            if ($action === 'create') {
                $sql = 'INSERT INTO about (student_id, full_name, initials, photo_path, photo_alt,
                            role_title, contribution_part1, contribution_part2, quote_vi, quote_en,
                            display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
                $stmt = mysqli_prepare($conn, $sql);
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, 'ssssssssssi', ...$values);
                }
            } else {
                $sql = 'UPDATE about SET student_id=?, full_name=?, initials=?, photo_path=?,
                            photo_alt=?, role_title=?, contribution_part1=?, contribution_part2=?,
                            quote_vi=?, quote_en=?, display_order=? WHERE member_id=?';
                $stmt = mysqli_prepare($conn, $sql);
                if ($stmt) {
                    $values[] = $memberId;
                    mysqli_stmt_bind_param($stmt, 'ssssssssssii', ...$values);
                }
            }
            if (!$stmt) {
                error_log('manage_about.php: unable to prepare team update: ' . mysqli_error($conn));
                $error = 'Could not save team information.';
            } elseif (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header('Location: manage_about.php?saved=1', true, 303);
                exit;
            } else {
                $errno = mysqli_stmt_errno($stmt);
                if ($errno === 1062) {
                    $error = 'This Student ID or display order is already used by another member.';
                } else {
                    error_log('manage_about.php: write error: ' . mysqli_stmt_error($stmt));
                    $error = 'Could not save team information. Check the server log.';
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}

$pageTitle = 'Manage Team Information | VinFast Careers';
$pageDescription = 'Authorized editor for HCPS team contributions.';
$pageAuthor = 'Team HCPS';
$bodyClass = 'page-manage-about';
$currentPage = 'about';
$extraHead = <<<'CSS'
<style>
.page-manage-about .about-manager{padding:38px 0 80px}
.page-manage-about .about-manager__hero{background:linear-gradient(135deg,#0b5fff,#0a1f4d);color:#fff;border-radius:20px;padding:clamp(24px,4vw,42px);margin-bottom:24px}
.page-manage-about .about-manager__hero h1{color:#fff;margin:0 0 10px}
.page-manage-about .about-manager__hero p{color:#edf5ff;max-width:70ch;margin:0}
.page-manage-about .about-manager__actions{display:flex;flex-wrap:wrap;gap:12px;margin:18px 0 24px}
.page-manage-about .about-manager__actions a{color:#0b4cba;font-weight:700}
.page-manage-about .about-manager__card{background:white;border:1px solid #dce6f4;box-shadow:0 8px 26px rgba(8,40,88,.07);border-radius:16px;padding:clamp(18px,3vw,30px);margin:20px 0}
.page-manage-about .about-manager__card h2{color:#0a1f4d;margin:0 0 8px}
.page-manage-about .about-manager__grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
.page-manage-about .about-manager__field{display:flex;flex-direction:column;gap:5px;min-width:0}
.page-manage-about .about-manager__field--wide{grid-column:1/-1}
.page-manage-about .about-manager__field label{font-weight:650;color:#19365e}
.page-manage-about .about-manager__field input,.page-manage-about .about-manager__field textarea,.page-manage-about .about-manager__field select{font:inherit;min-width:0;width:100%;box-sizing:border-box;border:1px solid #b9cbe5;border-radius:9px;padding:11px;background:#fff;color:#142641}
.page-manage-about .about-manager__field :is(input,textarea,select):focus-visible{outline:3px solid #8fb9ff;outline-offset:1px}
.page-manage-about .about-manager__field textarea{resize:vertical;min-height:92px}
.page-manage-about .about-manager__save{margin-top:22px;border:0;border-radius:10px;background:#0b5fff;color:white;padding:12px 24px;min-height:44px;font:inherit;font-weight:750;cursor:pointer}
.page-manage-about .about-manager__save:hover{background:#0847c4}
.page-manage-about .about-manager__alert{border-radius:10px;padding:14px 18px;margin:14px 0;font-weight:600}
.page-manage-about .about-manager__alert--error{background:#fff0f0;color:#8f1616;border:1px solid #facaca}
.page-manage-about .about-manager__alert--success{background:#eaf9ed;color:#155d2b;border:1px solid #abe7ba}
.page-manage-about .about-manager__hint{color:#566b8a;font-size:.92rem}
@media(max-width:640px){.page-manage-about .about-manager__grid{grid-template-columns:1fr}}
</style>
CSS;
require __DIR__ . '/header.inc';
require __DIR__ . '/nav.inc';
?>
<main id="main" class="about-manager">
  <div class="container">
    <section class="about-manager__hero">
      <h1>Manage team contributions</h1>
      <p>Authorized editors: Dai and Quynh. Changes are saved to your local <strong>vinfast_db.about</strong> table and appear on the public About page after refresh.</p>
    </section>
    <div class="about-manager__actions">
      <a href="about.php#team-contributions">View public About page</a>
      <span class="about-manager__hint"><?= count($members) ?> / 4 members configured</span>
    </div>
    <?php if ($error !== ''): ?><p role="alert" class="about-manager__alert about-manager__alert--error"><?= about_escape($error) ?></p><?php endif; ?>
    <?php if ($notice !== ''): ?><p role="status" class="about-manager__alert about-manager__alert--success"><?= about_escape($notice) ?></p><?php endif; ?>
    <?php if ($tableReady): ?>
      <?php foreach ($members as $member):
          $editing = $submitted !== null && $submittedMemberId !== null
              && (int)$member['member_id'] === (int)$submittedMemberId;
          $values = $editing ? array_merge($member, $submitted) : $member;
      ?>
      <section class="about-manager__card" aria-labelledby="about-member-<?= (int)$member['member_id'] ?>">
        <h2 id="about-member-<?= (int)$member['member_id'] ?>">Edit: <?= about_escape($member['full_name']) ?></h2>
        <form method="post" action="manage_about.php">
          <input type="hidden" name="csrf_token" value="<?= about_escape(vf_csrf_token()) ?>">
          <input type="hidden" name="action" value="update">
          <input type="hidden" name="member_id" value="<?= (int)$member['member_id'] ?>">
          <div class="about-manager__grid">
            <?php foreach ($aboutFields as $key => $meta): ?>
              <div class="about-manager__field<?= $meta['textarea'] ? ' about-manager__field--wide' : '' ?>">
                <label for="<?= about_escape($key) ?>-<?= (int)$member['member_id'] ?>"><?= about_escape($meta['label']) ?></label>
                <?php if ($meta['textarea']): ?>
                  <textarea id="<?= about_escape($key) ?>-<?= (int)$member['member_id'] ?>" name="<?= about_escape($key) ?>" maxlength="<?= (int)$meta['length'] ?>" rows="3"<?= $meta['required'] ? ' required' : '' ?>><?= about_escape($values[$key] ?? '') ?></textarea>
                <?php else: ?>
                  <input id="<?= about_escape($key) ?>-<?= (int)$member['member_id'] ?>" name="<?= about_escape($key) ?>" type="text" maxlength="<?= (int)$meta['length'] ?>" value="<?= about_escape($values[$key] ?? '') ?>"<?= $meta['required'] ? ' required' : '' ?>>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
            <div class="about-manager__field">
              <label for="display_order-<?= (int)$member['member_id'] ?>">Display order (1–4)</label>
              <select id="display_order-<?= (int)$member['member_id'] ?>" name="display_order" required>
                <?php for ($i=1;$i<=4;$i++): ?>
                  <option value="<?= $i ?>"<?= (int)$values['display_order'] === $i ? ' selected' : '' ?>><?= $i ?></option>
                <?php endfor; ?>
              </select>
            </div>
          </div>
          <button class="about-manager__save" type="submit">Save changes</button>
        </form>
      </section>
      <?php endforeach; ?>
      <?php if (count($members) < 4):
          $newValues = $submitted !== null && $submittedMemberId === null ? $submitted : [];
      ?>
      <section class="about-manager__card" aria-labelledby="new-member-title">
        <h2 id="new-member-title">Add a team member</h2>
        <p class="about-manager__hint">Enter the member's actual details and contribution statements. No data is prefilled or invented.</p>
        <form method="post" action="manage_about.php">
          <input type="hidden" name="csrf_token" value="<?= about_escape(vf_csrf_token()) ?>">
          <input type="hidden" name="action" value="create">
          <div class="about-manager__grid">
            <?php foreach ($aboutFields as $key => $meta): ?>
              <div class="about-manager__field<?= $meta['textarea'] ? ' about-manager__field--wide' : '' ?>">
                <label for="new-<?= about_escape($key) ?>"><?= about_escape($meta['label']) ?></label>
                <?php if ($meta['textarea']): ?>
                  <textarea id="new-<?= about_escape($key) ?>" name="<?= about_escape($key) ?>" maxlength="<?= (int)$meta['length'] ?>" rows="3"<?= $meta['required'] ? ' required' : '' ?>><?= about_escape($newValues[$key] ?? '') ?></textarea>
                <?php else: ?>
                  <input id="new-<?= about_escape($key) ?>" name="<?= about_escape($key) ?>" type="text" maxlength="<?= (int)$meta['length'] ?>" value="<?= about_escape($newValues[$key] ?? '') ?>"<?= $meta['required'] ? ' required' : '' ?>>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
            <div class="about-manager__field">
              <label for="new-display_order">Display order (1–4)</label>
              <select id="new-display_order" name="display_order" required>
                <?php for ($i=1;$i<=4;$i++): ?>
                  <option value="<?= $i ?>"<?= (int)($newValues['display_order'] ?? (count($members)+1)) === $i ? ' selected' : '' ?>><?= $i ?></option>
                <?php endfor; ?>
              </select>
            </div>
          </div>
          <button class="about-manager__save" type="submit">Add member</button>
        </form>
      </section>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</main>
<?php require __DIR__ . '/footer.inc'; ?>
