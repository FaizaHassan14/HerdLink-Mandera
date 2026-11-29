<?php
// HerdLink Mandera — database connection, written once and included.
// Every page that needs the database includes this file; the connection
// is never copied into another page.
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'herdlink';

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$conn) {
    // Friendly message for the check: the database must be loaded first
    // (see README.md — import database/schema.sql then database/seed.sql).
    die('<p>Could not connect to the database. Please load the database first: '
        . 'in phpMyAdmin, import database/schema.sql, then database/seed.sql, '
        . 'and make sure MySQL is running in XAMPP.</p>');
}
mysqli_set_charset($conn, 'utf8mb4');
