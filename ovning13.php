<?php
$fil = "gastbok.txt";

if (isset($_POST["text"]) && !empty($_POST["text"])) {
    $handle = fopen($fil, "a");
    fwrite($handle, $_POST["text"] . "\n");
    fclose($handle);
    header("Location: ovning13.php");
    exit;
}
?>
<h2>Gästbok</h2>
<form method="post">
    <input type="text" name="text">
    <button type="submit">Lägg till</button>
</form>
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