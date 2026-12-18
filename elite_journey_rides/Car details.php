<?php
$conn = new mysqli("localhost", "root", "", "elite_journey");
$result = $conn->query("SELECT * FROM car_details");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Car Details - Elite Journey Rides</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      height: 100vh;
    }

    header {
      position: relative;
      text-align: center;
      padding-top: 30px;
      padding-bottom: 20px;
      background: black;
      color: white;
    }

    header h1 {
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

    .car-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
      padding: 40px;
    }

    .car-card {
      background-color: white;
      border-radius: 10px;
      border: 2px solid black;
      padding: 20px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .car-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 8px;
      border: 1px solid black;
      margin-bottom: 10px;
    }

    .car-name {
      font-size: 22px;
      font-weight: bold;
      margin-bottom: 5px;
      color: #222;
      text-align: center;
    }

    .car-model,
    .car-detail,
    .car-description {
      text-align: center;
      font-size: 14px;
      color: #444;
      margin-bottom: 6px;
    }

    .car-description {
      font-size: 13px;
      color: #555;
      line-height: 1.4;
    }

    .book-btn {
      margin-top: 15px;
      padding: 10px 20px;
      background-color: #ff6600;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      transition: background 0.3s;
    }

    .book-btn:hover {
      background-color: #e65c00;
    }

    footer {
      background:black;
      color: white;
      text-align: center;
      padding: 10px;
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

  <main>
  <div class="car-grid">

<!-- Static Cars -->
<div class="car-card">
  <img src="images/WhatsApp Image 2025-06-01 at 18.33.47_23580f3e.jpg" alt="Toyota Corolla">
  <div class="car-name">Toyota Corolla</div>
  <div class="car-model">Model: 2020</div>
  <div class="car-detail">Price: $45/day</div>
  <div class="car-detail">Transmission: Automatic</div>
  <div class="car-detail">Fuel: Petrol</div>
  <div class="car-description">Reliable and comfortable sedan ideal for city and highway travel.</div>
  <button class="book-btn" onclick="goToBooking()">Book Now</button>
</div>


      
      <div class="car-card">
        <img src="images\New-Toyota-Corolla-Altis-Launcehd.jpg">
        <div class="car-name">Toyota Altis</div>
        <div class="car-model">Model: 2020</div>
        <div class="car-detail">Price: 7000/day</div>
        <div class="car-detail">Transmission: Automatic</div>
        <div class="car-detail">Fuel: Petrol</div>
        <div class="car-description">Reliable and comfortable sedan ideal for city and highway travel.</div>
        <button class="book-btn" onclick="goToBooking()">Book Now</button>
      </div>

      <div class="car-card">
        <img src="images\WhatsApp Image 2025-06-01 at 18.33.48_05b26f3f.jpg" alt="Honda Civic">
        <div class="car-name">Honda Civic</div>
        <div class="car-model">Model: 2021</div>
        <div class="car-detail">Price: 5000/day</div>
        <div class="car-detail">Transmission: Manual</div>
        <div class="car-detail">Fuel: Petrol</div>
        <div class="car-description">Sporty performance and stylish design for a dynamic drive.</div>
        <button class="book-btn" onclick="goToBooking()">Book Now</button>
      </div>

      <div class="car-card">
        <img src="images\fortuner-legender-main-kv-banner.jpg" alt="Toyota fortuner">
        <div class="car-name">Toyota Fortuner</div>
        <div class="car-model">Model: 2022</div>
        <div class="car-detail">Price: 3000/day</div>
        <div class="car-detail">Transmission: Automatic</div>
        <div class="car-detail">Fuel: Petrol</div>
        <div class="car-description">Compact and efficient for city driving and short trips.</div>
        <button class="book-btn" onclick="goToBooking()">Book Now</button>
      </div>

      <div class="car-card">
        <img src="images\download.jpeg" alt="Suzuki cultus">
        <div class="car-name">Suzuki Cultus</div>
        <div class="car-model">Model: 2021</div>
        <div class="car-detail">Price: 2000/day</div>
        <div class="car-detail">Transmission: Automatic</div>
        <div class="car-detail">Fuel: Diesel</div>
        <div class="car-description">Powerful SUV perfect for long road trips and off-road adventures.</div>
        <button class="book-btn" onclick="goToBooking()">Book Now</button>
      </div>

      <div class="car-card">
        <img src="images\images.jpeg" alt="kia sprtages">
        <div class="car-name">Kia Sportage</div>
        <div class="car-model">Model: 2024</div>
        <div class="car-detail">Price: 9000/day</div>
        <div class="car-detail">Transmission: Manual</div>
        <div class="car-detail">Fuel: Petrol</div>
        <div class="car-description">Economical hatchback for everyday commuting with great mileage.</div>
        <button class="book-btn" onclick="goToBooking()">Book Now</button>
      </div>

      <div class="car-card">
        <img src="images\WhatsApp Image 2025-06-01 at 18.55.38_d4dca5f3.jpg" alt="tucson">
        <div class="car-name"> Hyundai Tucson</div>
        <div class="car-model">Model: 2025</div>
        <div class="car-detail">Price: 8000/day</div>

        <div class="car-detail">Transmission: Automatic</div>
        <div class="car-detail">Fuel: Petrol</div>
        <div class="car-description">Spacious interior with compact exterior for family city travel.</div>
        <button class="book-btn" onclick="goToBooking()">Book Now</button>
      </div>


      <div class="car-card">
        <img src="images\Used-2022-BMW-M5-Competition-1731104154.jpg" alt="bmw m5">
        <div class="car-name">BMW M5</div>
        <div class="car-model">Model: 2021</div>
        <div class="car-detail">Price: 15000/day</div>
        <div class="car-detail">Transmission: Automatic</div>
        <div class="car-detail">Fuel: Petrol</div>
        <div class="car-description">Stylish crossover SUV with comfort and utility.</div>
        <button class="book-btn" onclick="goToBooking()">Book Now</button>
      </div>

      

      <div class="car-card">
        <img src="images\WhatsApp Image 2025-06-01 at 18.55.39_72192642.jpg" alt="audi r8">
        <div class="car-name">Audi R8 GT</div>
        <div class="car-model">Model: 2021</div>
        <div class="car-detail">Price: 18000/day</div>
        <div class="car-detail">Transmission: Automatic</div>
        <div class="car-detail">Fuel: Diesel</div>
        <div class="car-description">Modern SUV with advanced features and comfort.</div>
        <button class="book-btn" onclick="goToBooking()">Book Now</button>
      </div>

      <!-- Dynamically Fetched Cars from Database -->
      <?php while($row = $result->fetch_assoc()): ?>
        <div class="car-card">
          <img src="images/uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
          <div class="car-name"><?php echo htmlspecialchars($row['name']); ?></div>
          <div class="car-model">Model: <?php echo htmlspecialchars($row['model']); ?></div>
          <div class="car-detail">Price: <?php echo htmlspecialchars($row['price']); ?></div>
          <div class="car-detail">Transmission: <?php echo htmlspecialchars($row['transmission']); ?></div>
          <div class="car-detail">Fuel: <?php echo htmlspecialchars($row['fuel']); ?></div>
          <div class="car-description"><?php echo htmlspecialchars($row['description']); ?></div>
          <button class="book-btn" onclick="goToBooking()">Book Now</button>
        </div>
      <?php endwhile; ?>
    </div>
  </main>

  <footer>
    &copy; 2025 Elite Journey Rides Service. All rights reserved.
  </footer>

  <script>
    function goToBooking() {
      window.location.href = "Booking.php";
    }
  </script>

</body>
</html>
