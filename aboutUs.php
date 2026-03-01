<?php
$page_title = "Cricket Quiz Challenge - About Us";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    
    <style>
        :root {
            --primary-color: #1D3D8F;
            --secondary-color: #a8c6deff;
            --highlight-color: #00BFFF;
            --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --border-radius: 12px;
            --text-dark: #333;
            --text-light: #666;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--secondary-color);
            color: var(--text-dark);
            display: flex;
            overflow-x: hidden;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }
        .header {
            width: 100%;
            background-color: #f6f9fdff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            padding: 15px 50px;
            position: fixed;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-size: 1.5em;
            font-weight: bold;
            color: var(--primary-color);
            display: flex;
            align-items: center;
        }
        .logo img {
            width: 30px; 
            height: 30px;
            margin-right: 8px; 
            margin-left: 8px;
        }
        .nav-menu a {
            margin: 0 15px;
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 700;
            transition: color 0.3s;
        }
        .nav-menu a:hover {
            color: var(--highlight-color);
        }
        .auth-buttons .log-in {
            padding: 8px 20px;
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            background: none;
            border-radius: 5px;
            text-decoration: none;
            margin-right: 15px;
            transition: background-color 0.3s, color 0.3s;
        }
        .auth-buttons .sign-up {
            padding: 10px 20px;
            margin-right: 10px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }
        .auth-buttons .log-in:hover {
            background-color: var(--primary-color);
            color: white;
        }
        .main-content {
            flex-grow: 1;
            width: 90%;
            max-width: 900px;
            padding: 40px 0;
            margin-top: 70px;
        }
        .about-card {
            background-color: #fff;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            padding: 40px;
        }
        .about-card h2 {
            color: var(--primary-color);
            font-size: 2em;
            margin-bottom: 20px;
            border-bottom: 2px solid var(--secondary-color);
            padding-bottom: 10px;
        }
        .about-card p {
            line-height: 1.8;
            margin-bottom: 20px;
            color: var(--text-dark);
        }
        .about-card ul {
            list-style: none;
            padding: 0;
        }
        .about-card ul li {
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="%231D3D8F" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>') no-repeat left center;
            background-size: 16px;
            padding-left: 30px;
            margin-bottom: 10px;
            color: var(--text-light);
        }
        .footer {
            width: 100%;
            padding: 20px;
            text-align: center;
            color: white;
            font-size: 0.9em;
            border-top: 1px solid #ddd;
            margin-top: 40px;
        }
        .footer a {
            color: blue;
            text-decoration: none;
            margin: 0 10px;
        }

        @media (max-width: 600px) {
            .header {
                flex-direction: column;
                padding: 15px 20px;
            }
            .nav-menu {
                margin: 10px 0;
            }
            .auth-buttons {
                margin-top: 10px;
            }
            .about-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <header class="header">
        <div class="logo">
            <img src="images/cricket.png" alt="Cricket Quiz Logo Icon">
            CRICKET QUIZ CHALLENGE
        </div>
        <nav class="nav-menu">
            <a href="index.php">Home</a>
            <a href="about.php">About Us</a>
        </nav>
        <div class="auth-buttons">
            <a href="login.php" class="log-in">LOG IN</a>
            <a href="register.php" class="sign-up">SIGN UP</a>
        </div>
    </header>

    <main class="main-content">
        <section class="about-card">
            <h2>Our Mission: The Spirit of the Game</h2>
            
            <p>
                Welcome to the Cricket Quiz Challenge! We are dedicated to celebrating the rich history, legendary players, and exciting tournaments that make cricket the world's second-most popular sport. Our mission is simple: **to test your knowledge, spark your passion, and connect you with the global cricket community.**
            </p>
            
            <p>
                Whether you're a casual fan who watches the World Cup final, or a dedicated purist who remembers scorecards from Test matches in the 90s, this platform is for you. We believe every cricket fan deserves a fun and engaging way to challenge their memory and learn new facts.
            </p>

            <h2>What We Offer</h2>
            <ul>
                <li>**Diverse Categories:** From historical moments to current player statistics and records.</li>
                <li>**Progress Tracking:** Register to save your scores, track your improvement, and climb the global leaderboard.</li>
                <li>**Engaging Community:** Share your high scores and challenge your friends.</li>
            </ul>

            <p style="margin-top: 30px; text-align: center;">
                **Ready to take the crease?** <a href="index.php" class="log-in" style="font-size: 1em; padding: 10px 25px;">Start the Challenge Now</a>
            </p>
        </section>
    </main>

    <footer class="footer">
        &copy; <?php echo date("Y"); ?> Cricket Quiz Challenge. All rights reserved. | 
        <a href="#">Terms</a> | 
        <a href="#">Privacy</a>
    </footer>
    
</body>
</html>