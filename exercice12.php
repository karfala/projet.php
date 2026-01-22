<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form method="post">
Nom : <input type="text" name="nom"><br>
Prénom : <input type="text" name="prenom"><br>
Ville : <input type="text" name="ville"><br>
<input type="submit">
</form>

<?php
if ($_POST) {
    echo $_POST['nom'] . " " . $_POST['prenom'] . " - " . $_POST['ville'];
}
?>
</body>
</html>