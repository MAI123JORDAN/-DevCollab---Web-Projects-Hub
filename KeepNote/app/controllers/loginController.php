<?php
//start a session for me to use session variables
session_start();

//error variable
$error = "";

// database connection
require_once("../config/database.php");


// Make sure MySQLi throws exceptions so the catch block works
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// checks for a post named submit
if(isset($_POST["submit"])){
    echo "dog";
    $email = strtolower(trim($_POST["email"] ?? ""));
    $password = trim($_POST["password"] ?? "");

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {
        $error = "Invalid email or password.";
        $_SESSION['error'] = $error;
        header("Location: ../views/login.php");
        echo "dog";
        exit;
    } else {
        // Escape the email because it is inserted into the SQL string.
        $safeEmail = mysqli_real_escape_string($conn, $email);

        // SELECT the account using its email address.
        $sql = "SELECT id, full_name, email, password_hash
                FROM users
                WHERE email = '$safeEmail'
                LIMIT 1";

        try {
            $result = mysqli_query($conn, $sql);
            $user = mysqli_fetch_assoc($result);
            echo "gods";

            // Verify the entered password against the stored hash.
            $password = password_verify($password, $user["password_hash"]);
            if ($user && $password) {
                echo "dogs";
                session_regenerate_id(true);
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["full_name"] = $user["full_name"];
                $_SESSION["email"] = $user["email"];

                header("Location: ../views/dashboard.php");
                
                exit;
            } else {
                $error = "Invalid email or password.";
            }
        } catch (mysqli_sql_exception $e) {
            error_log("Login query error: " . $e->getMessage());
            $error = "Login is temporarily unavailable. Try again.";
        }
    }
}
?>