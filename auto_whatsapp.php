<!DOCTYPE html>
<html>
<head>
    <title>Sending Confirmation...</title>
    <style>
        body { font-family: sans-serif; text-align: center; padding-top: 50px; background: #f2f2f2; }
        .card { background: white; padding: 20px; border-radius: 10px; display: inline-block; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h1 { color: #4CAF50; }
        p { font-size: 18px; }
    </style>
</head>
<body>

<?php
$conn = new mysqli("localhost","root","", "iwp");
if($conn->connect_error) { die("Connection failed: ".$conn->connect_error); }

$bid = $_GET['book_id'];

// Fetch booking details from confirmed_booking (since it was just moved there)
$sql = "SELECT * FROM confirmed_booking WHERE book_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $bid);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if(!$row) {
    echo "<h1>Error</h1><p>Booking details not found.</p>";
    echo "<script>setTimeout(function(){ window.location.href='confirmed_bookings.php'; }, 3000);</script>";
    exit;
}

$phone = $row['phone'];
$name = $row['name'];
$room_type = $row['room_type'];
$checkin = $row['checkin'];
$checkout = $row['checkout'];
$price = $row['price'];

// Construct the Message
$msg = "🧾 *INVOICE & CONFIRMATION* 🧾\n\n" .
       "Dear *$name*,\n" .
       "Thank you for choosing *The Shubh Palace*!\n\n" .
       "📌 *Booking Details:*\n" .
       "🆔 ID: $bid\n" .
       "🏠 Room: $room_type\n" .
       "📅 Check-in: $checkin\n" .
       "📅 Check-out: $checkout\n\n" .
       "💰 *Total Paid: ₹$price*\n\n" .
       "📍 Location: Baithnathpur, Deoghar\n" .
       "📞 Contact: 8877403759\n\n" .
       "We wish you a pleasant stay!";

$whatsapp_url = "https://wa.me/$phone?text=" . urlencode($msg);

?>

<div class="card">
    <h1>✅ Booking Confirmed!</h1>
    
    <p>We are opening WhatsApp to send the invoice to <b><?php echo $name; ?></b>.</p>
    <p style="font-size: 14px; color: #555;">(If nothing happens, popups might be blocked)</p>
    
    <!-- Big Manual Button -->
    <a href="<?php echo $whatsapp_url; ?>" target="_blank" style="background-color: #25D366; color: white; padding: 15px 30px; text-decoration: none; font-size: 20px; border-radius: 5px; display: inline-block; margin: 20px 0;">
        📤 Click to Send WhatsApp
    </a>
    
    <br><br>
    <a href="confirmed_bookings.php" style="color: #333;">Return to Dashboard</a>
</div>

<script>
    // 1. Try to Auto-Open WhatsApp
    var win = window.open("<?php echo $whatsapp_url; ?>", "_blank");
    
    // 2. Redirect Admin back to Dashboard after a delay
    // We increase delay to 5 seconds to give them time to click if needed
    setTimeout(function() {
        // Only redirect if they haven't interacted? 
        // We'll just provide the link above and auto-redirect if possible.
        // window.location.href = "confirmed_bookings.php";
    }, 5000);
</script>

</body>
</html>
