<!-- guide.php -->
<?php
include 'db.php';

// Sample guides as blogs
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hilton Hostels - Travel Guide</title>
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
        .guides {
            max-width: 800px;
            margin: 20px auto;
        }
        .guide {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        @media (max-width: 768px) {
            .guides {
                margin: 10px;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Travel Guides</h1>
    </header>
    <div class="guides">
        <div class="guide">
            <h2>Guide to Paris</h2>
            <p>Explore the best spots in Paris...</p>
            <button onclick="saveGuide(1)">Save</button>
        </div>
        <div class="guide">
            <h2>Guide to Tokyo</h2>
            <p>Discover Tokyo's hidden gems...</p>
            <button onclick="saveGuide(2)">Save</button>
        </div>
    </div>
    <script>
        function saveGuide(id) {
            alert('Guide saved!');
            // In real, AJAX to save
        }
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>