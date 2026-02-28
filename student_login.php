<?php
session_start();
include 'config.php';
include 'header.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM students WHERE email='$email' AND password='$password'";
    $result = $conn->query($sql);

    if($result->num_rows == 1){
        $row = $result->fetch_assoc();
        $_SESSION['student_id'] = $row['id'];
        $_SESSION['student_name'] = $row['name'];
        header("Location: student_dashboard.php");
    } else {
        echo "<p class='error'>Invalid credentials.</p>";
    }
}
?>

<h2>Student Login</h2>
<form method="post">
    Email: <input type="email" name="email" required>
    Password: <input type="password" name="password" required>
    <input type="submit" name="login" value="Login">
</form>
<?php include 'footer.php'; ?>
