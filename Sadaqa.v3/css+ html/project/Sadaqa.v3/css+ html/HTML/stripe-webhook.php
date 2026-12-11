<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/vendor/autoload.php';

\Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

$payload   = @file_get_contents('php://input');
$sigHeader = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';

try {
    $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, STRIPE_WEBHOOK_SECRET);
} catch (\Throwable $e) {
    http_response_code(400);
    exit;
}

if ($event->type === 'checkout.session.completed') {
    $session = $event->data->object;

    if ($session->payment_status === 'paid') {
        $stripeSessionId = $session->id;
        $userId          = (int) ($session->metadata->user_id ?? 0);
        $cart            = json_decode($session->metadata->cart_json ?? '[]', true);

        // Skip if already saved
        $exists = query('SELECT id FROM donations WHERE stripe_session_id = ?', [$stripeSessionId])->fetch();
        if (!$exists && $userId > 0 && is_array($cart) && count($cart) > 0) {
            global $pdo;
            $pdo->beginTransaction();
            try {
                $total = 0;
                foreach ($cart as $row) {
                    $total += ((int) $row['cents'] * (int) $row['quantity']) / 100;
                }

                query(
                    'INSERT INTO donations (user_id, total, stripe_session_id) VALUES (?, ?, ?)',
                    [$userId, $total, $stripeSessionId]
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
}

http_response_code(200);