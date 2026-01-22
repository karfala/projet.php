<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calcul du sinus</title>
</head>
<body>
    <h2>Calcul du sinus d’un angle</h2>

    <!-- Formulaire HTML -->
    <form method="post">
        <label for="angle">Entrez un angle :</label>
        <input type="number" name="angle" id="angle" step="any" required>
        <br><br>
        <label for="unite">Choisissez l’unité :</label>
        <select name="unite" id="unite">
            <option value="d">Degrés</option>
            <option value="r">Radians</option>
        </select>
        <br><br>
        <button type="submit">Calculer</button>
    </form>

    <?php
    // Fonction sinus
    function sinus($angle, $unite = "r") {
        if ($unite == "d") {
            $angle = deg2rad($angle); // conversion degrés -> radians
        }
        return sin($angle);
    }

    // Traitement du formulaire
    if (isset($_POST['angle']) && isset($_POST['unite'])) {
        $angle = $_POST['angle'];
        $unite = $_POST['unite'];

        $resultat = sinus($angle, $unite);

        echo "<p>Angle saisi : $angle " . ($unite == "d" ? "degrés" : "radians") . "</p>";
        echo "<p>✅ Sinus = $resultat</p>";
    }
    ?>
</body>
</html>