<?php

// require_once '../config/db.php';
require_once '../auth/auth_user.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle form submission
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $permanent_address = trim($_POST['permanent_address']);
    $origin = trim($_POST['origin']);
    $destination = trim($_POST['destination']);
    $next_of_kin = trim($_POST['next_of_kin']);
    $relationship = trim($_POST['relationship']);
    $purpose = trim($_POST['purpose']);
    $room_type = trim($_POST['room_type']);
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];

    if (empty($full_name) || empty($phone) || empty($destination) || empty($room_type) || empty($purpose) || empty($next_of_kin) || empty($relationship)) {
        echo "All fields are required.";
        exit;
    }

    try{
        $stmt = $pdo->prepare("INSERT INTO `hotel_bookings`(`full_name`, `permanent_address`, `phone_number`, `destination`, `purpose`, `origin`, `relationship`, `check_in`, `check_out`, `room_type`, `email`, `next_of_kin`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$full_name, $permanent_address, $phone, $destination, $purpose, $origin, $relationship, $check_in, $check_out, $room_type, $email, $next_of_kin]);
        echo "Booking submitted successfully!";
        header("Location: view_bookings.php");
        
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        exit;
    }

}

?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <script src="https://unpkg.com/feather-icons"></script>
  <title>Guest Booking</title>
</head>

<body>
  <div class="p-6 bg-gray-100 min-h-screen font-[Montserrat] ">
    <form action="new_booking.php" method="POST" class="bg-white p-6 max-w-3xl mx-auto rounded shadow-md h-screen overflow-y-auto">
      <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Guest Booking Form</h2>

      <div class="grid gap-4 sm:grid-cols-2">
        <input name="full_name" placeholder="Full Name" required class="w-full p-2 border rounded col-span-2" />
        <input name="phone" placeholder="Phone Number" required class="w-full p-2 border rounded" />
        <input name="email" type="email" placeholder="Email Address" class="w-full p-2 border rounded" />
        <input name="permanent_address" placeholder="Permanent Address" class="w-full p-2 border rounded col-span-2" />
        <input name="origin" placeholder="Coming From..." class="w-full p-2 border rounded" />
        <input name="destination" placeholder="Destination" class="w-full p-2 border rounded" />

        <div class="col-span-2">
            <label for="">Next of kin info</label>
            <div class="grid sm:grid-cols-2 gap-4">
            <input name="next_of_kin" placeholder="Next of Kin" class="w-full p-2 border rounded" />
            <input name="relationship" placeholder="Relationship" class="w-full p-2 border rounded" />
            </div>
        </div>
      </div>

      <div class="grid gap-4 sm:grid-cols-2 mt-6">

        <select name="purpose" class="w-full p-2 border rounded">
          <option value="">Purpose of Visit</option>
          <option value="rest">Rest</option>
          <option value="rest">Travelling</option>
          <option value="official">Official</option>
        </select>

        <select name="room_type" class="w-full p-2 border rounded">
          <option value="">Room Type</option>
          <option value="standard">Standard</option>
          <option value="deluxe">Deluxe</option>
          <option value="suite">Suite</option>
        </select>
      </div>

      <div class="grid gap-4 sm:grid-cols-2 mt-6">
        <div>
            <label for="check_in_time" class="block text-sm font-medium text-gray-700">Check-in Time</label>
            <input type="datetime-local" name="check_in" placeholder="Check-in Time" class="w-full p-2 border rounded mt-2"  />
        </div>
        <div>
            <label for="check_out_time" class="block text-sm font-medium text-gray-700">Check-out Time</label>
            <input type="datetime-local" name="check_out" placeholder="Check-out Time" class="w-full p-2 border rounded mt-2"  />
        </div>
      </div>

      <div class="flex justify-between items-center mt-6 text-center">
        <button type="submit" name="" onclick="window.history.back()" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">Go back</button>
        
        <button class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
          Submit Booking
        </button>

      </div>
    </form>
  </div>
</body>

</html>
