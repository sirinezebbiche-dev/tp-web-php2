<?php
// Slide 14 : démarrer la session avant toute utilisation des données.
session_start();

// Slide 30 : récupérer l'identifiant envoyé par POST ou fournir une chaîne vide.
$idSelectionne = '';
if (isset($_POST['id'])) {
    if (is_array($_POST['id'])) {
        $idSelectionne = (string) ($_POST['id'][0] ?? '');
    } else {
        $idSelectionne = (string) $_POST['id'];
    }
} elseif (isset($_GET['id'])) {
    $idSelectionne = (string) $_GET['id'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="formPage">
        <form class="personForm" action="deletePerson.php" method="post">
            <h1>Supprimer une personne</h1>

            <label for="id">ID :</label>
            <!-- Slide 12 : champ name="id" demandé dans le sujet. -->
            <input id="id" type="number" name="id" min="1" step="1" value="<?php echo htmlspecialchars($idSelectionne, ENT_QUOTES, 'UTF-8'); ?>" required>

            <div class="formActions">
                <button type="submit" class="button delete">Supprimer</button>
                <a class="button cancel" href="index.php">Annuler</a>
            </div>
        </form>
    </main>
</body>
</html>
