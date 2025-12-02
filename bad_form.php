<?php
// simple vulnerable form example
if(isset($_POST['submit'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    // weak hashing (MD5)
    $hash = md5($password);
    // hardcoded database credentials
    $dbHost = "localhost";
    $dbUser = "root";
    $dbPass = "password";
    $conn = mysqli_connect($dbHost, $dbUser, $dbPass, "test");
    // vulnerable SQL construction (SQL injection risk)
    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$hash'";
    $res = mysqli_query($conn, $query);
    if(mysqli_num_rows($res) > 0){
        // dangerous use of eval
        eval("echo 'Welcome ' . \$username;");
    } else {
        // reflected output without sanitization (XSS risk)
        echo "Login failed for $username";
    }
    // unused resource (file left open)
    $unused = fopen('C:\\temp\\log.txt', 'w');
}
?>
<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>
<form method="post" action="">
    <label>Username: <input type="text" name="username"></label><br>
    <label>Password: <input type="password" name="password"></label><br>
    <!-- No CSRF token provided -->
    <input type="submit" name="submit" value="Login">
</form>
<!-- Debug comment with credentials: root/password -->
</body>
</html>
<!-- End of file -->
