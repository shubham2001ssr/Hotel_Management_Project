<?php
// Set Timezone to India
date_default_timezone_set('Asia/Kolkata');

$conn = new mysqli("localhost","root","", "iwp");
if($conn->connect_error) { 
    // Silent fail in include
    return; 
}

$current_date = date('Y-m-d');
$current_hour = date('H'); // 24-hour format

// Logic:
// If Checkout Date < Today:  EXPIRED
// If Checkout Date == Today AND Hour >= 11: EXPIRED
$sql = "SELECT * FROM confirmed_booking";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
    $bid = $row['book_id'];
    $checkout = $row['checkout'];
    $room = $row['room_type'];
    
    $is_expired = false;
    
    if ($checkout < $current_date) {
        $is_expired = true;
    } elseif ($checkout == $current_date && $current_hour >= 11) {
        $is_expired = true;
    }
    
    if ($is_expired) {
        // 1. Move to History
        // Ensure columns match your schema exactly
        $sql_hist = "INSERT INTO booked_hist (phone, name, idproof, room_type, checkin, checkout, days, ac, breakfast, lunch, snacks, dinner, swimming, price, book_id) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt_hist = $conn->prepare($sql_hist);
        $stmt_hist->bind_param("ssssssissssssis", 
            $row['phone'], $row['name'], $row['idproof'], $row['room_type'], 
            $row['checkin'], $row['checkout'], $row['days'], 
            $row['ac'], $row['breakfast'], $row['lunch'], $row['snacks'], $row['dinner'], $row['swimming'], 
            $row['price'], $row['book_id']
        );
        
        if ($stmt_hist->execute()) {
            // 2. Remove from Active
            $sql_del = "DELETE FROM confirmed_booking WHERE book_id = ?";
            $stmt_del = $conn->prepare($sql_del);
            $stmt_del->bind_param("s", $bid); // book_id is explicitly string/int compatible
            $stmt_del->execute();
            
            // 3. Release Room inventory
            // Use prepared statement for safety
            $sql_update = "UPDATE rooms_count SET available_rooms = available_rooms + 1, occupied_rooms = occupied_rooms - 1 WHERE room_type = ?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("s", $room);
            $stmt_update->execute();
        }
    }
}
?>
