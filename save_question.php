<?php
include('db.php');

$category_id = $_POST['category_id'];
$q = $_POST['question'];
$a = $_POST['option_a'];
$b = $_POST['option_b'];
$c = $_POST['option_c'];
$d = $_POST['option_d'];
$correct = $_POST['correct_option'];

$sql = "INSERT INTO quiz_questions (category_id, question, option_a, option_b, option_c, option_d, correct_option)
        VALUES ('$category_id', '$q', '$a', '$b', '$c', '$d', '$correct')";
if (mysqli_query($conn, $sql)) {
    echo "Question Added Successfully";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
