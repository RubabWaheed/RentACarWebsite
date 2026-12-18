<?php
$conn = new mysqli("localhost", "root", "", "elite_journey");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $model = $_POST['model'];
    $price = $_POST['price'];
    $transmission = $_POST['transmission'];
    $fuel = $_POST['fuel'];
    $description = $_POST['description'];

    // Handle image upload
    $targetDir = "images/uploads/";
    $image = $_FILES['image']['name'];

    if (!empty($image)) {
        $targetFilePath = $targetDir . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath);
    } else {
        $image = ""; // Optional fallback
    }

    // Save to database
    $stmt = $conn->prepare("INSERT INTO car_details (name, model, price, transmission, fuel, description, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $name, $model, $price, $transmission, $fuel, $description, $image);
    $stmt->execute();
    $stmt->close();

    echo "Car added successfully!";
}

$conn->close();
?>
