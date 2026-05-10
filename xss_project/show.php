<?php
$conn = mysqli_connect("localhost", "root", "", "xss_db");

$result = mysqli_query($conn, "SELECT * FROM users");

while($row = mysqli_fetch_assoc($result)) {
    echo htmlspecialchars($row['username']);
}
?>