<?php
include "db.php";

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if (!empty($name) && !empty($email)) {
        mysqli_query($conn, "INSERT INTO users(name,email,password)
VALUES('$name','$email','$password')");
        header("Location: index.php");
    }
}
?>

<form method="POST">
Name: <input type="text" name="name"><br><br>
Email: <input type="email" name="email"><br><br>
Password: <input type="password" name="password"><br><br>
<button name="submit">Add User</button>
</form>
