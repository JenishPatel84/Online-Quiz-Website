<?php
session_start();
include('db.php');

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id'];

if (!isset($_GET['category_id'])) {
    header("Location: quiz_dashboard.php");
    exit();
}

$category_id = $_GET['category_id'];
$questions = mysqli_query($conn, "SELECT * FROM quiz_questions WHERE category_id='$category_id'");
$total_questions = mysqli_num_rows($questions);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $score = 0;
    foreach ($_POST['answers'] as $q_id => $answer) {
        $q_res = mysqli_query($conn, "SELECT correct_option FROM quiz_questions WHERE id='$q_id'");
        $q_row = mysqli_fetch_assoc($q_res);
        if ($q_row['correct_option'] === $answer) {
            $score++;
        }
    }
    if (!empty($user_id) && !empty($category_id) && isset($score)) {
        mysqli_query($conn, "INSERT INTO user_scores (user_id, category, score) VALUES ('$user_id','$category_id','$score')");
    }
    $_SESSION['last_score'] = $score;
    $_SESSION['total_questions'] = $total_questions;
    $_SESSION['category_id'] = $category_id;
    header("Location: result.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quiz Questions</title>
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
        h2 {
            text-align: center;
            color: #1D3D8F;
        }
        .question {
            margin-bottom: 20px;
            padding: 10px;
            border-bottom: 1px solid #ccc;
        }
        .question p {
            font-weight: bold;
        }
        label {
            display: block;
            margin: 5px 0;
        }
        button {
            padding: 10px 25px;
            background-color: #1D3D8F;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
        }
        button:hover {
            background-color: #142E70;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Quiz Questions</h2>
        <form method="POST">
            <?php while ($row = mysqli_fetch_assoc($questions)) { ?>
                <div class="question">
                    <p><?php echo $row['id'] . ". " . htmlspecialchars($row['question']); ?></p>
                    <label><input type="radio" name="answers[<?php echo $row['id']; ?>]" value="A" required> <?php echo htmlspecialchars($row['option_a']); ?></label>
                    <label><input type="radio" name="answers[<?php echo $row['id']; ?>]" value="B" required> <?php echo htmlspecialchars($row['option_b']); ?></label>
                    <label><input type="radio" name="answers[<?php echo $row['id']; ?>]" value="C" required> <?php echo htmlspecialchars($row['option_c']); ?></label>
                    <label><input type="radio" name="answers[<?php echo $row['id']; ?>]" value="D" required> <?php echo htmlspecialchars($row['option_d']); ?></label>
                </div>
            <?php } ?>
            <button type="submit">Submit Quiz</button>
        </form>
    </div>
</body>
</html>
