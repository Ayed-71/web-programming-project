<?php
require 'includes/init.php';
$active = 'home';
$found = campaigns("c.id = ? AND c.status = 'active'", [(int) ($_GET['id'] ?? 0)]);
if (!$found) {
    set_flash('الحملة غير موجودة أو غير نشطة.', true);
    redirect('homepage.php');
}
$c = $found[0];
$remaining = max(0, $c['goal'] - $c['collected']);
$percent = min(100, round($c['collected'] / $c['goal'] * 100, 1));
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <title>تفاصيل الحملة - <?= e($c['title']) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles-merged.css"> <!-- styles -->
    <?= js_data() ?>
    <script src="Logic_for_Website.js" defer></script>
</head>
<body>
<?php require 'includes/header.php'; ?>
    <main class="details-container">
        <div class="campaign-detail-card">
            
            <div class="detail-header">
                <div class="detail-image">
                    <img src="../images/<?= e($c['image']) ?>" alt="<?= e($c['title']) ?>">
                </div>
                <div class="detail-main-info">
                    <span class="campaign-category"><?= e($c['category']) ?></span>
                    <h1 class="campaign-title"><?= e($c['title']) ?></h1>
                    <p class="campaign-description"><?= nl2br(e($c['description'])) ?></p>
                </div>
            </div>

            <div class="amounts-section">
                <div class="amount-item total">
                    <label>المبلغ الكلي</label>
                    <p><?= money($c['goal']) ?> <img src="../images/Saudi_Riyal_Symbol.png" alt="ر.س" class="currency-symbol"></p>
                </div>
                <div class="amount-item collected">
                    <label>تم تجميع</label>
                    <p><?= money($c['collected']) ?> <img src="../images/Saudi_Riyal_Symbol.png" alt="ر.س" class="currency-symbol"></p>
                </div>
                <div class="amount-item remaining">
                    <label>المتبقي</label>
                    <p><?= money($remaining) ?> <img src="../images/Saudi_Riyal_Symbol.png" alt="ر.س" class="currency-symbol"></p>
                </div>
            </div>

            <div class="progress-bar-container">
                <div class="progress-fill" style="width: <?= $percent ?>%;"></div>
            </div>

            <?php if ($remaining > 0): ?>
            <div class="donation-action-box" data-campaign-id="<?= $c['id'] ?>">
    <label>أدخل مبلغ التبرع</label>
    
    <div class="input-with-symbol">
        <input type="number" placeholder="0.00" class="donation-input" id="donationAmount" min="1">
        <img src="../images/Saudi_Riyal_Symbol.png" alt="ر.س" class="inner-currency-symbol">
    </div>
    
    <div class="quick-amounts">
        <button type="button" onclick="setAmount(10)">10 <img src="../images/Saudi_Riyal_Symbol.png" alt="ر.س" class="currency-symbol-btn"></button>
        <button type="button" onclick="setAmount(50)">50 <img src="../images/Saudi_Riyal_Symbol.png" alt="ر.س" class="currency-symbol-btn"></button>
        <button type="button" onclick="setAmount(100)">100 <img src="../images/Saudi_Riyal_Symbol.png" alt="ر.س" class="currency-symbol-btn"></button>
    </div>

    <div class="action-buttons">
        <button type="button" class="add-to-cart-btn">إضافة للسلة</button>
        <a href="cart.php" class="donate-now-btn">التبرع الآن</a>
    </div>
    <p class="feature-status" id="cartStatus" role="status"></p>
</div>
<?php else: ?>
            <?php show_message('اكتمل المبلغ المطلوب لهذه الحملة. جزاكم الله خيرًا.', false); ?>
<?php endif; ?>

        </div>
    </main>
<?php require 'includes/footer.php'; ?>
</body>
</html>