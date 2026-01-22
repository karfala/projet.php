<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analyse voyelles et consonnes</title>
</head>
<body>
    <h2>Compter les voyelles et consonnes</h2>

    <!-- Formulaire HTML -->
    <form method="post">
        <label for="chaine">Entrez un mot ou une phrase :</label>
        <input type="text" name="chaine" id="chaine" required>
        <button type="submit">Analyser</button>
    </form>

    <?php
    if (isset($_POST['chaine'])) {
        $chaine = $_POST['chaine'];
        $voyelles = 0;
        $consonnes = 0;

        for ($i = 0; $i < strlen($chaine); $i++) {
            if (in_array(strtolower($chaine[$i]), ['a','e','i','o','u','y'])) {
                $voyelles++;
            } elseif (ctype_alpha($chaine[$i])) {
                $consonnes++;
            }
        }

        echo "<p>Chaîne analysée : $chaine</p>";
        echo "<p>Voyelles : $voyelles</p>";
        echo "<p>Consonnes : $consonnes</p>";
    }
    ?>
</body>
</html>