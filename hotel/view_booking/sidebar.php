<?php



// echo $bookings;




?>


    <div class="p-5 md:p-2 bg-gray-100 min-h-30 md:min-h-screen font-[Montserrat] w-full md:w-48 bg-gray-100 border md:border-b-0 md:border-r shadow-md">
        <input type="text" placeholder="Search bookings..." class="w-full p-2 border-b-2 rounded mb-4" />
       <a href="view_bookings.php" class="block ">
         <?php
            if(count($bookings) > 0) {
                foreach ($bookings as $booking) {
                echo '<a href="view_bookings.php?booking_id=' . urlencode($booking['id']). ' "  class="block mb-2 underline">' . htmlspecialchars($booking['full_name']) . 
                 "</a>";
                 
            }
            } else {
                echo "<p>No bookings found.</p>";
            }
        ?>
       </a>
       
    </div>
