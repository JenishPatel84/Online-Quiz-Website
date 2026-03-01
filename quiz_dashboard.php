
<?php
session_start();
include('db.php');

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Guest';
$categories = mysqli_query($conn, "SELECT * FROM quiz_categories");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quiz Dashboard</title>
    <style>
        body {
            font-family: Arial;
            background-color: #a8c6deff;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px;
        }
        .container {
            background-color: #fff;
            width: 80%;
            max-width: 700px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #1D3D8F;
        }
        .instructions {
            margin-top: 20px;
            line-height: 1.6;
            color: #333;
        }
        .start-section {
            text-align: center;
            margin-top: 30px;
        }
        select {
            padding: 10px;
            border-radius: 5px;
            width: 60%;
            border: 1px solid #ccc;
            margin-bottom: 15px;
        }
        button {
            padding: 10px 25px;
            background-color: #1D3D8F;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #142E70;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome, <?php echo htmlspecialchars($user_name); ?>!</h1>
        <div class="instructions">
            <h2>📋 Quiz Instructions</h2>
            <ul>
                <li>Each quiz contains multiple-choice questions.</li>
                <li>Select the correct answer before submitting.</li>
                <li>Once submitted, your score will be displayed.</li>
                <li>After finishing, you can print your certificate.</li>
                <li>Good luck and have fun!</li>
            </ul>
        </div>
        <div class="start-section">
            <h3>Choose a Quiz Category</h3>
            <form method="GET" action="quiz_questions.php">
                <select name="category_id" required>
                    <option value="">-- Select Category --</option>
                    <?php while ($row = mysqli_fetch_assoc($categories)) { ?>
                        <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['category_name']); ?></option>
                    <?php } ?>
                </select><br>
                <button type="submit">Start Quiz</button>
            </form>
        </div>
    </div>
</body>
</html>
