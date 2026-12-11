<?php
// Slide 14 : démarrer une session pour conserver les données communes.
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="formPage">
        <form class="personForm" action="addPerson.php" method="post">
            <h1>Ajouter une personne</h1>

            <!-- Slide 12 : name="" doit correspondre aux noms attendus par PHP. -->
            <label for="nom">Nom :</label>
            <input id="nom" type="text" name="nom" required>

            <label for="prenom">Prénom :</label>
            <input id="prenom" type="text" name="prenom" required>

            <label for="points">Points :</label>
            <input id="points" type="number" name="points" min="0" step="1" required>

            <div class="formActions">
                <button type="submit" class="button add">Ajouter</button>
                <a class="button cancel" href="index.php">Annuler</a>
            </div>
        </form>
    </main>
</body>
</html>
