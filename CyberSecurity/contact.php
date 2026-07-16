
 <?php include("db.php");
 
if(isset($_POST['send'])){

$name=$_POST['name'];
$email=$_POST['email'];
$message=$_POST['message'];

mysqli_query($conn,"INSERT INTO contact(name,email,message)
VALUES('$name','$email','$message')");

echo "<script>alert('Message Sent Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Contact</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="login-box">
<h2>Contact Us</h2>

<form method="post">

<input type="text" name="name" placeholder="Your Name" required><br><br>

<input type="email" name="email" placeholder="Your Email" required><br><br>

<textarea name="message" placeholder="Your Message" required></textarea><br><br>

<button type="submit" name="send">Send</button>

</form>

</div>

<?php include("footer.php"); ?>