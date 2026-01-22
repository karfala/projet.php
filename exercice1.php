<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Palindrome </title>
</head>
<body>
    <form method="post">
        <label for="mot">Entrez un mot :</label>
        <input type="text" name="mot" id="mot" required>
        <button type="submit">Vérifier</button>
    </form>

    <?php
    if (isset($_POST['mot'])) {
        $mot = $_POST['mot'];
        $motInverse = strrev($mot);

        if ($mot === $motInverse) {
            echo "Le mot $mot est un palindrome.";
        } else {
            echo "Le mot $mot n'est pas un palindrome.";
        }
    }
    ?>
</body>
</html>