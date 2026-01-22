<?php
// include '../../config/db.php';
// include '../config/db.php';
include_once '../auth/auth_user.php';

// print_r($user);

$booking = null;

if (isset($_GET['booking_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM hotel_bookings WHERE id = ?");
    $stmt->execute([$_GET['booking_id']]);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

}


if (isset($_POST['delete'])) {
    $booking_id = $_POST['booking_id'] ?? null; // get booking id from the form

    if ($booking_id) {
        $stmt = $pdo->prepare("DELETE FROM hotel_bookings WHERE id = ?");
        $stmt->execute([$booking_id]);
        header("Location: view_bookings.php?success=Booking deleted successfully!");
        exit();
    }
}

// if(isset())

?>

<div class="flex-1 p-6 ">
    <!-- display error here-->


    <?php if ($booking): ?>
        <h2 class="text-xl font-bold mb-4">Booking Details</h2>

        <form action="view_bookings.php" method="POST" id="bookingForm" class="grid gap-4 grid-cols-1 md:grid-cols-2  bg-white p-4 rounded shadow w-full overflow-x-auto">
            <input type="hidden" name="booking_id" value="<?= htmlspecialchars($booking['id']) ?>" />
            <!-- Full Name -->
            <input type="text" name="full_name" value="<?= htmlspecialchars($booking['full_name']) ?>" readonly class="w-full p-2 border rounded col-span-2" />

            <!-- Phone Number -->
            <input type="text" name="phone_number" value="<?= htmlspecialchars($booking['phone_number']) ?>" readonly class="w-full p-2 border rounded col-span-2 md:col-span-1" />

            <!-- Email -->
            <input type="email" name="email" value="<?= htmlspecialchars($booking['email']) ?>" readonly class="w-full p-2 border rounded col-span-2 md:col-span-1" />

            <!-- Permanent Address -->
            <input type="text" name="permanent_address" value="<?= htmlspecialchars($booking['permanent_address']) ?>" readonly class="w-full p-2 border rounded col-span-2" />

            <!-- Origin -->
            <input type="text" name="origin" value="<?= htmlspecialchars($booking['origin']) ?>" readonly class="w-full p-2 border rounded col-span-2 md:col-span-1" />

            <!-- Destination -->
            <input type="text" name="destination" value="<?= htmlspecialchars($booking['destination']) ?>" readonly class="w-full p-2 border rounded col-span-2 md:col-span-1" />

            <!-- Next of Kin -->
            <input type="text" name="next_of_kin" value="<?= htmlspecialchars($booking['next_of_kin']) ?>" readonly class="w-full p-2 border rounded col-span-2" />

            <!-- Relationship -->
            <input type="text" name="relationship" value="<?= htmlspecialchars($booking['relationship']) ?>" readonly class="w-full p-2 border rounded col-span-2 md:col-span-1" />

            <!-- Purpose -->
            <input type="text" name="purpose" value="<?= htmlspecialchars($booking['purpose']) ?>" readonly class="w-full p-2 border rounded col-span-2 md:col-span-1" />

            <!-- Room Type -->
            <input type="text" name="room_type" value="<?= htmlspecialchars($booking['room_type']) ?>" readonly class="w-full p-2 border rounded col-span-2 md:col-span-1" />

            
            <!-- Check Out -->
            <input type="datetime-local" name="check_out" value="<?= htmlspecialchars($booking['check_out']) ?>" readonly class="w-full p-2 border rounded col-span-2 md:col-span-1" />

            <!-- Buttons -->
            <div class="col-span-2 flex gap-4 justify-between mt-4 px-5">
                <div>
                    <button type="submit" id="cancel" onclick="window.history.back()" name="cancel" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 hidden">
                    Cancel
                </button>
                </div>
               
                <div>
                     <button type="button" onclick="enableEdit()" id="editBtn" name="editBtn" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Edit
                </button>
                <button type="submit" id="updateBtn" name="updateBtn" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 hidden">
                    Update
                </button>
                
                <?php if($user && $user['role'] === 'super_admin'):?>
                    <button type="submit" id="delete" name="delete" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                        Delete
                    </button>
                <?php endif; ?>
                
                </div>
            </div>
        </form>

        <script>
            function enableEdit() {
                const form = document.getElementById('bookingForm');
                const inputs = form.querySelectorAll('input');
                const updateBtn = document.getElementById('updateBtn');
                const editBtn = document.getElementById('editBtn');
                const cancel = document.getElementById('cancel');

                inputs.forEach(input => input.removeAttribute('readonly'));
                updateBtn.classList.remove('hidden');
                cancel.classList.remove('hidden');
                editBtn.classList.add('hidden');
            }
        </script>


    <?php else: ?>
        <p class="text-gray-500">Select a booking from the sidebar to view details.</p>
    <?php endif; ?>
</div>
