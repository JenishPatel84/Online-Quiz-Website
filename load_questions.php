<?php
include('db.php');
$category_id = $_GET['category_id'];
$result = mysqli_query($conn, "SELECT * FROM quiz_questions WHERE category_id='$category_id'");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<div class='question-card'>
            <b>Q{$row['id']}:</b> {$row['question']}<br>
            A. {$row['option_a']}<br>
            B. {$row['option_b']}<br>
            C. {$row['option_c']}<br>
            D. {$row['option_d']}<br>
            <b>Correct:</b> {$row['correct_option']}<br>
            <button onclick='deleteQuestion({$row['id']})'>Delete</button>
          </div>";
}
?>