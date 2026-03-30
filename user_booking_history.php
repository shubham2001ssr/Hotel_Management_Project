<!DOCTYPE html>
<html>
<head>
	<title>User Signed In</title>
</head>
<style>
	body {
	  margin: 0;
	  background: #f2f2f2;
	}
	table {
		font-size: 22px;
	}
	#td1
	{
		background-color: rgba(09,41,98,0.9);
		color: white;
		border: 10px;
		margin-top: -10px;
		padding: 10px;
		text-align: center;
	}
	.basic_box {
		border: 1px solid #ccc;
		border-radius: 15px;
		margin: auto;
		width: 600px;
		padding: 50px;
		box-shadow: 0 10px 20px rgba(0,0,0,0.19);
	}
	ul {
	  	list-style-type: none;
	  	margin: 0;
	  	padding: 0;
	  	width: 22%;
	  	font-size: 24px;
	  	background-color: rgba(09,41,98,0.9);
	  	text-decoration: none;
	  	position: fixed; z-index: 100;
	  	height: 100%;
	  	overflow: auto;
	}
	li {
		color: white;
	}
	li a {
	  	display: block;
	  	color: white;
	  	padding: 8px 16px;
	  	text-decoration: none;
	}
	li a:visited {
	  	background-color: #e6b800;
	  	color: white;
	  	text-decoration: underline;	
	}
	li a:active {
	  	background-color: #e6b800;
	  	color: white;
	  	text-decoration: underline;		
	}
	li a:hover {
	  	background-color: #e6b800;
	  	color: white;
	  	text-decoration: underline;
	}
