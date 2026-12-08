<?php
require 'includes/init.php';
$active = 'rank';

// ===== Leaderboard settings =====
$limit = 50;            // How many donors to show in the table
$requireLogin = false;  // Set to true to restrict this page to logged-in users only
$showFullEmail = false; // Set to true to show full email addresses to everyone
$excludeAdmins = false; // Set to true to hide admin accounts from the ranking

if ($requireLogin) {
    require_login();
}

$viewer = current_user();
$viewerId = $viewer ? (int) $viewer['id'] : 0;
$isAdminViewer = $viewer && $viewer['role'] === 'admin';

$roleFilter = $excludeAdmins ? "AND u.role <> 'admin'" : '';
$safeLimit = max(1, min(200, (int) $limit));

// One row per registered donor, ordered by the total they donated.
// Anonymous donations (user_id IS NULL) are deliberately excluded.
$top = query("
    SELECT u.id, u.email,
           SUM(d.total) AS total,
           COUNT(d.id) AS donation_count,
           MAX(d.created_at) AS last_donation
    FROM donations d
    JOIN users u ON u.id = d.user_id
    WHERE d.user_id IS NOT NULL $roleFilter
    GROUP BY u.id, u.email
    HAVING SUM(d.total) > 0
    ORDER BY total DESC, donation_count DESC, last_donation DESC, u.id ASC
    LIMIT $safeLimit
")->fetchAll();

$stats = query("
    SELECT COUNT(*) AS donors, COALESCE(SUM(total), 0) AS total
    FROM (
        SELECT u.id, SUM(d.total) AS total
        FROM donations d
        JOIN users u ON u.id = d.user_id
        WHERE d.user_id IS NOT NULL $roleFilter
        GROUP BY u.id
        HAVING SUM(d.total) > 0
    ) donor_totals
")->fetch();

function rank_donor_label(string $email, bool $reveal): string
{
    if ($reveal) return e($email);

    $parts = explode('@', $email, 2);
    if (count($parts) !== 2) return e($email);

    [$local, $domain] = $parts;
    $localMask = mb_substr($local, 0, 1, 'UTF-8') . '•••';
    $domainParts = explode('.', $domain);
    $domainMask = mb_substr($domainParts[0], 0, 1, 'UTF-8') . '•••';
    if (count($domainParts) > 1) {
        $domainMask .= '.' . end($domainParts);
    }

    return e($localMask . '@' . $domainMask);
}

function rank_reveal(array $row, int $viewerId, bool $isAdminViewer, bool $showFullEmail): bool
{
    return $showFullEmail || $isAdminViewer || (int) $row['id'] === $viewerId;
}

function rank_date($date): string
{
    if (!$date) return '—';
    return e(date('Y/m/d', strtotime($date)));
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
  <title>ترتيب المتبرعين - Sadaqa</title>
  <link rel="stylesheet" href="styles-merged.css" />
  <link rel="stylesheet" href="rank.css" />
  <?= js_data() ?>
  <script src="Logic_for_Website.js" defer></script>
</head>
<body class="rank-page-body">

<div class="page-wrapper">

  <?php require 'includes/header.php'; ?>

  <main class="main-content rank-main-content">
    <section class="rank-page-section">

      <div class="rank-header">
        <div>
          <h1 class="section-title">ترتيب المتبرعين</h1>
          <p class="rank-subtitle">أكثر المتبرعين مساهمةً في حملات صدقة، مرتّبين حسب إجمالي المبلغ.</p>
        </div>
        <?php if (!$showFullEmail): ?>
        <span class="rank-privacy-note">عناوين البريد تظهر مخفّاة حفاظًا على الخصوصية.</span>
        <?php endif; ?>
      </div>

      <?php show_flash(); ?>

      <div class="rank-stats-grid">
        <div class="rank-stat-card">
          <span class="rank-stat-label">عدد المتبرعين</span>
          <strong class="rank-stat-value"><bdi><?= (int) $stats['donors'] ?></bdi></strong>
        </div>
        <div class="rank-stat-card">
          <span class="rank-stat-label">إجمالي تبرعاتهم</span>
          <strong class="rank-stat-value"><bdi><?= e(money($stats['total'])) ?></bdi> <small>ريال</small></strong>
        </div>
        <div class="rank-stat-card">
          <span class="rank-stat-label">أعلى تبرع</span>
          <strong class="rank-stat-value"><bdi><?= $top ? e(money($top[0]['total'])) : '0' ?></bdi> <small>ريال</small></strong>
        </div>
      </div>

      <?php if (!$top): ?>
        <div class="empty-box rank-empty">لا توجد تبرعات مسجّلة بعد. كن أول من يساهم في حملاتنا.</div>
      <?php else: ?>

        <div class="rank-podium">
          <?php foreach (array_slice($top, 0, 3) as $i => $row): ?>
          <article class="rank-podium-card rank-place-<?= $i + 1 ?>">
            <span class="rank-medal">#<?= $i + 1 ?></span>
            <h2 class="rank-donor-name"><?= rank_donor_label($row['email'], rank_reveal($row, $viewerId, $isAdminViewer, $showFullEmail)) ?></h2>
            <p class="rank-podium-amount"><bdi><?= e(money($row['total'])) ?></bdi> ريال</p>
            <p class="rank-podium-meta"><bdi><?= (int) $row['donation_count'] ?></bdi> عملية تبرع</p>
          </article>
          <?php endforeach; ?>
        </div>

        <div class="rank-table-wrapper">
          <table class="rank-table">
            <thead>
              <tr>
                <th scope="col">الترتيب</th>
                <th scope="col">المتبرع</th>
                <th scope="col">إجمالي التبرع</th>
                <th scope="col">عدد التبرعات</th>
                <th scope="col">آخر تبرع</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($top as $i => $row): ?>
              <?php $isYou = $viewerId && (int) $row['id'] === $viewerId; ?>
              <tr class="<?= $i < 3 ? 'rank-row-top' : '' ?><?= $isYou ? ' rank-row-you' : '' ?>">
                <td class="rank-cell-position">
                  <span class="rank-badge <?= $i < 3 ? 'rank-badge-top' : '' ?> rank-badge-<?= $i + 1 ?>">#<?= $i + 1 ?></span>
                </td>
                <td class="rank-cell-donor">
                  <span class="rank-donor-label"><?= rank_donor_label($row['email'], rank_reveal($row, $viewerId, $isAdminViewer, $showFullEmail)) ?></span>
                  <?php if ($isYou): ?><span class="rank-you-tag">حسابك</span><?php endif; ?>
                </td>
                <td class="rank-cell-amount"><bdi><?= e(money($row['total'])) ?></bdi> ريال</td>
                <td class="rank-cell-count"><bdi><?= (int) $row['donation_count'] ?></bdi></td>
                <td class="rank-cell-date"><bdi><?= rank_date($row['last_donation']) ?></bdi></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

      <?php endif; ?>

    </section>
  </main>

  <?php require 'includes/footer.php'; ?>

</div>
</body>
</html>
