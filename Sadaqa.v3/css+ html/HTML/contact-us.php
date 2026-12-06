<?php
require 'includes/init.php';
$active = 'contact';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = post('fullName');
    $email = post('email');
    $phone = post('phone');
    $message = post('message');

    if ($name === '' || $email === '' || $phone === '' || $message === '') {
        $error = 'جميع الحقول مطلوبة.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        $error = 'الرجاء إدخال بريد إلكتروني صالح.';
    } elseif (!preg_match('/^\d{10}$/', $phone)) {
        $error = 'الرجاء إدخال رقم هاتف صالح (10 أرقام).';
    } elseif (mb_strlen($name) > 100 || mb_strlen($message) > 3000) {
        $error = 'النص طويل جدًا.';
    } else {
        query('INSERT INTO contact_messages (full_name, email, phone, message) VALUES (?, ?, ?, ?)', [$name, $email, $phone, $message]);
        set_flash('تم الإرسال بنجاح.');
        redirect('contact-us.php');
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
  <title>Sadaqa - تواصل معنا</title>
  <link rel="stylesheet" href="styles-merged.css" /> <!-- styles1 -->
  <?= js_data() ?>
  <script src="Logic_for_Website.js" defer></script>
  
</head>
<body class="contact-page-body">

  <div class="page-wrapper">

     <?php require 'includes/header.php'; ?>

    <main class="contact-main-section">
      <section class="contact-page-container">

        <div class="contact-info-box">
          <h1 class="main-title">تواصل معنا</h1>
          <p class="sub-title">
            يسعدنا تواصلك معنا. املأ النموذج وسنقوم بالرد عليك في أقرب وقت.
          </p>

          <p class="required-note">* الحقول التي تحتوي على نجمة مطلوبة</p>

          <?php show_flash(); if ($error) show_message($error); ?>
          <form class="contact-form" method="post" novalidate>
            <?= csrf_field() ?>
            <div class="input-group">
              <label for="fullName" class="input-label">الاسم *</label>
              <input type="text" id="fullName" name="fullName" class="form-input" value="<?= e(post('fullName')) ?>" placeholder="اكتب اسمك الكامل" required />
            </div>

            <div class="input-group">
              <label for="email" class="input-label">البريد الإلكتروني *</label>
              <input type="email" id="email" name="email" class="form-input" value="<?= e(post('email')) ?>" placeholder="example@email.com" required />
            </div>

            <div class="input-group">
              <label for="phone" class="input-label">رقم الجوال *</label>
              <input type="tel" id="phone" name="phone" class="form-input" value="<?= e(post('phone')) ?>" placeholder="05xxxxxxxx" required />
            </div>

            <div class="input-group">
              <label for="message" class="input-label">الرسالة *</label>
              <textarea id="message" name="message" class="form-input contact-textarea" placeholder="اكتب رسالتك هنا..." required><?= e(post('message')) ?></textarea>
            </div>

            <button type="submit" class="contact-button">إرسال</button>
          </form>
        </div>

        <div class="contact-map-box">
          <h2 class="map-title">العنوان</h2>
          <div class="map-frame-wrapper">
<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1569.5481411594128!2d49.60015357252404!3d25.341990093029043!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e3791415f0e804d%3A0xdf48326e29f00666!2z2KzYp9mF2LnYqSDYp9mE2YXZhNmDINmB2YrYtdmE!5e0!3m2!1sar!2ssa!4v1791222131131!5m2!1sar!2ssa" width="600" height="800" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
          </div>
        </div>

      </section>
    </main>

  </div>

    <?php require 'includes/footer.php'; ?>

</body>
</html>