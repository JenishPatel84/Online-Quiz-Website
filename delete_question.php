<?php
include('db.php');
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM quiz_questions WHERE id='$id'");
echo "Question Deleted Successfully";
?>