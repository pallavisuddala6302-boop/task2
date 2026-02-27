<?php
include "config.php";

if(isset($_POST['register'])) {

    $username = $_POST['username'];

    // HASH PASSWORD (Very Important 🔐)
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password)
            VALUES ('$username', '$password')";

    $conn->query($sql);

    header("Location: login.php");
}
?>

<h2>Register</h2>

<form method="POST">
    Username:<br>
    <input type="text" name="username" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    <button name="register">Register</button>
</form>

<a href="login.php">Already have account? Login</a>