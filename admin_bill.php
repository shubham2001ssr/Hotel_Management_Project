<!DOCTYPE html>
<html>
<head>
    <title>Invoice - The Shubh Palace</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; padding: 20px; background: #eee; }
        .invoice-box {
            max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, .15); background: white;
        }
        .invoice-box table { width: 100%; line-height: inherit; text-align: left; }
        .invoice-box table td { padding: 5px; vertical-align: top; }
        .invoice-box table tr td:nth-child(2) { text-align: right; }
        .top-title { font-size: 45px; line-height: 45px; color: #333; }
        .information { margin-bottom: 20px; }
        .heading { background: #eee; border-bottom: 1px solid #ddd; font-weight: bold; }
        .item { border-bottom: 1px solid #eee; }
        .total { border-top: 2px solid #eee; font-weight: bold; }
        @media print {
            .no-print { display: none; }
            body { background: white; }
            .invoice-box { box-shadow: none; border: 0; }
        }
        .btn {
            background-color: #4CAF50; color: white; padding: 10px 20px; text-decoration: none;
            border-radius: 5px; display: inline-block; margin: 5px; cursor: pointer; border: none; font-size: 16px;
        }
        .btn-whatsapp { background-color: #25D366; }
        .btn-print { background-color: #008CBA; }
        .btn-email { background-color: #f44336; }
    </style>
</head>
<body>

<?php
$conn = new mysqli("localhost","root","", "iwp");
if($conn->connect_error) { die("Connection failed: ".$conn->connect_error); }

$bid = $_GET['bid'];
$sql = "SELECT * FROM confirmed_booking WHERE book_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $bid);
$stmt->execute();
$result = $stmt->get_result();
$bookings = [];
$total_price = 0;
while($row = $result->fetch_assoc()) {
	$bookings[] = $row;
	$total_price += $row['price'];
}

// Fallback: Check booked_hist if confirmed_booking is empty
if(empty($bookings)) {
    $sql_hist = "SELECT * FROM booked_hist WHERE book_id = ?";
    $stmt_hist = $conn->prepare($sql_hist);
    $stmt_hist->bind_param("s", $bid);
    $stmt_hist->execute();
    $result_hist = $stmt_hist->get_result();
    while($row_hist = $result_hist->fetch_assoc()) {
        $bookings[] = $row_hist;
        $total_price += $row_hist['price'];
    }
}

if(empty($bookings)) {
    die("Booking not found in Active or Past records.");
}

$first_booking = $bookings[0];
$phone = $first_booking['phone'];
$name = $first_booking['name'];
$checkin = $first_booking['checkin'];
$checkout = $first_booking['checkout'];
$days = $first_booking['days'];

// Find email from user_login table
// 1. Try by Phone
$sql_user = "SELECT email FROM user_login WHERE phone = ?";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("s", $phone);
$stmt_user->execute();
$res_user = $stmt_user->get_result();
$row_user = $res_user->fetch_assoc();
$email = $row_user ? $row_user['email'] : '';

// 2. If not found by phone, try by ID Proof (Fallback)
if (empty($email)) {
    $id_proof = $first_booking['idproof'];
    $sql_user2 = "SELECT email FROM user_login WHERE idproof = ?";
    $stmt_user2 = $conn->prepare($sql_user2);
    $stmt_user2->bind_param("s", $id_proof);
    $stmt_user2->execute();
    $res_user2 = $stmt_user2->get_result();
    $row_user2 = $res_user2->fetch_assoc();
    $email = $row_user2 ? $row_user2['email'] : 'Not Available';
}

$invoice_msg = "*INVOICE DETAILS* - The Shubh Palace\n" .
                "Invoice #: $bid\n" .
                "Guest: $name\n" .
                "Check-in: $checkin\n" .
                "Check-out: $checkout\n" .
                "Total Amount: ₹$total_price\n\n" .
                "Thank you for your stay!\n" .
                "(Please find the official PDF invoice attached in this chat)";

$whatsapp_url = "https://wa.me/$phone?text=" . urlencode($invoice_msg);
$mailto_url = "mailto:$email?subject=Invoice - The Shubh Palace&body=" . rawurlencode($invoice_msg);
?>

<script>
function shareOnWhatsApp() {
    // 1. Instructions
    const msg = "⚠️ IMPORTANT: WhatsApp Web cannot auto-attach files.\n\n" +
                "1. First, click 'Step 1: Download/Print PDF' to save the bill.\n" +
                "2. Then, in the WhatsApp window that opens, click the 'Attach' (Paperclip) icon to send the saved PDF.";
    
    alert(msg);
    
    // 2. Open WhatsApp
    window.open("<?php echo $whatsapp_url; ?>", "_blank");
}
</script>

<div class="no-print" style="text-align: center; margin-bottom: 20px;">
    <!-- Step 1 -->
    <button class="btn btn-print" onclick="window.print()">Step 1: Download/Print PDF</button>
    
    <!-- Step 2 -->
    <button onclick="shareOnWhatsApp()" class="btn btn-whatsapp">Step 2: Share on WhatsApp</button>
    
    <a href="<?php echo $mailto_url; ?>" class="btn btn-email">Send Email</a>
    <a href="confirmed_bookings.php" class="btn" style="background-color: #555;">Back</a>
</div>

<div class="invoice-box">
    <table cellpadding="0" cellspacing="0">
        <tr class="top">
            <td colspan="2">
                <table>
                    <tr>
                        <td class="top-title">
                            The Shubh Palace
                        </td>
                        <td>
                            Invoice #: <?php echo $bid; ?><br>
                            Created: <?php echo date("F j, Y"); ?><br>
                            <small>Check-in: 12 PM | Check-out: 11 AM</small>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <tr class="information">
            <td colspan="2">
                <table>
                    <tr>
                        <td>
                            Baithnathpur, Deoghar<br>
                            Jharkhand, India<br>
                            Mobile: 8877403759
                        </td>
                        <td>
                            Guest Name: <?php echo $name; ?><br>
                            Phone: <?php echo $phone; ?><br>
                            Email: <?php echo $email; ?>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <tr class="heading">
            <td>Description</td>
            <td>Price</td>
        </tr>
        
		<?php foreach($bookings as $booking): ?>
        <tr class="item">
            <td>Room Type: <?php echo $booking['room_type']; ?></td>
            <td>₹<?php echo $booking['price']; ?></td>
        </tr>
		<?php endforeach; ?>
        
        <tr class="item">
            <td>Check-In</td>
            <td><?php echo $checkin; ?></td>
        </tr>
        
        <tr class="item">
            <td>Check-Out</td>
            <td><?php echo $checkout; ?></td>
        </tr>
        
        <tr class="item last">
            <td>Duration</td>
            <td><?php echo $days; ?> Days</td>
        </tr>
        
        <tr class="total">
            <td></td>
            <td>Total: ₹<?php echo $total_price; ?></td>
        </tr>
    </table>
    <br>
    <center><b>Thank you for choosing The Shubh Palace!</b></center>
</div>

</body>
</html>
