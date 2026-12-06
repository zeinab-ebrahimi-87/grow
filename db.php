<?php


declare(strict_types=1);


// برمی‌گرداند یک نمونه‌ی singleton از PDO

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_NAME,
        DB_CHARSET
    );

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_persian_ci",
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        if (APP_DEBUG) {
            die('<div style="font-family:tahoma;padding:24px;direction:rtl">
                    <h3>خطا در اتصال به دیتابیس</h3>
                    <p>' . htmlspecialchars($e->getMessage()) . '</p>
                    <p>لطفاً مطمئن شو XAMPP روشن است و دیتابیس <b>' . DB_NAME . '</b> ساخته شده.</p>
                 </div>');
        }
        die('DB connection failed.');
    }

    return $pdo;
}

/**
 * اجرای کوئری با پارامتر (prepared statement)
 */
function q(string $sql, array $params = []): PDOStatement
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

/**
 * دریافت یک ردیف
 */
function fetch_one(string $sql, array $params = []): ?array
{
    $row = q($sql, $params)->fetch();
    return $row === false ? null : $row;
}

/**
 * دریافت چند ردیف
 */
function fetch_all(string $sql, array $params = []): array
{
    return q($sql, $params)->fetchAll();
}

/**
 * دریافت یک مقدار اسکالر
 */
function fetch_val(string $sql, array $params = [])
{
    return q($sql, $params)->fetchColumn();
}

/**
 * آخرین ID درج شده
 */
function last_id(): int
{
    return (int) db()->lastInsertId();
}