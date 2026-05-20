<?php
// controllers/FormationController.php
// Recupere toutes les formations et passe les donnees a la vue.

require_once __DIR__ . '/../models/Formation.php';

$formations = Formation::getAll();

require __DIR__ . '/../views/formations.php';
