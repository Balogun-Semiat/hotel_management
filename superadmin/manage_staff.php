<?php

include_once '../auth/auth_user.php';



// if(!isset($_SESSION['email']) ) {
//     header("Location: index.php?error=You must be logged in to access this page.");
//     exit();
// }

// $email = $_SESSION['email'];
$stmt = $pdo->prepare("SELECT id, full_name, email, department FROM users WHERE role = 'staff' ");
$stmt->execute();
$staffs = $stmt->fetchAll(PDO::FETCH_ASSOC);
// echo $staffs;


// echo $_SESSION['email'];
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

<body class="flex flex-col md:flex-row font-[Montserrat]">
    <?php include './navs/sidebar.php' ?>
  
    <!-- <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm z-20 hidden md:hidden"></div> -->

    <div>
        <div class=" mx-auto p-6 overflow-x-auto">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">Staff List</h1>
                <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700" id="openModalBtn">Add Staff</button>
            </div>

           <?php if (count($staffs) > 0): ?>
                <table class="min-w-full bg-white rounded shadow text-gray-800 font-semibold">
                    <thead class="text-start ">
                        <tr class="">
                            <th class="py-2 px-4 border-b">Name</th>
                            <th class="py-2 px-4 border-b">Email</th>
                            <th class="py-2 px-4 border-b">Department</th>
                            <th class="py-2 px-4 border-b">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($staffs as $staff): ?>
                            <tr class="text-gray-800 font-semibold hover:bg-blue-100">
                                <td class="py-2 px-4 border-b"><?= htmlspecialchars($staff['full_name']) ?></td>
                                <td class="py-2 px-4 border-b"><?= htmlspecialchars($staff['email']) ?></td>
                                <td class="py-2 px-4 border-b"><?= htmlspecialchars($staff['department']) ?></td>
                                <td class="py-2 px-4 border-b">
                                    <a href="edit_staff.php?id=<?= $staff['id'] ?>" class="text-green-600 hover:underline">Edit</a>
                                    <a href="delete_staff.php?id=<?= $staff['id'] ?>" class="text-red-600 hover:underline ml-4">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="text-center text-gray-500 py-10">
                    No staff added.
                </div>
            <?php endif; ?>
           
        </div>
    </div>

    <?php include 'add_staff.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            feather.replace();

            // Tema değiştirme
            function toggleTheme() {
                const html = document.documentElement;
                if (html.classList.contains('dark')) {
                    html.classList.remove('dark');
                    html.classList.add('light');
                    localStorage.setItem('theme', 'light');
                } else {
                    html.classList.remove('light');
                    html.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                }
            }

            // Tema tercihi
            const savedTheme = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

            if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
                document.documentElement.classList.remove('light');
                document.documentElement.classList.add('dark');
            }

            // Tema butonları
            const themeToggle = document.getElementById('theme-toggle');
            const mobileThemeToggle = document.getElementById('mobile-theme-toggle');

            themeToggle.addEventListener('click', toggleTheme);
            mobileThemeToggle.addEventListener('click', toggleTheme);

            // Mobil menü
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');

            mobileMenuButton.addEventListener('click', function() {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            });

            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            overlay.addEventListener('click', closeSidebar);

            // Ekran boyutu kontrolü
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 768) {
                    sidebar.classList.remove('-translate-x-full');
                    overlay.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                } else {
                    sidebar.classList.add('-translate-x-full');
                }
            });
        });
    </script>
</body>

</html>