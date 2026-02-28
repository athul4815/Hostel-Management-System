<?php
session_start();
include 'config.php';
include 'header.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if($result->num_rows == 1){
        $_SESSION['admin'] = $username;
        header("Location: admin_dashboard.php");
    } else {
        echo "<p class='error'>Invalid credentials.</p>";
    }
}
?>

<h2>Admin Login</h2>
<form method="post">
    Username: <input type="text" name="username" required>
    Password: <input type="password" name="password" required>
    <input type="submit" name="login" value="Login">
</form>
<?php include 'footer.php'; ?>
