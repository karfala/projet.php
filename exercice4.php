<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPCM dynamique</title>
</head>
<body>
    <h2>Calcul du PPCM de deux nombres</h2>

    <!-- Formulaire HTML -->
    <form method="post">
        <label for="a">Entrez le premier nombre :</label>
        <input type="number" name="a" id="a" required>
        <br><br>
        <label for="b">Entrez le deuxième nombre :</label>
        <input type="number" name="b" id="b" required>
        <br><br>
        <button type="submit">Calculer</button>
    </form>

    <?php
    if (isset($_POST['a']) && isset($_POST['b'])) {
        $a = $_POST['a'];
        $b = $_POST['b'];

        // Fonction PGCD
        function pgcd($x, $y) {
            while ($y != 0) {
                $temp = $y;
                $y = $x % $y;
                $x = $temp;
            }
            return $x;
        }

        // Calcul du PPCM
        $ppcm = ($a * $b) / pgcd($a, $b);

        echo "<p>Le PPCM de $a et $b est : $ppcm</p>";
    }
    ?>
</body>
</html>