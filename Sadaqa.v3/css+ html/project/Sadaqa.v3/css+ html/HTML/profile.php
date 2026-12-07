<?php
require 'includes/init.php';
$user = require_login();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $changeEmail = isset($_POST['editEmail']);
    $changePassword = isset($_POST['editPassword']);
    $email = strtolower(post('email'));
    $password = $_POST['password'] ?? '';

    if (!$changeEmail && !$changePassword) {
        $error = 'اختر "تغيير" بجانب البيانات التي تريد تعديلها.';
    } elseif (!password_verify($_POST['currentPassword'] ?? '', $user['password_hash'])) {
        $error = 'كلمة المرور الحالية غير صحيحة.';
    } elseif ($changeEmail && (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190)) {
        $error = 'أدخل بريدًا إلكترونيًا صالحًا.';
    } elseif ($changeEmail && query('SELECT id FROM users WHERE email = ? AND id <> ?', [$email, $user['id']])->fetch()) {
        $error = 'هذا البريد مستخدم في حساب آخر.';
    } elseif ($changePassword && strlen($password) < 8) {
        $error = 'كلمة المرور الجديدة يجب أن تكون 8 أحرف على الأقل.';
    } else {
        if ($changeEmail) {
            query('UPDATE users SET email = ? WHERE id = ?', [$email, $user['id']]);
        }
        if ($changePassword) {
            query('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), $user['id']]);
        }
        set_flash('تم حفظ التغييرات.');
        redirect('profile.php');
    }
}
$total = query('SELECT COALESCE(SUM(total), 0) FROM donations WHERE user_id = ?', [$user['id']])->fetchColumn();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <title>Sadaqa - الملف الشخصي</title>
    <link rel="stylesheet" href="styles-merged.css"> <!-- styles -->
  <?= js_data() ?>
  <script src="Logic_for_Website.js" defer></script>
</head>
<body>

    <?php require 'includes/header.php'; ?>

    <main class="profile-container">
        <div class="profile-card">
            <h2 class="section-title">تفاصيل الحساب</h2>

            <div class="donation-stats">
                <div class="stat-item">
                    <label>إجمالي تبرعاتك كلياً</label>
                    <p>
                        <span class="total-amount"><?= money($total) ?></span>
                        <img src="../images/Saudi Riyal Symbol.png" alt="ر.س" class="currency-symbol">
                    </p>
                </div>
            </div>

            <!-- تعديل الملف الشخصي -->
            <form class="profile-details-section" id="profileForm" method="post" novalidate>
                <?= csrf_field() ?>
                <?php show_flash(); if ($error) show_message($error); ?>
                
                <div class="info-group">
                    <input type="checkbox" id="edit-email" name="editEmail" class="toggle-edit">
                    <div class="label-row">
                        <label>البريد الإلكتروني</label>
                        <label for="edit-email" class="edit-text-btn">تغيير</label>
                    </div>
                    <div class="display-value"><?= e($user['email']) ?></div>
                    <input id="profileEmail" aria-label="البريد الإلكتروني الجديد" name="email" type="email" value="<?= e($user['email']) ?>" class="edit-input">
                </div>

                <div class="info-group">
                    <input type="checkbox" id="edit-pass" name="editPassword" class="toggle-edit">
                    <div class="label-row">
                        <label>كلمة المرور</label>
                        <label for="edit-pass" class="edit-text-btn">تغيير</label>
                    </div>
                    <div class="display-value">********</div>
                    <input id="profilePassword" name="password" aria-label="كلمة المرور الجديدة" autocomplete="new-password" type="password" placeholder="كلمة مرور جديدة" class="edit-input">
                </div>

                <div class="info-group">
                    <div class="label-row">
                        <label for="currentPassword">كلمة المرور الحالية (مطلوبة للحفظ)</label>
                    </div>
                    <input id="currentPassword" name="currentPassword" type="password" class="form-input" autocomplete="current-password">
                </div>

                <button type="submit" class="save-btn-css">حفظ التغييرات</button>
                <p class="feature-status" role="status"></p>
            </form>

            <hr class="divider">

            <div class="logout-section">
                <?php if ($user['role'] === 'admin'): ?><p><a href="admin.php">لوحة الإدارة</a></p><?php endif; ?>
                <a href="logout.php?token=<?= csrf_token() ?>" class="logout-btn">تسجيل الخروج</a>
            </div>
        </div>
    </main>

    <?php require 'includes/footer.php'; ?>

</body>
</html>