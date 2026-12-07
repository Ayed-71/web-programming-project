<?php
require 'includes/init.php';
$active = 'mine';
$user = require_login();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = create_campaign($user['id'], 'pending') ?? '';
    if ($error === '') {
        set_flash('تم إرسال الحملة، وهي الآن بانتظار موافقة المشرف.');
        redirect('my-campaigns.php');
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

<body class="admin-page-body user-add-page">

<div class="page-wrapper">

  <!-- Header -->
  <?php require 'includes/header.php'; ?>

  <!-- Content -->
  <main class="admin-main-section">

    <section class="admin-section">

      <div class="section-header">
        <h2 class="section-title">إضافة حملة جديدة</h2>

        <a href="my-campaigns.php" class="back-button inside">
          رجوع
        </a>
      </div>

      <?php show_flash(); if ($error) show_message($error); ?>
        <form class="campaign-form" method="post" novalidate>
        <?= csrf_field() ?>

        <div class="input-group">
          <label class="input-label">اسم الحملة *</label>
          <input type="text" name="campaignTitle" maxlength="150" value="<?= e(post('campaignTitle')) ?>" class="form-input" placeholder="أدخل اسم الحملة" required />
        </div>

        <div class="input-group">
          <label class="input-label">تصنيف الحملة *</label>
          <select name="campaignCategory" class="form-input" required>
            <option value="">اختر التصنيف</option>
            <?php foreach (categories() as $category): ?>
            <option value="<?= $category['id'] ?>" <?= (int) post('campaignCategory') === (int) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
            <?php endforeach; ?>
            </select>
        </div>

        <div class="input-group">
          <label class="input-label">المبلغ المستهدف *</label>
          <input type="number" name="campaignGoal" min="1" value="<?= e(post('campaignGoal')) ?>" class="form-input" placeholder="أدخل المبلغ" required />
        </div>

        <div class="input-group">
          <label class="input-label">وصف الحملة</label>
          <textarea class="form-input" rows="4" name="campaignDescription" maxlength="2000" placeholder="اكتب وصف بسيط..."><?= e(post('campaignDescription')) ?></textarea>
        </div>

        <button type="submit" class="save-campaign-button">
          إرسال الحملة
        </button>

      </form>

    </section>

  </main>

  <!-- Footer -->
  <?php require 'includes/footer.php'; ?>

</div>
</body>
</html>