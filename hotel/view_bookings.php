<?php


include '../auth/auth_user.php';

$error = '';

// Fetch bookings from database
$stmt = $pdo->prepare("SELECT * FROM hotel_bookings");
$stmt->execute();
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

$booking_id = $_GET['booking_id'] ?? null;

// echo $booking_id;

if (isset($_POST['updateBtn'])) {
    echo $booking_id;
    $full_name = trim($_POST['full_name']);
    $phone_number = trim($_POST['phone_number']);
    $email = trim($_POST['email']);
    $permanent_address = trim($_POST['permanent_address']);
    $origin = trim($_POST['origin']);
    $destination = trim($_POST['destination']);
    $next_of_kin = trim($_POST['next_of_kin']);
    $relationship = trim($_POST['relationship']);
    $purpose = trim($_POST['purpose']);
    $room_type = trim($_POST['room_type']);
    // $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $booking_id = $_POST['booking_id'];

    if (empty($full_name) || empty($phone_number) || empty($destination) || empty($room_type) || empty($purpose) || empty($next_of_kin) || empty($relationship)) {
        echo "All fields are required.";
        exit;
    }

    try {
        $stmt = $pdo->prepare("UPDATE hotel_bookings SET 
        full_name=?, 
        phone_number=?, 
        email=?, 
        permanent_address=?, 
        origin=?, 
        destination=?, 
        next_of_kin=?, 
        relationship=?, 
        purpose=?, 
        room_type=?, 
        check_out=? WHERE id=?");


        $success = $stmt->execute([
            $full_name,
            $phone_number,
            $email,
            $permanent_address,
            $origin,
            $destination,
            $next_of_kin,
            $relationship,
            $purpose,
            $room_type,
            $check_out,
            $booking_id
        ]);

        if ($success) {
            echo "Booking updated successfully!";
            // header("Location: view_bookings.php");
        } else {
            echo "No changes made or booking not found.";
            // exit;
        }


        // header("Location: view_bookings.php");

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        exit;
    }
}



?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Document</title>
</head>

<body>
    <?php
    if ($user['role'] === 'super_admin') {
        include '../superadmin/navs/navbar.php';
    } else if ($user['role'] === 'staff' && $user['department'] === 'hotel') {
        include 'navbar.php';
    }

    ?>
    <div class="flex min-h-screen flex-col md:flex-row">
        <!-- Sidebar -->
        <div class=" ">
            <?php include './view_booking/sidebar.php'; ?>
        </div>

        <!-- booking details -->
        <div class="w-full flex-1">
            <?php
            // Pass the booking_id to display_info.php via GET
            $_GET['booking_id'] = $booking_id;

            include './view_booking/display_info.php';

            ?>
        </div>
    </div>
</body>

</html>