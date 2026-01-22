<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tirage aléatoire</title>
</head>
<body>
    <h2>Simulation de tirages aléatoires</h2>

    <!-- Formulaire pour entrer un nombre -->
    <form method="post">
        <label for="nombre">Entrez un nombre entre 100 et 999 :</label>
        <input type="number" name="nombre" id="nombre" min="100" max="999" required>
        <button type="submit">Lancer</button>
    </form>

    <?php
    if (isset($_POST['nombre'])) {
        $nombreInitial = $_POST['nombre']; // nombre choisi par l'utilisateur
        $compteur = 0;

        // Boucle do...while jusqu'à trouver le nombre
        do {
            $tirage = rand(100, 999);
            $compteur++;
        } while ($tirage != $nombreInitial);

        echo "<p>Le nombre choisi était : $nombreInitial</p>";
        echo "<p>Nombre de tirages nécessaires : $compteur</p>";
    }
    ?>
</body>
</html>