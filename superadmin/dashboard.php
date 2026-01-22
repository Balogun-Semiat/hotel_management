<?php






?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/styles.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>Document</title>
</head>
<body class="flex flex-col md:flex-row font-[Montserrat] bg-gray-50 min-h-screen">
     <!-- Sidebar -->
    <div class="w-60 border-r bg-white">
        <?php include 'navs/newsidebar.php'; ?>
    </div>
    
     <!-- Main Content -->
    <div id="main-content" class="flex-1 p-6 overflow-y-auto top-15">
        <h2 class="text-xl font-semibold">Welcome to the dashboard!</h2>
    </div>
</body>
</html>