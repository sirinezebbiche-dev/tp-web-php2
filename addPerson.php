<?php
// Slide 14 : ouvrir la session qui contient le tableau associatif.
session_start();

// Slide 30 : les variables reçues par POST sont disponibles dans $_POST.
$nom = isset($_POST['nom']) ? trim((string) $_POST['nom']) : '';
$prenom = isset($_POST['prenom']) ? trim((string) $_POST['prenom']) : '';
$points = isset($_POST['points']) ? (int) $_POST['points'] : null;

// Slide 45 : les conditions permettent de valider les données côté serveur.
if ($nom !== '' && $prenom !== '' && $points !== null && $points >= 0) {
    if (!isset($_SESSION['persons']) || !is_array($_SESSION['persons'])) {
        $_SESSION['persons'] = [];
    }

    // Slide 25 : ajouter un nouvel élément au tableau associatif.
    $_SESSION['persons'][] = [
        'nom' => $nom,
        'prenom' => $prenom,
        'points' => $points,
    ];
}

// Slide 38 : redirection HTTP vers la page principale.
header('Location: index.php');
exit;
