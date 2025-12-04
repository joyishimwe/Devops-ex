
<?php
session_start(); // Must be first

// Database connection
$conn = new mysqli("25rp18661_db", "root", "rootpassword", "25rp186611_shareride_db");

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM tbl_users WHERE user_email='$email'");
    
    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        if(password_verify($password, $row['user_password'])){
            $_SESSION['user_id'] = $row['user_id'];
            header("Location: dashboard.php"); // Redirect after login
            exit();
        } else {
            echo "Wrong password!";
        }
    } else {
        echo "Email not found!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
<form method="POST">
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button name="login">Login</button>
</form>
</body>
</html>
