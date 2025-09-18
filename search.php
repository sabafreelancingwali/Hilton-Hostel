<!-- search.php -->
<?php
session_start();
include 'db.php';

// Sample trips if not exist
$sql_check = "SELECT COUNT(*) AS count FROM trips";
$result_check = $conn->query($sql_check);
$row_check = $result_check->fetch_assoc();
if ($row_check['count'] == 0) {
    $sql_insert = "INSERT INTO trips (destination, price, duration, type, description) VALUES 
    ('Paris', 500, 7, 'City', 'Explore the Eiffel Tower'),
    ('Tokyo', 800, 10, 'Adventure', 'Visit temples and modern sites'),
    ('Bali', 600, 5, 'Beach', 'Relax on beautiful beaches');";
    $conn->query($sql_insert);
}

$trips = [];
$where = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $destination = $_POST['destination'] ?? '';
    $price_max = $_POST['price_max'] ?? 10000;
    $duration = $_POST['duration'] ?? '';
    $type = $_POST['type'] ?? '';

    $where = "WHERE 1=1";
    if ($destination) $where .= " AND destination LIKE '%$destination%'";
    if ($price_max) $where .= " AND price <= $price_max";
    if ($duration) $where .= " AND duration = $duration";
    if ($type) $where .= " AND type = '$type'";
}

$sql = "SELECT * FROM trips $where";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $trips[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hilton Hostels - Search Trips</title>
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
        .search-form {
            max-width: 600px;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 10px;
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
        .trips {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }
        .trip-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin: 15px;
            width: 300px;
            padding: 10px;
        }
        .trip-card button {
            width: auto;
            padding: 5px 10px;
        }
        @media (max-width: 768px) {
            .trip-card {
                width: 90%;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Search Trips</h1>
    </header>
    <div class="search-form">
        <form method="POST">
            <input type="text" name="destination" placeholder="Destination">
            <input type="number" name="price_max" placeholder="Max Price">
            <input type="number" name="duration" placeholder="Duration (days)">
            <select name="type">
                <option value="">Any Type</option>
                <option value="City">City</option>
                <option value="Adventure">Adventure</option>
                <option value="Beach">Beach</option>
            </select>
            <button type="submit">Search</button>
        </form>
    </div>
    <div class="trips">
        <?php foreach ($trips as $trip): ?>
            <div class="trip-card">
                <h3><?php echo $trip['destination']; ?></h3>
                <p>Price: $<?php echo $trip['price']; ?></p>
                <p>Duration: <?php echo $trip['duration']; ?> days</p>
                <p>Type: <?php echo $trip['type']; ?></p>
                <p><?php echo $trip['description']; ?></p>
                <button onclick="redirectTo('book.php?trip_id=<?php echo $trip['id']; ?>')">Book Now</button>
            </div>
        <?php endforeach; ?>
    </div>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>