<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Car Slideshow - Elite Journey Rides</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      height: 125vh;
      background-color: white;
      color: black;
      position: relative;
    }

    header {
      position: relative;
      text-align: center;
      padding-top: 1px;
      padding-bottom: 50px;
      background: black;
      color: white;
    }

    header h1 {
      margin-top: 30px;
      margin-bottom: 0;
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

    .slideshow {
      height: calc(120vh - 160px);
      position: relative;
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
    }


    .car-slide {
      position: absolute;
      width: 100%;
      height: 100%;
      opacity: 0;
      transform: scale(0.85);
      transition: opacity 1s ease, transform 1s ease;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }


    .car-slide.active {
      opacity: 1;
      transform: scale(1);
      z-index: 1;
    }

    .car-slide img {
      width: 800px;
      height: 450px;
      object-fit: cover;
      border-radius: 20px;
      box-shadow: 0 0 50px black; /* portal glow */
      background-color: #eee;
      transition: transform 1s ease;
      padding-top: 30px;
    }

    .car-slide::before {
  width: 1000px; /* previously 1060px */
  height: 580px; /* previously 610px */
}


    @keyframes pulse {
      0%, 100% {
        transform: scale(0.95);
        opacity: 0.7;
      }
      50% {
        transform: scale(1.05);
        opacity: 1;
      }
    }

    .car-name {
      font-size: 36px;
      font-weight: bold;
      margin-top: 20px;
    }

    .car-model {
      font-size: 24px;
      color: #555;
    }

   
    .book-now-btn {
  margin-top: 15px;
  margin-bottom: 20px;
  padding: 10px 24px;
  background-color: white;
  color: white;
  text-decoration: none;
  border-radius: 6px;
  font-weight: bold;
  transition: background-color 0.3s ease;
}

footer {
  background-color: black;
  color: white;
  text-align: center;
  padding: 25px 0;
  margin-top: 60px;
  font-size: 16px;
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

  <div class="slideshow" id="slideshow">
    <!-- Slides will be created via JavaScript -->
  </div>

 

  <script>
  const cars = [
    { name: "Honda Civic", model: "2021", image: "images/2023-Honda-Civic-Type-R-debut-21-1200x628-1.jpg" },
    { name: "Toyota Altis", model: "2020", image: "images/New-Toyota-Corolla-Altis-Launcehd.jpg" },
    { name: "Toyota Fortuner", model: "2022", image: "images/fortuner-legender-main-kv-banner.jpg" },
    { name: "Suzuki Cultus", model: "2021", image: "images/0-2371_suzuki-cultus-cultus-price-in-pakistan-2017.png" },
    { name: "Kia Sportage", model: "2022", image: "images/WhatsApp Image 2025-06-01 at 18.36.47_7133940a.jpg" },
    { name: "BMW M5", model: "2021", image: "images/Used-2022-BMW-M5-Competition-1731104154.jpg" },
    { name: "Audi R8 GT", model: "2021", image: "images/WhatsApp Image 2025-06-01 at 18.55.39_72192642.jpg" },
    { name: "Toyota Corolla", model: "2022", image: "images/WhatsApp Image 2025-06-01 at 18.33.47_23580f3e.jpg" }
  ];

  const slideshow = document.getElementById("slideshow");

  // Create slides
  cars.forEach((car) => {
    const slide = document.createElement("div");
    slide.className = "car-slide";
    slide.innerHTML = `
      <img src="${car.image}" alt="${car.name}">
      <div class="car-name">${car.name}</div>
      <div class="car-model">Model: ${car.model}</div>
      <a href="Booking.php" class="book-now-btn">Book Now</a>
    `;
    slideshow.appendChild(slide);
  });

  const slides = document.querySelectorAll(".car-slide");
  let currentSlide = 0;

  function showSlide(index) {
    slides.forEach((slide, i) => {
      slide.classList.remove("active");
      if (i === index) {
        slide.classList.add("active");
      }
    });
  }

  showSlide(currentSlide);

  setInterval(() => {
    currentSlide = (currentSlide + 1) % slides.length;
    showSlide(currentSlide);
  }, 2500);
</script>

<footer>
  &copy; 2025 Elite Journey Rides. All rights reserved.
</footer>

</body>
</html>
