<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/Formation.php';

$formationId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$formation = $formationId > 0 ? Formation::getById($formationId) : false;

if (!$formation) {
    redirect('formations');
}

$detail = Formation::getDetailContent($formation);

require __DIR__ . '/../views/formation-detail.php';
