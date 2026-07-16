<?php include("header.php"); ?>

<div class="login-box">
    <h2>Password Strength Checker</h2>

    <form method="post">
        <input type="password" name="password" placeholder="Enter Password" required><br><br>
        <button type="submit">Check Password</button>
    </form>

<?php
if(isset($_POST['password'])){
    $password = $_POST['password'];

    if(strlen($password) < 8){
        echo "<p style='color:red;'>Weak Password</p>";
    }
    elseif(preg_match('/[A-Z]/',$password) &&
           preg_match('/[0-9]/',$password) &&
           preg_match('/[^A-Za-z0-9]/',$password)){
        echo "<p style='color:lime;'>Strong Password</p>";
    }
    else{
        echo "<p style='color:orange;'>Medium Password</p>";
    }
}
?>

</div>

<?php include("footer.php"); ?>