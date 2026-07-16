<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php
include("../db.php");

if(isset($_GET['search']))
{
    $search = $_GET['search'];

$result = mysqli_query($conn,
"SELECT * FROM users WHERE name LIKE '%$search%' ORDER BY name ASC");
}
else
{
    $result = mysqli_query($conn,"SELECT * FROM users ORDER BY name ASC");
}
?>
<form method="GET">
    <input type="text" name="search" placeholder="Search Name">
    <input type="submit" value="Search">
</form>
<br>
<h2>Registered Users</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Action</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
    echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['name']."</td>";
    echo "<td>".$row['email']."</td>";
    echo "<td><a href='edit.php?id=".$row['id']."'>Edit</a> | <a href='delete.php?id=".$row['id']."'>Delete</a></td>";
    echo "</tr>";
}
?>
</table>

<div class="login-box">
    <h2>Admin Panel</h2>
    <p>Welcome, <?php echo $_SESSION['email']; ?></p>

    <a href="../index.php"><button>Home</button></a>
    <br><br>
    <a href="../logout.php"><button>Logout</button></a>
</div>

</body>
</html>