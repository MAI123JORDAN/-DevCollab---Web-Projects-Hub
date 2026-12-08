<?php
session_start();

//error variable
$error = "";

// database connection
require_once("../config/database.php");


// Make sure MySQLi throws exceptions so the catch block works
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Extracting user post data
if(isset($_POST["submit"])){
    $username = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");
    echo "gogsd";

    // Basic validation before sending data to mySQL.
    if (empty($username)) {
        $error = "Enter a name";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email";
    } elseif (strlen($password) < 8) {
        echo $password;
        $error = "Enter a password of at least 8 characters";
    } else {
        // 1. Hash the password 
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // 2. Escape text values before placing them in the query
        $username = mysqli_real_escape_string($conn, $username);
        $email = mysqli_real_escape_string($conn, $email);
        $passwordHash = mysqli_real_escape_string($conn, $passwordHash);

        // 3. Build the INSERT query.
        $sql = "INSERT INTO users (full_name, email, password_hash) VALUES ('$username', '$email', '$passwordHash')";


        // 4. Execute the INSERT query 
        try {
            mysqli_query($conn, $sql);
            header("Location: ../views/login.php");
            exit;
        } catch (mysqli_sql_exception $e) {
            if ((int)$e->getCode() === 1062) {
                $_SESSION['error'] = "That email address is already registered!!";
            } else {
                error_log("Signup query error: " . $e->getMessage());
                $_SESSION['error'] = "The account not created. Try again u bitch.";
            }

            // Redirect back to the signup page to display error
            header("Location: ../views/signup.php");
            exit;
        }
    }
}

    // Redirect if validation fails
    if ($error !== "") {
    
        $_SESSION['error'] = $error;
    
        header("Location: ../views/signup.php");
        exit;
    }
    
?>