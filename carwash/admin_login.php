<?php
session_start();
include 'db.php'; // Ensure this file is present and working

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check admin table
    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['admin_id'] = $row['admin_id'];
        $_SESSION['admin_name'] = $row['username'];
        
        // Redirect to the Admin View
        header("Location: admin_view.php"); 
    } else {
        echo "<script>alert('Invalid Admin Credentials');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="login-card" style="border-top: 6px solid var(--accent);"> <h2>Admin Access</h2>
        <p class="subtitle">Staff sign-in — manage branches and results.</p>
        <form method="POST">
            <div class="input-group">
                <label>Admin Username</label>
                <div class="input-icon">
                    <input type="text" name="username" required>
                    <span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M12 12c2.7 0 4.9-2.2 4.9-4.9S14.7 2.2 12 2.2 7.1 4.4 7.1 7.1 9.3 12 12 12zm0 2.2c-3.3 0-9.8 1.7-9.8 5V21h19.6v-1.8c0-3.3-6.5-5-9.8-5z"/></svg></span>
                </div>
            </div>
            <div class="input-group">
                <label>Password</label>
                <div class="input-icon">
                    <input type="password" name="password" required>
                    <span class="icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M17 8V7a5 5 0 0 0-10 0v1H5v12h14V8h-2zM9 7a3 3 0 0 1 6 0v1H9V7z"/></svg></span>
                </div>
            </div>
            <button type="submit" name="login" class="btn-login btn-admin">Login as Admin</button>
        </form>
        <p style="margin-top:15px;"><a href="index.html">← Back Home</a></p>
    </div>

</body>
</html>