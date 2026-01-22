<?php
session_start();
require_once 'config/db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "Both fields are required.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                if ($user['role'] === 'super_admin' && $user['email'] === 'superadmin@gmail.com' && $password === $user['password']) {
                    session_start();
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['token'] = bin2hex(random_bytes(16));
                    $_SESSION['token_exp'] = time() + (60 * 15);

                    // echo "Welcome, Super Admin!";
                    // $_SESSION['user'] = $user;
                    header("Location: superadmin/index.php");
                    exit();
                } elseif (password_verify($password, $user['password'])) {
                    session_start();
                    $token = bin2hex(random_bytes(16));
                    $token_exp = time() + (60 * 15);

                    $_SESSION['email'] = $user['email'];
                    $_SESSION['token'] = $token;
                    $_SESSION['token_exp'] = $token_exp;

                    if ($user['role'] === 'staff' && $user['department'] === 'hotel') {
                        
                        header("Location: hotel/dashboard.php");
                        exit();
                    } elseif ($user['role'] === 'staff' && $user['department'] === 'gym') {
                        header("Location: gym/index.php");
                        exit();
                    } elseif ($user['role'] === 'staff' && $user['department'] === 'restaurant') {
                        header("Location: restaurant/rest_dashboard.php");
                    } else {
                        $error = "Invalid user role.";
                    }
                } else{
                    $error = "Invalid email or password.";
                }

                // exit();
            } else {
                $error = "Invalid email or password." ;
            }
        } catch (PDOException $e) {
            die("Query failed: " . $e->getMessage());
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Document</title>
</head>

<body>
    <div class="flex items-center justify-center min-h-screen w-full bg-gray-100 mx-auto">
        <?php if ($error): ?>
            <p class="text-red-500 text-sm mb-4"><?= $error ?></p>
        <?php endif; ?>
        <form method="POST" action="index.php" class="bg-white shadow-lg rounded-lg p-8 w-full max-w-sm">
            <h2 class="text-2xl font-bold mb-4 text-center">Login</h2>
            <input type="email" name="email" required placeholder="Email" class="w-full px-4 py-2 border rounded mb-4" />
            <input type="password" name="password" required placeholder="Password" class="w-full px-4 py-2 border rounded mb-4" />
            <button class="bg-blue-500 text-white w-full py-2 rounded hover:bg-blue-600" name="submit">Login</button>
            <div class="text-right mt-2">
                <a href="forgot-password.php" class="text-sm text-blue-600 hover:underline">Forgot Password?</a>
            </div>
        </form>
    </div>
</body>

</html>