<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/Inscription.php';
require_once __DIR__ . '/../models/Formation.php';

$erreurs = [];
$formations = Formation::getAll();
$formation_preselect = isset($_GET['formation_id']) ? (int)$_GET['formation_id'] : null;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $formation_id = (int)($_POST['formation_id'] ?? 0);

    if ($nom === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if ($prenom === '') {
        $erreurs[] = 'Le prenom est obligatoire.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'Adresse e-mail invalide.';
    }
    if ($formation_id <= 0) {
        $erreurs[] = 'Veuillez choisir une formation.';
    }

    if (empty($erreurs)) {
        try {
            $id = Inscription::create([
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'formation_id' => $formation_id,
            ]);

            redirect('paiement', ['inscription_id' => $id]);
        } catch (Throwable $e) {
            $erreurs[] = $e->getMessage();
        }
    }
}

require __DIR__ . '/../views/inscription.php';
