<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/Inscription.php';
require_once __DIR__ . '/../models/Formation.php';

$inscription_id = (int)($_GET['inscription_id'] ?? ($_SESSION['inscription_id'] ?? 0));
$inscription = $inscription_id > 0 ? Inscription::getById($inscription_id) : null;

if (!$inscription) {
    redirect('formations');
}

if (($inscription['paiement'] ?? '') !== 'Paye') {
    redirect('paiement', ['inscription_id' => $inscription_id]);
}

$_SESSION['inscription_id'] = $inscription_id;
$_SESSION['formation_titre'] = $inscription['formation_titre'];
$_SESSION['etudiant_prenom'] = $inscription['prenom'];

$formation = Formation::getById((int)$inscription['formation_id']);
$detail = $formation ? Formation::getDetailContent($formation) : null;

$program = $detail['program'] ?? [
    'Introduction et presentation du module',
    'Concepts fondamentaux et theorie de base',
    'Travaux pratiques et exercices guides',
    'Projet final',
];

$durations = ['45 min', '1h 20min', '1h 30min', '2h', '1h 15min', '1h'];
$chapitres = [];
foreach ($program as $index => $title) {
    $chapitres[] = [
        'num' => $index + 1,
        'titre' => $title,
        'duree' => $durations[$index] ?? '1h',
    ];
}

require __DIR__ . '/../views/cours.php';
