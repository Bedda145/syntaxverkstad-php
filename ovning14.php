<?php
if (isset($_FILES["bild"])) {
    echo "<pre>";
    print_r($_FILES["bild"]);
    echo "</pre>";

    $tillatna = ["image/jpeg", "image/png"];

    if ($_FILES["bild"]["error"] !== 0) {
        echo "<p>Något gick fel vid uppladdningen.</p>";
    } elseif (!in_array($_FILES["bild"]["type"], $tillatna)) {
        echo "<p>Bara JPG och PNG är tillåtna.</p>";
    } elseif ($_FILES["bild"]["size"] > 2000000) {
        echo "<p>Filen är för stor (max 2 MB).</p>";
    } else {
        $namn = basename($_FILES["bild"]["name"]);
        move_uploaded_file($_FILES["bild"]["tmp_name"], "uploads/" . $namn);
        echo "<p>Filen är uppladdad!</p>";
        echo '<img src="uploads/' . htmlspecialchars($namn) . '" width="200">';
    }
}
?>
<form method="post" enctype="multipart/form-data">
    <input type="file" name="bild">
    <button type="submit">Ladda upp</button>
</form>