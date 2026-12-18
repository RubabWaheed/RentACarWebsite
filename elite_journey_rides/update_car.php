<?php
$conn = new mysqli("localhost", "root", "", "elite_journey");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $model = $_POST['model'];
    $price = $_POST['price'];
    $transmission = $_POST['transmission'];
    $fuel = $_POST['fuel'];
    $description = $_POST['description'];

    // Check if a new image is uploaded
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "images/uploads/";
        $image = $_FILES['image']['name'];
        $targetFilePath = $targetDir . basename($image);

        // Move uploaded file
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath)) {
            $imageSql = ", image=?";
        } else {
            echo "Image upload failed.";
            exit;
        }
    } else {
        $imageSql = "";
        $image = null;
    }

    // Prepare update query
    if ($imageSql) {
        $stmt = $conn->prepare("UPDATE car_details SET name=?, model=?, price=?, transmission=?, fuel=?, description=? $imageSql WHERE id=?");
        $stmt->bind_param("sssssssi", $name, $model, $price, $transmission, $fuel, $description, $image, $id);
    } else {
        $stmt = $conn->prepare("UPDATE car_details SET name=?, model=?, price=?, transmission=?, fuel=?, description=? WHERE id=?");
        $stmt->bind_param("ssssssi", $name, $model, $price, $transmission, $fuel, $description, $id);
    }

    if ($stmt->execute()) {
        echo "Car updated successfully.";
    } else {
        echo "Update failed: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
