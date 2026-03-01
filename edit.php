
<?php
session_start();
include('db.php');


if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Quiz Questions</title>
    <style>
        body {
            font-family: Arial;
            background-color: #a8c6deff;
            padding: 30px;
        }
        h2 {
            text-align: center;
            color: #1D3D8F;
        }
        select, input, textarea, button {
            padding: 8px;
            margin: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .question-card {
            background: #fff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        button {
            background-color: #1D3D8F;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #142E70;
        }
    </style>
</head>
<body>
    <h2>Admin - Manage Quiz Questions</h2>

    <div style="text-align:center;">
        <label>Select Category:</label>
        <select id="categorySelect">
            <option value="">-- Select Category --</option>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM quiz_categories");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='{$row['id']}'>{$row['category_name']}</option>";
            }
            ?>
        </select>
        <button id="loadBtn">Load Questions</button>
    </div>

    <div id="questionList" style="margin-top: 30px;"></div>

    <div id="addForm" style="display:none; margin-top:20px; background:#fff; padding:15px; border-radius:8px;">
        <h3>Add New Question</h3>
        <textarea id="newQuestion" placeholder="Enter question" rows="2" cols="60"></textarea><br>
        <input type="text" id="optA" placeholder="Option A">
        <input type="text" id="optB" placeholder="Option B"><br>
        <input type="text" id="optC" placeholder="Option C">
        <input type="text" id="optD" placeholder="Option D"><br>
        <input type="text" id="correct" placeholder="Correct Option (A/B/C/D)"><br>
        <button id="saveQuestion">Save Question</button>
    </div>

<script>
   
document.getElementById('loadBtn').onclick = function() {
    var categorySelect = document.getElementById('categorySelect');
    var categoryId = categorySelect.value;
    if (categoryId === "") {
        alert("Please select a category");
        return;
    }

    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'load_questions.php?category_id=' + categoryId, true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4 && xhr.status == 200) {
            document.getElementById('questionList').innerHTML = xhr.responseText;
            document.getElementById('addForm').style.display = "block";
        }
    };
    xhr.send();
};

document.getElementById('saveQuestion').onclick = function() {
    var categoryId = document.getElementById('categorySelect').value;
    var q = document.getElementById('newQuestion').value;
    var a = document.getElementById('optA').value;
    var b = document.getElementById('optB').value;
    var c = document.getElementById('optC').value;
    var d = document.getElementById('optD').value;
    var correct = document.getElementById('correct').value.toUpperCase();

    if (q == "" || a == "" || b == "" || c == "" || d == "" || correct == "") {
        alert("Please fill all fields");
        return;
    }

    var params = "category_id=" + encodeURIComponent(categoryId) +
                 "&question=" + encodeURIComponent(q) +
                 "&option_a=" + encodeURIComponent(a) +
                 "&option_b=" + encodeURIComponent(b) +
                 "&option_c=" + encodeURIComponent(c) +
                 "&option_d=" + encodeURIComponent(d) +
                 "&correct_option=" + encodeURIComponent(correct);

    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'save_question.php', true);
    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4 && xhr.status == 200) {
            alert(xhr.responseText);
            document.getElementById('loadBtn').click();
        }
    };
    xhr.send(params);
};

function deleteQuestion(id) {
    if (!confirm("Delete this question?")) return;

    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'delete_question.php?id=' + id, true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4 && xhr.status == 200) {
            alert(xhr.responseText);
            document.getElementById('loadBtn').click();
        }
    };
    xhr.send();
}


</script>
</body>
</html>
