<?php
// Connect to MySQL database
$conn = new mysqli("localhost", "root", "", "elite_journey");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch customer reviews from 'contact_messages' table
$sql = "SELECT name, message FROM contact_messages ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Customer Reviews - Elite Journey Rides</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #ffffff;
      color: #111;
    }

    .reviews-section {
      padding: 40px 20px;
      text-align: center;
      background-color: #fff;
    }

    .reviews-section h2 {
      font-size: 36px;
      color: #000;
      margin-bottom: 30px;
      border-bottom: 4px solid #e65500;
      display: inline-block;
      padding-bottom: 10px;
    }

    .review-boxes {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 25px;
      margin-top: 20px;
    }

    .review-box {
      background-color: #000;
      color: #fff;
      border-left: 8px solid #e65500;
      padding: 20px;
      width: 80%;
      max-width: 600px;
      text-align: left;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      border-radius: 8px;
    }

    .review-msg {
      font-size: 18px;
      margin-bottom: 10px;
    }

    .reviewer {
      font-size: 16px;
      font-weight: bold;
      color:rgb(255, 125, 50);
    }

    .back-btn {
      display: inline-block;
      margin-top: 40px;
      padding: 12px 24px;
      background-color: #e65500;
      color: white;
      font-weight: bold;
      text-decoration: none;
      border-radius: 8px;
      transition: background-color 0.3s;
    }

    .back-btn:hover {
      background-color:rgb(185, 58, 3);
    }

    .site-footer {
      background-color: #111;
      color: #fff;
      padding: 15px;
      text-align: center;
      font-size: 14px;
      margin-top: 60px;
    }
  </style>
</head>
<body>

  <section class="reviews-section">
    <h2>Customer Reviews</h2>

    <div class="review-boxes">
      <!-- Dynamic Reviews from Database -->
      <?php
      if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              $name = htmlspecialchars($row['name']);
              $message = htmlspecialchars($row['message']);
              echo "
              <div class='review-box'>
                  <p class='review-msg'>\"$message\"</p>
                  <span class='reviewer'>– $name</span>
              </div>";
          }
      } else {
          echo "<p>No reviews yet. Be the first to share your experience!</p>";
      }
      ?>
    </div>

    <a href="homepage.php" class="back-btn"><i class="bi bi-arrow-left-circle"></i> Back to Homepage</a>
  </section>

  <footer class="site-footer">
    <p>&copy; 2025 Elite Journey Rides. All rights reserved.</p>
  </footer>

</body>
</html>
