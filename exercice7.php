<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nombre parfait</title>
</head>
<body>
    <h2>Vérification d’un nombre parfait</h2>

    <!-- Formulaire HTML -->
    <form method="post">
        <label for="nombre">Entrez un nombre :</label>
        <input type="number" name="nombre" id="nombre" required>
        <button type="submit">Tester</button>
    </form>

    <?php
    if (isset($_POST['nombre'])) {
        $nombre = $_POST['nombre'];
        $somme = 0;

        // Calcul de la somme des diviseurs propres
        for ($i = 1; $i < $nombre; $i++) {
            if ($nombre % $i == 0) {
                $somme += $i;
            }
        }

        // Vérification si le nombre est parfait
        if ($somme == $nombre) {
            echo "<p>✅ Le nombre $nombre est parfait.</p>";
        } else {
            echo "<p>❌ Le nombre $nombre n'est pas parfait.</p>";
        }
    }
    ?>
</body>
</html>