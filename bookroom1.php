<html>
	<?php
		$conn = new mysqli("localhost","root","", "iwp");
	if($conn->connect_error)
	{
		die("Connection failed: ".$conn->connect_error);
	}
	$checkin = $_POST["checkin"];
	$checkout = $_POST["checkout"];
	$ac = isset($_POST["ac"]) ? "true":"false";
	$breakfast = isset($_POST["breakfast"]) ? "true":"false";
	$lunch = isset($_POST["lunch"]) ? "true":"false";
	$snacks = isset($_POST["snacks"]) ? "true":"false";
	$dinner = isset($_POST["dinner"]) ? "true":"false";
	$swimming = isset($_POST["swimming"]) ? "true":"false";
	
	// Calculate Days
	$in = strtotime($checkin);
	$out = strtotime($checkout);
	$diff = abs($out - $in); 
	$years = floor($diff / (365*60*60*24));  
	$months = floor(($diff - $years * 365*60*60*24)/(30*60*60*24));
	$days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
	
	// Get User Details
	$sql = "SELECT * FROM temp_session";
	$result=mysqli_query($conn,$sql);
	$row=mysqli_fetch_row($result);
	
	if(!$row) {
		die("Session expired. Please login again.");
	}
	
	$phone = $row[0];
	$name = $row[2];
	$id = $row[4];
	$status = "Waiting";
	
	$sqlt = "SELECT * from book_id";
	$result=mysqli_query($conn,$sqlt);
	$row=mysqli_fetch_row($result);
	$t = $row[0];

	// Get Quantities
	$qty_single = (int)$_POST['qty_single'];
	$qty_double = (int)$_POST['qty_double'];
	$qty_four = (int)$_POST['qty_four'];
	
	// Server-side Occupancy Validation
	$adults = (int)$_POST['adults'];
	$children = (int)$_POST['children'];
	
	$totalAdultCap = ($qty_single * 1) + ($qty_double * 2) + ($qty_four * 4);
	$totalChildCap = ($qty_single * 0) + ($qty_double * 1) + ($qty_four * 2);

	$isValid = true;
	if ($adults > $totalAdultCap) $isValid = false;
	
	// Optional: Strict child checking (or allow children in adult spots if logic permits, sticking to plan: Strict)
	if ($children > $totalChildCap) $isValid = false; 

	if (($qty_single + $qty_double + $qty_four) == 0) {
		echo "<script>alert('Please select at least one room.'); window.location.href='bookroom.php';</script>";
		exit;
	}

	if (!$isValid) {
		echo "<script>alert('Invalid Room Selection. Insufficient capacity for guests.'); window.location.href='bookroom.php';</script>";
		exit;
	}

	// Helper to insert room
	function insert_room($conn, $phone, $name, $id, $room_type, $base_price, $days, $checkin, $checkout, $ac, $breakfast, $lunch, $snacks, $dinner, $swimming, $status, $t) {
		
		// Recalculate per-room price with addons
		$additional = 0;
		if($ac == "true") $additional += 300;
		if($breakfast == "true") $additional += 150;
		if($lunch == "true") $additional += 300;
		if($snacks == "true") $additional += 120;
		if($dinner == "true") $additional += 250;
		if($swimming == "true") $additional += 300;
		
		$final_price = ($base_price * $days) + ($days * $additional);
		
		$sql = "INSERT INTO user_room_book VALUES ('$phone', '$name', '$id', '$room_type', '$checkin', '$checkout', '$days', '$ac', '$breakfast', '$lunch', '$snacks', '$dinner', '$swimming', '$status', '$final_price', '$t')";
		mysqli_query($conn, $sql);
	}

	// Insert Single Rooms
	for($i=0; $i<$qty_single; $i++) {
		insert_room($conn, $phone, $name, $id, "Single bed", 1000, $days, $checkin, $checkout, $ac, $breakfast, $lunch, $snacks, $dinner, $swimming, $status, $t);
	}
	// Insert Double Rooms
	for($i=0; $i<$qty_double; $i++) {
		insert_room($conn, $phone, $name, $id, "Double bed", 1800, $days, $checkin, $checkout, $ac, $breakfast, $lunch, $snacks, $dinner, $swimming, $status, $t);
	}
	// Insert Four Rooms
	for($i=0; $i<$qty_four; $i++) {
		insert_room($conn, $phone, $name, $id, "Four bed", 3000, $days, $checkin, $checkout, $ac, $breakfast, $lunch, $snacks, $dinner, $swimming, $status, $t);
	}
	
	// Insert Guest Details
	if(isset($_POST['guest_name'])) {
		$g_names = $_POST['guest_name'];
		$g_id_types = $_POST['guest_id_type'];
		$g_id_nos = $_POST['guest_id_no'];
		$g_genders = $_POST['guest_gender'];
		$g_ages = $_POST['guest_age'];
		
		for($i = 0; $i < count($g_names); $i++) {
			$gn = mysqli_real_escape_string($conn, $g_names[$i]);
			$git = mysqli_real_escape_string($conn, $g_id_types[$i]);
			$gin = mysqli_real_escape_string($conn, $g_id_nos[$i]);
			$gg = mysqli_real_escape_string($conn, $g_genders[$i]);
			$ga = (int)$g_ages[$i];
			
			$sql_guest = "INSERT INTO guest_details (book_id, name, id_type, id_number, gender, age) VALUES ('$t', '$gn', '$git', '$gin', '$gg', '$ga')";
			mysqli_query($conn, $sql_guest);
		}
	}

	$t = $t + 1;
	$sqlt = "DELETE from book_id";
	mysqli_query($conn,$sqlt);
	$sqlt = "INSERT INTO book_id VALUES ('$t')";
	mysqli_query($conn,$sqlt);
	header("Location: bookroom2.php");
	?>
</html>
