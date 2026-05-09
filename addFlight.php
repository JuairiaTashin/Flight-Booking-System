<?php
// Start the session
session_start();
include('connection/dp.php');
// Check if the user is logged in as admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Redirect to login page if not logged in
    header("Location: login.php");
    exit;
}

// Include database connection code here
$servername = "localhost";
$username = "your_username";
$password = "your_password";
$dbname = "database";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables to store form data
$flightNumber = $flightName = $seatNumber = $availableSeat = $date = $price = $destination = $arrivalTime = $departureTime = $airlineID = "";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data and sanitize
    $flightNumber = mysqli_real_escape_string($conn, $_POST['flightNumber']);
    $flightName = mysqli_real_escape_string($conn, $_POST['flightName']);
    $seatNumber = mysqli_real_escape_string($conn, $_POST['seatNumber']);
    $availableSeat = mysqli_real_escape_string($conn, $_POST['availableSeat']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $destination = mysqli_real_escape_string($conn, $_POST['destination']);
    $arrivalTime = mysqli_real_escape_string($conn, $_POST['arrivalTime']);
    $departureTime = mysqli_real_escape_string($conn, $_POST['departureTime']);
    $airlineID = mysqli_real_escape_string($conn, $_POST['airlineID']);

    // SQL query to insert flight schedule into database
    $sql = "INSERT INTO Flight (Flight_number, Flight_name, Seat_number, Available_seat, Date, Price, Destination, Arrival_time, Departure_time, Airline_ID)
            VALUES ('$flightNumber', '$flightName', '$seatNumber', '$availableSeat', '$date', '$price', '$destination', '$arrivalTime', '$departureTime', '$airlineID')";

    if ($conn->query($sql) === TRUE) {
        // Flight schedule added successfully
        echo '<script>alert("Flight schedule added successfully.");</script>';
    } else {
        // Error adding flight schedule
        echo '<script>alert("Error: ' . $conn->error . '");</script>';
    }
}

// Close database connection
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Flight Schedule</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f8ff; /* Warm mid-blue */
            color: white;
        }
        .container {
            width: 50%;
            margin: auto;
            padding: 20px;
            background-color: #4169e1; /* Warm mid-blue */
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        }
        input[type="text"], input[type="number"], select {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            border: none;
            border-radius: 5px;
        }
        input[type="submit"] {
            background-color: white;
            color: #4169e1; /* Warm mid-blue */
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        input[type="submit"]:hover {
            background-color: #f0f8ff; /* Warm mid-blue */
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Add Flight Schedule</h2>
        <form action="add_schedule.php" method="POST">
            <label for="flightNumber">Flight Number:</label>
            <input type="text" id="flightNumber" name="flightNumber" required>

            <label for="flightName">Flight Name:</label>
            <input type="text" id="flightName" name="flightName" required>

            <label for="seatNumber">Total Seat Number:</label>
            <input type="number" id="seatNumber" name="seatNumber" required>

            <label for="availableSeat">Available Seat Number:</label>
            <input type="number" id="availableSeat" name="availableSeat" required>

            <label for="date">Date:</label>
            <input type="date" id="date" name="date" required>

            <label for="price">Price:</label>
            <input type="number" id="price" name="price" required>

            <label for="destination">Destination:</label>
            <input type="text" id="destination" name="destination" required>

            <label for="arrivalTime">Arrival Time:</label>
            <input type="time" id="arrivalTime" name="arrivalTime" required>

            <label for="departureTime">Departure Time:</label>
            <input type="time" id="departureTime" name="departureTime" required>

            <label for="airlineID">Airline ID:</label>
            <input type="number" id="airlineID" name="airlineID" required>

            <input type="submit" value="Submit">
        </form>
    </div>
</body>
</html>