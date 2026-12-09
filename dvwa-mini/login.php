<?php
require_once __DIR__ . '/includes/auth.php';

if (!empty($_SESSION['logged_in'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$db_ready = dvwa_db_is_ready();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';

    if (!$db_ready) {
        // Bootstrap login before DB is created so user can follow:
        // Login (admin/password) -> Create / Reset Database -> Log in again
        if ($user === 'admin' && $pass === 'password') {
            $_SESSION['logged_in'] = true;
            $_SESSION['username'] = 'admin';
            $_SESSION['security'] = 'low';
            header('Location: setup.php');
            exit;
        } else {
            $error = 'Invalid credentials. Use default credentials: admin / password.';
        }
    } else {
        $conn = dvwa_db_connect(true);
        if (!$conn) {
            $error = 'Could not connect to MySQL. Ensure Apache & MySQL are running in XAMPP.';
        } else {
            $stmt = mysqli_prepare($conn, 'SELECT user, password FROM users WHERE user = ? LIMIT 1');
            mysqli_stmt_bind_param($stmt, 's', $user);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $row = $result ? mysqli_fetch_assoc($result) : null;
            mysqli_stmt_close($stmt);
            mysqli_close($conn);

            if ($row && hash_equals($row['password'], md5($pass))) {
                $_SESSION['logged_in'] = true;
                $_SESSION['username'] = $row['user'];
                if (empty($_SESSION['security'])) {
                    $_SESSION['security'] = 'low';
                }
                header('Location: index.php');
                exit;
            } else {
                $error = 'Login failed. Default credentials are admin / password.';
            }
        }
    }
}

$page_title = 'Login';
$active_nav = 'login';
$depth = 0;
require_once __DIR__ . '/includes/header.php';
?>

<div class="card login-wrap">
    <h1>DVWA Mini Login</h1>
    <p>Default credentials: <code>admin</code> / <code>password</code></p>

    <?php if (!$db_ready): ?>
        <div class="alert alert-info">
            Database <code>dvwa_mini</code> is not initialized yet. Log in with <code>admin</code> / <code>password</code> and click <strong>Create / Reset Database</strong>.
        </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?php echo h($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php" class="form-stack">
        <div>
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="admin" required>
        </div>
        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" value="password" required>
        </div>
        <div>
            <button type="submit" class="btn">Login</button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
