<?php
// Slide 14 : démarrer la session pour modifier le tableau partagé.
session_start();

// Slide 30 : récupérer les identifiants sélectionnés dans le formulaire.
$submittedIds = $_POST['id'] ?? [];
if (!is_array($submittedIds)) {
    $submittedIds = [$submittedIds];
}

if (isset($_SESSION['persons']) && is_array($_SESSION['persons'])) {
    $indexes = [];

    foreach ($submittedIds as $submittedId) {
        if (!is_scalar($submittedId)) {
            continue;
        }

        $id = filter_var($submittedId, FILTER_VALIDATE_INT);
        if ($id !== false && $id > 0) {
            $indexes[$id - 1] = true;
        }
    }

    // Supprimer les indices du plus grand au plus petit pour éviter leur décalage.
    krsort($indexes);
    foreach (array_keys($indexes) as $index) {
        if (isset($_SESSION['persons'][$index])) {
            unset($_SESSION['persons'][$index]);
        }
    }

    // Slide 33 : array_values réindexe les lignes après la suppression.
    $_SESSION['persons'] = array_values($_SESSION['persons']);
}

// Slide 38 : redirection HTTP vers l'affichage initial.
header('Location: index.php');
exit;
