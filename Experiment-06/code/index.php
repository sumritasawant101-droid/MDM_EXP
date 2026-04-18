<?php
session_start(); // start session

$_SESSION['user'] = "Admin"; // store session data

// Last Visit Cookie Logic
if (isset($_COOKIE['last_visit'])) {
    $last = $_COOKIE['last_visit'];
} else {
    $last = "This is your first visit";
}

// set new last visit time
setcookie("last_visit", date("Y-m-d H:i:s"), time() + 3600);

// existing cookie
setcookie("username", "Student", time() + 3600);

include __DIR__ . "/db.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>User List</title>

    <style>
    body {
        font-family: Arial;
        background-color: #f4f6f8;
        text-align: center;
    }

    h2 {
        color: #333;
    }

    h3 {
        color: #555;
    }

    a {
        text-decoration: none;
        padding: 6px 10px;
        background-color: #007bff;
        color: white;
        border-radius: 5px;
    }

    a:hover {
        background-color: #0056b3;
    }

    table {
        margin: 20px auto;
        border-collapse: collapse;
        width: 70%;
        background: white;
    }

    th, td {
        padding: 10px;
        border: 1px solid #ddd;
    }

    th {
        background-color: #007bff;
        color: white;
    }

    tr:hover {
        background-color: #f1f1f1;
    }
    </style>

</head>

<body>

<h3>
<?php
// Cookie display
if (isset($_COOKIE['username'])) {
    echo "Welcome " . $_COOKIE['username'];
}

echo "<br>";

// Session display
if (isset($_SESSION['user'])) {
    echo "Session User: " . $_SESSION['user'];
}
echo "<br>";

// Last Visit display
echo "Last Visit: " . $last;
?>
</h3>

<br>
<a href="insert.php" style="background: green;">+ Add New User</a>

<h2>User List</h2>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Action</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM users");

while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
<td><?= $row['id']; ?></td>
<td><?= $row['name']; ?></td>
<td><?= $row['email']; ?></td>
<td>
<a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |
<a href="delete.php?id=<?= $row['id']; ?>"
   onclick="return confirm('Are you sure you want to delete this user?')"
   style="background:red;">
   Delete
</a>
</td>
</tr>
<?php } ?>

</table>

</body>
</html>
