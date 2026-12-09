<?php
/**
 * DVWA-Mini (XAMPP Edition) - Database Configuration
 * Default XAMPP MySQL credentials: host=127.0.0.1, user=root, password="" (empty).
 * Change these values if you set a custom MySQL root password in XAMPP.
 */

// Prevent PHP 8.1+ mysqli from throwing uncaught fatal exceptions during SQLi tests
mysqli_report(MYSQLI_REPORT_OFF);

define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'dvwa_mini');
define('DB_PORT', 3306);

/**
 * Connects to the MySQL server (optionally selecting the dvwa_mini database).
 */
function dvwa_db_connect(bool $select_db = true)
{
    $conn = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, $select_db ? DB_NAME : '', DB_PORT);
    return $conn;
}

/**
 * Checks whether the dvwa_mini database and users table already exist.
 */
function dvwa_db_is_ready(): bool
{
    $conn = dvwa_db_connect(true);
    if (!$conn) {
        return false;
    }
    $res = @mysqli_query($conn, "SHOW TABLES LIKE 'users'");
    $ready = ($res && mysqli_num_rows($res) > 0);
    mysqli_close($conn);
    return $ready;
}
