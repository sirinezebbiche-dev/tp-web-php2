<?php
// Slide 14 : démarrer la session pour lire les mêmes données que index.php.
session_start();

$persons = isset($_SESSION['persons']) && is_array($_SESSION['persons'])
    ? $_SESSION['persons']
    : [];

// Slide 33 : count calcule le nombre de lignes du tableau.
$lignes = count($persons);
$points = 0;

// Slide 45 : boucle foreach pour additionner les points.
foreach ($persons as $person) {
    $points += (int) $person['points'];
}

// Slide 50 : json_encode transforme les trois variables PHP en JSON.
$json = json_encode([
    'persons' => $persons,
    'lignes' => $lignes,
    'points' => $points,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

$consolePersons = [];
foreach ($persons as $index => $person) {
    $consolePersons[] = [
        'id' => $index + 1,
        'nom' => $person['nom'],
        'prenom' => $person['prenom'],
        'points' => (int) $person['points'],
    ];
}

$consoleJson = json_encode(
    $consolePersons,
    JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="jsonPage">
        <h1>Console Tableau</h1>
        <!-- Slide 50 : afficher le contenu JSON encodé par PHP. -->
        <pre id="jsonOutput"><?php echo htmlspecialchars($json !== false ? $json : '{}', ENT_QUOTES, 'UTF-8'); ?></pre>
        <a class="button cancel" href="index.php">Retour</a>
    </main>
    <script>
        const tableau = <?php echo $consoleJson !== false ? $consoleJson : '[]'; ?>;
        console.log(tableau);
        alert('Le tableau a été affiché dans la console.');
    </script>
</body>
</html>
