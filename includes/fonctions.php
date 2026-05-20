<?php
declare(strict_types=1);

function niveauBadge(string $niveau): string
{
    return match($niveau) {
        'Débutant'      => 'badge-green',
        'Intermédiaire' => 'badge-blue',
        'Avancé'        => 'badge-orange',
        default         => 'badge-blue',
    };
}

function niveauBadge2(string $niveau): string
{
    return niveauBadge($niveau);
}

function e(string $str): string
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}