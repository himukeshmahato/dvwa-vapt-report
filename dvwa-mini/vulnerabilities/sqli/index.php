<?php
require_once __DIR__ . '/../../includes/auth.php';
dvwa_require_login(2);

$sec = dvwa_get_security_level();
$id = $_GET['id'] ?? '';
$rows = [];
$sql_error = '';
$executed_query = '';

if (isset($_GET['Submit']) && $id !== '') {
    $conn = dvwa_db_connect(true);
    if (!$conn) {
        $sql_error = 'Database connection failed. Run Setup / Reset DB first.';
    } else {
        if ($sec === 'low') {
            // INTENTIONALLY VULNERABLE: Direct string concatenation
            $executed_query = "SELECT user_id, first_name, last_name, user FROM users WHERE user_id = '$id';";
            $result = mysqli_query($conn, $executed_query);
            if ($result === false) {
                $sql_error = mysqli_error($conn);
            } else {
                while ($row = mysqli_fetch_assoc($result)) {
                    $rows[] = $row;
                }
            }
        } elseif ($sec === 'medium') {
            $safe_id = mysqli_real_escape_string($conn, $id);
            $executed_query = "SELECT user_id, first_name, last_name, user FROM users WHERE user_id = '$safe_id';";
            $result = mysqli_query($conn, $executed_query);
            if ($result === false) {
                $sql_error = mysqli_error($conn);
            } else {
                while ($row = mysqli_fetch_assoc($result)) {
                    $rows[] = $row;
                }
            }
        } else {
            // HIGH SECURITY: Parameterized prepared statement
            $stmt = mysqli_prepare($conn, 'SELECT user_id, first_name, last_name, user FROM users WHERE user_id = ?');
            $int_id = (int)$id;
            mysqli_stmt_bind_param($stmt, 'i', $int_id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            while ($result && ($row = mysqli_fetch_assoc($result))) {
                $rows[] = $row;
            }
            mysqli_stmt_close($stmt);
            $executed_query = 'Prepared Statement: SELECT user_id, first_name, last_name, user FROM users WHERE user_id = ?';
        }
        mysqli_close($conn);
    }
}

$page_title = 'SQL Injection';
$active_nav = 'sqli';
$depth = 2;
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="card">
    <h1>Vulnerability: SQL Injection (SQLi)</h1>
    <p>Look up a user by their numeric <strong>User ID</strong> (e.g., <code>1</code> to <code>5</code>).</p>

    <form method="GET" action="" class="form-row">
        <label for="id">User ID:</label>
        <input type="text" id="id" name="id" value="<?php echo h($id); ?>" placeholder="Enter User ID (e.g., 1)">
        <button type="submit" name="Submit" value="Submit" class="btn">Submit</button>
    </form>

    <?php if ($sql_error !== ''): ?>
        <div class="alert alert-error"><strong>MySQL Error:</strong> <?php echo h($sql_error); ?></div>
    <?php endif; ?>

    <?php if (!empty($rows)): ?>
        <div class="output-box"><?php
            foreach ($rows as $r) {
                echo "ID: " . h((string)$r['user_id']) . "\n";
                echo "First name: " . h($r['first_name']) . "\n";
                echo "Surname: " . h($r['last_name']) . "\n";
                echo "Username: " . h($r['user']) . "\n";
                echo "------------------------------------\n";
            }
        ?></div>
    <?php elseif (isset($_GET['Submit']) && $sql_error === ''): ?>
        <div class="alert alert-info">No user found for that ID.</div>
    <?php endif; ?>

    <div class="hint-box">
        <strong>Test Payload (Low Security):</strong> Enter <code>' OR '1'='1</code> in the User ID box and click Submit to dump all users from the database.
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
