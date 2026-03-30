<?php
// 1. Database Connection
$conn = new mysqli("localhost", "root", "", "iwp");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Retrieve Data
$phone = $_POST["phone"];
$input_password = $_POST["password"]; // Plain text password submitted by user

// 3. Secure SELECT Statement
// NOTE: Selecting the correct column: 'password_hash'
$sql = "SELECT phone, password_hash, name, email, idproof, dob FROM user_login WHERE phone = ?";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    // Failed to prepare the statement 
    header("Location: user_not_created.php");
    exit;
}

$stmt->bind_param("s", $phone);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_row(); // $row[1] holds the stored hash

// 4. Verification and Session Handling
if ($row) {
    $stored_hash = $row[1]; // Get the stored password hash (from the 2nd column selected)

    // **REQUIRED FIX:** Use password_verify()
    if (password_verify($input_password, $stored_hash)) {
        
        // --- LOGIN SUCCESS ---
        
        // Clear the old session data
        $sql_delete = "DELETE FROM temp_session";
        $conn->query($sql_delete);
        
        // Insert new session data into temp_session (best practice to name columns)
        // $row[1] is the HASHED password
        $sql_insert = "INSERT INTO temp_session(phone, password_hash, name, email, idproof, dob) 
                       VALUES('$row[0]','$row[1]','$row[2]','$row[3]','$row[4]','$row[5]')";
        $conn->query($sql_insert);
        
        // Redirect on success
        header("Location: user_view.php");
        exit;
    }
}

// If user not found OR password verification failed
header("Location: user_not_created.php"); 
exit;

// 5. Cleanup
$stmt->close();
$conn->close();

?>
