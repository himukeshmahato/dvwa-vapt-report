<?php
require_once __DIR__ . '/../../includes/auth.php';
dvwa_require_login(2);

$sec = dvwa_get_security_level();
$name = $_GET['name'] ?? '';
$output_html = '';

if (isset($_GET['name']) && $name !== '') {
    if ($sec === 'low') {
        // INTENTIONALLY VULNERABLE: Raw unescaped reflection
        $output_html = '<pre>Hello ' . $name . '</pre>';
    } elseif ($sec === 'medium') {
        // Weak blacklist: only strips lowercase <script>
        $filtered = str_replace('<script>', '', $name);
        $output_html = '<pre>Hello ' . $filtered . '</pre>';
    } else {
        // HIGH SECURITY: Context-aware HTML output encoding
        $output_html = '<pre>Hello ' . htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</pre>';
    }
}

$page_title = 'XSS (Reflected)';
$active_nav = 'xss_r';
$depth = 2;
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="card">
    <h1>Vulnerability: Reflected Cross-Site Scripting (XSS)</h1>
    <p>Enter your name below to see a personalized greeting.</p>

    <form method="GET" action="" class="form-row">
        <label for="name">What's your name?</label>
        <input type="text" id="name" name="name" value="<?php echo h($name); ?>" placeholder="Enter your name">
        <button type="submit" class="btn">Submit</button>
    </form>

    <?php if ($output_html !== ''): ?>
        <div class="xss-output">
            <?php echo $output_html; ?>
        </div>
    <?php endif; ?>

    <div class="hint-box">
        <strong>Test Payload (Low Security):</strong> Enter <code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code> and click Submit to trigger a JavaScript popup.
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
