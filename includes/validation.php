<?php
declare(strict_types=1);

function validateInscription(array $data): array
{
    $errors = [];

    if (empty(trim($data['nom'] ?? ''))) {
        $errors[] = 'Le nom est requis.';
    }
    if (empty(trim($data['prenom'] ?? ''))) {
        $errors[] = 'Le prénom est requis.';
    }
    if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Adresse e-mail invalide.';
    }
    if (empty($data['formation_id']) || !is_numeric($data['formation_id'])) {
        $errors[] = 'Formation invalide.';
    }

    return $errors;
}