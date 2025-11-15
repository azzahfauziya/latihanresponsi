<?php 

$host = "localhost";
$user = "root";
$password = "";
$db = "latresponsi";

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $connection = new mysqli($host, $user, $password, $db);
} catch  (mysqli_sql_exception $e) {
    echo("error occured : " . $e->getMessage());
}