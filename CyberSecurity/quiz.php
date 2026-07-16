<?php include("header.php"); ?>
<div class="login-box">
    <h2>Cyber Security Quiz</h2>

    <form method="post">

        <p>1. Which protocol is secure?</p>

        <input type="radio" name="q1" value="HTTP"> HTTP<br>
        <input type="radio" name="q1" value="HTTPS"> HTTPS<br><br>

        <button type="submit">Submit</button>

    </form>

<?php
if(isset($_POST['q1'])){
    if($_POST['q1']=="HTTPS"){
        echo "<p style='color:lime;'>✅ Correct Answer</p>";
    }else{
        echo "<p style='color:red;'>❌ Wrong Answer</p>";
    }
}
?>

</div>
<?php include("footer.php"); ?>