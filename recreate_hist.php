<?php
$conn = new mysqli('localhost', 'root', '', 'iwp');
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// 1. Re-Create 'booked_hist' table
$sql_hist = "CREATE TABLE IF NOT EXISTS `booked_hist` (
  `phone` varchar(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `idproof` varchar(50) NOT NULL,
  `room_type` varchar(50) NOT NULL,
  `checkin` date NOT NULL,
  `checkout` date NOT NULL,
  `days` int(11) NOT NULL,
  `ac` varchar(5) NOT NULL,
  `breakfast` varchar(5) NOT NULL,
  `lunch` varchar(5) NOT NULL,
  `snacks` varchar(5) NOT NULL,
  `dinner` varchar(5) NOT NULL,
  `swimming` varchar(5) NOT NULL,
  `status` varchar(20) NOT NULL,
  `price` int(11) NOT NULL,
  `book_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;";

if ($conn->query($sql_hist) === TRUE) {
    echo "Table 'booked_hist' created/verified successfully\n";
} else {
    echo "Error creating table booked_hist: " . $conn->error . "\n";
}

$conn->close();
?>
