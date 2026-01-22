<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formatage de texte dynamique</title>
</head>
<body>
    <h2>Formatage des prénoms</h2>

    <!-- Formulaire pour demander combien de prénoms -->
    <form method="post">
        <label for="nb">Entrez le nombre de prénoms :</label>
        <input type="number" name="nb" id="nb" min="1" required>
        <button type="submit">Valider</button>
    </form>

    <?php
    // Étape 1 : l'utilisateur entre le nombre de prénoms
    if (isset($_POST['nb']) && !isset($_POST['prenoms'])) {
        $nb = $_POST['nb'];

        // Générer un formulaire pour saisir les prénoms
        echo "<form method='post'>";
        echo "<input type='hidden' name='nb' value='$nb'>";
        for ($i = 1; $i <= $nb; $i++) {
            echo "Prénom $i : <input type='text' name='prenoms[]' required><br><br>";
        }
        echo "<button type='submit'>Formatter</button>";
        echo "</form>";
    }

    // Étape 2 : l'utilisateur soumet les prénoms
    if (isset($_POST['prenoms'])) {
        $tab = $_POST['prenoms'];

        // Fonction de formatage
        function formatTexte(&$tab) {
            foreach ($tab as &$valeur) {
                $valeur = ucfirst(strtolower($valeur));
            }
        }

        formatTexte($tab);

        echo "<h3>Résultat :</h3>";
        echo "<pre>";
        print_r($tab);
        echo "</pre>";
    }
    ?>
</body>
</html>