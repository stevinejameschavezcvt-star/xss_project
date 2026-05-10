<?php
$conn = mysqli_connect("localhost", "root", "", "xss_db");

if(isset($_POST['register'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];
if (
    strlen($password) < 8 ||
    !preg_match('/[A-Z]/', $password) ||
    !preg_match('/[a-z]/', $password) ||
    !preg_match('/[0-9]/', $password)
) {
    die("Password must contain uppercase, lowercase, number and minimum 8 characters.");
}
    $sql = "INSERT INTO users(username, password)
            VALUES('$username', '$password')";

    mysqli_query($conn, $sql);

    echo "Registered Successfully!";
}
?>

<form method="POST">
    Username:
    <input type="text" name="username"><br><br>

    Password:
    <input type="password" name="password"><br><br>

    <button type="submit" name="register">Register</button>
</form>