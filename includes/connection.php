<?php
include_once "constants.php";

try {
    $pdo = new PDO(DSN, DB_USER, DB_PASS);
} catch (PDOException $e) {
    error_log("Growum database connection failed: " . $e->getMessage());
    http_response_code(503);
    exit("Growum is temporarily unavailable. Please try again in a few minutes.");
}
