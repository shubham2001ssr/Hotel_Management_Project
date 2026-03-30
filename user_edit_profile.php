<!DOCTYPE html>
<html>
<head>
	<title>Edit Profile</title>
</head>
<style>
	body { margin: 0; background: #f2f2f2; }
	.container {
		width: 50%; margin: auto; padding: 20px; background: white;
		border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); margin-top: 50px;
	}
	input {
		width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;
	}
	button {
		background-color: #094198; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 18px;
	}
	button:hover { background-color: #e6b800; }
	.back-link { display: block; text-align: center; margin-top: 10px; text-decoration: none; color: #333; }
</style>
<body>

<?php
	$conn = new mysqli("localhost","root","", "iwp");
	if($conn->connect_error) { die("Connection failed: ".$conn->connect_error); }
	
	// Get current user from temp_session
	$sql = "SELECT * from temp_session";
	$result=mysqli_query($conn, $sql);
	$row=mysqli_fetch_row($result);
	
	if(!$row) {
		die("Please login first.");
	}
	
	$phone = $row[0];
	$current_name = $row[2];
	$current_email = $row[3];
	$current_idproof = $row[4];
	$current_dob = $row[5];

	if ($_SERVER["REQUEST_METHOD"] == "POST") {
		$new_name = $_POST['name'];
		$new_email = $_POST['email'];
		$new_idproof = $_POST['idproof'];
		$new_dob = $_POST['dob'];
		
		// Update user_login table
		$update_sql = "UPDATE user_login SET name=?, email=?, idproof=?, dob=? WHERE phone=?";
		$stmt = $conn->prepare($update_sql);
		$stmt->bind_param("sssss", $new_name, $new_email, $new_idproof, $new_dob, $phone);
		
		if($stmt->execute()) {
			// Update temp_session as well to reflect changes immediately
			$update_session = "UPDATE temp_session SET name='$new_name', email='$new_email', idproof='$new_idproof', dob='$new_dob' WHERE phone='$phone'";
			$conn->query($update_session);
			
			echo "<script>alert('Profile Updated Successfully!'); window.location.href='user_view.php';</script>";
		} else {
			echo "<script>alert('Error updating profile.');</script>";
		}
	}
?>

<div class="container">
	<h2 style="text-align: center; color: #094198;">Edit Profile</h2>
	<form method="post">
		<label>Phone Number (Cannot be changed):</label>
		<input type="text" value="<?php echo $phone; ?>" disabled style="background: #e9e9e9;">
		
		<label>Name:</label>
		<input type="text" name="name" value="<?php echo $current_name; ?>" required>
		
		<label>Email:</label>
		<input type="email" name="email" value="<?php echo $current_email; ?>" required>
		
		<label>ID Proof:</label>
		<input type="text" name="idproof" value="<?php echo $current_idproof; ?>" required>
		
		<label>Date of Birth:</label>
		<input type="date" name="dob" value="<?php echo $current_dob; ?>" required>
		
		<button type="submit">Update Profile</button>
	</form>
	<a href="user_view.php" class="back-link">Back to Dashboard</a>
</div>

</body>
</html>
