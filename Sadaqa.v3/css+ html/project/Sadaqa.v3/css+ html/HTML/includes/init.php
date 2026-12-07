<?php
// Included at the top of every page: session, database connection and helper functions.
require_once __DIR__ . '/config.php';

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
date_default_timezone_set('Asia/Riyadh');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
    $pdo->exec("SET time_zone = '+03:00'");
} catch (PDOException $e) {
    http_response_code(500);
    exit('تعذّر الاتصال بقاعدة البيانات. تأكد من تشغيل MySQL واستيراد ملف sadaqa.sql');
}

// Run a prepared statement (protects against SQL injection)
function query(string $sql, array $params = []): PDOStatement
{
    global $pdo;
    $statement = $pdo->prepare($sql);
    $statement->execute($params);
    return $statement;
}

// Escape text before printing it in HTML (protects against XSS)
function e($text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function money($amount): string
{
    $amount = (float) $amount;
    return number_format($amount, floor($amount) == $amount ? 0 : 2);
}

// Read a text field from the submitted form
function post(string $name): string
{
    $value = $_POST[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

function redirect(string $page): void
{
    header('Location: ' . $page);
    exit;
}

// One-time message shown after a redirect
function set_flash(string $message, bool $isError = false): void
{
    $_SESSION['flash'] = ['message' => $message, 'error' => $isError];
}

function show_flash(): void
{
    if (!isset($_SESSION['flash'])) return;
    show_message($_SESSION['flash']['message'], $_SESSION['flash']['error']);
    unset($_SESSION['flash']);
}

function show_message(string $message, bool $isError = true): void
{
    $color = $isError ? '#9b2525' : 'green';
    echo '<p class="server-message" role="status" style="margin:10px 0;text-align:center;font-weight:bold;color:'
        . $color . '">' . e($message) . '</p>';
}

// CSRF protection: every POST form must send back the token stored in the session
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals(csrf_token(), post('csrf'))) {
    http_response_code(403);
    exit('انتهت صلاحية الصفحة. ارجع وحدّث الصفحة ثم حاول مرة أخرى.');
}

// The logged-in user, or null
function current_user(): ?array
{
    static $user = false;
    if ($user === false) {
        $user = null;
        if (isset($_SESSION['user_id'])) {
            $user = query('SELECT id, email, role, password_hash FROM users WHERE id = ?', [$_SESSION['user_id']])->fetch() ?: null;
        }
    }
    return $user;
}

function require_login(): array
{
    $user = current_user();
    if (!$user) {
        $_SESSION['next'] = basename($_SERVER['SCRIPT_NAME']);
        set_flash('سجّل الدخول أولًا للمتابعة.', true);
        redirect('login.php');
    }
    return $user;
}

function require_admin(): array
{
    $user = require_login();
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        exit('هذه الصفحة للمشرف فقط.');
    }
    return $user;
}

function log_in(int $userId): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;
}

function categories(): array
{
    return query('SELECT id, name, image FROM categories ORDER BY id')->fetchAll();
}

// Campaigns with category and collected amount. $where is fixed SQL written in our code only.
function campaigns(string $where = '1', array $params = []): array
{
    return query(
        "SELECT c.*, cat.name AS category, cat.image,
                COALESCE((SELECT SUM(i.amount * i.quantity) FROM donation_items i WHERE i.campaign_id = c.id), 0) AS collected
         FROM campaigns c
         JOIN categories cat ON cat.id = c.category_id
         WHERE $where
         ORDER BY c.id",
        $params
    )->fetchAll();
}

// Validate and save a new campaign. Returns an error message, or null on success.
function create_campaign(int $userId, string $status): ?string
{
    $title = post('campaignTitle');
    $categoryId = (int) post('campaignCategory');
    $goal = post('campaignGoal');
    $description = post('campaignDescription');

    if ($title === '' || mb_strlen($title) > 150) return 'أدخل اسم الحملة (150 حرفًا كحد أقصى).';
    if (!query('SELECT id FROM categories WHERE id = ?', [$categoryId])->fetch()) return 'اختر تصنيف الحملة.';
    if (!is_numeric($goal) || $goal < 1 || $goal > 100000000) return 'يرجى إدخال مبلغ صحيح أكبر من صفر.';
    if (mb_strlen($description) > 2000) return 'الوصف طويل جدًا.';

    query(
        'INSERT INTO campaigns (user_id, category_id, title, description, goal, status) VALUES (?, ?, ?, ?, ?, ?)',
        [$userId, $categoryId, $title, $description, round((float) $goal, 2), $status]
    );
    return null;
}

// Data the JavaScript needs for the cart and the search box (only campaigns open for donation)
function js_data(): string
{
    $list = [];
    foreach (campaigns("c.status = 'active'") as $c) {
        $list[$c['id']] = [
            'name'      => $c['title'],
            'category'  => $c['category'],
            'image'     => $c['image'],
            'remaining' => (int) round(max(0, $c['goal'] - $c['collected']) * 100),
        ];
    }
    $json = json_encode((object) $list, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
    return '<script>window.SADAQA_CAMPAIGNS = ' . $json . ';</script>';
}

const STATUS_NAMES = ['active' => 'نشطة', 'pending' => 'بانتظار الموافقة', 'inactive' => 'غير نشطة'];
