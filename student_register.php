<?php
include 'config.php';
include 'header.php';

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $contact = $_POST['contact'];

    $sql = "INSERT INTO students (name,email,password,contact) VALUES ('$name','$email','$password','$contact')";
    if($conn->query($sql)){
        echo "<p class='success'>Registration successful. <a href='student_login.php'>Login Here</a></p>";
    } else {
        echo "<p class='error'>Error: " . $conn->error . "</p>";
    }
}
?>

<h2>Student Registration</h2>
<form method="post">
    Name: <input type="text" name="name" required>
    Email: <input type="email" name="email" required>
    Contact: <input type="text" name="contact" required>
    Password: <input type="password" name="password" required>
    <input type="submit" name="register" value="Register">
</form>
<?php include 'footer.php'; ?>
