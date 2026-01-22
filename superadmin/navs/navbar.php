<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <nav class="bg-gray-800 p-4">
        <div class="container mx-auto flex justify-between items-center">
            <div>
                <a href="#" class="text-white text-lg font-bold">Brand</a>
            </div>
            <div class="flex space-x-4 justify-between items-center">

                <a href="../superadmin/index.php" class="text-gray-300 hover:text-white">Go to dashboard</a>

                <form method="POST" action="../logout.php">
                    <button class="text-white bg-red-400 rounded p-2">Logout</button>
                </form>
            </div>
            <!-- <button class="md:hidden text-white focus:outline-none">
<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
</svg>
            </button> -->
        </div>
    </nav>
</body>

</html>