<?php
// Database connection details
$host = 'localhost';
$dbname = 'wedding_booking';
$username = 'root';
$password = '';

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['name'];
$wedding_date = $_POST['date'];
$time_slot = $_POST['time_slot'];
$pax = $_POST['pax'];

// Insert data into the bookings table
$sql = "INSERT INTO bookings (name, wedding_date, time_slot, guests) 
        VALUES ('$name', '$wedding_date', '$time_slot', $pax)";

if ($conn->query($sql) === TRUE) {
    // Redirect to Thank You page
    header('Location: thank_you.php')
;
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close connection
$conn->close();
?>
