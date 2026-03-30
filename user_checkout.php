<?php
    $conn = new mysqli("localhost","root","", "iwp");
    if($conn->connect_error) { die("Connection failed: ".$conn->connect_error); }

    if(!isset($_POST['book_id'])) {
        die("Invalid Request");
    }

    $bid = $_POST['book_id'];

    // 1. Fetch details from confirmed_booking before deleting
    $sql = "SELECT * FROM confirmed_booking WHERE book_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $bid);
    $stmt->execute();
    $result = $stmt->get_result();

    $count = 0;
    while($row = $result->fetch_assoc()) {
        $count++;
        $room = $row['room_type'];

        // 2. Archive to History
        $sql_hist = "INSERT INTO booked_hist (phone, name, idproof, room_type, checkin, checkout, days, ac, breakfast, lunch, snacks, dinner, swimming, price, book_id) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt_hist = $conn->prepare($sql_hist);
        $stmt_hist->bind_param("ssssssissssssis", 
            $row['phone'], $row['name'], $row['idproof'], $row['room_type'], 
            $row['checkin'], $row['checkout'], $row['days'], 
            $row['ac'], $row['breakfast'], $row['lunch'], $row['snacks'], $row['dinner'], $row['swimming'], 
            $row['price'], $row['book_id']
        );
        $stmt_hist->execute();

        // 3. Update Inventory (Release Room) - One by one for each room type found
        $sql_update = "UPDATE rooms_count SET available_rooms = available_rooms + 1, occupied_rooms = occupied_rooms - 1 WHERE room_type = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("s", $room);
        $stmt_update->execute();
    }

    if($count > 0) {
        // 4. Delete from Confirmed (Removes all rows for this ID)
        $sql_del = "DELETE FROM confirmed_booking WHERE book_id = ?";
        $stmt_del = $conn->prepare($sql_del);
        $stmt_del->bind_param("s", $bid);
        $stmt_del->execute();

        echo "<script>alert('Checked Out Successfully! All rooms released.'); window.location.href='user_booking_history.php';</script>";
    } else {
        echo "<script>alert('Booking not found or already checked out.'); window.location.href='user_booking_history.php';</script>";
    }
?>
