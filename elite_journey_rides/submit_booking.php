<?php
// DB connection
$conn = new mysqli("localhost", "root", "", "elite_journey");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone_number = $conn->real_escape_string($_POST['phone_number']);
    $car = $conn->real_escape_string($_POST['car']);
    $booking_date = $conn->real_escape_string($_POST['booking_date']);
    $days = (int)$_POST['days'];

    // Insert into database
    $sql = "INSERT INTO car_bookings (fullname, email, phone_number, car, booking_date, days)
            VALUES ('$fullname', '$email', '$phone_number', '$car', '$booking_date', $days)";

    if ($conn->query($sql) === TRUE) {
        echo "<h2 style='color: green;'>✅ Booking Confirmed!</h2>";
        echo "<p>Thank you, <strong>$fullname</strong>. Your booking for <strong>$car</strong> on <strong>$booking_date</strong> for <strong>$days</strong> day(s) has been confirmed.</p>";
    } else {
        echo "❌ Error: " . $conn->error;
    }
} else {
    echo "❌ Invalid submission.";
}

$conn->close();
?>
