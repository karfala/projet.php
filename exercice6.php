<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diviseurs d'un nombre</title>
</head>
<body>
    <h2>Calcul des diviseurs d’un nombre</h2>

    <!-- Formulaire HTML -->
    <form method="post">
        <label for="nombre">Entrez un nombre :</label>
        <input type="number" name="nombre" id="nombre" required>
        <button type="submit">Afficher les diviseurs</button>
    </form>

    <?php
    if (isset($_POST['nombre'])) {
        $nombre = $_POST['nombre'];

        echo "<p>Les diviseurs de $nombre sont :</p>";

        for ($i = 1; $i <= $nombre; $i++) {
            if ($nombre % $i == 0) {
                echo $i . " ";
            }
        }
    }
    ?>
</body>
</html>