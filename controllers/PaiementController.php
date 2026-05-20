<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/Inscription.php';

$inscription_id = (int) ($_GET['inscription_id'] ?? ($_GET['id'] ?? 0));
$inscription    = Inscription::getById($inscription_id);

if (!$inscription) {
    redirect('formations');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = $_POST['mode'] ?? '';
    $method = $_POST['payment_method'] ?? 'Carte bancaire';
    $allowedMethods = ['Carte bancaire', 'Virement', 'Espèces'];

    if (!in_array($method, $allowedMethods, true)) {
        $method = 'Carte bancaire';
    }

    if ($mode === 'ok') {
        Inscription::marquerPaye($inscription_id);
        Inscription::enregistrerPaiement($inscription_id, 'Paye', $method);

        $_SESSION['inscription_id'] = $inscription_id;
        $_SESSION['formation_titre'] = $inscription['formation_titre'];
        $_SESSION['etudiant_prenom'] = $inscription['prenom'];

        redirect('cours', ['inscription_id' => $inscription_id]);
    }

    Inscription::marquerEchoue($inscription_id);
    Inscription::enregistrerPaiement($inscription_id, 'Echoue', $method);
    $erreur_paiement = true;
    $inscription = Inscription::getById($inscription_id);
}

$pageTitle = 'Paiement';
require __DIR__ . '/../views/paiement.php';
