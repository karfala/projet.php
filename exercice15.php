<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Exercice 15</title>
</head>
<body>

<h3>Choix utilisateur</h3>

<form method="post">
<select name="choix" required>
<option value="">-- Faites un choix --</option>
<option value="php">PHP</option>
<option value="html">HTML</option>
<option value="css">CSS</option>
</select>
<br><br>
<input type="submit" value="Valider">
</form>

<?php
if (isset($_POST['choix'])) {

$choix = $_POST['choix'];

if ($choix == "php") {
echo "Vous avez choisi <strong>PHP</strong>.";
} elseif ($choix == "html") {
echo "Vous avez choisi <strong>HTML</strong>.";
} elseif ($choix == "css") {
echo "Vous avez choisi <strong>CSS</strong>.";
}
}
?>

</body>
</html>