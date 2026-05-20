<?php
// Utilisé dans home.php — $formation doit être défini

/**
 * Retourne la classe CSS selon le niveau
 */
function niveauBadge(string $niveau): string
{
    return match (strtolower(trim($niveau))) {
        'débutant'       => 'badge-green',
        'intermédiaire'  => 'badge-orange',
        'avancé'         => 'badge-red',
        default          => 'badge-gray',
    };
}

// Sécurité : s'assurer que $formation est bien défini et est un tableau
if (empty($formation) || !is_array($formation)) {
    return; // Ne rien afficher si les données sont absentes
}

// Valeurs avec fallback pour éviter les notices PHP
$categorie   = htmlspecialchars($formation['categorie']   ?? 'Non classé',  ENT_QUOTES, 'UTF-8');
$niveau      = htmlspecialchars($formation['niveau']      ?? '',             ENT_QUOTES, 'UTF-8');
$titre       = htmlspecialchars($formation['titre']       ?? 'Sans titre',  ENT_QUOTES, 'UTF-8');
$description = htmlspecialchars($formation['description'] ?? '',             ENT_QUOTES, 'UTF-8');
$prix        = number_format((float)($formation['prix']   ?? 0), 2, ',', ' ');
$id          = (int)($formation['id']                     ?? 0);
$badgeClass  = niveauBadge($formation['niveau']           ?? '');
?>

<article class="card course-card">
    <div class="course-body">
        <div class="course-meta">
            <span class="badge badge-blue"><?= $categorie ?></span>
            <span class="badge <?= htmlspecialchars($badgeClass, ENT_QUOTES, 'UTF-8') ?>">
                <?= $niveau ?>
            </span>
        </div>

        <h3><?= $titre ?></h3>
        <p><?= $description ?></p>

        <div class="course-footer">
            <strong><?= $prix ?> DT</strong>

            <?php if ($id > 0): ?>
                <a class="btn btn-primary btn-small"
                   href="<?= BASE_URL ?>?page=inscription&formation_id=<?= $id ?>">
                    S'inscrire
                </a>
            <?php else: ?>
                <span class="btn btn-disabled btn-small">Indisponible</span>
            <?php endif; ?>
        </div>
    </div>
</article>