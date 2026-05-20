<?php
$pageTitle = 'Formations';
require __DIR__ . '/partials/header.php';

$formations = $formations ?? [];
?>

<section class="page-hero">
    <div class="page-hero-inner">
        <p class="breadcrumb">
            <a href="index.php">Accueil</a> &rsaquo; Formations
        </p>
        <h1>Nos Formations</h1>
        <p class="page-hero-desc">
            Choisissez la formation qui correspond &agrave; vos objectifs.
            Toutes nos formations sont certifiantes et encadr&eacute;es par nos experts.
        </p>
    </div>
</section>

<section class="formations-section">
    <span class="section-tag">Tous nos programmes</span>
    <h2 class="section-title">Formations disponibles</h2>
    <p class="section-sub">
        <?= count($formations) ?> formation<?= count($formations) > 1 ? 's' : '' ?> disponible<?= count($formations) > 1 ? 's' : '' ?>
        &mdash; mises &agrave; jour r&eacute;guli&egrave;rement par nos experts.
    </p>

    <div class="cards-grid">
        <?php if (empty($formations)): ?>
            <p style="color:var(--text-muted);grid-column:1/-1;text-align:center;padding:60px 0;">
                Aucune formation disponible pour le moment.
            </p>
        <?php else: ?>
            <?php foreach ($formations as $f): ?>
                <?php
                $niveau = $f['niveau'] ?? '';
                $niveauClass = match (strtoupper(substr($niveau, 0, 1))) {
                    'D' => 'debutant',
                    'A' => 'avance',
                    default => '',
                };
                $emoji = trim((string)($f['emoji'] ?? ''));
                ?>
                <article class="card">
                    <div class="card-top">
                        <span class="card-icon"><?= $emoji !== '' ? htmlspecialchars($emoji, ENT_QUOTES, 'UTF-8') : '&#128218;' ?></span>
                        <span class="badge <?= $niveauClass ?>">
                            <?= htmlspecialchars($niveau, ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </div>

                    <h3>
                        <a href="index.php?page=formation&id=<?= (int)($f['id'] ?? 0) ?>">
                            <?= htmlspecialchars($f['titre'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </h3>
                    <p><?= htmlspecialchars($f['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>

                    <ul>
                        <li>&#9201; Dur&eacute;e : <?= htmlspecialchars($f['duree'] ?? '', ENT_QUOTES, 'UTF-8') ?></li>
                        <li>&#127991; Cat&eacute;gorie : <?= htmlspecialchars($f['categorie'] ?? 'Formation', ENT_QUOTES, 'UTF-8') ?></li>
                        <li>&#128176; Prix : <?= number_format((float)($f['prix'] ?? 0), 2, ',', ' ') ?> DT</li>
                    </ul>

                    <div class="card-btns">
                        <a href="index.php?page=formation&id=<?= (int)($f['id'] ?? 0) ?>" class="btn-outline">
                            Voir le contenu
                        </a>
                        <a href="index.php?page=inscription&formation_id=<?= (int)($f['id'] ?? 0) ?>" class="btn">
                            S'inscrire &rarr;
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
