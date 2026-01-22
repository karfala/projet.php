<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jours restants jusqu'à la fin de l'année</title>
</head>
<body>
    <h2>Calcul des jours restants</h2>

    <!-- Formulaire HTML -->
    <form method="post">
        <label for="date">Entrez une date (format AAAA-MM-JJ) :</label>
        <input type="date" name="date" id="date" required>
        <button type="submit">Calculer</button>
    </form>

    <?php
    if (isset($_POST['date'])) {
        $date = strtotime($_POST['date']); // date saisie par l'utilisateur
        $annee = date("Y", $date);         // récupérer l'année de la date
        $finAnnee = strtotime("$annee-12-31"); // fin de l'année correspondante

        $joursRestants = ($finAnnee - $date) / (60 * 60 * 24);

        echo "<p>Date choisie : " . date("d-m-Y", $date) . "</p>";
        echo "<p>Jours restants jusqu'au 31/12/$annee : " . floor($joursRestants) . "</p>";
    }
    ?>
</body>
</html>