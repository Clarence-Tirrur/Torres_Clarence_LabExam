<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if (empty($username) || empty($password)) {
        $message = "All fields are required.";
    } else {
        $message = "Login Successful";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>UM Intramurals - Login</title>
</head>
<body style="background-color:#b30000; color:white; font-family:Arial; text-align:center;">
    <h1>UM Intramurals</h1>
    <h2>Login</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Username"><br><br>
        <input type="password" name="password" placeholder="Password"><br><br>
        <button type="submit">Login</button>
    </form>
    <p><?php echo $message; ?></p>
    <p>
        Don’t have an account?
        <a href="register.php" style="color:yellow;">Register here</a>
    </p>
</body>
</html>
