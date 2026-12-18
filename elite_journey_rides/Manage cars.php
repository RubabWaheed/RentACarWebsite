<?php
session_start();

// Optional: Admin session check
/*
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}
*/
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Cars - Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        img {
            width: 150px;
            height: auto;
        }
        .form-control, .btn {
            margin: 5px 0;
        }
        .btn-primary {
            background-color: #f1c40f;
            border: none;
            color: black;
        }
    </style>
</head>
<body class="p-4">

    <h2>Manage Cars</h2>

    <form id="carForm" enctype="multipart/form-data" class="mb-4">
        <input type="hidden" name="id" id="carId">
        <input type="text" class="form-control" name="name" placeholder="Car Name" required>
        <input type="text" class="form-control" name="model" placeholder="Model" required>
        <input type="number" class="form-control" name="price" placeholder="Price" required>
        <input type="text" class="form-control" name="transmission" placeholder="Transmission" required>
        <input type="text" class="form-control" name="fuel" placeholder="Fuel" required>
        <input type="text" class="form-control" name="description" placeholder="Description" required>
        <input type="file" class="form-control" name="image" accept="image/*" id="imageInput">
        <button type="submit" class="btn btn-success">Add / Update Car</button>
    </form>

    <table class="table table-bordered" id="carTable">
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Model</th>
                <th>Price</th>
                <th>Transmission</th>
                <th>Fuel</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

    <script>
        fetchCars();

        document.getElementById("carForm").addEventListener("submit", function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const id = formData.get('id');
            const url = id ? 'update_car.php' : 'add_car.php';

            fetch(url, {
                method: 'POST',
                body: formData
            })
            .then(res => res.text())
            .then(response => {
                alert(response);
                this.reset();
                document.getElementById('carId').value = '';
                fetchCars();
            })
            .catch(() => alert('Error saving car'));
        });

        function fetchCars() {
            fetch('get_car.php')
            .then(res => res.json())
            .then(data => {
                const tbody = document.querySelector("#carTable tbody");
                tbody.innerHTML = "";
                data.forEach(car => {
                    tbody.innerHTML += `
                        <tr>
                            <td><img src="images/${car.image}" alt="${car.name}"></td>
                            <td>${car.name}</td>
                            <td>${car.model}</td>
                            <td>${car.price}</td>
                            <td>${car.transmission}</td>
                            <td>${car.fuel}</td>
                            <td>${car.description}</td>
                            <td>
                                <button class="btn btn-primary btn-sm" onclick='editCar(${car.id})'>Edit</button>
                                <button class="btn btn-danger btn-sm" onclick="deleteCar(${car.id})">Delete</button>
                            </td>
                        </tr>
                    `;
                });
            })
            .catch(() => alert('Failed to load cars'));
        }

        function editCar(id) {
            fetch('get_car.php?id=' + id)
            .then(res => res.json())
            .then(car => {
                const form = document.getElementById('carForm');
                document.getElementById('carId').value = car.id;
                form.name.value = car.name;
                form.model.value = car.model;
                form.price.value = car.price;
                form.transmission.value = car.transmission;
                form.fuel.value = car.fuel;
                form.description.value = car.description;
                document.getElementById('imageInput').value = ''; // image won't auto-load for security
            })
            .catch(() => alert('Failed to fetch car details'));
        }

        function deleteCar(id) {
            if (!confirm("Are you sure you want to delete this car?")) return;

            const formData = new FormData();
            formData.append("id", id);

            fetch("delete_car.php", { method: "POST", body: formData })
            .then(res => res.text())
            .then(response => {
                alert(response);
                fetchCars();
            })
            .catch(() => alert('Failed to delete car'));
        }
    </script>

</body>
</html>
