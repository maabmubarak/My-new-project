<?php
$conn = mysqli_connect("localhost", "root", "", "university");

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // مشكلة 1: SQL Injection
    $query = "SELECT * FROM users 
              WHERE username='$username' 
              AND password='$password'";

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {

        // مشكلة 2: عدم حماية الجلسة
        session_start();
        $_SESSION['username'] = $username;

        echo "Login Successful";

    } else {
        echo "Wrong Username or Password";
    }
}
?>

<html>
<head>
    <title>Login Page</title>
</head>
<body>

<h2>User Login</h2>

<form method="POST">

    Username:
    <input type="text" name="username">

    <br><br>

    Password:
    <input type="password" name="password">

    <br><br>

    <button type="submit" name="login">Login</button>

</form>

</body>
</html>
