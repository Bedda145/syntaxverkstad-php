<?php
session_start();

$fel = "";

if (isset($_POST["anvandare"])) {
    if ($_POST["anvandare"] === "demo" && $_POST["losenord"] === "1234") {
        $_SESSION["anvandare"] = "demo";
        header("Location: anteckningar.php");
        exit;
    } else {
        $fel = "Fel användarnamn eller lösenord.";
    }
}
?>
<h2>Logga in</h2>
<form method="post">
    Användarnamn: <input type="text" name="anvandare"><br>
    Lösenord: <input type="password" name="losenord"><br>
    <button type="submit">Logga in</button>
</form>
<p><?php echo $fel; ?></p>