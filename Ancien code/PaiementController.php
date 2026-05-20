<?php
// controllers/PaiementController.php

session_start();

require_once 'models/Inscription.php';

// Vérifier l'ID dans l'URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Si ID invalide → retour accueil
if ($id <= 0) {
    header('Location: index.php');
    exit();
}

// Récupérer l'inscription
$inscription = Inscription::getById($id);

// Vérifier si l'inscription existe
if (!$inscription) {
    die("Inscription introuvable.");
}

// Variable erreur paiement
$erreur_paiement = false;

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupérer le mode de paiement
    $mode = $_POST['mode'] ?? '';

    // Paiement accepté
    if ($mode === 'ok') {

        // Mettre à jour le statut paiement
        Inscription::marquerPaye($id);

        // Stocker les données en session
        $_SESSION['paiement_ok'] = true;
        $_SESSION['inscription_id'] = $id;
        $_SESSION['formation_titre'] = $inscription['formation_titre'];
        $_SESSION['etudiant_prenom'] = $inscription['prenom'];

        // Redirection vers page succès
        header('Location: index.php?page=succes&id=' . $id);
        exit();

    } else {

        // Paiement refusé
        $erreur_paiement = true;
    }
}

// Charger la vue paiement
require 'views/paiement.php';
?>