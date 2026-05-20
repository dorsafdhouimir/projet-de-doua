<?php
$pageTitle = 'Mes cours';
require __DIR__ . '/partials/header.php';

$prenom = $inscription['prenom'] ?? 'Etudiant';
$formationTitre = $inscription['formation_titre'] ?? 'Votre formation';
$chapitres = $chapitres ?? [];
?>

<section class="access-hero">
    <div class="access-hero-inner">
        <p class="breadcrumb access-breadcrumb">
            <a href="index.php">Accueil</a> &rsaquo; Mes cours
        </p>
        <h1>Bienvenue, <?= htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8') ?> !</h1>
        <p>Formation : <strong><?= htmlspecialchars($formationTitre, ENT_QUOTES, 'UTF-8') ?></strong></p>
    </div>
</section>

<main class="access-page">
    <section class="access-program">
        <span class="section-tag">Votre programme</span>
        <h2>Chapitres disponibles</h2>
        <p class="access-subtitle">Suivez les chapitres dans l'ordre pour une progression optimale.</p>

        <div class="access-course-list">
            <?php foreach ($chapitres as $i => $ch): ?>
                <article class="access-course-item">
                    <div class="access-course-num"><?= $i + 1 ?></div>
                    <div class="access-course-info">
                        <h3><?= htmlspecialchars($ch['titre'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <span>&#9201; <?= htmlspecialchars($ch['duree'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <a href="#" class="access-start-btn">&#9658; Commencer</a>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="access-actions">
            <a href="index.php?page=formation&id=<?= (int)($inscription['formation_id'] ?? 0) ?>" class="btn-outline">
                Voir le contenu complet
            </a>
            <a href="index.php" class="btn">Retour a l'accueil</a>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
