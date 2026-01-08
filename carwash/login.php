<?php
session_start();
// PASTE YOUR DATABASE CONNECTION HERE IF NOT USING INCLUDE
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "carwash";
$conn = mysqli_connect($servername, $username, $password, $dbname);

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM customer WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['cust_id'] = $row['cust_id'];
        $_SESSION['cust_name'] = $row['cust_name'];
        header("Location: survey.php"); 
    } else {
        echo "<script>alert('Invalid Username or Password');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="login-card">
        <h2>
          <svg style="vertical-align:middle;margin-right:8px" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2C10.3 3.9 6.8 8.6 6.8 11.4 6.8 14.1 8.9 16 12 16s5.2-1.9 5.2-4.6C17.2 8.6 13.7 3.9 12 2z" fill="currentColor" opacity="0.85"/></svg>
          Customer Login
        </h2>
        <p class="subtitle">Welcome back — book a wash or share your feedback.</p>

        <form method="POST">
            <div class="input-group">
                <label>Username</label>
                <div class="input-icon">
                    <input type="text" name="username" placeholder="Enter your username" required>
                    <span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M12 12c2.7 0 4.9-2.2 4.9-4.9S14.7 2.2 12 2.2 7.1 4.4 7.1 7.1 9.3 12 12 12zm0 2.2c-3.3 0-9.8 1.7-9.8 5V21h19.6v-1.8c0-3.3-6.5-5-9.8-5z"/></svg></span>
                </div>
            </div>

            <div class="input-group">
                <label>Password</label>
                <div class="input-icon">
                    <input type="password" name="password" placeholder="Enter your password" required>
                    <span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M17 8V7a5 5 0 0 0-10 0v1H5v12h14V8h-2zM9 7a3 3 0 0 1 6 0v1H9V7z"/></svg></span>
                </div>
            </div>

            <button type="submit" name="login" class="btn-login">Login</button>
        </form>
        
        <div class="links">
            <p>Don't have an account? <a href="register.php">Register Here</a></p>
            <p>Staff Access: <a href="admin_login.php">Admin Login</a></p>
            <p><a href="index.html">← Back to Home</a></p>
        </div>
    </div>

</body>
</html>