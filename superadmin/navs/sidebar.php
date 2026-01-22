<?php

// session_start();
// include_once '../auth/auth_user.php';
// $user = $_SESSION['user'] ?? null;


?>

    <!-- Mobil Header -->
    <div class="py-4 px-6 flex items-center justify-between md:hidden mobile-header sticky top-0 left-0 right-0 z-20 border-b border-[var(--border)]">
      <div class="flex items-center space-x-3">
        <div class="h-9 w-9 gradient-bg rounded-full flex items-center justify-center shadow-lg">
          <span class="text-white font-bold text-sm">HR</span>
        </div>
        <h1 class="text-base font-semibold">İK Portal</h1>
      </div>
      <div class="flex items-center space-x-4">
        <button id="mobile-theme-toggle" class="theme-switch" aria-label="Tema Değiştir"></button>
        <button id="mobile-menu-button" class="p-2 rounded-full glass-effect">
          <i data-feather="menu" class="h-5 w-5"></i>
        </button>
      </div>
    </div>
    <div id="sidebar" class="hr-sidebar transform -translate-x-full md:translate-x-0 fixed md:sticky top-0 left-0 h-full md:h-screen w-60 flex flex-col overflow-hidden z-30 transition-transform duration-300 ease-in-out">
        <!-- Logo ve Marka -->
        <div class="p-6 flex items-center justify-between">
            <div class="flex items-center">
                <!-- <div class="h-10 w-10 gradient-bg rounded-xl flex items-center justify-center shadow-lg">
                    <span class="text-white font-bold text-xl">Admin</span>
                </div> -->
                <div class="ml-3">
                    <h1 class="text-lg font-bold">Super admin</h1>
                    <div class="flex items-center">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-1"></span>
                        <p class="text-xs text-[var(--text-muted)]">Online</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search container -->
        <div class="px-6 pt-2 pb-2">
            <div class="search-container">
                <input type="text" placeholder="Search..." class="search-input">
                <i data-feather="search" class="h-4 w-4 search-icon"></i>
            </div>
        </div>

        <!-- toggle dark and light mode -->
        <div class="px-6">
            <div class="flex items-center justify-between p-3 glass-effect rounded-xl">
                <div class="flex items-center">
                    <i data-feather="sun" class="h-5 w-5 mr-2"></i>
                    <span class="text-sm font-medium">Theme</span>
                </div>
                <button id="theme-toggle" class="theme-switch" aria-label="Tema Değiştir"></button>
            </div>
        </div>

        <!-- each sections -->
        <div class="px-4 flex-1 overflow-y-auto">
            <div>
                <!-- <p class="category-title">Manage Staffs</p> -->

                <a href="manage_staff.php" class="menu-item">
                    <div class="icon-container">
                        <!-- <i data-feather="settings" class="h-5 w-5"></i> -->
                         <i class="fa-solid fa-user-gear"></i>
                    </div>
                    <span class="text-sm">Manage Staffs</span> 
                </a>
            </div>

            <div>
                <p class="category-title">Hotel Management</p>

                <a href="../hotel/view_bookings.php" class="menu-item active">
                    <div class="icon-container">
                        <i data-feather="home" class="h-5 w-5"></i>
                    </div>
                    <span class="text-sm">All bookings</span>
                </a>

                <a href="../hotel/new_booking.php" class="menu-item active">
                    <div class="icon-container">
                        <i data-feather="home" class="h-5 w-5"></i>
                    </div>
                    <span class="text-sm">New booking</span>
                </a>

                <a href="#" class="menu-item">
                    <div class="icon-container">
                        <i data-feather="users" class="h-5 w-5"></i>
                    </div>
                    <span class="text-sm">Available rooms</span>
                    <span class="badge badge-gray">143</span>
                </a>

                <a href="#" class="menu-item">
                    <div class="icon-container">
                        <i data-feather="calendar" class="h-5 w-5"></i>
                    </div>
                    <span class="text-sm">Track room asd</span>
                </a>
            </div>

            <div>
                <p class="category-title">Gym Management</p>

                <a href="#" class="menu-item">
                    <div class="icon-container">
                        <i data-feather="bar-chart-2" class="h-5 w-5"></i>
                    </div>
                    <span class="text-sm">Performance</span>
                </a>

                <a href="#" class="menu-item">
                    <div class="icon-container">
                        <i data-feather="award" class="h-5 w-5"></i>
                    </div>
                    <span class="text-sm">Report</span>
                </a>

                <a href="#" class="menu-item">
                    <div class="icon-container">
                        <i data-feather="clipboard" class="h-5 w-5"></i>
                    </div>
                    <span class="text-sm">Subscriptions</span>
                </a>
            </div>

            <div>
                <p class="category-title">Restaurant</p>

                <a href="#" class="menu-item">
                    <div class="icon-container">
                        <i data-feather="settings" class="h-5 w-5"></i>
                    </div>
                    <span class="text-sm">Order info</span>
                </a>

                <a href="#" class="menu-item">
                    <div class="icon-container">
                        <i data-feather="help-circle" class="h-5 w-5"></i>
                    </div>
                    <span class="text-sm">Analytics</span>
                </a>
            </div>

            

            <div>
                <p class="category-title">Manage Admin</p>

                <a href="#" class="menu-item">
                    <div class="icon-container">
                        <i data-feather="settings" class="h-5 w-5"></i>
                    </div>
                    <span class="text-sm">Add admin</span>
                </a>
            </div>

        </div>

        <div class="mt-auto p-4">
            <div class="gradient-bg p-4 rounded-xl text-white">
                <div class="flex items-center mb-3">
                    <div class="relative">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                            <span class="text-white font-semibold">BD</span>
                        </div>
                        <div class="absolute -top-1 -right-1 w-3 h-3 bg-green-400 rounded-full border-2 border-white"></div>
                    </div>
                    <div class="ml-3">
                        <p class="font-medium text-sm"><?php echo $user['full_name'] ?></p>
                        <p class="text-xs text-white/70">Frontend Software Engineer</p>
                    </div>
                   <form action="../logout.php" method="post">
                        <button class="ml-auto p-2 rounded-full bg-white/10 hover:bg-white/20 transition-colors">
                        <i data-feather="log-out" class="h-4 w-4"></i>
                    </button>
                    </form>
                </div>
                <div class="flex justify-between text-xs">
                    <div>
                        <p class="opacity-70">E-mail</p>
                        <p class="font-small mt-1"><?php echo $user['email'] ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
