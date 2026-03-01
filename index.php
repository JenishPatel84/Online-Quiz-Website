
<?php
// index.php
$page_title = "Cricket Quiz Challenge - Home";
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
        }

        .header {
            width: 100%;
            background-color: #f6f9fdff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            padding: 15px 50px;
            display: flex;
            position: fixed;
            flex-wrap: wrap;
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
        /* Style for the new image logo in the header */
        .logo img {
            width: 30px; 
            height: 30px;
            margin-right: 8px; 
            margin-left: 8px;
        }
        
        /* Styles for images inside card icons */
        .card-icon img {
            width: 80px;
            height: auto;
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
            width: 90%;
            max-width: 1200px;
            padding: 40px 0;
            margin-top: 70px;
        }

        .hero-section {
            background-color: #fff;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            display: flex;
            align-items: center;
            padding: 50px;
            margin-bottom: 40px;
        }
        .hero-text {
            flex: 1;
            padding-right: 50px;
        }
        .hero-text h1 {
            font-size: 3.5em;
            line-height: 1.2;
            margin-bottom: 10px;
        }
        .hero-text p {
            color: var(--text-light);
            font-size: 1.9em;
        }
        .hero-image {
            flex: 1;
            text-align: right;
        }
        .hero-image img {
            max-width: 100%;
            height: auto;
            border-radius: var(--border-radius);
        }

        .card-container {
            display: flex;
            gap: 30px;
            justify-content: center;
        }
        .card {
            background-color: #fff;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            padding: 30px;
            width: 30%;
            text-align: center;
            transition: transform 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card-icon {
            /* margin-bottom: 15px; */
            
        }
        .card h3 {
            font-size: 1.3em;
            margin-bottom: 10px;
            color: var(--primary-color);
        }
        .card p {
            color: var(--text-light);
            font-size: 0.9em;
            min-height: 40px;
        }
        .card .start-quiz-btn {
            display: block;
            width: 100%;
            padding: 12px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 5px;
            margin-top: 20px;
            margin-left: -10px;
            text-transform: uppercase;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        .card .start-quiz-btn:hover {
            background-color: #142E70;
        }

        .footer {
            width: 100%;
            padding: 20px;
            text-align: center;
            color: var(--text-dark);
            font-size: 0.9em;
            border-top: 1px solid #fffdfdff;
            margin-top: 40px;
        }
        .footer a {
            color: blue;
            text-decoration: none;
            margin: 0 10px;
        }

        @media (max-width: 900px) {
            .hero-section {
                flex-direction: column;
                text-align: center;
            }
            .hero-text {
                padding-right: 0;
                margin-bottom: 30px;
            }
            .hero-image {
                text-align: center;
            }
            .card-container {
                flex-direction: column;
                align-items: center;
            }
            .card {
                width: 80%;
            }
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
            <a href="aboutUs.php">About Us</a>
        </nav>
        <div class="auth-buttons">
            <a href="login.php" class="log-in">LOG IN</a>
            <a href="register.php" class="sign-up">SIGN UP</a>
        </div>
    </header>

    <main class="main-content">

    <section class="hero-section">
        <div class="hero-text">
            <h1>TEST YOUR CRICKET KNOWLEDGE!</h1>
            <p>Choose a Category and Start Playing</p>
        </div>
        <div class="hero-image">
            <img src="images/main.png" alt="Cricket Stadium with Players and Quiz Elements">
        </div>
    </section>

    <section class="card-container">
        <div class="card" style="width: 65%; text-align: center; padding: 60px;">
            <h1>Welcome to the Cricket Quiz Challenge!</h1>
            <p style="font-size: 1.0em;">Sharpen your cricket knowledge with exciting quizzes on history, player stats, and world cups.  
            Test yourself and see how much you know about the game you love!</p>
            <a href="quiz_dashboard.php" class="start-quiz-btn" style="padding: 20px 10px; font-size: 1.5em; margin-left: -5px;">START QUIZ</a>
        </div>
    </section>

</main>


    <footer class="footer">
        &copy; <?php echo date("Y"); ?> Cricket Quiz Challenge. All rights reserved. | 
        <a href="#">Terms</a> | 
        <a href="#">Privacy</a>
    </footer>
    
</body>
</html>