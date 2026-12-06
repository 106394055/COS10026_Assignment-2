<?php

/**
 * File: db_connect.php
 * Author: Do Vu Khanh Quynh
 * Description: Establishes the shared MySQLi database connection ($conn) using settings.php.
 */

require_once(__DIR__ . "/settings.php");

mysqli_report(MYSQLI_REPORT_OFF);

$conn = @mysqli_connect($host, $user, $pwd, $sql_db);

if (!$conn) {
    error_log("Database connection failure: " . mysqli_connect_error());
    die("<p>Sorry, this page is temporarily unavailable. Please try again later.</p>");
}

mysqli_set_charset($conn, "utf8mb4");
