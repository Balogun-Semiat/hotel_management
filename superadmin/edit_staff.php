<?php

include '../auth/auth_user.php';

$error = '';

$user_id = $_GET['id'] ?? null;

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    $error = "User not found.";
}

// print_r($user);

if(isset($_POST['updateBtn'])) {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $role = trim($_POST['role']);
    $department = trim($_POST['department']);
    $id = $_POST['id'];

    if (empty($full_name) || empty($email) || empty($role) || empty($department)) {
        echo "All fields are required.";
        exit;
    }

    try {
        $stmt = $pdo->prepare("UPDATE users SET full_name=?, email=?, role=?, department=? WHERE id=?");
        $stmt->execute([$full_name, $email, $role, $department, $id]);

        header("Location: manage_staff.php?success=Staff updated successfully!");
        exit();
    } catch (PDOException $e) {
        die("Query failed: " . $e->getMessage());
    }
}


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="../styles/styles.css">
    <title>Document</title>
</head>

<body class="flex flex-col md:flex-row font-[Montserrat] bg-gray-100">
    <div class="w-full max-w-lg mx-auto mt-10 p-6 bg-white rounded shadow-md grid gap-4">
        <h2 class="text-xl font-bold mb-4 font-semibold">Edit Staff</h2>
        <form action="edit_staff.php" method="post" class="">
            <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']) ?>">
            
            <div>
                <label for="full_name">Full Name:</label> <br>
                <input type="text" name="full_name" class="w-full mb-2 px-3 py-2 border rounded" value="<?= htmlspecialchars($user['full_name']) ?>" required>
            </div>
            <div>
                <label for="email">Email:</label> <br>
                <input type="email" name="email" class="w-full mb-2 px-3 py-2 border rounded" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>
            <div>
                <label for="role">Role:</label> <br>
                <input type="text" name="role" class="w-full mb-2 px-3 py-2 border rounded" value="<?= htmlspecialchars($user['role']) ?>" required>
                <!-- <select name="role" required class="w-full mb-4 px-3 py-2 border rounded">
                <option value="" disabled selected>Select Role</option>
                <option value="staff">Staff</option>
                <option value="admin">Admin</option>
            </select> -->
            </div>
            <div>
                <label for="department">Department:</label> <br>
                <input type="text" name="department" class="w-full mb-2 px-3 py-2 border rounded" value="<?= htmlspecialchars($user['department']) ?>" required>
            </div>

            <div class="flex justify-around mt-4">
                <button type="submit" name="updateBtn" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700"">Update Staff</button>
                <button type="submit" name="" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700""><a href="manage_staff.php">Go back</a></button>
            </div>
        </form>
    </div>

</body>

</html>