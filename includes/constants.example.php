<?php

/*
    Copy this file to includes/constants.php and fill in the values.
    includes/connection.php loads includes/constants.php and reads
    DSN, DB_USER, and DB_PASS. Do not put a real password in this example.
*/

$db_name = "socialsDB";
$db_host = "localhost";
$db_user = "your_database_user";
$db_pass = "your_database_password";
$db_charset = "utf8mb4";

define("DSN", "mysql:host=$db_host;dbname=$db_name;charset=$db_charset");
define("DB_USER", $db_user);
define("DB_PASS", $db_pass);
