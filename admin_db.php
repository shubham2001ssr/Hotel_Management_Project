<html>
<body><?php
	$conn = new mysqli("localhost","root","", "iwp");
	if($conn->connect_error)
	{
		die("Connection failed: ".$conn->connect_error);
	}
	$user = $_POST["adminid"];
	$pwd = $_POST["password"];
	
	$sql = "SELECT adminid, password FROM admin WHERE adminid = ? AND password = ?";
	$stmt = $conn->prepare($sql);
	$stmt->bind_param("ss", $user, $pwd);
	$stmt->execute();
	$result = $stmt->get_result();

	if ($result->num_rows > 0) {
		header("Location: admin_view.php");
	} else {
		echo "<script>alert('Incorrect Credentials. Please Try Again.'); window.location.href='admin_login.php';</script>";
	}
	
	$stmt->close();
	$conn->close();
?>
</body>
</html>
