<?php
    $conn = new mysqli("localhost","root","", "iwp");
    if($conn->connect_error) { die("Connection failed: ".$conn->connect_error); }

    if(!isset($_POST["book_id"])) {
        die("Invalid Request. Book ID missing.");
    }

    $bid = $_POST["book_id"];

    // 1. Fetch ALL booking details for this Book ID
    $sql = "SELECT * FROM user_room_book WHERE book_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $bid);
    $stmt->execute();
    $result = $stmt->get_result();

    $confirmed_count = 0;

    // Loop through each room in the booking request
    while ($row = $result->fetch_assoc()) {
        $room = $row['room_type'];

        // 2. Check Room Availability
        $sql1 = "SELECT * FROM rooms_count WHERE room_type = ?";
        $stmt1 = $conn->prepare($sql1);
        $stmt1->bind_param("s", $room);
        $stmt1->execute();
        $result1 = $stmt1->get_result();
        $r = $result1->fetch_assoc();

        if($r && $r['available_rooms'] > 0) {
            
            // 3. Update Room Counts
            $sql2 = "UPDATE rooms_count SET available_rooms = available_rooms - 1, occupied_rooms = occupied_rooms + 1 WHERE room_type = ?";
            $stmt2 = $conn->prepare($sql2);
            $stmt2->bind_param("s", $room);
            $stmt2->execute();

            // 4. Insert into confirmed_booking
            $sql_insert = "INSERT INTO confirmed_booking (phone, name, idproof, room_type, checkin, checkout, days, ac, breakfast, lunch, snacks, dinner, swimming, price, book_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt_ins = $conn->prepare($sql_insert);
            
            $stmt_ins->bind_param("ssssssissssssis", 
                $row['phone'], $row['name'], $row['idproof'], $row['room_type'], 
                $row['checkin'], $row['checkout'], $row['days'], 
                $row['ac'], $row['breakfast'], $row['lunch'], $row['snacks'], $row['dinner'], $row['swimming'], 
                $row['price'], $row['book_id']
            );

            if($stmt_ins->execute()) {
                $confirmed_count++;
            }
        }
    }

    if($confirmed_count > 0) {
        // 5. Delete from user_room_book (Clear pending request)
        $sql_del = "DELETE FROM user_room_book WHERE book_id = ?";
        $stmt_del = $conn->prepare($sql_del);
        $stmt_del->bind_param("s", $bid);
        $stmt_del->execute();
        
        // 6. Redirect to WhatsApp Auto-Sender
        header("Location: auto_whatsapp.php?book_id=" . $bid);
        exit;
    } else {
        echo "<script>alert('Error: No rooms available or Booking Failed!'); window.location.href='admin_view.php';</script>";
    }
?>
