<?php
require_once __DIR__ . '/includes/auth.php';
dvwa_require_login(0);

$notice = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['security'])) {
    $choice = $_POST['security'];
    if (in_array($choice, ['low', 'medium', 'high'], true)) {
        $_SESSION['security'] = $choice;
        $notice = 'Security level updated to ' . strtoupper($choice) . '.';
    }
}

$current = dvwa_get_security_level();
$page_title = 'DVWA Security';
$active_nav = 'security';
$depth = 0;
require_once __DIR__ . '/includes/header.php';
?>

<div class="card">
    <h1>DVWA Security Level</h1>
    <p>Set the security level to <strong>Low</strong> for the beginner 4-bug VAPT assessment. You can later switch to <strong>High</strong> to verify how secure coding and HTTP headers block the same payloads.</p>

    <?php if ($notice !== ''): ?>
        <div class="alert alert-success"><?php echo h($notice); ?></div>
    <?php endif; ?>

    <form method="POST" action="security.php" class="form-row">
        <label for="security">Security Level:</label>
        <select id="security" name="security">
            <option value="low" <?php echo $current === 'low' ? 'selected' : ''; ?>>Low (Vulnerable — Beginner VAPT)</option>
            <option value="medium" <?php echo $current === 'medium' ? 'selected' : ''; ?>>Medium (Basic Filtering)</option>
            <option value="high" <?php echo $current === 'high' ? 'selected' : ''; ?>>High (Patched + Security Headers)</option>
        </select>
        <button type="submit" class="btn">Submit</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Level</th>
                <th>SQL Injection</th>
                <th>Reflected XSS</th>
                <th>Command Injection</th>
                <th>Security Headers</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><span class="badge badge-low">LOW</span></td>
                <td>Raw string concatenation</td>
                <td>Unescaped reflection</td>
                <td>Direct <code>shell_exec()</code></td>
                <td>Missing (for Bug 4)</td>
            </tr>
            <tr>
                <td><span class="badge badge-medium">MEDIUM</span></td>
                <td><code>mysqli_real_escape_string</code></td>
                <td>Strips <code>&lt;script&gt;</code> only</td>
                <td>Blocks <code>&amp;&amp;</code> and <code>;</code></td>
                <td>Missing</td>
            </tr>
            <tr>
                <td><span class="badge badge-high">HIGH</span></td>
                <td>Prepared statements</td>
                <td><code>htmlspecialchars()</code></td>
                <td>Strict IP validation</td>
                <td>CSP, X-Frame-Options, etc.</td>
            </tr>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
