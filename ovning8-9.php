<?php
$fel = [];
$namn = "";
$alder = "";
$epost = "";

if (isset($_POST["namn"])) {
    $namn = $_POST["namn"];
    $alder = $_POST["alder"];
    $epost = $_POST["epost"];

    if (empty($namn)) {
        $fel[] = "Du måste skriva ett namn.";
    }
    if (filter_var($alder, FILTER_VALIDATE_INT) === false) {
        $fel[] = "Åldern måste vara ett heltal.";
    }
    if (filter_var($epost, FILTER_VALIDATE_EMAIL) === false) {
        $fel[] = "E-postadressen är inte giltig.";
    }
}
?>
<form method="post">
    Namn: <input type="text" name="namn"><br>
    Ålder: <input type="text" name="alder"><br>
    E-post: <input type="text" name="epost"><br>
    <button type="submit">Skicka</button>
</form>
<?php
if (isset($_POST["namn"])) {
    echo "<h3>Utan skydd:</h3>";
    echo $namn;

    echo "<h3>Med htmlspecialchars:</h3>";
    echo htmlspecialchars($namn);

    echo "<h3>Resultat:</h3>";
    if (count($fel) > 0) {
        foreach ($fel as $f) {
            echo "<p>" . $f . "</p>";
        }
    } else {
        echo "<p>Hej " . htmlspecialchars($namn) . ", du är " . htmlspecialchars($alder) . " år och din e-post är " . htmlspecialchars($epost) . "</p>";
    }
}