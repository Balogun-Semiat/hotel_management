<?php

// require_once '../config/db.php';
require_once '../auth/auth_user.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle form submission
    $full_name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);
    $department = trim($_POST['department']);

    if (empty($full_name) || empty($email) || empty($password) || empty($role)) {
        echo "All fields are required.";
        exit;
    }

    try {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        // Insert into database
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role, department) VALUES ( ?, ?, ?, ?, ?)");
        $stmt->execute([$full_name, $email, $hashed_password, $role, $department]);

        echo "Staff added successfully!";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Duplicate entry
            echo "Email already exists.";
        } else {
            echo "Error: " . $e->getMessage();
        }
    }
    exit;
}


?>

<div id="modalOverlay" class="fixed inset-0 bg-opacity-50 backdrop-blur-lg flex items-center justify-center z-50 hidden ">
    <!-- Modal Content -->
    <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md relative text-black">
        <button id="closeModalBtn" class="bg-green-600 absolute top-2 right-2 text-white hover:text-gray-700 p-2">&times;</button>
        <h2 class="text-xl font-bold mb-4 font-semibold">Add Staff</h2>
        <form id="addStaffForm" method="POST">
            <input name="name" placeholder="Full Name" required class="w-full mb-2 px-3 py-2 border rounded" />
            <input name="email" type="email" placeholder="Email" required class="w-full mb-2 px-3 py-2 border rounded" />
            <input name="password" type="password" placeholder="Password" required class="w-full mb-2 px-3 py-2 border rounded" />
            <select name="role" required class="w-full mb-4 px-3 py-2 border rounded">
                <option value="" disabled selected>Select Role</option>
                <option value="staff">Staff</option>
                <option value="admin">Admin</option>
            </select>
            <select name="department" required class="w-full mb-4 px-3 py-2 border rounded">
                <option value="" disabled selected>Select Department</option>
                <option value="hotel">Hotel</option>
                <option value="gym">Gym</option>
            </select>
            <div class="flex justify-end gap-2">
                <button type="button" id="closeModalBtn2" class="bg-gray-300 px-4 py-2 rounded">Close</button>
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Add</button>
            </div>
        </form>
        <div id="modalMsg" class="mt-2 text-sm"></div>
    </div>
</div>

<script>
    // Show modal
    document.getElementById('openModalBtn').onclick = function() {
        document.getElementById('modalOverlay').classList.remove('hidden');
    };
    // Hide modal
    document.getElementById('closeModalBtn').onclick = function() {
        document.getElementById('modalOverlay').classList.add('hidden');
    };
    
    document.getElementById('closeModalBtn2').onclick = function() {
        document.getElementById('modalOverlay').classList.add('hidden');
    };

    // Handle form submit via AJAX
    document.getElementById('addStaffForm').onsubmit = function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        fetch('add_staff.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.text())
            .then(msg => {
                document.getElementById('modalMsg').textContent = msg;
                // Optionally refresh staff list here
                setTimeout(() => {
                    document.getElementById('modalOverlay').classList.add('hidden');
                    document.getElementById('modalMsg').textContent = '';
                    this.reset();
                    // Reload staff list via AJAX or location.reload();
                }, 1000);
            });
    };
</script>