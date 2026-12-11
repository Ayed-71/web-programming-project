<?php
require 'includes/init.php';
require_once __DIR__ . '/vendor/autoload.php';

$user = require_login();
$error = '';

// Handle return from Stripe Checkout
if (isset($_GET['session_id'])) {
    \Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);
    $stripeSessionId = trim($_GET['session_id']);

    try {
        $session = \Stripe\Checkout\Session::retrieve($stripeSessionId);
        if ($session->payment_status === 'paid') {
            // Ensure donation is saved even if local webhook CLI isn't running
            $exists = query('SELECT id FROM donations WHERE stripe_session_id = ?', [$stripeSessionId])->fetch();
            if (!$exists) {
                $cart = json_decode($session->metadata->cart_json ?? '[]', true);
                if (is_array($cart) && count($cart) > 0) {
                    $pdo->beginTransaction();
                    try {
                        $total = 0;
                        foreach ($cart as $row) {
                            $total += ((int) $row['cents'] * (int) $row['quantity']) / 100;
                        }
                        query(
                            'INSERT INTO donations (user_id, total, stripe_session_id) VALUES (?, ?, ?)',
                            [$user['id'], $total, $stripeSessionId]
                        );
                        $donationId = $pdo->lastInsertId();
                        foreach ($cart as $row) {
                            query(
                                'INSERT INTO donation_items (donation_id, campaign_id, amount, quantity) VALUES (?, ?, ?, ?)',
                                [$donationId, (int) $row['id'], (int) $row['cents'] / 100, (int) $row['quantity']]
                            );
                        }
                        $pdo->commit();
                    } catch (\Throwable $e) {
                        $pdo->rollBack();
                    }
                }
            }

            set_flash('تم التبرع بنجاح عبر Stripe. جزاك الله خيرًا.');
            redirect('checkout.php?done=1');
        }
    } catch (\Throwable $e) {
        $error = 'تعذّر التحقق من عملية الدفع.';
    }
}

if (isset($_GET['canceled'])) {
    $error = 'تم إلغاء عملية الدفع. يمكنك المحاولة مرة أخرى.';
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
  <title>إتمام التبرع - صدقة</title>
</head>
<body<?= $done ? ' data-donation-done="1"' : '' ?>>
  <main class="profile-container">
    <div class="profile-card">
      <h1 class="section-title">إتمام التبرع</h1>
      <p>إجمالي التبرع: <bdi id="checkoutTotal">0</bdi> ريال</p>
      <?php show_flash(); if ($error) show_message($error); ?>
      <form id="checkoutForm" action="create-checkout-session.php" method="post" autocomplete="off">
        <?= csrf_field() ?>
        <input type="hidden" name="cart" id="cartField">
        <button class="checkout-btn" type="submit">المتابعة للدفع الآمن عبر Stripe</button>
      </form>
      <p class="feature-status" id="checkoutStatus" role="status"></p>
      <a href="cart.php">العودة إلى السلة</a>
    </div>
  </main>
</body>
</html>