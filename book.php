<!-- book.php -->
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
include 'db.php';

$trip_id = $_GET['trip_id'] ?? 0;
$user_id = $_SESSION['user_id'];

if ($trip_id > 0) {
    $sql = "INSERT INTO bookings (user_id, trip_id) VALUES ($user_id, $trip_id)";
    if ($conn->query($sql) === TRUE) {
        // Simulate email
        echo "<script>alert('Booking confirmed! Email sent.');</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}

$sql_trip = "SELECT * FROM trips WHERE id=$trip_id";
$trip = $conn->query($sql_trip)->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hilton Hostels - Book Trip</title>
    <style>
        /* Beautiful, real-looking CSS */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f7fa;
            color: #333;
        }
        header {
            background: linear-gradient(to right, #007bff, #00c6ff);
            color: white;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .booking-details {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        button {
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background: #0056b3;
        }
        @media (max-width: 768px) {
            .booking-details {
                margin: 20px;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Book Trip</h1>
    </header>
    <div class="booking-details">
        <?php if ($trip): ?>
            <h2><?php echo $trip['destination']; ?></h2>
            <p>Price: $<?php echo $trip['price']; ?></p>
            <p>Duration: <?php echo $trip['duration']; ?> days</p>
            <p>Type: <?php echo $trip['type']; ?></p>
            <p><?php echo $trip['description']; ?></p>
            <form method="GET">
                <input type="hidden" name="trip_id" value="<?php echo $trip['id']; ?>">
                <button type="submit">Confirm Booking</button>
            </form>
        <?php else: ?>
            <p>Invalid trip.</p>
        <?php endif; ?>
        <p><a href="#" onclick="redirectTo('search.php')">Back to Search</a></p>
    </div>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>