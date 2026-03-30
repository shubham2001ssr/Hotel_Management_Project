<?php
// 1. Database Connection
$conn = new mysqli("localhost", "root", "", "iwp");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Retrieve and Prepare Data
$phone = $_POST["phone"];
$password = $_POST["password"];
$name = $_POST["name"];
$email = $_POST["email"];
$idproof = $_POST["idproof"];
$dob = $_POST["dob"];

// **SECURITY FIX:** Hash the password before storing it.
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// 3. Prepare the SQL Statement (Prevents SQL Injection)
$sql = "INSERT INTO user_login(phone, password_hash, name, email, idproof, dob) VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if ($stmt === false) {
    // Failed to prepare the statement (e.g., SQL syntax error)
    header("Location: user_not_created.php");
    exit;
}

// 4. Bind Parameters and Execute
// 'ssssss' specifies the data type for each placeholder: 6 strings
// NOTE: Ensure your 'password' column in 'user_login' is VARCHAR(255) or larger.
$stmt->bind_param("ssssss", $phone, $hashed_password, $name, $email, $idproof, $dob);

try {
    if ($stmt->execute()) {
        header("Location: user_created.php");
    } else {
        header("Location: user_not_created.php");
    }
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) { // Duplicate entry
        echo "<script>alert('User with this Phone Number already exists!'); window.location.href='user_login.php';</script>";
    } else {
        header("Location: user_not_created.php");
    }
}

// 5. Cleanup
$stmt->close();
$conn->close();

exit;
?>
