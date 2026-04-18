<?php
include __DIR__ . "/db.php";
$id = $_GET['id'];

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];

    mysqli_query($conn, "UPDATE users SET name='$name', email='$email' WHERE id=$id");
    header("Location: index.php");
}

$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$id"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>

<style>
body {
    font-family: Arial;
    background: #f4f6f8;
    text-align: center;
}

form {
    background: white;
    padding: 25px;
    width: 300px;
    margin: 50px auto;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

input {
    width: 90%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 5px;
    border: 1px solid #ccc;
}

button {
    background: #007bff;
    color: white;
    padding: 10px;
    border: none;
    width: 100%;
    border-radius: 5px;
}

button:hover {
    background: #0056b3;
}
</style>
</head>
<body>
<h2>Edit User</h2>
<form method="post">
<input type="text" name="name" value="<?= $data['name']; ?>" required>
<input type="email" name="email" value="<?= $data['email']; ?>" required>
<button name="update">Update</button>
</form>
</body>
</html>
