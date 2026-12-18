<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Car Booking - Car Rental</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      
      color: white;
      min-height: 100vh;
      position: relative;
    }

    header {
      text-align: center;
      padding-top: 1px;
      padding-bottom: 20px;
      background: black;
    }

    header h1 {
      margin-top: 30px;
      font-size: 48px;
    }

    header nav {
      margin-top: 30px;
      display: flex;
      justify-content: center;
      gap: 20px;
    }

    header nav a {
      color: white;
      text-decoration: none;
      padding: 8px 16px;
      background-color: #ff6600;
      border-radius: 5px;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }

    header nav a:hover {
      background-color: #e65500;
    }

    .booking-form {
      max-width: 600px;
      margin: 40px auto;
      padding-top: 10px;
      background-color: rgba(255, 255, 255, 0.92);
      padding: 25px;
      border-radius: 10px;
      color: #000;
      box-shadow: 0 0 15px rgba(0,0,0,0.4);
    }

    .booking-form h2 {
      text-align: center;
      margin-bottom: 15px;
      font-size: 26px;
    }

    .booking-form label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
    }

    .booking-form input,
    .booking-form select {
      width: 100%;
      padding: 10px;
      margin-bottom: 14px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 15px;
    }

    .booking-form button {
      width: 100%;
      background-color: #ff6600;
      color: white;
      padding: 12px;
      font-size: 17px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    .booking-form button:hover {
      background-color: #e65500;
    }

    footer {
      background: black;
      color: white;
      text-align: center;
      padding: 12px;
      font-size: 14px;
      border-top: 1px solid #444;
      margin-top: 30px;
    }
  </style>
</head>
<body>

  <header>
    <h1>Elite Journey Rides</h1>
    <nav>
      <a href="Homepage.php">Home Page</a>
      <a href="Car listing.php">Listing</a>
      <a href="Car details.php">Detail</a>
      <a href="Booking.php">Booking</a>
      <a href="Payment.php">Payment</a>
      <a href="Dashboard.php">Admin</a>
    </nav>
  </header>


  <?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $fullname = $_POST['fullname'];
  $email = $_POST['email'];
  $phone_number = $_POST['phone_number'] ?? $_POST['Phone Number'];
  $car = $_POST['car'];
  $booking_date = $_POST['date'];
  $days = $_POST['days'];
  $booking_time = date("Y-m-d H:i:s"); // current timestamp

  $conn = new mysqli("localhost", "root", "", "elite_journey");

  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  // Insert into car_bookings
$insertBooking = "INSERT INTO car_bookings (fullname, email, phone_number, car, booking_date, days, booking_time)
VALUES ('$fullname', '$email', '$phone_number', '$car', '$booking_date', '$days', NOW())";
mysqli_query($conn, $insertBooking);

// Also insert into customers
$insertCustomer = "INSERT INTO customers (fullname, email, phone_number, car, booking_date, days)
VALUES ('$fullname', '$email', '$phone_number', '$car', '$booking_date', '$days')";
mysqli_query($conn, $insertCustomer);


  if ($stmt1->execute() && $stmt2->execute()) {
    echo "<script>alert('Booking submitted successfully and saved in both tables!');</script>";
  } else {
    echo "<script>alert('Error saving data: " . $stmt1->error . " / " . $stmt2->error . "');</script>";
  }

  $stmt1->close();
  $stmt2->close();
  $conn->close();
}
?>



  <!-- Booking Form Over Background -->
  <div class="booking-form">
    <h2>Book Your Car</h2>
    <form action="#" method="post">
      <label for="fullname">Full Name</label>
      <input type="text" id="fullname" name="fullname" required>

      <label for="email">Email</label>
      <input type="email" id="email" name="email" required>

      <label for="phone number">Phone Number</label>
      <input type="number" id="number" name="phone_number" required>


      <label for="car">Select a Car</label>
      <select id="car" name="car" required>
        <option value="">-- Select a Car --</option>
        <option value="Toyota Corolla">Toyota Corolla</option>
        <option value="Honda Civic">Honda Civic</option>
        <option value="Toyota Altis">Toyota Altis</option>
        <option value="Toyota Fortuner">Toyota Fortuner</option>
        <option value="Kia Sportage">Kia Sportage</option>
        <option value="Suzuki Cultus">Suzuki Cultus</option>
        <option value="Hyundai Tucson">Hyundai Tucson</option>
        <option value="BMW M5">BMW M5</option>
        <option value="Audi R8 GT">Audi R8 GT</option>
        <option value="Ford F-150 Raptor">Ford F-150 Raptor</option>
        
      </select>

      <label for="date">Booking Date</label>
      <input type="date" id="date" name="date" required>

      <label for="days">Number of Days</label>
      <input type="number" id="days" name="days" min="1" required>

      <button type="submit">Confirm Booking</button>
    </form>
  </div>

  <footer>
    &copy; 2025 Elite Journey Rides Service. All rights reserved.
  </footer>

</body>
</html>
