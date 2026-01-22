<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personnes dynamiques</title>
</head>
<body>
    <h2>Entrer des informations sur des personnes</h2>

    <!-- Formulaire pour demander combien de personnes -->
    <form method="post">
        <label for="nb">Entrez le nombre de personnes :</label>
        <input type="number" name="nb" id="nb" min="1" required>
        <button type="submit">Valider</button>
    </form>

    <?php
    // Étape 1 : l'utilisateur entre le nombre de personnes
    if (isset($_POST['nb'])) {
        $nb = $_POST['nb'];

        // Générer un formulaire pour saisir les infos de chaque personne
        echo "<form method='post'>";
        echo "<input type='hidden' name='nb' value='$nb'>";
        for ($i = 1; $i <= $nb; $i++) {
            echo "<h3>Personne $i</h3>";
            echo "Nom : <input type='text' name='nom[]' required><br>";
            echo "Prénom : <input type='text' name='prenom[]' required><br>";
            echo "Ville : <input type='text' name='ville[]' required><br>";
            echo "Âge : <input type='number' name='age[]' required><br><br>";
        }
        echo "<button type='submit' name='soumettre'>Enregistrer</button>";
        echo "</form>";
    }

    // Étape 2 : l'utilisateur soumet les infos
    if (isset($_POST['soumettre'])) {
        $noms = $_POST['nom'];
        $prenoms = $_POST['prenom'];
        $villes = $_POST['ville'];
        $ages = $_POST['age'];

        $personnes = [];

        for ($i = 0; $i < count($noms); $i++) {
            $personnes[$noms[$i]] = [
                "prenom" => $prenoms[$i],
                "ville" => $villes[$i],
                "age" => $ages[$i]
            ];
        }

        echo "<h2>Liste des personnes :</h2>";
        echo "<pre>";
        print_r($personnes);
        echo "</pre>";
    }
    ?>
</body>
</html>