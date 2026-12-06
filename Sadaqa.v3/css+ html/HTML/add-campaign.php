<?php
require 'includes/init.php';
$user = require_admin();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = create_campaign($user['id'], 'active') ?? '';
    if ($error === '') {
        set_flash('تم إضافة الحملة بنجاح.');
        redirect('admin.php');
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
  <title>إضافة حملة - Sadaqa</title>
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
        <h1 class="admin-page-title">إضافة حملة</h1>
        <p class="admin-page-subtitle">أنشئ حملة جديدة</p>
      </div>

      <div class="admin-header-actions">
        <a href="logout.php?token=<?= csrf_token() ?>" class="logout-button">تسجيل خروج</a>
      </div>
    </header>

    <main class="admin-main-section">
      <section class="admin-section">
        <div class="section-header">
            <h2 class="section-title">بيانات الحملة</h2>

            <a href="admin.php" class="back-button inside">
                العودة للوحة الإدارة
            </a>
        </div>

        <?php show_flash(); if ($error) show_message($error); ?>
        <form class="campaign-form" method="post" novalidate>
        <?= csrf_field() ?>

        <div class="input-group">
            <label for="campaignTitle" class="input-label">اسم الحملة *</label>
            <input type="text" id="campaignTitle" name="campaignTitle" maxlength="150" value="<?= e(post('campaignTitle')) ?>" class="form-input" placeholder="أدخل اسم الحملة" required/>
        </div>

        <div class="input-group">
            <label for="campaignCategory" class="input-label">تصنيف الحملة *</label>
            
            <select id="campaignCategory" name="campaignCategory" class="form-input" required>
            <option value="">اختر تصنيف الحملة</option>
            <?php foreach (categories() as $category): ?>
            <option value="<?= $category['id'] ?>" <?= (int) post('campaignCategory') === (int) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
            <?php endforeach; ?>
            </select>
        </div>

        <div class="input-group">
            <label for="campaignGoal" class="input-label">المبلغ المستهدف *</label>
            <input type="number" id="campaignGoal" name="campaignGoal" min="1" value="<?= e(post('campaignGoal')) ?>" class="form-input" placeholder="أدخل المبلغ المستهدف" required/>
        </div>

        <div class="input-group">
            <label for="campaignDescription" class="input-label">وصف الحملة</label>
            <textarea id="campaignDescription" name="campaignDescription" class="form-input" rows="4" maxlength="2000"><?= e(post('campaignDescription')) ?></textarea>
        </div>

        <button type="submit" class="save-campaign-button">إضافة الحملة</button>

        </form>
      </section>
    </main>

  </div>
</body>
</html>