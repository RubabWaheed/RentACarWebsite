<?php
$conn = new mysqli("localhost", "root", "", "elite_journey");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM car_details WHERE id = $id");
    echo json_encode($result->fetch_assoc());
} else {
    $result = $conn->query("SELECT * FROM car_details");
    $cars = [];
    while ($row = $result->fetch_assoc()) {
        $cars[] = $row;
    }
    echo json_encode($cars);
}
?>
