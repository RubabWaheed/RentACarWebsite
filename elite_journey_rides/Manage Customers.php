<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "elite_journey";

// Connect
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Fetch all customers who also have bookings
$sql = "
  SELECT DISTINCT c.id, c.fullname, c.email, c.phone_number, c.car, c.booking_date, c.days
  FROM customers c
  INNER JOIN car_bookings cb ON cb.email = c.email
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Customers - Elite Journey Rides</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f9f9f9;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding-top: 30px;
      min-height: 100vh;
    }

    header {
      background: #333;
      color: white;
      padding: 20px;
      text-align: center;
      font-size: 24px;
      width: 100%;
    }

    h2 {
      margin-bottom: 20px;
      color: #333;
      text-align: center;
      width: 100%;
    }

    table {
      width: 95%;
      max-width: 1100px;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 3px 8px rgba(0,0,0,0.15);
      border-radius: 8px;
      overflow: hidden;
      margin-bottom: 30px;
    }

    th, td {
      padding: 12px;
      border: 1px solid #ddd;
      text-align: left;
    }

    th {
      background-color: #007BFF;
      color: white;
    }
  </style>
</head>
<body>

  <h2>Customer List</h2>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Phone Number</th>
        <th>Car</th>
        <th>Booking Date</th>
        <th>Days</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo "<tr>
            <td>" . $row['id'] . "</td>
            <td>" . htmlspecialchars($row['fullname']) . "</td>
            <td>" . htmlspecialchars($row['email']) . "</td>
            <td>" . htmlspecialchars($row['phone_number']) . "</td>
            <td>" . htmlspecialchars($row['car']) . "</td>
            <td>" . htmlspecialchars($row['booking_date']) . "</td>
            <td>" . htmlspecialchars($row['days']) . "</td>
          </tr>";
        }
      } else {
        echo "<tr><td colspan='7'>No customers found.</td></tr>";
      }
      $conn->close();
      ?>
    </tbody>
  </table>

</body>
</html>
