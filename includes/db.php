<?php
// connect to the database - this is the only place the connection is written
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'herdlink';

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$conn) {
    // if this shows, the database has not been imported yet
    die('<p>Could not connect to the database. Please load the database first: '
        . 'in phpMyAdmin, import database/schema.sql, then database/seed.sql, '
        . 'and make sure MySQL is running in XAMPP.</p>');
}
mysqli_set_charset($conn, 'utf8mb4');
