<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

<?php
session_start();
$credentials = [
    "admin" => "admin123",
    "user1" => "password1",
    "user2" => "password2"
];

$action = "";
$showSignup = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    if ($action === "login") {

        $username = $_POST['user'] ?? '';
        $password = $_POST['pass'] ?? '';

        if (isset($credentials[$username]) && $credentials[$username] === $password) {
            echo "<script>alert('Login successful! Welcome, $username.');</script>";
            $_SESSION['user'] = $username;
            header("Location: index.php");
            exit();
        } else {
            echo "<script>alert('Invalid username or password. Please try again.');</script>";
        }
    }

    if ($action === "signup") {

        $newUser = $_POST['new-user'] ?? '';
        $pass1 = $_POST['pass1'] ?? '';
        $pass2 = $_POST['pass2'] ?? '';

        if ($pass1 !== $pass2) {
            echo "<script>alert('Passwords do not match.');</script>";
            $showSignup = true;
        } else {
            echo "<script>alert('Account created successfully!');</script>";
            $showSignup = false;
        }
    }
}
?>


    <div class="container" id="signup" style="display: <?= $showSignup ? 'block' : 'none' ?>;">
    <h2>Register</h2>
    <form method="post">
        <input type="hidden" name="action" value="signup">

        <div class="input-group">
            <label for="new-user">Username</label><br>
            <input type="text" name="new-user" required>
        </div>

        <div class="input-group">
            <label for="pass1">Password</label><br>
            <input type="password" name="pass1" required>
        </div>

        <div class="input-group">
            <label for="pass2">Confirm Password</label><br>
            <input type="password" name="pass2" required>
        </div>

        <div class="links">
            <p>Already have an account? <button type="button" id="signInBtn">Sign in</button></p>
        </div>

        <div class="btn">
            <input type="submit" value="sign up">
        </div>
    </form>
</div>

<div class="container" id="signIn" style="display: <?= $showSignup ? 'none' : 'block' ?>;">
    <h2>Sign in</h2>
    <form method="post">
        <input type="hidden" name="action" value="login">

        <div class="input-group">
            <label for="user">Username</label><br>
            <input type="text" name="user" id="user" required>
        </div>

        <div class="input-group">
            <label for="user">Password</label><br>
            <input type="password" name="pass" id="pass" required>
        </div>

        <div class="links">
            <p>Don't have account yet? <button type="button" id="signUpBtn">Sign up</button></p>
        </div>

        <div class="btn">
            <input type="submit" value="sign in">
        </div>
    </form>
</div>


    <script src="login.js"></script>
</body>
</html>