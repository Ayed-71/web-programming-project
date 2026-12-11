<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/vendor/autoload.php';

$user = require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('checkout.php');
}

\Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

$cartJson = post('cart');
$cart = json_decode($cartJson, true);

if (!is_array($cart) || !$cart || count($cart) > 50) {
    set_flash('السلة فارغة. أضف تبرعًا أولًا.');
    redirect('checkout.php');
}

// Validate cart items and remaining campaign goals (same logic as checkout.php)
$perCampaign = [];
foreach ($cart as $row) {
    $id       = filter_var($row['id'] ?? null, FILTER_VALIDATE_INT);
    $cents    = filter_var($row['cents'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 100, 'max_range' => 100000000]]);
    $quantity = filter_var($row['quantity'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 1000]]);
    if ($id === false || $cents === false || $quantity === false) {
        set_flash('بيانات السلة غير صحيحة.');
        redirect('checkout.php');
    }
    $perCampaign[$id] = ($perCampaign[$id] ?? 0) + $cents * $quantity;
}

$campaignTitles = [];
foreach ($perCampaign as $id => $cents) {
    $campaign = query('SELECT title, goal, status FROM campaigns WHERE id = ?', [$id])->fetch();
    if (!$campaign || $campaign['status'] !== 'active') {
        set_flash('إحدى الحملات في السلة لم تعد نشطة.');
        redirect('checkout.php');
    }
    $collected = query('SELECT COALESCE(SUM(amount * quantity), 0) FROM donation_items WHERE campaign_id = ?', [$id])->fetchColumn();
    $remaining = (int) round(($campaign['goal'] - $collected) * 100);
    if ($cents > $remaining) {
        set_flash('المبلغ أكبر من المتبقي لحملة "' . $campaign['title'] . '" (المتبقي ' . money(max(0, $remaining) / 100) . ' ريال).');
        redirect('checkout.php');
    }
    $campaignTitles[$id] = $campaign['title'];
}

// Build Stripe line items from the validated cart
$lineItems = [];
foreach ($cart as $row) {
    $cid = (int) $row['id'];
    $lineItems[] = [
        'price_data' => [
            'currency'     => 'sar', // Change to 'usd' if your Stripe sandbox account restricts SAR
            'product_data' => [
                'name' => 'تبرع: ' . ($campaignTitles[$cid] ?? ('حملة #' . $cid)),
            ],
            'unit_amount'  => (int) $row['cents'],
        ],
        'quantity' => (int) $row['quantity'],
    ];
}

// Automatically build the current base URL so it works regardless of folder name
$scheme   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$rawDir   = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$segments = array_map('rawurlencode', explode('/', trim($rawDir, '/')));
$baseUrl  = $scheme . '://' . $_SERVER['HTTP_HOST'] . '/' . implode('/', $segments);

try {
    $session = \Stripe\Checkout\Session::create([
        'mode'           => 'payment',
        'customer_email' => $user['email'] ?? null,
        'line_items'     => $lineItems,
        'metadata'       => [
            'user_id'   => (string) $user['id'],
            'cart_json' => $cartJson, // Stripe allows up to 500 chars per metadata value
        ],
        'success_url'    => $baseUrl . '/checkout.php?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url'     => $baseUrl . '/checkout.php?canceled=1',
    ]);

    header('Location: ' . $session->url);
    exit;
} catch (\Throwable $e) {
    set_flash('تعذّر الاتصال ببوابة الدفع: ' . $e->getMessage());
    redirect('checkout.php');
}