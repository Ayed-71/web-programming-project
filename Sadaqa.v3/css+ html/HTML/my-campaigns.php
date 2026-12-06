<?php
require 'includes/init.php';
$active = 'mine';
$user = require_login();
$mine = campaigns('c.user_id = ?', [$user['id']]);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
  <title>حملاتك - Sadaqa</title>
  <link rel="stylesheet" href="styles-merged.css" /> <!-- styles1 -->
  <?= js_data() ?>
  <script src="Logic_for_Website.js" defer></script>
</head>
<body>

<div class="page-wrapper">

  <!-- Header -->
  <?php require 'includes/header.php'; ?>

  <!-- Content -->
  <main class="main-content">

    <h2 class="section-title">حملاتك</h2>

    <!-- Buttons -->
    <div class="campaign-status-buttons">
      <button class="status-btn" id="activeBtn">نشطة</button>
      <button class="status-btn" id="pendingBtn">بانتظار الموافقة</button>
      <button class="status-btn" id="inactiveBtn">غير نشطة</button>
    </div>

    <!-- Add Campaign -->
    <div class="add-campaign-wrapper">
      <a href="user-add-campaign.php" class="add-campaign-main-btn">
        + إضافة حملة
      </a>
    </div>
    <?php show_flash(); ?>
    <div class="my-campaigns-display">
    <?php
    $boxes = [
        'active'   => ['activeBox', 'الحملات النشطة', 'لا يوجد حملات نشطة حالياً'],
        'pending'  => ['pendingBox', 'الحملات بانتظار الموافقة', 'لا يوجد حملات بانتظار الموافقة حالياً'],
        'inactive' => ['inactiveBox', 'الحملات غير النشطة', 'لا يوجد حملات غير نشطة حالياً'],
    ];
    foreach ($boxes as $status => [$boxId, $heading, $emptyText]):
        $rows = array_filter($mine, fn($c) => $c['status'] === $status);
    ?>
    <div class="campaign-content-box <?= $status === 'active' ? 'active-content' : '' ?>" id="<?= $boxId ?>">
        <h3 class="campaign-content-title"><?= $heading ?></h3>
        <?php if (!$rows): ?><div class="empty-campaign-box"><?= $emptyText ?></div><?php endif; ?>
        <?php foreach ($rows as $c): ?>
        <div class="admin-campaign-item">
          <div class="admin-campaign-image"><img src="../images/<?= e($c['image']) ?>" alt="<?= e($c['category']) ?>"></div>
          <div class="admin-campaign-details">
            <span class="admin-campaign-category"><?= e($c['category']) ?></span>
            <h4 class="admin-campaign-name"><?= e($c['title']) ?></h4>
            <p class="admin-campaign-amount">المبلغ المطلوب: <span><?= money($c['goal']) ?> ريال</span> — تم تجميع: <span><?= money($c['collected']) ?> ريال</span></p>
          </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
    </div>

  </main>

  <!-- Footer -->
  <?php require 'includes/footer.php'; ?>

</div>

</body>
</html>