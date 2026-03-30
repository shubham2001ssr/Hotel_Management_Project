<html>
<body>
	<?php
		$conn = new mysqli("localhost","root","", "iwp");
		if($conn->connect_error)
		{
			die("Connection failed: ".$conn->connect_error);
		}
		$bid = $_POST["book_id"];
		$sql = "SELECT * from confirmed_booking";
		$result=mysqli_query($conn,$sql);
		while ($row=mysqli_fetch_row($result))
	   	{
			// Check against Book ID (Index 15)
			if($bid==$row[15])
			{	
				$sql1 = "SELECT * FROM balance";
				$result1 = mysqli_query($conn,$sql1);
				$r = mysqli_fetch_row($result1);
				
				// Add Price (Index 14) to Balance
				$r[0] = $r[0] + $row[14];
				
				$sql2 = "DELETE FROM balance";
				mysqli_query($conn, $sql2);
				$sql2 = "INSERT INTO balance VALUES ('$r[0]')";
				mysqli_query($conn, $sql2);
				
				// Insert into History (Indices 0 to 15)
				$sql_hist = "INSERT INTO booked_hist VALUES ('$row[0]','$row[1]','$row[2]','$row[3]','$row[4]','$row[5]','$row[6]','$row[7]','$row[8]','$row[9]','$row[10]','$row[11]','$row[12]','$row[13]','$row[14]','$row[15]')";
				
				if(mysqli_query($conn, $sql_hist)) {
					// Only Delete if Insert succeeded
					$sql_del = "DELETE FROM confirmed_booking WHERE book_id='$bid'";
					mysqli_query($conn, $sql_del);
					
					// Update Rooms
					$sql_update = "UPDATE rooms_count SET available_rooms = available_rooms+1, occupied_rooms = occupied_rooms-1 WHERE room_type='$row[3]'";
					mysqli_query($conn, $sql_update);
					
					header("Location: payment1.php");
				} else {
					echo "Error saving booking history: " . mysqli_error($conn);
				}
				// Stop processing after finding the match
				break;
			}
		}
	?>
</body>
</html>
