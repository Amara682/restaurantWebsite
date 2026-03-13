<?php
// -------------------------
// DATABASE CONNECTION
// -------------------------
$host = "localhost";      // Usually localhost
$user = "root";           // Your MySQL username
$password = "";           // Your MySQL password
$dbname = "nawaabs";      // Your database name

$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// -------------------------
// GET FORM DATA
// -------------------------
$name = $conn->real_escape_string($_POST['name']);
$email = $conn->real_escape_string($_POST['email']);
$datetime = $conn->real_escape_string($_POST['datetime']);
$people = $conn->real_escape_string($_POST['people']);
$preference = $conn->real_escape_string($_POST['preference']);

// -------------------------
// INSERT INTO DATABASE
// -------------------------
$sql = "INSERT INTO reservations (name, email, datetime, people, preference)
        VALUES ('$name', '$email', '$datetime', '$people', '$preference')";

if ($conn->query($sql) === TRUE) {
    // Success
    echo "<script>
            alert('Booking Successful!');
            window.location='booking.html';
          </script>";
} else {
    // Error
    echo "Error: " . $conn->error;
}

// Close connection
$conn->close();
?>
