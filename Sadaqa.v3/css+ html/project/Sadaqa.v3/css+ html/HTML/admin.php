<?php
require 'includes/init.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = post('status');
    if ($status === 'active' || $status === 'inactive') {
        query('UPDATE campaigns SET status = ? WHERE id = ?', [$status, (int) post('campaignId')]);
        set_flash('تم تحديث حالة الحملة.');
    }
    redirect('admin.php');
}

$all = campaigns();
$messages = query('SELECT * FROM contact_messages ORDER BY id DESC')->fetchAll();
$totalAmount = query('SELECT COALESCE(SUM(total), 0) FROM donations')->fetchColumn();

// Donation totals for the last 7 days (days with no donations stay 0)
$days = [];
for ($i = 6; $i >= 0; $i--) {
    $days[date('Y-m-d', strtotime("-$i days"))] = 0;
}
$rows = query('SELECT DATE(created_at) AS day, SUM(total) AS total FROM donations WHERE created_at >= ? GROUP BY DATE(created_at)', [array_key_first($days)]);
foreach ($rows as $row) {
    $days[$row['day']] = (float) $row['total'];
}
$chartMax = max(100, ceil(max($days) / 100) * 100);
$dayNames = ['الأحد', 'الإثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
  <title>لوحة الإدارة - Sadaqa</title>
  <link rel="stylesheet" href="styles-merged.css" /> <!-- styles1 -->
  <?= js_data() ?>
  <script src="Logic_for_Website.js" defer></script>
</head>
<body class="admin-page-body">

  <div class="page-wrapper">

    <header class="admin-header">
      <div class="small-logo-box">
        <img src="../images/Sadaqa logo.png" alt="شعار Sadaqa" class="small-logo-image" />
      </div>

      <div class="admin-header-text">
        <h1 class="admin-page-title">لوحة الإدارة</h1>
        <p class="admin-page-subtitle">إدارة الحملات والطلبات ورسائل التواصل</p>
      </div>

      <div class="admin-header-actions">
        <a href="logout.php?token=<?= csrf_token() ?>" class="logout-button">تسجيل خروج</a>
      </div>
    </header>

    <main class="admin-main-section">

      <section class="admin-section">
        <div class="section-header">
            <h2 class="section-title">الطلبات</h2>

            <a href="add-campaign.php" class="add-campaign-button inside">
            إضافة حملة
            </a>
        </div>

        <!-- Search -->
        <div class="search-box">
            <input
            type="text"
            class="search-input"
            placeholder="ابحث عن حملة باسمها..."
            />
        </div>
        
      <?php show_flash(); ?>
      <div class="orders-grid">
        <?php
        $columns = [
            'active'   => ['activeRequests', 'active-status', 'الحملات النشطة'],
            'pending'  => ['pendingRequests', 'pending-status', 'بانتظار الموافقة'],
            'inactive' => ['inactiveRequests', 'inactive-status', 'الحملات غير النشطة'],
        ];
        // Buttons for each status: [CSS class, label, new status]
        $buttons = [
            'active'   => [['deactivate-btn', 'إلغاء نشاط الحملة', 'inactive']],
            'pending'  => [['approve-btn', 'قبول', 'active'], ['reject-btn', 'رفض', 'inactive']],
            'inactive' => [['activate-btn', 'تنشيط الحملة', 'active']],
        ];
        foreach ($columns as $status => [$columnId, $class, $heading]):
        ?>
        <div class="status-card <?= $class ?>" id="<?= $columnId ?>">
          <h3 class="status-title"><?= $heading ?></h3>
          <?php foreach ($all as $c): if ($c['status'] !== $status) continue; ?>
          <div class="admin-campaign-item">
            <div class="admin-campaign-image">
              <img src="../images/<?= e($c['image']) ?>" alt="<?= e($c['category']) ?>">
            </div>
            <div class="admin-campaign-details">
              <span class="admin-campaign-category"><?= e($c['category']) ?></span>
              <h4 class="admin-campaign-name"><?= e($c['title']) ?></h4>
              <p class="admin-campaign-amount">
                المبلغ المطلوب:
                <span><?= money($c['goal']) ?> <img src="../images/Saudi_Riyal_Symbol.png" class="riyal-icon" alt="ريال"></span>
              </p>
              <form class="admin-request-actions" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="campaignId" value="<?= $c['id'] ?>">
                <?php foreach ($buttons[$status] as [$buttonClass, $label, $newStatus]): ?>
                <button class="<?= $buttonClass ?>" type="submit" name="status" value="<?= $newStatus ?>"><?= $label ?></button>
                <?php endforeach; ?>
              </form>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endforeach; ?>
      </div>
      </section>

      <section class="admin-section">
        <h2 class="section-title">رسائل تواصل معنا</h2>

        <div class="messages-wrapper" id="messagesContainer">
          <?php if (!$messages): ?><p>لا توجد رسائل حتى الآن.</p><?php endif; ?>
          <?php foreach ($messages as $m): ?>
          <div class="admin-message-item">
            <div class="message-header">
                <h4 class="sender-name"><?= e($m['full_name']) ?></h4>
                <a href="mailto:<?= e(rawurlencode($m['email'])) ?>" class="sender-email"><?= e($m['email']) ?></a>
                <bdi><?= e($m['phone']) ?></bdi>
            </div>
            <div class="message-body">
                <p class="message-content"><?= nl2br(e($m['message'])) ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="admin-section">
        <h2 class="section-title">إحصائيات التبرعات</h2>

        <div class="stats-grid">

            <div class="stats-card total-amount-card">
            <h3 class="stats-card-title">إجمالي المبالغ</h3>
            <p class="total-amount-value"> <?= money($totalAmount) ?>
            <img src="../images/Saudi Riyal Symbol.png" class="riyal-icon">
            </p>
            </div>

            <div class="stats-card chart-card">
            <h3 class="stats-card-title">المبالغ في آخر 7 أيام</h3>

            <div class="chart-box">
                <div class="chart-y-axis">
                <?php for ($step = 0; $step <= 4; $step++): ?>
                <span><?= money($chartMax * $step / 4) ?></span>
                <?php endfor; ?>
                </div>

                <div class="chart-content">
                <div class="chart-grid-lines">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                </div>

                <div class="chart-bars">
                <?php foreach ($days as $amount): ?>
                  <div class="bar" style="height: <?= round($amount / $chartMax * 100, 1) ?>%;">
                    <span><?= money($amount) ?></span>
                  </div>
                <?php endforeach; ?>
                </div>

                <div class="chart-x-axis">
                <?php foreach (array_keys($days) as $date): ?>
                    <span><?= $dayNames[date('w', strtotime($date))] ?></span>
                <?php endforeach; ?>
                </div>
                </div>
            </div>
            </div>

        </div>
      </section>

    </main>
  </div>
  <footer class="main-footer">
  <div class="footer-container">
    <p class="copyright">جميع الحقوق محفوظة - صدقة 2026 &copy;</p>
  </div>
</footer>
</body>
</html>