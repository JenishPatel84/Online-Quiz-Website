<?php
session_start();
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $errors = [];

    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (empty($password)) {
        $errors[] = "Password is required.";
    }

    if (empty($errors)) {

        
        $admins = [
            ['email' => 'admin425@gmail.com', 'password' => 'admin425']
        ];

        foreach ($admins as $admin) {
            if ($email === $admin['email'] && $password === $admin['password']) {
                $_SESSION['is_admin'] = true;
                header("Location: edit.php");
                exit();
            }
        }

      
        $email = mysqli_real_escape_string($conn, $email);

        $query = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {

            $user = mysqli_fetch_assoc($result);

            // Check hashed password
            if (password_verify($password, $user['password'])) {

                $_SESSION['user_name'] = $user['first_name'];
                $_SESSION['id'] = $user['id'];

                header("Location: quiz_dashboard.php");
                exit();

            } else {
                $errors[] = "Incorrect password!";
            }

        } else {
            $errors[] = "No user found with this email!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Cricket Quiz Challenge</title>
    <style>
        body {
            font-family: Arial;
            background-color: #a8c6deff;
            text-align: center;
        }
        form {
            background: white;
            width: 350px;
            margin: 80px auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px #aaa;
        }
        input {
            display: block;
            width: 90%;
            margin: 10px auto;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #999;
        }
        button {
            background-color: #1D3D8F;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #142E70;
        }
        h2 {
            color: #1D3D8F;
        }
        .error {
            color: red;
        }
        a {
            text-decoration: none;
            color: #1D3D8F;
        }
    </style>
</head>
<body>

    <h2>Login to Your Account</h2>

    <form method="POST">
        <input type="text" name="email" placeholder="Email">
        <input type="password" name="password" placeholder="Password">

        <button type="submit">Login</button>

        <?php
        if (!empty($errors)) {
            foreach ($errors as $err) {
                echo "<p class='error'>$err</p>";
            }
        }
        ?>
    </form>

    <p>Don't have an account? <a href="register.php">Sign Up here</a></p>

</body>
</html>
