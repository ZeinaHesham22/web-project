<?php
// الاتصال بـ MySQL عن طريق PDO.
// الإعدادات الافتراضية هي إعدادات XAMPP (root من غير باسورد).
// لو حد في التيم إعداداته مختلفة: انسخ config.sample.php باسم config.php (الملف ده بيتتجاهل في git) وعدّل عليه.

if (!function_exists('db')) {
    function db(): PDO
    {
        static $pdo = null;
        if ($pdo instanceof PDO) {
            return $pdo;
        }

        $config = [
            'host'    => 'localhost',
            'port'    => '3306',
            'name'    => 'it_support',
            'user'    => 'root',
            'pass'    => '',
            'charset' => 'utf8mb4',
        ];

        $local = __DIR__ . '/config.php';
        if (is_file($local)) {
            $override = require $local;
            if (is_array($override)) {
                $config = array_merge($config, $override);
            }
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $config['host'],
            $config['port'],
            $config['name'],
            $config['charset']
        );

        try {
            $pdo = new PDO($dsn, $config['user'], $config['pass'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            exit('Database connection failed. Make sure MySQL is running in XAMPP and database/schema.sql was imported.');
        }

        return $pdo;
    }
}
