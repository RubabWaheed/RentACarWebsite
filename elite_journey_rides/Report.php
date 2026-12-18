<?php
// report.php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "elite_journey";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Fetch booking report data
$booking_sql = "SELECT id, fullname, car, booking_date FROM customers";
$booking_result = $conn->query($booking_sql);

// Fetch earnings data: how many times each car was booked and which customers booked it
$earning_sql = "
  SELECT car, COUNT(*) AS total_bookings, GROUP_CONCAT(DISTINCT fullname SEPARATOR ', ') AS customer_names
  FROM customers
  GROUP BY car
";
$earning_result = $conn->query($earning_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Reports</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f7fa;
      padding: 20px;
    }
    .container {
      max-width: 900px;
      margin: auto;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    .tabs {
      display: flex;
      justify-content: center;
      margin-bottom: 20px;
    }
    .tab {
      padding: 10px 20px;
      cursor: pointer;
      background: #007bff;
      color: white;
      margin: 0 5px;
      border-radius: 5px 5px 0 0;
      font-weight: bold;
    }
    .tab.active {
      background: #0056b3;
    }
    table {
      width: 100%;
      background: white;
      border-collapse: collapse;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      overflow: hidden;
    }
    th, td {
      padding: 12px 15px;
      border-bottom: 1px solid #ddd;
      text-align: left;
    }
    th {
      background: #007bff;
      color: white;
    }
    tr:hover {
      background: #f1f1f1;
    }
    .report {
      display: none;
    }
    .report.active {
      display: block;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Reports</h2>

  <div class="tabs">
    <div class="tab active" onclick="showReport('booking')">Customer Reports</div>
    <div class="tab" onclick="showReport('earning')">Bookings Reports</div>
  </div>

  <!-- Booking Report -->
  <div id="booking" class="report active">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Customer Name</th>
          <th>Car</th>
          <th>Booking Date</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($booking_result->num_rows > 0) {
          $i = 1;
          while ($row = $booking_result->fetch_assoc()) {
            echo "<tr>
                    <td>{$i}</td>
                    <td>{$row['fullname']}</td>
                    <td>{$row['car']}</td>
                    <td>{$row['booking_date']}</td>
                  </tr>";
            $i++;
          }
        } else {
          echo "<tr><td colspan='4'>No booking records found.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>

  <!-- Earnings Report -->
  <div id="earning" class="report">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Car</th>
          <th>Total Bookings</th>
          <th>Customers</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($earning_result->num_rows > 0) {
          $i = 1;
          while ($row = $earning_result->fetch_assoc()) {
            echo "<tr>
                    <td>{$i}</td>
                    <td>{$row['car']}</td>
                    <td>{$row['total_bookings']}</td>
                    <td>{$row['customer_names']}</td>
                  </tr>";
            $i++;
          }
        } else {
          echo "<tr><td colspan='4'>No earnings records found.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

<script>
  function showReport(reportId) {
    document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
    event.target.classList.add('active');
    document.querySelectorAll('.report').forEach(report => report.classList.remove('active'));
    document.getElementById(reportId).classList.add('active');
  }
</script>

</body>
</html>
<?php $conn->close(); ?>
