<?php
// page router for KeepNote

// Allow list i.e the allowed oages visitors are able to see
$allowedPages = [
    'login'  => 'login.php',
    'signup' => 'signup.php',
];

// Read requested page from url, default is login
$requestedPage = $_GET['page'] ?? 'login';

// Validate the request, if it's anything rather than login or signup, still forwards to login
if(!is_string($requestedPage) || !isset($allowedPages[$requestedPage])){
    $requestedPage = 'login';
}

// redirecting to the view
require_once __DIR__ . '/../app/views/' . $allowedPages[$requestedPage];
?>