<?php

include '../auth/auth_user.php';

$error = '';

$user_id = $_GET['id'] ?? null;

if ($user_id) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    header("Location: manage_staff.php?success=Staff deleted successfully!");
    exit();
}
// $user = $stmt->fetch(PDO::FETCH_ASSOC);
// if (!$user) {
//     $error = "User not found.";
// }
