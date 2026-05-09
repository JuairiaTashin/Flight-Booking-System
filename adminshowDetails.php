<?php
    // Connect to database
    $mysqli = new mysqli("localhost", "root", "", "database");

    // Check connection
    if ($mysqli->connect_error) {
        die("Connection failed: " . $mysqli->connect_error);
    }

    // Fetch flight schedules from database
    $sql = "SELECT * FROM Flight";
    $result = $mysqli->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Flight Schedule</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f8ff; /* blue */
            color: white;
        }
        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid white;
        }
        th {
            background-color: #4169e1; /* blue */
        }
    </style>
</head>
<body>
    <h2 style="text-align: center;">Flight Schedule</h2>
    <table>
        <thead>
            <tr>
                <th>Flight Number</th>
                <th>Flight Name</th>
                <th>Seat Number</th>
                <th>Available Seat</th>
                <th>Date</th>
                <th>Price</th>
                <th>Destination</th>
                <th>Arrival Time</th>
                <th>Departure Time</th>
                <th>Airline ID</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if ($result->num_rows > 0) {
            // Output data of each row
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['Flight_number'] . "</td>";
                echo "<td>" . $row['Flight_name'] . "</td>";
                echo "<td>" . $row['Seat_number'] . "</td>";
                echo "<td>" . $row['Available_seat'] . "</td>";
                echo "<td>" . $row['Date'] . "</td>";
                echo "<td>" . $row['Price'] . "</td>";
                echo "<td>" . $row['Destination'] . "</td>";
                echo "<td>" . $row['Arrival_time'] . "</td>";
                echo "<td>" . $row['Departure_time'] . "</td>";
                echo "<td>" . $row['Airline_ID'] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='10'>0 results</td></tr>";
        }
        $mysqli->close();
        ?>
        </tbody>
    </table>
</body>
</html>
       