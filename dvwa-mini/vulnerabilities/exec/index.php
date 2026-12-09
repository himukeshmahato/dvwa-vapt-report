<?php
require_once __DIR__ . '/../../includes/auth.php';
dvwa_require_login(2);

$sec = dvwa_get_security_level();
$target = $_POST['ip'] ?? '';
$cmd_output = '';
$error = '';
$is_windows = (stripos(PHP_OS_FAMILY, 'Windows') !== false) || (stripos(php_uname('s'), 'Windows') !== false);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Submit'])) {
    $target = trim($target);

    if ($target === '') {
        $error = 'Please enter an IP address.';
    } elseif ($sec === 'low') {
        // INTENTIONALLY VULNERABLE: Unsanitized user input passed to shell_exec()
        if ($is_windows) {
            $cmd_output = shell_exec('ping -n 2 ' . $target);
        } else {
            $cmd_output = shell_exec('ping -c 2 ' . $target);
        }
    } elseif ($sec === 'medium') {
        // Weak blacklist: strips && and ;
        $substitutions = ['&&' => '', ';' => ''];
        $filtered = str_replace(array_keys($substitutions), $substitutions, $target);
        if ($is_windows) {
            $cmd_output = shell_exec('ping -n 2 ' . $filtered);
        } else {
            $cmd_output = shell_exec('ping -c 2 ' . $filtered);
        }
    } else {
        // HIGH SECURITY: Strict IP validation + escapeshellarg
        if (filter_var($target, FILTER_VALIDATE_IP)) {
            $safe_ip = escapeshellarg($target);
            if ($is_windows) {
                $cmd_output = shell_exec('ping -n 2 ' . $safe_ip);
            } else {
                $cmd_output = shell_exec('ping -c 2 ' . $safe_ip);
            }
        } else {
            $error = 'ERROR: You have entered an invalid IP address.';
        }
    }
}

$page_title = 'Command Injection';
$active_nav = 'exec';
$depth = 2;
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="card">
    <h1>Vulnerability: OS Command Injection</h1>
    <p>Ping a device by entering an IP address below. Detected server OS: <strong><?php echo $is_windows ? 'Windows' : 'Linux / macOS'; ?></strong>.</p>

    <form method="POST" action="" class="form-row">
        <label for="ip">Enter an IP address:</label>
        <input type="text" id="ip" name="ip" value="<?php echo h($target); ?>" placeholder="127.0.0.1">
        <button type="submit" name="Submit" value="Submit" class="btn">Submit</button>
    </form>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?php echo h($error); ?></div>
    <?php endif; ?>

    <?php if ($cmd_output !== null && $cmd_output !== ''): ?>
        <div class="output-box"><?php echo h($cmd_output); ?></div>
    <?php endif; ?>

    <div class="hint-box">
        <strong>Test Payload (Low Security):</strong>
        <?php if ($is_windows): ?>
            Enter <code>127.0.0.1 &amp; whoami</code> to run the system <code>whoami</code> command on Windows XAMPP.
        <?php else: ?>
            Enter <code>127.0.0.1; whoami</code> to run the system <code>whoami</code> command on Linux/macOS XAMPP.
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
