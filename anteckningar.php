<?php
session_start();

if (!isset($_SESSION["anvandare"])) {
    header("Location: login.php");
    exit;
}

$fil = "anteckningar.txt";
$fel = "";

if (isset($_POST["visningsnamn"]) && !empty($_POST["visningsnamn"])) {
    setcookie("visningsnamn", $_POST["visningsnamn"], time() + 60 * 60 * 24 * 30);
    header("Location: anteckningar.php");
    exit;
}

if (isset($_POST["anteckning"])) {
    $text = trim($_POST["anteckning"]);

    if (empty($text)) {
        $fel = "Du måste skriva något.";
    } else {
        $handle = fopen($fil, "a");
        fwrite($handle, $text . "\n");
        fclose($handle);
        header("Location: anteckningar.php");
        exit;
    }
}

$namn = $_SESSION["anvandare"];
if (isset($_COOKIE["visningsnamn"])) {
    $namn = $_COOKIE["visningsnamn"];
}
?>
<h1>Mina anteckningar</h1>
<p>Hej <?php echo htmlspecialchars($namn); ?>! <a href="logout.php">Logga ut</a></p>

<h3>Inställningar</h3>
<form method="post">
    Visningsnamn: <input type="text" name="visningsnamn">
    <button type="submit">Spara</button>
</form>

<h3>Ny anteckning</h3>
<form method="post">
    <input type="text" name="anteckning" size="50">
    <button type="submit">Spara anteckning</button>
</form>
<p><?php echo $fel; ?></p>

<h3>Sparade anteckningar</h3>
<ul>
<?php
if (file_exists($fil) && filesize($fil) > 0) {
    $handle = fopen($fil, "r");
    $innehall = fread($handle, filesize($fil));
    fclose($handle);

    $rader = explode("\n", trim($innehall));
    foreach ($rader as $rad) {
        echo "<li>" . htmlspecialchars($rad) . "</li>";
    }
}
?>
</ul>