</style>
<body>
	<?php
		$conn = new mysqli("localhost","root","", "iwp");
		if($conn->connect_error)
		{
			die("Connection failed: ".$conn->connect_error);
		}
		$sql = "SELECT * from temp_session";
		$result=mysqli_query($conn, $sql);
		$row=mysqli_fetch_row($result); ?>
	<table style="width: 100%;">
		<tr>
			<td id="td1" style="padding: 10px; font-size: 48px;">THE <p style="color: #e6b800; display: inline;">DELUXE</p> HOTEL</td>
			<td id="td1" style="font-size: 25px; text-align: right;">Hello, <?php echo $row[2]; ?></td>
		</tr>
	</table>
	<ul>
		<li><a href="user_view.php">My Info</a></li>
		<li><a href="bookroom.php">Book A Room</a></li>
		<li><a href="user_room_status.php">Show Booking Status</a></li>
		<li><a href="user_payment.php">Payment</a></li>
		<li><a href="user_booking_history.php">Booking History</a></li>
		<li><a href="index.php">Logout</a></li>
	</ul>
	<div style="margin-left:25%;padding:1px 16px;height:1000px;">
		<p style="margin-left: 10%; margin-top: 5%; font-size: 28px;"></p>
			<table class="basic_box">
				<tr>
					<td colspan="6"><p style="font-size: 28px; text-align: center; text-decoration: underline;"><b>Booking History</b></p>
				</td>
				<tr>
				<tr>
					<th>Booking ID</th>
					<th>Name</th>
					<th>Room Type</th>
					<th>Check-in Date</th>
					<th>Check-out Date</th>
					<th>Price</th>
					<th>Action / Invoice</th>
				</tr>
				
				<?php
					// Get User Info from Valid Session Loop above
					$phone = $row[0]; 
					// Note: ID proof ($row[4]) might vary, relying on Phone is safer and standard.

					// --- SECTION 1: ACTIVE REQUESTS (Pending) ---
					// Usually we show this in 'Status' page, but let's leave it out or add if requested.
					// Focusing on CONFIRMED vs HISTORY.

					// --- SECTION 2: CONFIRMED BOOKINGS (Active Stay) ---
                    $sql_active = "SELECT * FROM confirmed_booking WHERE phone = ?";
                    $stmt = $conn->prepare($sql_active);
                    $stmt->bind_param("s", $phone);
                    $stmt->execute();
                    $res_active = $stmt->get_result();

                    if($res_active->num_rows > 0) {
                        echo "<tr><td colspan='7' style='background:#dcfce7; text-align:center; font-weight:bold; color:#166534;'>🟢 CURRENT ACTIVE STAYS</td></tr>";
                        while ($row = $res_active->fetch_assoc()) {
				?>
				<tr style="background-color: #f0fdf4;"> <!-- Light Green -->
				    <td><?php echo $row['book_id']; ?></td>
				    <td><?php echo $row['name']; ?></td>
				    <td><?php echo $row['room_type']; ?></td>
				    <td><?php echo $row['checkin']; ?></td>
				    <td><?php echo $row['checkout']; ?></td>
				    <td><?php echo $row['price']; ?></td>
				    <td style="text-align:center;">
				        <div style="display:flex; justify-content:center; gap:5px;">
                            <!-- Bill -->
                            <a href="user_bill.php?bid=<?php echo $row['book_id']; ?>" class="action-btn" style="background:#2196F3;">📄 Bill</a>
                            
                            <!-- Checkout -->
                            <form action="user_checkout.php" method="POST" onsubmit="return confirm('⚠️ Checkout Now?');" style="margin:0;">
                                <input type="hidden" name="book_id" value="<?php echo $row['book_id']; ?>">
                                <button type="submit" class="action-btn" style="background:#4CAF50;">✅ Check Out</button>
                            </form>
                            
                            <!-- Cancel -->
                            <form action="user_cancel_confirmed.php" method="POST" onsubmit="return confirm('⚠️ Cancel Booking?');" style="margin:0;">
                                <input type="hidden" name="book_id" value="<?php echo $row['book_id']; ?>">
                                <button type="submit" class="action-btn" style="background:#f44336;">❌ Cancel</button>
                            </form>
                        </div>
				    </td>
				</tr>
				<?php 
                        }
                    } else {
                         // Optional: echo "<tr><td colspan='7' style='text-align:center;'>No Active Stays</td></tr>";
                    }

                    // --- SECTION 3: BOOKING HISTORY (Past) ---
                    $sql_hist = "SELECT * FROM booked_hist WHERE phone = ? ORDER BY checkin DESC";
                    $stmt2 = $conn->prepare($sql_hist);
                    $stmt2->bind_param("s", $phone);
                    $stmt2->execute();
                    $res_hist = $stmt2->get_result();
                    
                    if($res_active->num_rows > 0 || $res_hist->num_rows > 0) {
                         echo "<tr><td colspan='7' style='background:#f3f4f6; text-align:center; font-weight:bold; color:#4b5563;'>📜 PAST HISTORY</td></tr>";
                    }

                    while ($row = $res_hist->fetch_assoc()) {
				?>
				<tr style="color: #666;">
				    <td><?php echo $row['book_id']; ?></td>
				    <td><?php echo $row['name']; ?></td>
				    <td><?php echo $row['room_type']; ?></td>
				    <td><?php echo $row['checkin']; ?></td>
				    <td><?php echo $row['checkout']; ?></td>
				    <td><?php echo $row['price']; ?></td>
				    <td style="text-align:center;">
				        <a href="user_bill.php?bid=<?php echo $row['book_id']; ?>" style="color:blue;">View Bill</a>
				    </td>
				</tr>
				<?php
				    }
                ?>
                
                <style>
                    .action-btn {
                        color: white !important;
                        padding: 5px 10px;
                        text-decoration: none;
                        border-radius: 4px;
                        font-size: 14px;
                        border: none;
                        cursor: pointer;
                        display: inline-block;
                    }
                </style>
			</table><br><br>
			<table class="basic_box">
				<tr>
					<td colspan="1">Enter Booking ID:</td>
					<td colspan="2">
						<form action="user_room_history.php" method="post">
							<input type="number" name="book_id">
					</td>
				</tr>
				<tr>
					<td></td>
					<td style="text-align: center;"><button type="submit">View Details</button></td></form>	
				</tr>
			</table>
	</div>
</body>
</html>
