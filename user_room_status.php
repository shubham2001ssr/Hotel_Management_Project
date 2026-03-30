<!DOCTYPE html>
<html>
<head>
	<title>User Room Status</title>
</head>
<style>
	body {
	  margin: 0;
	  background: #f2f2f2;
	}
	table {
		font-size: 22px;
	}
	.basic_box {
		border: 1px solid #ccc;
		border-radius: 15px;
		margin: auto;
		width: 600px;
		padding: 50px;
		box-shadow: 0 10px 20px rgba(0,0,0,0.19);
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
	td {
		text-align: center;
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
					<td colspan="7"><p style="font-size: 28px; text-align: center; text-decoration: underline;"><b>Room Booking Status</b></p>
				</td>
				<tr>
				<tr>
					<th>Booking ID</th>
					<th>Name</th>
					<th>Room Type</th>
					<th>Check-in Date</th>
					<th>Check-out Date</th>
					<th>Room Status</th>
					<th>Price</th>
					<th>Action</th>
				</tr>
				<tr>
				<?php
					$conn = new mysqli("localhost","root","", "iwp");
					if($conn->connect_error)
					{
						die("Connection failed: ".$conn->connect_error);
					}
					$sql1 = "SELECT * from user_room_book";
					$sql2 = "SELECT * from confirmed_booking";
					$sql = "SELECT * from temp_session";
					$result=mysqli_query($conn,$sql);
					$row=mysqli_fetch_row($result);
					
					// Fix: Ensure we have session data before proceeding
					if($row) {
						$phone = $row[0];
						$idproof = $row[4];
					} else {
						$phone = "";
						$idproof = "";
					}
					
					// Pending Bookings
					if ($result=mysqli_query($conn,$sql1))
				  	{
				  		while ($row=mysqli_fetch_row($result))
				    	{
				    		if($phone==$row[0] && $idproof==$row[2])
				    		{
				    			?>
				    			<tr>
				    			<td><?php echo $row[15]; ?></td>
				    			<td><?php echo $row[1]; ?></td>
				    			<td><?php echo $row[3]; ?></td>
				    			<td><?php echo $row[4]; ?></td>
				    			<td><?php echo $row[5]; ?></td>
				    			<td><?php echo $row[13]; ?></td>
				    			<td><?php echo $row[14]; ?></td>
				    			<td>-</td>
				    			</tr><?php
				    		}
				    	}
				  		mysqli_free_result($result);
					}
					
					// Confirmed Bookings
					if ($result=mysqli_query($conn,$sql2))
				  	{
				  		while ($row=mysqli_fetch_row($result))
				    	{
				    		if($phone==$row[0] && $idproof==$row[2])
				    		{
				    			?>
				    			<tr>
				    			<td><?php echo $row[15]; ?></td>
				    			<td><?php echo $row[1]; ?></td>
				    			<td><?php echo $row[3]; ?></td>
				    			<td><?php echo $row[4]; ?></td>
				    			<td><?php echo $row[5]; ?></td>
				    			<td>Confirmed</td>
				    			<td><?php echo $row[14]; ?></td>
				    			<td>
                                    <a href="user_payment.php" style="color: blue;">Pay Now</a><br><br>
                                    <form action="user_checkout.php" method="POST" onsubmit="return confirm('⚠️ Are you sure you want to Check Out?\n\nOnce checked out, you cannot check in again with this Booking ID.');">
                                        <input type="hidden" name="book_id" value="<?php echo $row[15]; ?>">
                                        <button type="submit" style="background-color: #f44336; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 4px;">Check Out</button>
                                    </form>
                                </td>
				    			</tr><?php
				    		}
				    	}
				  		mysqli_free_result($result);
					}
				?>
			</table><br><br>
			<table class="basic_box">
				<tr>
					<td></td>
					<td colspan="1">Enter Booking ID:</td>
					<td colspan="2">
						<form action="user_cancel_room.php" method="post">
							<input type="number" name="book_id">
					</td>
					<td style="text-align: center;"><button type="submit">Cancel Booking</button></td></form>	
				</tr>
			</table>
	</div>
</body>
</html>
