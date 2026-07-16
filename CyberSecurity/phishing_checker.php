<?php include("header.php"); ?>

<div class="login-box">
    <h2>Phishing Website Checker</h2>

    <form method="post">
        <input type="text" name="url" placeholder="Enter Website URL" required><br><br>
        <button type="submit">Check Website</button>
    </form>

<?php
if(isset($_POST['url'])){
    $url = strtolower($_POST['url']);

    if(strpos($url,"http://")!==false){
        echo "<p style='color:red;'>⚠ Unsafe Website (HTTP)</p>";
    }
    elseif(strpos($url,"https://")!==false){
        echo "<p style='color:lime;'>✅ Secure Website (HTTPS)</p>";
    }
    else{
        echo "<p style='color:orange;'>⚠ Invalid URL</p>";
    }
}
?>

</div>

<?php include("footer.php"); ?>