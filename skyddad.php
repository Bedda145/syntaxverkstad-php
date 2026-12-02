<?php
session_start();

if (!isset($_SESSION["anvandare"])) {
    header("Location: login.php");
    exit;
}
?>
<h2>Skyddad sida</h2>
<p>Du är inloggad som <?php echo htmlspecialchars($_SESSION["anvandare"]); ?>.</p>
<a href="logout.php">Logga ut</a>