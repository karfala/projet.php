<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calcul TVA et TTC</title>
</head>
<body>
    <h2>Calcul de la TVA et du prix TTC</h2>

    <!-- Formulaire HTML -->
    <form method="post">
        <label for="ht">Entrez le prix HT :</label>
        <input type="number" name="ht" id="ht" step="any" required>
        <br><br>
        <label for="tva">Entrez le taux de TVA (%) :</label>
        <input type="number" name="tva" id="tva" step="any" required>
        <br><br>
        <button type="submit">Calculer</button>
    </form>

    <?php
    if (isset($_POST['ht']) && isset($_POST['tva'])) {
        $ht = $_POST['ht'];
        $tva = $_POST['tva'];

        $montantTva = $ht * $tva / 100;
        $ttc = $ht + $montantTva;

        echo "<p>Prix HT : $ht</p>";
        echo "<p>TVA ($tva %) : $montantTva</p>";
        echo "<p>Prix TTC : $ttc</p>";
    }
    ?>
</body>
</html>