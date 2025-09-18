<!-- dashboard.php -->
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
include 'db.php';

$user_id = $_SESSION['user_id'];

// Get bookings
$bookings = [];
$sql = "SELECT b.id, t.destination, t.price, b.booking_date FROM bookings b JOIN trips t ON b.trip_id = t.id WHERE b.user_id = $user_id";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}

// Get saved destinations (sample)
$saved = [];
$sql_saved = "SELECT * FROM saved_destinations WHERE user_id = $user_id";
$result_saved = $conn->query($sql_saved);
while ($row_saved = $result_saved->fetch_assoc()) {
    $saved[] = $row_saved;
}

// Handle review
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['booking_id'])) {
    $booking_id = $_POST['booking_id'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];

    $sql_review = "INSERT INTO reviews (booking_id, rating, comment) VALUES ($booking_id, $rating, '$comment')";
    if ($conn->query($sql_review) === TRUE) {
        echo "<script>alert('Review submitted!');</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hilton Hostels - Dashboard</title>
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
        .dashboard {
            max-width: 800px;
            margin: 20px auto;
        }
        .section {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        button {
            padding: 5px 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        @media (max-width: 768px) {
            .dashboard {
                margin: 10px;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>User Dashboard</h1>
    </header>
    <div class="dashboard">
        <div class="section">
            <h2>Upcoming Trips</h2>
            <table>
                <tr><th>Destination</th><th>Price</th><th>Date</th><th>Review</th></tr>
                <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><?php echo $booking['destination']; ?></td>
                        <td>$<?php echo $booking['price']; ?></td>
                        <td><?php echo $booking['booking_date']; ?></td>
                        <td>
                            <form method="POST">
                                <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                <select name="rating">
                                    <option>1</option><option>2</option><option>3</option><option>4</option><option>5</option>
                                </select>
                                <input type="text" name="comment" placeholder="Comment">
                                <button type="submit">Submit Review</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
        <div class="section">
            <h2>Saved Destinations</h2>
            <ul>
                <?php foreach ($saved as $dest): ?>
                    <li><?php echo $dest['destination']; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <p><a href="#" onclick="redirectTo('profile.php')">Edit Profile</a> | <a href="#" onclick="redirectTo('index.php')">Home</a></p>
    </div>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>