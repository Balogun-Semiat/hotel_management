<?php
session_start();

if (!isset($_SESSION['token']) || $_SESSION['token_exp'] < time()) {
    echo "User not logged in";
    session_unset();
    session_destroy();
    header("Location: ../index.php?error=Your session has expired");
    exit();
}

// echo $token = $_SESSION['token'];
include '../config/db.php';

$email = $_SESSION['email'];
// echo $email;

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
$stmt->bindParam(':email', $email);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);


if(!$user){
    echo 'Error getting the user';
}