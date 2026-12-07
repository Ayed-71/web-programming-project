<?php
require 'includes/init.php';
$active = '';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
  <title>السلة - Sadaqa</title>
  <link rel="stylesheet" href="styles-merged.css" /> <!-- styles1 -->
  <?= js_data() ?>
  <script src="Logic_for_Website.js" defer></script>
</head>
<body class="cart-page-body">

  <div class="page-wrapper">

    <?php require 'includes/header.php'; ?>

    <main class="main-content cart-main-content">
      <section class="cart-page-section">
        <div class="cart-header-row">
          <h1 class="section-title">سلة التبرعات</h1>
          <span class="cart-items-count" aria-live="polite">عدد الحملات: 0</span>
        </div>

        <div class="cart-layout">

          <!-- عناصر السلة -->
          <div class="cart-items-list"></div>
          <template id="cartItemTemplate">
            <div class="cart-item-card">
              <div class="cart-item-image">
                <img src="../images/mosque.png" alt="ترميم مساجد">
              </div>

              <div class="cart-item-details">
                <span class="cart-item-category">ترميم مساجد</span>
                <h3 class="cart-item-name">حملة بناء مسجد الغفران</h3>
                <p class="cart-item-amount">
                  مجموع تبرعات الحملة:
                  <span><bdi data-item-subtotal></bdi>
                    <img src="../images/Saudi_Riyal_Symbol.png" class="riyal-icon" alt="ريال">
                  </span>
                </p>
              </div>

              <div class="cart-item-actions">
                <button class="quantity-btn" type="button" data-action="subtract" aria-label="تقليل عدد التبرعات">−</button>
                <span class="quantity-value">1</span>
                <button class="quantity-btn" type="button" data-action="add" aria-label="زيادة عدد التبرعات">+</button>
                <button class="remove-btn" type="button" data-action="remove">حذف</button>
              </div>
            </div>
          </template>

          <!-- ملخص التبرع -->
          <aside class="cart-summary-card">
            <h2 class="cart-summary-title">ملخص التبرع</h2>

            <div class="summary-row">
              <span>عدد الحملات</span>
              <span id="summaryCampaignCount">0</span>
            </div>

            <div class="summary-row">
              <span>عدد التبرعات</span>
              <span id="summaryDonationCount">0</span>
            </div>

            <div class="summary-row">
              <span>إجمالي التبرعات</span>
              <span>
                <bdi class="summary-amount">0</bdi>
                <img src="../images/Saudi_Riyal_Symbol.png" class="riyal-icon" alt="ريال">
              </span>
            </div>

            <div class="summary-row total-row">
              <span>المجموع النهائي</span>
              <span>
                <bdi class="summary-amount">0</bdi>
                <img src="../images/Saudi_Riyal_Symbol.png" class="riyal-icon" alt="ريال">
              </span>
            </div>

            <button class="checkout-btn" type="button" disabled>إتمام التبرع</button>
          </aside>

        </div>
      </section>
    </main>

    <?php require 'includes/footer.php'; ?>

  </div>

</body>
</html>