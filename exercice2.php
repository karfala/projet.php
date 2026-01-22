<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Multiple </title>
</head>
<body>
<form method="POST">
    <label>Entrez un nombre :</label><br>
    <input type="number" name="n">
    <br><br>
    <input type="submit" value="Vérifier">
</form>

<?php
if (!empty($_POST['n'])) {
    $n = $_POST['n'];

    if ($n % 3 == 0 && $n % 5 == 0) {
        echo "Le nombre $n est multiple de 3 et de 5";
    } else {
        echo "Le nombre $n n'est pas multiple de 3 et de 5";
    }
}
?>
</body>
</html>







