<?php

session_start();
// include('header.php');
$user = $_SESSION['user_name'];
$score = $_SESSION['last_score'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Certificate</title>
<style>
body { justify-content:center; font-family:Georgia; background:#a8c6deff;  }
h1 { color:#1D3D8F; }
.container{
font-family: Georgia;
background: #fff;
border: 10px solid gold;
margin: 50px auto;
text-align: center;
width: 800px;
min-height: 500px;
padding: 10px;
box-sizing: border-box;
display: flex;
flex-direction: column;
justify-content: space-around;
border-radius: 30px;
}
button {
    margin: 30px;
    margin-right: 300px;
    margin-left: 300px;
    padding: 10px 20px;
    font-size: 14px;
    background-color: #1D3D8F;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
button:hover {
    background-color: #155a8a;
}
h1{
    font-size: 3.2em;
}
</style>
</head>
<body>
<div class="container">
    <h1>Certificate of Achievement</h1>
    <p  style="font-size: 2.0em;">This certifies that</p>
    <h2 style="font-size: 2.5em;"><?php echo htmlspecialchars($user); ?></h2>
    <p  style="font-size: 2.0em;">has successfully completed the Cricket Quiz Challenge with a score of</p>
    <h1><?php echo htmlspecialchars($score); ?>/10</h1>
    <p  style="font-size: 1.8em;"><i>Issued on <?php echo date("d M Y"); ?></i></p>
    <button onclick="window.print()">Print Certificate</button>
</div>
</body>
</html>
