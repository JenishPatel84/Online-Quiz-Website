<?php
session_start();
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $password = trim($_POST['password']);
    $errors = [];

    if (empty($first_name) || empty($last_name) || empty($email) || empty($mobile) || empty($password)) {
        $errors[] = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } elseif (!preg_match('/^[0-9]{10}$/', $mobile)) {
        $errors[] = "Mobile number must be 10 digits.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long.";
    }

    if (empty($errors)) {
        $email_safe = mysqli_real_escape_string($conn, $email);
        $check = "SELECT * FROM users WHERE email='$email_safe'";
        $result = mysqli_query($conn, $check);

        if (mysqli_num_rows($result) > 0) {
            $errors[] = "Email already exists. Please use another email.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $first_name_safe = mysqli_real_escape_string($conn, $first_name);
            $last_name_safe = mysqli_real_escape_string($conn, $last_name);
            $mobile_safe = mysqli_real_escape_string($conn, $mobile);

            $sql = "INSERT INTO users (first_name, last_name, email, password, mobile)
                    VALUES ('$first_name_safe', '$last_name_safe', '$email_safe', '$hashed_password', '$mobile_safe')";

            if (mysqli_query($conn, $sql)) {
                $user_id = mysqli_insert_id($conn);
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_name'] = $first_name;
                header("Location: quiz_dashboard.php");
                exit();
            } else {
                $errors[] = "Error while registering. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sign Up - Cricket Quiz Challenge</title>
    <style>
        body { font-family: Arial; background-color: #a8c6deff; text-align: center; }
        form { background: white; width: 350px; margin: 80px auto; padding: 25px; border-radius: 10px; box-shadow: 0px 0px 10px #aaa; }
        input { display: block; width: 90%; margin: 10px auto; padding: 10px; border-radius: 5px; border: 1px solid #999; }
        button { background-color: #1D3D8F; color: white; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; }
        button:hover { background-color: #142E70; }
        h2 { color: #1D3D8F; }
        .error { color: red; }
        a { text-decoration: none; color: #1D3D8F; }
    </style>
</head>
<body>
    <h2>Create Your Account</h2>
    <form method="POST" action="">
        <input type="text" name="first_name" placeholder="First Name">
        <input type="text" name="last_name" placeholder="Last Name">
        <input type="text" name="email" placeholder="Email">
        <input type="text" name="mobile" placeholder="Mobile Number">
        <input type="text" name="password" placeholder="Password">
        <button type="submit">Sign Up</button>
        <?php
        if (!empty($errors)) {
            foreach ($errors as $err) {
                echo "<p class='error'>$err</p>";
            }
        }
        ?>
    </form>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</body>
</html>
