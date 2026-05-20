<?php
$pageTitle = $formation['titre'] ?? 'Formation';
require __DIR__ . '/partials/header.php';

$formationId = (int) ($formation['id'] ?? 0);
$title = htmlspecialchars($formation['titre'] ?? '', ENT_QUOTES, 'UTF-8');
$description = htmlspecialchars($formation['description'] ?? '', ENT_QUOTES, 'UTF-8');
$category = htmlspecialchars($formation['categorie'] ?? 'Formation', ENT_QUOTES, 'UTF-8');
$level = htmlspecialchars($formation['niveau'] ?? '', ENT_QUOTES, 'UTF-8');
$duration = htmlspecialchars($formation['duree'] ?? '', ENT_QUOTES, 'UTF-8');
$price = number_format((float) ($formation['prix'] ?? 0), 2, ',', ' ');
?>

<section class="formation-detail-hero">
    <div class="formation-detail-hero-inner">
        <p class="breadcrumb">
            <a href="index.php">Accueil</a> &rsaquo;
            <a href="index.php?page=formations">Formations</a> &rsaquo;
            <?= $title ?>
        </p>

        <div class="formation-detail-grid">
            <div>
                <span class="section-tag"><?= $category ?></span>
                <h1><?= $title ?></h1>
                <p class="formation-detail-intro"><?= $description ?></p>

                <div class="detail-actions">
                    <a href="index.php?page=inscription&formation_id=<?= $formationId ?>" class="btn">
                        S'inscrire maintenant
                    </a>
                    <a href="#programme" class="btn-outline">Voir le programme</a>
                </div>
            </div>

            <aside class="formation-summary">
                <div class="summary-row">
                    <span>Duree</span>
                    <strong><?= $duration ?></strong>
                </div>
                <div class="summary-row">
                    <span>Niveau</span>
                    <strong><?= $level ?></strong>
                </div>
                <div class="summary-row">
                    <span>Prix</span>
                    <strong><?= $price ?> DT</strong>
                </div>
                <div class="summary-row">
                    <span>Certificat</span>
                    <strong>Inclus</strong>
                </div>
            </aside>
        </div>
    </div>
</section>

<main class="formation-detail-page">
    <section class="detail-section">
        <h2>Introduction a la formation</h2>
        <p><?= htmlspecialchars($detail['intro'], ENT_QUOTES, 'UTF-8') ?></p>
    </section>

    <section class="detail-section">
        <h2>Ce que l'etudiant va apprendre</h2>
        <div class="detail-list-grid">
            <?php foreach ($detail['learn'] as $item): ?>
                <div class="detail-check">&#10003; <?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="detail-section" id="programme">
        <h2>Programme detaille</h2>
        <div class="program-list">
            <?php foreach ($detail['program'] as $index => $item): ?>
                <div class="program-item">
                    <span><?= $index + 1 ?></span>
                    <strong><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="detail-two-cols">
        <div class="detail-section">
            <h2>Competences acquises</h2>
            <ul class="detail-bullets">
                <?php foreach ($detail['skills'] as $item): ?>
                    <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="detail-section">
            <h2>Prerequis</h2>
            <ul class="detail-bullets">
                <li>Avoir une motivation claire pour apprendre</li>
                <li>Savoir utiliser un ordinateur</li>
                <li>Aucune experience avancee n'est obligatoire</li>
            </ul>
        </div>
    </section>

    <section class="detail-two-cols">
        <div class="detail-section">
            <h2>Technologies utilisees</h2>
            <div class="tech-tags">
                <?php foreach ($detail['technologies'] as $item): ?>
                    <span><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></span>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="detail-section">
            <h2>Exercices et projets pratiques</h2>
            <p>Chaque module contient des exercices guides, des ateliers courts et un projet final pour valider les competences.</p>
        </div>
    </section>

    <section class="detail-two-cols">
        <div class="detail-section">
            <h2>Certificat a la fin</h2>
            <p>Un certificat Forma Desk est delivre apres la validation du projet final et de la participation aux ateliers.</p>
        </div>

        <div class="detail-section">
            <h2>Formateur</h2>
            <p><?= htmlspecialchars($detail['trainer'], ENT_QUOTES, 'UTF-8') ?> avec une approche orientee pratique et projet.</p>
        </div>
    </section>

    <section class="detail-section">
        <h2>FAQ</h2>
        <details open>
            <summary>Est-ce que la formation est adaptee aux debutants ?</summary>
            <p>Oui, le programme commence par les bases puis avance progressivement vers la pratique.</p>
        </details>
        <details>
            <summary>Est-ce que je vais travailler sur un projet ?</summary>
            <p>Oui, un projet final permet de mettre en pratique les notions vues pendant la formation.</p>
        </details>
        <details>
            <summary>Comment se fait l'inscription ?</summary>
            <p>Vous cliquez sur le bouton d'inscription, vous remplissez le formulaire, puis vous passez par la simulation de paiement.</p>
        </details>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
