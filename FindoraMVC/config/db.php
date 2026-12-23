<?php
// Match PHP dates and database timestamps to Bangladesh local time.
date_default_timezone_set('Asia/Dhaka');
/**
 * Findora shared MySQL connection.
 *
 * All four modules use this one connection file. Do not put separate database
 * credentials in Finder, Owner, Officer or Moderator files.
 *
 * Local XAMPP setup used for this package:
 *   Host: 127.0.0.1
 *   Port: 3307
 *   Database: lost_and_found_db
 *   Username: findora_app
 *   Password: FindoraLocal@2026!
 *
 * If your MySQL port differs, change FINDORA_DB_PORT below.
 * If you change the app password, change it in both this file and
 * database/create_findora_app_user.sql before running that SQL script.
 */

const FINDORA_DB_HOST = '127.0.0.1';
const FINDORA_DB_PORT = 3307;
const FINDORA_DB_NAME = 'lost_and_found_db';
const FINDORA_DB_USER = 'findora_app';
const FINDORA_DB_PASSWORD = 'FindoraLocal@2026!';

function findora_db(): mysqli
{
    static $db = null;

    if ($db instanceof mysqli) {
        return $db;
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $db = new mysqli(
            FINDORA_DB_HOST,
            FINDORA_DB_USER,
            FINDORA_DB_PASSWORD,
            FINDORA_DB_NAME,
            FINDORA_DB_PORT
        );
        $db->set_charset('utf8mb4');
        $db->query("SET time_zone = '+06:00'");
        return $db;
    } catch (mysqli_sql_exception $e) {
        error_log('[Findora database connection] ' . $e->getMessage());
        throw new RuntimeException(
            'Findora could not connect to MySQL. Start MySQL in XAMPP, confirm the port in config/db.php, import database/findora_db.sql, and run database/create_findora_app_user.sql in phpMyAdmin as a database administrator.',
            0,
            $e
        );
    }
}

function findora_h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
