<?php
require 'includes/init.php';
$active = 'home';
$list = campaigns("c.status = 'active'");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
  <title>Sadaqa - الرئيسية</title>
  <link rel="stylesheet" href="styles-merged.css"> <!-- styles -->
  <?= js_data() ?>
  <script src="Logic_for_Website.js" defer></script>
</head>
<body>

  <?php require 'includes/header.php'; ?>

  <main class="main-content">
  <h2 class="section-title">التبرعات</h2>

  <!-- رسالة نتائج الفلتر -->
  <p class="feature-status" id="campaignStatus" role="status" hidden>ما فيه حملات تطابق اختيارك.</p>
  <!-- بطاقات الحملات -->
  <?php show_flash(); ?>
  <div class="campaigns-grid">
    <?php foreach ($list as $c): ?>
    <div class="campaign-card" id="campaign-<?= $c['id'] ?>" data-campaign="<?= $c['id'] ?>">
      <a href="campaign-details.php?id=<?= $c['id'] ?>" class="card-link">
        <div class="card-image-box">
          <img src="../images/<?= e($c['image']) ?>" alt="<?= e($c['category']) ?>">
        </div>
        <div class="card-info">
          <span class="campaign-category"><?= e($c['category']) ?></span>
          <h3 class="campaign-name"><?= e($c['title']) ?></h3>
          <p class="campaign-amount">المبلغ المطلوب: <span><?= money($c['goal']) ?> <img src="../images/Saudi_Riyal_Symbol.png" alt="ر.س" class="currency-symbol"></span></p>
        </div>
      </a>
    </div>
    <?php endforeach; ?>
  </div>
  <?php if (!$list): ?><p>لا توجد حملات نشطة حالياً.</p><?php endif; ?>
</main>

  

  <?php require 'includes/footer.php'; ?>

</body>
</html>