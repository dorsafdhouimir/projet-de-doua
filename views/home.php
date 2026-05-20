<?php
$pageTitle = 'Accueil';
require __DIR__ . '/partials/header.php';

$formations = $formations ?? [];
?>

<header class="hero">
    <span class="hero-tag">Formations professionnelles certifiantes</span>
    <h1>D&eacute;veloppez vos comp&eacute;tences<br>num&eacute;riques</h1>
    <p>Des formations con&ccedil;ues avec des experts de l'industrie pour vous pr&eacute;parer aux m&eacute;tiers du num&eacute;rique.</p>
    <div class="hero-actions">
        <a href="index.php?page=formations" class="btn-hero">Voir les formations</a>
        <a href="index.php?page=inscription" class="btn-hero-outline">S'inscrire gratuitement</a>
    </div>
</header>

<section class="stats">
    <div class="stats-container">
        <div class="stat">
            <h2>1&nbsp;200+</h2>
            <p>Apprenants actifs</p>
        </div>
        <div class="stat">
            <h2><?= count($formations) ?></h2>
            <p>Formations disponibles</p>
        </div>
        <div class="stat">
            <h2>95%</h2>
            <p>Taux de satisfaction</p>
        </div>
        <div class="stat">
            <h2>48</h2>
            <p>Instructeurs experts</p>
        </div>
    </div>
</section>

<section class="formations-section">
    <span class="section-tag">Nos programmes</span>
    <h2 class="section-title">Formations populaires</h2>
    <p class="section-sub">D&eacute;couvrez nos meilleures formations pl&eacute;biscit&eacute;es par nos apprenants.</p>

    <div class="cards-grid">
        <?php foreach (array_slice($formations, 0, 3) as $f): ?>
            <?php
            $niveau = $f['niveau'] ?? '';
            $niveauClass = match (strtoupper(substr($niveau, 0, 1))) {
                'D' => 'debutant',
                'A' => 'avance',
                default => '',
            };
            $descriptionFull = $f['description'] ?? '';
            $description = function_exists('mb_substr') ? mb_substr($descriptionFull, 0, 100) : substr($descriptionFull, 0, 100);
            $descriptionIsLong = function_exists('mb_strlen') ? mb_strlen($descriptionFull) > 100 : strlen($descriptionFull) > 100;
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
                <p><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?><?= $descriptionIsLong ? '&hellip;' : '' ?></p>

                <ul>
                    <li>&#9201; Dur&eacute;e : <?= htmlspecialchars($f['duree'] ?? '', ENT_QUOTES, 'UTF-8') ?></li>
                    <li>&#127991; Cat&eacute;gorie : <?= htmlspecialchars($f['categorie'] ?? 'Formation', ENT_QUOTES, 'UTF-8') ?></li>
                    <li>&#128176; Prix : <?= number_format((float)($f['prix'] ?? 0), 2, ',', ' ') ?> DT</li>
                </ul>

                <div class="card-btns">
                    <a href="index.php?page=formation&id=<?= (int)($f['id'] ?? 0) ?>" class="btn-outline">Voir le contenu</a>
                    <a href="index.php?page=inscription&formation_id=<?= (int)($f['id'] ?? 0) ?>" class="btn">S'inscrire</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="home-all-btn">
        <a href="index.php?page=formations" class="btn">Voir toutes les formations &rarr;</a>
    </div>
</section>

<section class="cta-section">
    <h2>Pr&ecirc;t &agrave; commencer votre parcours ?</h2>
    <p>Rejoignez plus de 1&nbsp;200 apprenants et transformez votre carri&egrave;re d&egrave;s aujourd'hui.</p>
    <a href="index.php?page=inscription" class="btn">S'inscrire maintenant &rarr;</a>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
