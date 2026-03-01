<?php

session_start();

if (!isset($_SESSION['last_score'])) {
    header("location: quiz_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Quiz Result</title>
<style>
body { font-family: Arial; text-align:center; padding:50px; background:#eef; }
button { padding:12px 20px; background:#1D3D8F; color:white; border:none; border-radius:5px; }
</style>
</head>
<body>
<h2>Your Quiz Score: <?php echo $_SESSION['last_score']; ?>/10</h2>
<p>Great job! Review the correct answers below:</p>
<a href="certificate.php"><button>Print Certificate</button></a>
</body>
</html>
