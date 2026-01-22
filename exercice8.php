<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moyenne, Max et Min dynamiques</title>
</head>
<body>
    <h2>Calcul de la moyenne, du maximum et du minimum</h2>

    <!-- Formulaire HTML -->
    <form method="post">
        <label for="nombres">Entrez une liste de nombres séparés par des virgules :</label><br>
        <input type="text" name="nombres" id="nombres" placeholder="Exemple : 10,5,8,20,3" required>
        <br><br>
        <button type="submit">Calculer</button>
    </form>

    <?php
    if (isset($_POST['nombres'])) {
        // Récupération et transformation de la saisie en tableau
        $input = $_POST['nombres'];
        $tab = array_map('trim', explode(',', $input)); // Nettoie les espaces

        // Conversion en nombres
        $tab = array_map('floatval', $tab);

        // Calculs
        $moyenne = array_sum($tab) / count($tab);
        $max = max($tab);
        $min = min($tab);

        // Affichage
        echo "<p>Moyenne : $moyenne</p>";
        echo "<p>Max : $max</p>";
        echo "<p>Min : $min</p>";
    }
    ?>
</body>
</html>