<?php
$conn = new mysqli("localhost", "root", "", "elite_journey");

$id = $_POST['id'];

// Optional: Delete image from server (recommended)
$result = $conn->query("SELECT image FROM car_details WHERE id = $id");
if ($row = $result->fetch_assoc()) {
    $imagePath = "images/uploads/" . $row['image'];
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }
}

if ($conn->query("DELETE FROM car_details WHERE id = $id")) {
    echo "Car deleted successfully.";
} else {
    echo "Failed to delete car.";
}
?>
