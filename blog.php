<!-- blog.php -->
<?php
include 'db.php';

// Sample blogs if not exist
$sql_check = "SELECT COUNT(*) AS count FROM blogs";
$result_check = $conn->query($sql_check);
$row_check = $result_check->fetch_assoc();
if ($row_check['count'] == 0) {
    $sql_insert = "INSERT INTO blogs (title, content) VALUES 
    ('Top 10 Destinations', 'Here are the top 10...'),
    ('Travel Tips', 'Essential tips for travelers...');";
    $conn->query($sql_insert);
}

$blogs = [];
$sql = "SELECT * FROM blogs";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $blogs[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hilton Hostels - Blog</title>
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
        .blogs {
            max-width: 800px;
            margin: 20px auto;
        }
        .blog {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        @media (max-width: 768px) {
            .blogs {
                margin: 10px;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Travel Blog</h1>
    </header>
    <div class="blogs">
        <?php foreach ($blogs as $blog): ?>
            <div class="blog">
                <h2><?php echo $blog['title']; ?></h2>
                <p><?php echo $blog['content']; ?></p>
                <button onclick="saveBlog(<?php echo $blog['id']; ?>)">Save</button>
            </div>
        <?php endforeach; ?>
    </div>
    <script>
        function saveBlog(id) {
            alert('Blog saved!');
            // In real, AJAX
        }
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>