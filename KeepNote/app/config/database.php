<?php
$host ="localhost";
$dbname ="keepnote";
$username ="root";
$password ="";
try{
    $pdo=new pdo("mysql:host=$host;dbname=$dbname;charset=utf8mb4",$username,$password);
    $pdo->setAttribute(pdo::ATTR_errmode,pdo::errmode_exception);
}catch(pdoexception $e){
    die("connectionfailed" . 4e->getMessage());
}

?>