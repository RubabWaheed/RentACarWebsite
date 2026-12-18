<?php
// manage_booking.php
$conn = new mysqli("localhost", "root", "", "elite_journey");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM booking";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Manage Bookings</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      background: #f9f9f9;
      padding: 20px;
    }

    .container {
      max-width: 900px;
      margin: auto;
    }

    h2 {
      text-align: center;
      margin-bottom: 30px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      border-radius: 8px;
      overflow: hidden;
    }

    th, td {
      padding: 15px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th {
      background: #007bff;
      color: white;
    }

    tr:last-child td {
      border-bottom: none;
    }

    .status {
      font-weight: bold;
    }

    .status.Approved {
      color: green;
    }

    .status.Cancelled {
      color: red;
    }

    .status.Pending {
      color: orange;
    }

    .btn {
      padding: 7px 12px;
      border: none;
      color: white;
      cursor: pointer;
      border-radius: 4px;
      margin-right: 5px;
    }

    .approve {
      background-color: #28a745;
    }

    .cancel {
      background-color: #dc3545;
    }

    .pending {
      background-color: orange;
    }

    .btn:hover {
      opacity: 0.9;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Manage Bookings</h2>
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Customer Name</th>
        <th>Car</th>
        <th>Date</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody id="bookingTableBody">
      <?php if ($result->num_rows > 0): $count = 1; ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr id="row-<?php echo $row['id']; ?>">
            <td><?= $count++; ?></td>
            <td><?= htmlspecialchars($row['customer']); ?></td>
            <td><?= htmlspecialchars($row['car']); ?></td>
            <td><?= htmlspecialchars($row['date']); ?></td>
            <td class="status <?= $row['status']; ?>" id="status-<?= $row['id']; ?>"><?= $row['status']; ?></td>
            <td>
              <button class="btn approve" onclick="updateStatus(<?= $row['id']; ?>, 'Approved')">Approve</button>
              <button class="btn cancel" onclick="updateStatus(<?= $row['id']; ?>, 'Cancelled')">Cancel</button>
              <button class="btn pending" onclick="updateStatus(<?= $row['id']; ?>, 'Pending')">Pending</button>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="6">No bookings found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<script>
  function updateStatus(id, newStatus) {
    fetch('update_booking_status.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: `id=${id}&status=${newStatus}`
    })
    .then(response => response.text())
    .then(result => {
      if (result.trim() === 'success') {
        const statusTd = document.getElementById(`status-${id}`);
        statusTd.textContent = newStatus;
        statusTd.className = 'status ' + newStatus;
      } else {
        alert("Failed to update status");
      }
    });
  }
</script>

</body>
</html>
