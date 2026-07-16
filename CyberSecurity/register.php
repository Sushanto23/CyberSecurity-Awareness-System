<?php include("header.php"); ?>
<?php
include("db.php");

if(isset($_POST['register']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users(name,email,password)
            VALUES('$name','$email','$password')";

    if($conn->query($sql))
    {
        echo "<script>alert('Registration Successful');</script>";
    }
    else
    {
        echo "<script>alert('Registration Failed');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="login-box">
    <h2>Register</h2>

    <form method="POST">

        <input type="text" name="name" placeholder="Enter Name" required><br><br>

        <input type="email" name="email" placeholder="Enter Email" required><br><br>

        <input type="password" name="password" placeholder="Enter Password" required><br><br>

        <button type="submit" name="register">Register</button>

    </form>

</div>

<?php include("footer.php"); ?>