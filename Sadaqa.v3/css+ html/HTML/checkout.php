<?php
require 'includes/init.php';
$user = require_login();
$error = '';

// Save the cart as one donation. Returns an error message, or null on success.
function save_donation(int $userId, string $cartJson): ?string
{
    global $pdo;
    $cart = json_decode($cartJson, true);
    if (!is_array($cart) || !$cart || count($cart) > 50) return 'السلة فارغة. أضف تبرعًا أولًا.';

    // Never trust the browser: check every line again on the server
    $perCampaign = [];
    foreach ($cart as $row) {
        $id = filter_var($row['id'] ?? null, FILTER_VALIDATE_INT);
        $cents = filter_var($row['cents'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 100, 'max_range' => 100000000]]);
        $quantity = filter_var($row['quantity'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 1000]]);
        if ($id === false || $cents === false || $quantity === false) return 'بيانات السلة غير صحيحة.';
        $perCampaign[$id] = ($perCampaign[$id] ?? 0) + $cents * $quantity;
    }

    // A transaction saves everything together or nothing at all
    $pdo->beginTransaction();
    try {
        ksort($perCampaign);
        foreach ($perCampaign as $id => $cents) {
            // FOR UPDATE locks the campaign so two donors cannot pass the goal together
            $campaign = query('SELECT title, goal, status FROM campaigns WHERE id = ? FOR UPDATE', [$id])->fetch();
            if (!$campaign || $campaign['status'] !== 'active') {
                $pdo->rollBack();
                return 'إحدى الحملات في السلة لم تعد نشطة.';
            }
            $collected = query('SELECT COALESCE(SUM(amount * quantity), 0) FROM donation_items WHERE campaign_id = ? FOR UPDATE', [$id])->fetchColumn();
            $remaining = (int) round(($campaign['goal'] - $collected) * 100);
            if ($cents > $remaining) {
                $pdo->rollBack();
                return 'المبلغ أكبر من المتبقي لحملة "' . $campaign['title'] . '" (المتبقي ' . money(max(0, $remaining) / 100) . ' ريال).';
            }
        }

        query('INSERT INTO donations (user_id, total) VALUES (?, ?)', [$userId, array_sum($perCampaign) / 100]);
        $donationId = $pdo->lastInsertId();
        foreach ($cart as $row) {
            query(
                'INSERT INTO donation_items (donation_id, campaign_id, amount, quantity) VALUES (?, ?, ?, ?)',
                [$donationId, (int) $row['id'], (int) $row['cents'] / 100, (int) $row['quantity']]
            );
        }
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        return 'تعذّر حفظ التبرع. حاول مرة أخرى.';
    }
    return null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Demo payment: only the test card is accepted and card details are never stored
    $validCard = strtoupper(post('cardholder')) === 'TEST USER'
        && str_replace(' ', '', post('cardNumber')) === '4242424242424242'
        && post('expiry') === '12/30'
        && post('code') === '123';

    if (!$validCard) {
        $error = 'اكتب بيانات الاختبار الموضّحة في الحقول لإتمام المحاكاة.';
    } else {
        $error = save_donation($user['id'], post('cart')) ?? '';
        if ($error === '') {
            set_flash('تم التبرع بنجاح. جزاك الله خيرًا.');
            redirect('checkout.php?done=1');
        }
    }
}
$done = isset($_GET['done']) && isset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="styles-merged.css" rel="stylesheet">
  <?= js_data() ?>
  <script src="Logic_for_Website.js" defer></script>
  <title>إتمام التبرع التجريبي - صدقة</title>
</head>
<body<?= $done ? ' data-donation-done="1"' : '' ?>>
  <main class="profile-container">
    <div class="profile-card">
      <h1 class="section-title">إتمام التبرع التجريبي</h1>
      <p>اكتب بيانات الاختبار الموضّحة في الحقول.</p>
      <p>إجمالي التبرع: <bdi id="checkoutTotal">0</bdi> ريال</p>
      <!-- بيانات البطاقة التجريبية -->
      <?php show_flash(); if ($error) show_message($error); ?>
      <form id="checkoutForm" method="post" autocomplete="off">
        <?= csrf_field() ?>
        <input type="hidden" name="cart" id="cartField">
        <label for="cardholder">اسم حامل البطاقة</label>
        <input class="form-input" id="cardholder" name="cardholder" placeholder="TEST USER" required dir="ltr">
        <label for="cardNumber">رقم البطاقة</label>
        <input class="form-input" id="cardNumber" name="cardNumber" inputmode="numeric" maxlength="19" placeholder="4242 4242 4242 4242" required dir="ltr">
        <label for="expiry">تاريخ الانتهاء</label>
        <input class="form-input" id="expiry" name="expiry" placeholder="12/30" maxlength="5" required dir="ltr">
        <label for="code">رمز التحقق</label>
        <input class="form-input" type="password" id="code" name="code" inputmode="numeric" maxlength="3" placeholder="123" required dir="ltr">
        <button class="checkout-btn" type="submit" disabled>تأكيد التبرع التجريبي</button>
      </form>
      <p class="feature-status" id="checkoutStatus" role="status"></p>
      <a href="cart.php">العودة إلى السلة</a>
    </div>
  </main>
</body>
</html>
