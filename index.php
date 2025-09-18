<!-- index.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hilton Hostels - Home</title>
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
        header h1 {
            margin: 0;
            font-size: 2.5em;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }
        nav {
            background-color: #ffffff;
            padding: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        nav ul {
            list-style: none;
            padding: 0;
            display: flex;
            justify-content: center;
        }
        nav ul li {
            margin: 0 15px;
        }
        nav ul li a {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
            transition: color 0.3s;
        }
        nav ul li a:hover {
            color: #0056b3;
        }
        .hero {
            background: url('https://via.placeholder.com/1200x400?text=Travel+Destinations') no-repeat center/cover;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        .hero h2 {
            font-size: 3em;
        }
        .section {
            padding: 40px 20px;
            text-align: center;
        }
        .destinations {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }
        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin: 15px;
            width: 300px;
            overflow: hidden;
            transition: transform 0.3s;
        }
        .card:hover {
            transform: scale(1.05);
        }
        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .card h3 {
            padding: 10px;
            margin: 0;
        }
        .card p {
            padding: 0 10px 10px;
        }
        footer {
            background-color: #007bff;
            color: white;
            text-align: center;
            padding: 10px;
            position: fixed;
            width: 100%;
            bottom: 0;
        }
        @media (max-width: 768px) {
            .hero h2 {
                font-size: 2em;
            }
            .card {
                width: 90%;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Hilton Hostels</h1>
    </header>
    <nav>
        <ul>
            <li><a href="#" onclick="redirectTo('login.php')">Login</a></li>
            <li><a href="#" onclick="redirectTo('signup.php')">Signup</a></li>
            <li><a href="#" onclick="redirectTo('search.php')">Search Trips</a></li>
            <li><a href="#" onclick="redirectTo('guide.php')">Travel Guide</a></li>
            <li><a href="#" onclick="redirectTo('blog.php')">Blog</a></li>
            <li><a href="#" onclick="redirectTo('dashboard.php')">Dashboard</a></li>
        </ul>
    </nav>
    <div class="hero">
        <h2>Discover Your Next Adventure</h2>
    </div>
    <section class="section">
        <h2>Popular Destinations</h2>
        <div class="destinations">
            <div class="card">
                <img src="https://via.placeholder.com/300x200?text=Paris" alt="Paris">
                <h3>Paris</h3>
                <p>City of Lights - $500</p>
            </div>
            <div class="card">
                <img src="https://via.placeholder.com/300x200?text=Tokyo" alt="Tokyo">
                <h3>Tokyo</h3>
                <p>Modern Metropolis - $800</p>
            </div>
            <div class="card">
                <img src="https://via.placeholder.com/300x200?text=Bali" alt="Bali">
                <h3>Bali</h3>
                <p>Tropical Paradise - $600</p>
            </div>
        </div>
    </section>
    <footer>
        &copy; 2025 Hilton Hostels
    </footer>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>