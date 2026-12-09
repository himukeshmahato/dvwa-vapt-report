<?php
require_once __DIR__ . '/includes/auth.php';
dvwa_require_login(0);

$db_ready = dvwa_db_is_ready();
$page_title = 'Home';
$active_nav = 'home';
$depth = 0;
require_once __DIR__ . '/includes/header.php';
?>

<div class="card">
    <h1>Welcome to DVWA Mini (XAMPP Edition)</h1>
    <p>This lightweight lab is tailored for our <strong>Beginner Mini VAPT Report (4 Bugs)</strong> on local XAMPP without needing Docker.</p>

    <?php if (!$db_ready): ?>
        <div class="alert alert-error">
            The database is not initialized yet. Go to <a href="setup.php"><strong>Setup / Reset DB</strong></a> and click <strong>Create / Reset Database</strong> first.
        </div>
    <?php else: ?>
        <div class="alert alert-success">
            Database <code>dvwa_mini</code> is ready and Security Level is <strong><?php echo strtoupper(h(dvwa_get_security_level())); ?></strong>.
        </div>
    <?php endif; ?>

    <h2>Your 4 Beginner VAPT Targets</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Vulnerability</th>
                <th>Severity</th>
                <th>Endpoint</th>
                <th>Test Payload (Low Security)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td><a href="vulnerabilities/sqli/">SQL Injection</a></td>
                <td><span class="badge badge-low">Critical</span></td>
                <td><code>/vulnerabilities/sqli/?id=</code></td>
                <td><code>' OR '1'='1</code></td>
            </tr>
            <tr>
                <td>2</td>
                <td><a href="vulnerabilities/xss_r/">Reflected XSS</a></td>
                <td><span class="badge badge-medium">Medium</span></td>
                <td><code>/vulnerabilities/xss_r/?name=</code></td>
                <td><code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code></td>
            </tr>
            <tr>
                <td>3</td>
                <td><a href="vulnerabilities/exec/">Command Injection</a></td>
                <td><span class="badge badge-low">Critical</span></td>
                <td><code>/vulnerabilities/exec/</code></td>
                <td><code>127.0.0.1 &amp; whoami</code> (Win) or <code>127.0.0.1; whoami</code> (Linux)</td>
            </tr>
            <tr>
                <td>4</td>
                <td>Missing Security Headers</td>
                <td><span class="badge badge-high">Low</span></td>
                <td>Any page (Burp Suite HTTP Response)</td>
                <td>Check for missing <code>X-Frame-Options</code> &amp; <code>Content-Security-Policy</code></td>
            </tr>
        </tbody>
    </table>


</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
