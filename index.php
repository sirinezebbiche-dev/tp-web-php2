<?php
// Slide 14 : démarrer une session avant toute sortie HTML.
session_start();

// Slide 25 : déclarer les données initiales dans un tableau associatif.
// Les personnes sont conservées dans la session pour permettre les modifications entre les pages.
if (!isset($_SESSION['persons'])) {
    $_SESSION['persons'] = [
        ['nom' => 'nom1', 'prenom' => 'prenom1', 'points' => 5],
        ['nom' => 'nom2', 'prenom' => 'prenom2', 'points' => 10],
        ['nom' => 'nom3', 'prenom' => 'prenom3', 'points' => 15],
    ];
}

$persons = $_SESSION['persons']; // Slide 25 : tableau associatif utilisé par la vue.
$lignes = count($persons);       // Slide 33 : compter les éléments d'un tableau.
$points = 0;
$personsJson = json_encode(
    $persons,
    JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
);

if ($personsJson === false) {
    throw new RuntimeException('Impossible de préparer le tableau pour la console : ' . json_last_error_msg());
}

// Slide 45 : parcourir le tableau avec foreach pour calculer le total des points.
foreach ($persons as $person) {
    $points += (int) $person['points'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP6 - PHP - Personnes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="index-page">
    <main id="p1" class="app">
        <form class="inlineAddForm" action="addPerson.php" method="post">
            <label for="nom">Nom:</label>
            <input id="nom" type="text" name="nom" required>
            <label for="prenom">Prénom:</label>
            <input id="prenom" type="text" name="prenom" required>
            <label for="points">Points:</label>
            <input id="points" type="number" name="points" min="0" step="1" required>
            <button type="submit" class="button add">Ajouter</button>
        </form>

        <form id="deleteSelection" action="deletePerson.php" method="post">
            <table id="personsTable">
                <thead>
                    <tr>
                        <th class="col_number">N°</th>
                        <th class="col_text">Nom</th>
                        <th class="col_text">Prénom</th>
                        <th class="col_number">Points</th>
                        <th class="col_chkbox">Select</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Slide 45 : boucle foreach pour générer les lignes dynamiquement.
                    foreach ($persons as $numero => $person):
                        $numeroAffiche = $numero + 1;
                    ?>
                        <tr class="row">
                            <td class="col_number"><?php echo $numeroAffiche; ?></td>
                            <td class="col_text"><?php echo htmlspecialchars($person['nom'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="col_text"><?php echo htmlspecialchars($person['prenom'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="col_number"><?php echo (int) $person['points']; ?></td>
                            <td class="col_chkbox">
                                <input type="checkbox" name="id[]" value="<?php echo $numeroAffiche; ?>" aria-label="Sélectionner la ligne <?php echo $numeroAffiche; ?>">
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div id="p2" class="summary">
                <span id="lignes"><?php echo $lignes; ?> ligne(s)</span>
                <strong id="points">Total point(s) = <?php echo $points; ?></strong>
            </div>

            <div id="p3" class="controls">
                <button type="button" class="button console" id="consoleTable">Console Tableau</button>
                <button type="submit" class="button delete">Supprimer</button>
            </div>
            <p id="consoleMessage" class="message" role="status" aria-live="polite" hidden></p>
        </form>
    </main>
    <script>
        const persons = <?php echo $personsJson; ?>;
        const consoleButton = document.getElementById('consoleTable');
        const message = document.getElementById('consoleMessage');

        function showMessage(text) {
            message.textContent = text;
            message.hidden = false;
        }

        consoleButton.addEventListener("click", () => {
            console.table(persons);
            showMessage("Le tableau a été affiché dans la console.");
        });
    </script>
</body>
</html>
