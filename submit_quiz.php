<?php
session_start();
include 'db.php';

$user_id = $_SESSION['user_id'];
$answers = $_POST['answers'];
$category = $_POST['category'];
$score = 0;

foreach ($answers as $qid => $ans) {
    $res = $conn->query("SELECT correct_answer FROM quiz_questions WHERE id=$qid");
    $row = $res->fetch_assoc();
    if ($row['correct_answer'] == $ans) {
        $score++;
    }
}

$conn->query("INSERT INTO user_scores (user_id, category, score) VALUES ($user_id, '$category', $score)");
$_SESSION['score'] = $score;

header("Location: result.php");
exit();
?>
