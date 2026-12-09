<?php
require_once __DIR__ . '/includes/auth.php';

$messages = [];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_db'])) {
    $conn = dvwa_db_connect(false);
    if (!$conn) {
        $errors[] = 'MySQL connection failed: ' . mysqli_connect_error() . '. Make sure MySQL is started in XAMPP Control Panel.';
    } else {
        $queries = [
            "DROP DATABASE IF EXISTS `" . DB_NAME . "`",
            "CREATE DATABASE `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci",
            "USE `" . DB_NAME . "`",
            "CREATE TABLE `users` (
                `user_id` INT(6) NOT NULL AUTO_INCREMENT,
                `first_name` VARCHAR(50) NOT NULL,
                `last_name` VARCHAR(50) NOT NULL,
                `user` VARCHAR(50) NOT NULL,
                `password` VARCHAR(64) NOT NULL,
                `role` VARCHAR(30) NOT NULL DEFAULT 'user',
                PRIMARY KEY (`user_id`)
            ) ENGINE=InnoDB",
            "INSERT INTO `users` (`user_id`, `first_name`, `last_name`, `user`, `password`, `role`) VALUES
                (1, 'Admin',  'User',    'admin',   '" . md5('password') . "',  'administrator'),
                (2, 'Gordon', 'Brown',   'gordonb', '" . md5('abc123') . "',    'user'),
                (3, 'Hack',   'Me',      '1337',    '" . md5('charley') . "',   'user'),
                (4, 'Pablo',  'Picasso', 'pablo',   '" . md5('letmein') . "',   'user'),
                (5, 'Bob',    'Smith',   'smithy',  '" . md5('password1') . "', 'user')"
        ];

        $ok = true;
        foreach ($queries as $sql) {
            if (!mysqli_query($conn, $sql)) {
                $errors[] = 'SQL Error: ' . mysqli_error($conn);
                $ok = false;
                break;
            }
        }
        mysqli_close($conn);

        if ($ok) {
            // Reset session so user logs in cleanly against the fresh database
            $_SESSION = [];
            session_destroy();
            $messages[] = "Database '" . DB_NAME . "' and table 'users' (5 sample accounts) created successfully! Please log in again with admin / password.";
        }
    }
}

$db_ready = dvwa_db_is_ready();
$page_title = 'Database Setup';
$active_nav = 'setup';
$depth = 0;
require_once __DIR__ . '/includes/header.php';
?>

<div class="card">
    <h1>Database Setup / Reset</h1>
    <p>Click the button below to create or reset the <code>dvwa_mini</code> MySQL database and seed the 5 practice user accounts.</p>

    <?php foreach ($messages as $msg): ?>
        <div class="alert alert-success">
            <?php echo h($msg); ?>
            <div style="margin-top:8px;"><a class="btn" href="login.php">Go to Login</a></div>
        </div>
    <?php endforeach; ?>

    <?php foreach ($errors as $err): ?>
        <div class="alert alert-error"><?php echo h($err); ?></div>
    <?php endforeach; ?>

    <table>
        <tr><th>Setting</th><th>Value</th></tr>
        <tr><td>MySQL Host</td><td><code><?php echo h(DB_HOST); ?>:<?php echo h((string)DB_PORT); ?></code></td></tr>
        <tr><td>MySQL User</td><td><code><?php echo h(DB_USER); ?></code></td></tr>
        <tr><td>Database Name</td><td><code><?php echo h(DB_NAME); ?></code></td></tr>
        <tr><td>Database Status</td><td><?php echo $db_ready ? '<span class="badge badge-high">READY</span>' : '<span class="badge badge-low">NOT CREATED</span>'; ?></td></tr>
    </table>

    <form method="POST" action="setup.php" style="margin-top: 18px;">
        <button type="submit" name="create_db" value="1" class="btn btn-danger">Create / Reset Database</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
