<?php
if (isset($_POST["namn"])) {
    setcookie("namn", $_POST["namn"], time() + 30);
    header("Location: ovning10.php");
    exit;
}

if (isset($_GET["radera"])) {
    setcookie("namn", "", time() - 3600);
    header("Location: ovning10.php");
    exit;
}

if (isset($_COOKIE["namn"])) {
    echo "<p>Välkommen tillbaka, " . htmlspecialchars($_COOKIE["namn"]) . "!</p>";
    echo '<a href="ovning10.php?radera=1">Radera cookien</a>';
} else {
    echo "<p>Ingen cookie sparad.</p>";
}
?>
<form method="post">
    Ditt namn: <input type="text" name="namn">
    <button type="submit">Spara</button>
</form>