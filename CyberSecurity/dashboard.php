<?php include("header.php"); ?>
session_start();

if(!isset($_SESSION['email']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="login-box">
<h2>Welcome</h2>

<p>Login Successful</p>

<p><?php echo $_SESSION['email']; ?></p>

<a href="index.php">Go to Home</a>

</div>

<?php include("footer.php"); ?>