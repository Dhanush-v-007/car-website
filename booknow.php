<?php
// Database connection
$host = "localhost";   // your DB host
$user = "root";        // your DB username
$pass = "";            // your DB password
$dbname = "cars"; // your DB name

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Check if form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name   = $conn->real_escape_string($_POST['name']);
    $email  = $conn->real_escape_string($_POST['email']);
    $car    = $conn->real_escape_string($_POST['car']);
    $date   = $conn->real_escape_string($_POST['date']);

    $sql = "INSERT INTO bookings (name, email, car, booking_date) 
            VALUES ('$name', '$email', '$car', '$date')";

    if ($conn->query($sql) === TRUE) {
        echo "<h2 style='color:green; text-align:center;'>✅ Booking Successful!</h2>";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
