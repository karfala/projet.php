<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des exercices PHP - BIG2</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        header, footer { background: #f4f4f4; padding: 15px; text-align: center; }
        ul { list-style-type: none; padding: 0; }
        li { margin: 8px 0; }
        a { text-decoration: none; color: #007BFF; }
        a:hover { text-decoration: underline; }
        .global-link { margin-top: 20px; font-weight: bold; }
    </style>
</head>
<body>

<header>
    <h1>Liste des exercices PHP - BIG2</h1>
    <p>
        Cette page présente la série d'exercices du module PHP-MySQL.<br>
        Chaque exercice est accessible via un lien menant à une page spécifique.
    </p>
</header>

<main>
    <h2>Exercices disponibles</h2>

    <ul>
        <?php
        // Tableau des exercices
        $exercices = [
            1 => "Palindrome",
            2 => "Multiple de 3 et de 5",
            3 => "Tirages aléatoires",
            4 => "PPCM",
            5 => "Cercle",
            6 => "Diviseurs d’un nombre",
            7 => "Nombre parfait",
            8 => "Moyenne, max et min",
            9 => "Tableau associatif",
            10 => "Voyelles et consonnes",
            11 => "Jours restants dans l’année",
            12 => "Formulaire adresse client",
            13 => "Tableau d’entiers",
            14 => "Calcul de la TVA",
            15 => "Redirection par choix",
            16 => "Fonction de formatage",
            17 => "Fonction sinus"
        ];

        // Génération dynamique des liens
        foreach ($exercices as $num => $titre) {
            echo "<li><a href='exercice{$num}.php'>Exercice {$num} : {$titre}</a></li>";
        }
        ?>
    </ul>

    <!-- Lien global -->
    
</main>

<footer>
    <p>&copy; <?php echo date("Y"); ?> - BIG2 | Institut Africain de Management</p>
</footer>

</body>
</html>