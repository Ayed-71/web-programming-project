<?php
require 'includes/init.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = query('SELECT id, role, password_hash FROM users WHERE email = ?', [strtolower(post('email'))])->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        $next = $_SESSION['next'] ?? ($user['role'] === 'admin' ? 'admin.php' : 'homepage.php');
        unset($_SESSION['next']);
        log_in($user['id']);
        redirect($next);
    }
    $error = 'البريد الإلكتروني أو كلمة المرور غير صحيحة.';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
  <title>تسجيل الدخول - Sadaqa</title>
  <link rel="stylesheet" href="styles-merged.css" /> <!-- styles -->
  <?= js_data() ?>
  <script src="Logic_for_Website.js" defer></script>
</head>
<body id="login-page-body">

  <div class="page-wrapper" id="pageWrapper">

    <!-- الشعار الصغير فوق اليمين -->
    <header class="top-header" id="topHeader">
      <div class="small-logo-box" id="smallLogoBox">
        <img src="../images/Logo.png" alt="شعار صغير" class="small-logo-image" id="smallLogoImage" />
      </div>
    </header>

    <!-- محتوى الصفحة -->
    <main class="login-main-section" id="loginMainSection">

      <section class="login-card-container" id="loginCardContainer">

        <!-- الشعار الكبير بالنص -->
        <div class="big-logo-box" id="bigLogoBox">
          <img src="../images/Sadaqa logo.png" alt="شعار Sadaqa" class="big-logo-image" id="bigLogoImage" />
        </div>

        <div class="form-content-box" id="formContentBox">
          <h1 class="main-title" id="mainTitle">تسجيل الدخول</h1>
          <p class="sub-title" id="subTitle">أدخل بياناتك للوصول إلى حسابك</p>

          <?php show_flash(); if ($error) show_message($error); ?>
          <form class="login-form" id="loginForm" method="post">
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

            <div class="input-group" id="passwordGroup">
              <label for="passwordInput" class="input-label" id="passwordLabel">كلمة المرور</label>
              <!-- زر إظهار كلمة المرور -->
              <div class="password-control">
                <input
                  type="password"
                  name="password"
                  class="form-input"
                  id="passwordInput"
                  placeholder="أدخل كلمة المرور"
                  required
                />
              </div>
            </div>

            <div class="options-row" id="optionsRow">
              <label class="remember-box" id="rememberBox">
                <input type="checkbox" class="remember-checkbox" id="rememberCheckbox" />
                <span class="remember-text" id="rememberText">تذكرني</span>
              </label>

              <a href="#" class="forgot-link" id="forgotLink">نسيت كلمة المرور؟</a>
            </div>

            <button type="submit" class="login-button" id="loginButton">دخول</button>

            <div class="signup-box" id="signupBox">
              <span class="signup-text" id="signupText">ليس لديك حساب؟</span>
              <a href="signup.php" class="signup-link" id="signupLink">إنشاء حساب</a>
            </div>

          </form>
        </div>

      </section>

    </main>
  </div>

</body>
</html>