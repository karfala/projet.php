<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cercle dynamique</title>
</head>
<body>
    <h2>Calcul des propriétés d’un cercle</h2>

    <!-- Formulaire HTML -->
    <form method="post">
        <label for="rayon">Entrez le rayon du cercle :</label>
        <input type="number" name="rayon" id="rayon" step="any" required>
        <button type="submit">Calculer</button>
    </form>

    <?php
    if (isset($_POST['rayon'])) {
        $rayon = $_POST['rayon'];

        $diametre = 2 * $rayon;
        $perimetre = 2 * pi() * $rayon;
        $surface = pi() * pow($rayon, 2);

        echo "<p>Diamètre : $diametre</p>";
        echo "<p>Périmètre : $perimetre</p>";
        echo "<p>Surface : $surface</p>";
    }
    ?>
</body>
</html>