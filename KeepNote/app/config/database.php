<?php
// databse connection
$user = "mai";
$passwd = "mai";
$host = "localhost";
$db = "keepnote_db";

// throw execptions
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// verifying connection
try {
    //code...
    $conn = mysqli_connect($host, $user, $passwd, $db);
    $conn->set_charset('utf8mb4');
    echo "Connected Successfully!!";
} catch (\Throwable $th) {
    //throw $th;
    error_log('Database connection failed: ' . $e->getMessage());
    exit('Unable to connect to the database. ');
}
?>