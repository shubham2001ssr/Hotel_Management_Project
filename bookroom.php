<!DOCTYPE html>
<html>
<head>
	<title>User Room Book</title>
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
	td {
		text-align: left;
	}
	th {
		font-weight: bold;
		text-align: left;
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
	.basic_box {
		border: 1px solid #ccc;
		border-radius: 15px;
		margin: auto;
		width: 600px;
		padding: 50px;
		box-shadow: 0 10px 20px rgba(0,0,0,0.19);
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
					<th colspan="3"><p style="font-size: 28px; text-align: center; text-decoration: underline;">Room Details</p>
                    <p style="text-align: center; color: red; font-size: 18px;">Check-in: 12:00 PM | Check-out: 11:00 AM</p></th>
				</tr>
				<tr>
					<th>Room Type</th>
					<th>Number of beds</th>
					<th>Price</th>
				</tr>
				<tr>
					<td>Single Bedded</td>
					<td>1</td>
					<td>1000</td>
				</tr>
				<tr>
					<td>Double Bedded</td>
					<td>2</td>
					<td>1800</td>
				</tr>
				<tr>
					<td>Four Bedded</td>
					<td>4</td>
					<td>3000</td>
				</tr>
			</table><br><br>
			<form class="basic_box" action="bookroom1.php" method="post" id="bookingForm" onsubmit="return validateBooking()">
				<table>
					<br><br>
					<tr>
						<td colspan="2" style="text-align:center; color: #094198;"><b>Step 1: Occupancy Details</b></td>
					</tr>
					<tr>
						<td style="text-align: left;">No. of Adults:</td>
						<td style="text-align: left;"><input type="number" name="adults" id="adults" min="1" max="10" required onchange="generateGuestInputs()"></td>
					</tr>
					<tr>
						<td style="text-align: left;">No. of Children (< 10 yrs):</td>
						<td style="text-align: left;"><input type="number" name="children" id="children" min="0" max="5" value="0" onchange="generateGuestInputs()"></td>
					</tr>
					<!-- Multi-Room Selection -->
					<tr>
						<td colspan="2" style="text-align:center; color: #094198; padding-top:20px;"><b>Step 1b: Select Rooms (Mix & Match)</b></td>
					</tr>
					<tr>
						<td colspan="2">
							<table style="width:100%; font-size: 18px;">
								<tr style="background-color:#eee;">
									<th style="padding:5px;">Room Type</th>
									<th style="padding:5px;">Capacity</th>
									<th style="padding:5px;">Quantity</th>
								</tr>
								<tr>
									<td>Single Bedded</td>
									<td>Max 1 Adult</td>
									<td><input type="number" name="qty_single" id="qty_single" min="0" max="5" value="0" style="width:50px;" onchange="validateRoomSelection()"></td>
								</tr>
								<tr>
									<td>Double Bedded</td>
									<td>Max 2 Adults + 1 Child</td>
									<td><input type="number" name="qty_double" id="qty_double" min="0" max="5" value="0" style="width:50px;" onchange="validateRoomSelection()"></td>
								</tr>
								<tr>
									<td>Four Bedded</td>
									<td>Max 4 Adults + 2 Children</td>
									<td><input type="number" name="qty_four" id="qty_four" min="0" max="5" value="0" style="width:50px;" onchange="validateRoomSelection()"></td>
								</tr>
							</table>
							<span id="room_error" style="color: red; font-size: 14px;"></span>
						</td>
					</tr>
					<!-- ... Date Inputs ... -->
					<tr>
						<td style="text-align: left;">Enter check-in date:</td>
						<td style="text-align: left;">
							<input type="date" name="checkin" required>
						</td>
					</tr>
					<tr>
						<td style="text-align: left;">Enter check-out date:</td>
						<td style="text-align: left;">
							<input type="date" name="checkout" required>
						</td>
					</tr>
				</table>
				
				<br>
				<div id="guest_details_section" style="border-top: 2px solid #ccc; padding-top: 20px;">
					<table id="guest_inputs">
						<!-- Dynamic Guest Inputs will appear here -->
					</table>
				</div>

				<!-- ... Features Table ... -->
				<table>
					<br>
					<tr>
						<th>Features</th>
						<th>Service Cost per day</th>
					</tr>
					<tr>
						<td><input type="checkbox" name="ac" value="on">AC</td>
						<td style="text-align: center;">300</td>
					</tr>
					<tr>
						<td><input type="checkbox" name="breakfast" value="on">Breakfast</td>
						<td style="text-align: center;">150</td>
					</tr>
					<tr>
						<td><input type="checkbox" name="lunch" value="on">Lunch</td>
						<td style="text-align: center;">300</td>
					</tr>
					<tr>
						<td><input type="checkbox" name="snacks" value="on">Evening Snacks</td>
						<td style="text-align: center;">120</td>
					</tr>
					<tr>
						<td><input type="checkbox" name="dinner" value="on">Dinner</td>
						<td style="text-align: center;">250</td>
					</tr>
					<tr>
						<td><input type="checkbox" name="swimming" value="on">Swimming Pool Access</td>
						<td style="text-align: center;">300</td>
					</tr>
					<tr><br></tr>
					<tr>
						<td colspan="2" style="text-align: center;"><input type="submit" value="Submit"></td>
					</tr>
				</table>
			</form>

			<script>
				function validateRoomSelection() {
					var adults = parseInt(document.getElementById('adults').value) || 0;
					var children = parseInt(document.getElementById('children').value) || 0;
					
					var qty_single = parseInt(document.getElementById('qty_single').value) || 0;
					var qty_double = parseInt(document.getElementById('qty_double').value) || 0;
					var qty_four = parseInt(document.getElementById('qty_four').value) || 0;
					
					var errorSpan = document.getElementById('room_error');
					var isValid = true;
					var msg = "";

					// Calculate Total Capacity
					var totalAdultCap = (qty_single * 1) + (qty_double * 2) + (qty_four * 4);
					var totalChildCap = (qty_single * 0) + (qty_double * 1) + (qty_four * 2);
					
					// Basic check: At least one room selected
					if (qty_single + qty_double + qty_four === 0) {
						// Don't show error yet if they are just starting to type
						return; 
					}

					if (adults > totalAdultCap) {
						msg = "Not enough adult capacity! You need space for " + adults + " adults, but selected rooms only fit " + totalAdultCap + ".";
						isValid = false;
					} else if (children > totalChildCap) {
						// Optional: Allow children to stay in adult capacity if needed, but STRICT rule says:
						msg = "Not enough child capacity! You need space for " + children + " children, but selected rooms only fit " + totalChildCap + ".";
						isValid = false;
					}

					if (!isValid) {
						errorSpan.textContent = msg;
						// document.getElementById('submit_btn').disabled = true; 
					} else {
						errorSpan.textContent = "Capacity OK!";
						errorSpan.style.color = "green";
						// document.getElementById('submit_btn').disabled = false;
					}
					
					return isValid;
				}
				
				function validateBooking() {
					var adults = parseInt(document.getElementById('adults').value) || 0;
					if(adults < 1) { alert("At least 1 adult is required."); return false; }
					
					var q1 = parseInt(document.getElementById('qty_single').value) || 0;
					var q2 = parseInt(document.getElementById('qty_double').value) || 0;
					var q3 = parseInt(document.getElementById('qty_four').value) || 0;
					
					if ((q1+q2+q3) === 0) { alert("Please select at least one room."); return false; }
					
					// Trigger validation again to be sure
					if (document.getElementById('room_error').style.color === 'red') {
						alert("Please fix room capacity issues.");
						return false;
					}
					
					return true;
				}

				function generateGuestInputs() {
					var adults = parseInt(document.getElementById('adults').value) || 0;
					var children = parseInt(document.getElementById('children').value) || 0;
					var container = document.getElementById('guest_inputs');
					container.innerHTML = "<tr><th colspan='2' style='text-align:center; color: #094198;'>Step 2: Guest Details</th></tr>";

					var totalGuests = adults + children;
					
					// Adults
					for (var i = 1; i <= adults; i++) {
						var row = `<tr><td colspan='2' style='background:#ddd;'><b>Adult ${i}</b></td></tr>
						<tr><td>Name:</td><td><input type='text' name='guest_name[]' required></td></tr>
						<tr><td>ID Type:</td><td><select name='guest_id_type[]'><option>Aadhar</option><option>Passport</option><option>Voter ID</option></select></td></tr>
						<tr><td>ID No:</td><td><input type='text' name='guest_id_no[]' required></td></tr>
						<tr><td>Gender:</td><td><select name='guest_gender[]'><option>Male</option><option>Female</option><option>Other</option></select></td></tr>
						<tr><td>Age:</td><td><input type='number' name='guest_age[]' min='10' required></td></tr>`;
						container.innerHTML += row;
					}

					// Children
					for (var j = 1; j <= children; j++) {
						var row = `<tr><td colspan='2' style='background:#ddd;'><b>Child ${j}</b></td></tr>
						<tr><td>Name:</td><td><input type='text' name='guest_name[]' required></td></tr>
						<tr><td>ID Type:</td><td><input type='text' value='N/A' name='guest_id_type[]' readonly></td></tr>
						<tr><td>ID No:</td><td><input type='text' value='N/A' name='guest_id_no[]' readonly></td></tr>
						<tr><td>Gender:</td><td><select name='guest_gender[]'><option>Male</option><option>Female</option></select></td></tr>
						<tr><td>Age:</td><td><input type='number' name='guest_age[]' max='9' required placeholder='< 10'></td></tr>`;
						container.innerHTML += row;
					}
					
					validateRoomSelection(); // Re-validate if numbers change
				}
				
				function validateBooking() {
					var adults = parseInt(document.getElementById('adults').value) || 0;
					if(adults < 1) { alert("At least 1 adult is required."); return false; }
					return true;
				}
			</script>
	</div>
</body>
</html>
