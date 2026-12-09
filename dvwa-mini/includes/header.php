<?php
/**
 * Shared page header and DVWA-style navigation sidebar.
 * Expected variables before include:
 *   $page_title (string)
 *   $active_nav (string)
 *   $depth      (int, 0 for root pages, 2 for /vulnerabilities/<mod>/index.php)
 */
$depth = $depth ?? 0;
$base = dvwa_base_path($depth);
$page_title = $page_title ?? 'DVWA Mini Lab';
$active_nav = $active_nav ?? '';
$sec_level = dvwa_get_security_level();
$username = $_SESSION['username'] ?? 'Guest';
$is_logged_in = !empty($_SESSION['logged_in']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($page_title); ?> :: DVWA Mini (XAMPP)</title>
    <link rel="stylesheet" href="<?php echo h($base); ?>assets/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-title">DVWA <span>Mini</span></div>
            <div class="brand-sub">Local XAMPP VAPT Lab</div>
        </div>

        <nav class="nav-group">
            <div class="nav-label">General</div>
            <a class="nav-link <?php echo $active_nav === 'home' ? 'active' : ''; ?>" href="<?php echo h($base); ?>index.php">Home / Lab Guide</a>
            <a class="nav-link <?php echo $active_nav === 'setup' ? 'active' : ''; ?>" href="<?php echo h($base); ?>setup.php">Setup / Reset DB</a>
            <a class="nav-link <?php echo $active_nav === 'security' ? 'active' : ''; ?>" href="<?php echo h($base); ?>security.php">DVWA Security</a>
        </nav>

        <nav class="nav-group">
            <div class="nav-label">Vulnerabilities (4 Bugs)</div>
            <a class="nav-link <?php echo $active_nav === 'sqli' ? 'active' : ''; ?>" href="<?php echo h($base); ?>vulnerabilities/sqli/">1. SQL Injection</a>
            <a class="nav-link <?php echo $active_nav === 'xss_r' ? 'active' : ''; ?>" href="<?php echo h($base); ?>vulnerabilities/xss_r/">2. XSS (Reflected)</a>
            <a class="nav-link <?php echo $active_nav === 'exec' ? 'active' : ''; ?>" href="<?php echo h($base); ?>vulnerabilities/exec/">3. Command Injection</a>
        </nav>

        <nav class="nav-group">
            <div class="nav-label">Account</div>
            <?php if ($is_logged_in): ?>
                <a class="nav-link" href="<?php echo h($base); ?>logout.php">Logout (<?php echo h($username); ?>)</a>
            <?php else: ?>
                <a class="nav-link <?php echo $active_nav === 'login' ? 'active' : ''; ?>" href="<?php echo h($base); ?>login.php">Login</a>
            <?php endif; ?>
        </nav>

        <div class="sidebar-status">
            <div><strong>User:</strong> <?php echo h($username); ?></div>
            <div><strong>Security:</strong> <span class="badge badge-<?php echo h($sec_level); ?>"><?php echo strtoupper(h($sec_level)); ?></span></div>
            <div><strong>PHP:</strong> <?php echo h(PHP_VERSION); ?></div>
        </div>
    </aside>

    <main class="main-content">
        <div class="warning-banner">
            <strong>LOCAL LAB ONLY:</strong> This application is intentionally vulnerable for VAPT practice. Run only on <code>localhost</code> / <code>127.0.0.1</code>.
        </div>
