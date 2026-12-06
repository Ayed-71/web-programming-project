<?php
require 'includes/init.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(post('email'));
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        $error = 'الرجاء إدخال بريد إلكتروني صالح.';
    } elseif (strlen($password) < 8) {
        $error = 'كلمة المرور يجب أن تكون 8 أحرف على الأقل.';
    } elseif ($password !== ($_POST['confirmPassword'] ?? '')) {
        $error = 'كلمتا المرور غير متطابقتين.';
    } elseif (query('SELECT id FROM users WHERE email = ?', [$email])->fetch()) {
        $error = 'هذا البريد مسجّل من قبل.';
    } else {
        query('INSERT INTO users (email, password_hash) VALUES (?, ?)', [$email, password_hash($password, PASSWORD_DEFAULT)]);
        log_in((int) $pdo->lastInsertId());
        redirect('homepage.php');
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
  <title>إنشاء حساب - Sadaqa</title>
  <link rel="stylesheet" href="styles-merged.css" /> <!-- styles -->
  <?= js_data() ?>
  <script src="Logic_for_Website.js" defer></script>
</head>
<body id="login-page-body">

  <div class="page-wrapper" id="pageWrapper">

    <header class="top-header" id="topHeader">
      <div class="small-logo-box" id="smallLogoBox">
        <img src="../images/Logo.png" alt="شعار صغير" class="small-logo-image" id="smallLogoImage" />
      </div>
    </header>

    <main class="login-main-section" id="loginMainSection">

      <section class="login-card-container" id="loginCardContainer">

        <div class="big-logo-box" id="bigLogoBox">
          <img src="../images/Sadaqa logo.png" alt="شعار Sadaqa" class="big-logo-image" id="bigLogoImage" />
        </div>

        <div class="form-content-box" id="formContentBox">
          <h1 class="main-title" id="mainTitle">إنشاء حساب جديد</h1>
          <p class="sub-title" id="subTitle">كن جزءًا منا وساهم في صناعة الأثر</p>

          <?php if ($error) show_message($error); ?>
          <form class="login-form" id="signupForm" method="post">
            <?= csrf_field() ?>

            <div class="input-group" id="emailGroup">
              <label for="emailInput" class="input-label" id="emailLabel">البريد الإلكتروني</label>
              <input
                type="email"
                name="email"
                class="form-input"
                id="emailInput"
                value="<?= e(post('email')) ?>"
                placeholder="أدخل بريدك الإلكتروني"
                required
              />
            </div>

            <!-- إظهار كلمة المرور -->
            <div class="input-group" id="passwordGroup">
              <label for="passwordInput" class="input-label" id="passwordLabel">كلمة المرور</label>
              <div class="password-control">
                <input
                  type="password"
                  name="password"
                  class="form-input"
                  id="passwordInput"
                  placeholder="أدخل كلمة المرور"
                  required
                  minlength="8"
                />
              </div>
            </div>

            <!-- إظهار تأكيد كلمة المرور -->
            <div class="input-group" id="confirmPasswordGroup">
              <label for="confirmPasswordInput" class="input-label" id="confirmPasswordLabel">تأكيد كلمة المرور</label>
              <div class="password-control">
                <input
                  type="password"
                  name="confirmPassword"
                  class="form-input"
                  id="confirmPasswordInput"
                  placeholder="أعد إدخال كلمة المرور"
                  required
                />
              </div>
            </div>

            <button type="submit" class="login-button" id="loginButton">إنشاء الحساب</button>

            <div class="signup-box" id="signupBox">
              <span class="signup-text" id="signupText">لديك حساب بالفعل؟</span>
              <a href="login.php" class="signup-link" id="signupLink">تسجيل الدخول</a>
            </div>

          </form>
        </div>

      </section>

    </main>
  </div>

  

</body>
</html>