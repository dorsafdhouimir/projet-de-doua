<?php
require 'includes/connexion.php';
$pdo = getConnexion();

// ── Niveau filter ──
$niveau = $_GET['niveau'] ?? '';

// ── Emoji + detail page mapping (extend as needed) ──
$emojiMap = [
    'Intelligence Artificielle' => '🤖',
    'Cybersécurité'             => '🔐',
    'Data Science'              => '📊',
    'Développement Web'         => '🌐',
    'Cloud Computing'           => '☁️',
    'DevOps'                    => '⚙️',
];

$pageMap = [
    'Intelligence Artificielle' => 'formation_ai.html',
    'Cybersécurité'             => 'formation_cyber.html',
    'Data Science'              => 'formation_ds.html',
];

// ── Query ──
if (!empty($niveau)) {
    $stmt = $pdo->prepare('SELECT * FROM formations WHERE niveau = ? ORDER BY id ASC');
    $stmt->execute([$niveau]);
} else {
    $stmt = $pdo->query('SELECT * FROM formations ORDER BY id ASC');
}
$formations = $stmt->fetchAll();

// ── Active filter label ──
$niveaux = ['Débutant', 'Intermédiaire', 'Avancé'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nos Formations — FormaDesk</title>
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <link rel="stylesheet" href="stylee.css">
</head>
<body>

    <nav>
        <div class="nav-container">
            <a href="index.html" class="logo">Forma<span>Pro</span></a>
            <ul>
                <li><a href="index.html">Accueil</a></li>
                <li><a href="formations.php">Formations</a></li>
                <li><a href="inscription.html" class="btn-nav">S'inscrire</a></li>
            </ul>
        </div>
    </nav>

    <div class="formations-page-hero">
        <div class="formations-container" style="padding-top:0; padding-bottom:0;">
            <h1>📚 Nos Formations</h1>
            <p>Découvrez toutes nos formations professionnelles gratuites en numérique.</p>
        </div>
    </div>

    <div class="formations-container">

        <!-- Filter bar -->
        <div class="filter-bar">
            <span>Filtrer :</span>
            <a href="formations.php"
               class="filter-btn <?= empty($niveau) ? 'active' : '' ?>">Toutes</a>
            <?php foreach ($niveaux as $n): ?>
            <a href="formations.php?niveau=<?= urlencode($n) ?>"
               class="filter-btn <?= $niveau === $n ? 'active' : '' ?>">
                <?= htmlspecialchars($n) ?>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Grid -->
        <div class="formations-grid">

        <?php if (empty($formations)): ?>
            <div class="empty-state">
                <h3>Aucune formation trouvée</h3>
                <p>Essayez un autre filtre ou revenez plus tard.</p>
            </div>

        <?php else: ?>
            <?php foreach ($formations as $f):
                $titre   = htmlspecialchars($f['titre']);
                $desc    = htmlspecialchars($f['description']);
                $duree   = htmlspecialchars($f['duree']);
                $niv     = htmlspecialchars($f['niveau']);
                $prix    = $f['prix'];
                $places  = isset($f['places_restantes']) ? (int)$f['places_restantes'] : null;
                $total   = isset($f['places_total'])     ? (int)$f['places_total']     : null;
                $format  = isset($f['format'])           ? htmlspecialchars($f['format']) : '';

                $emoji   = $emojiMap[$f['titre']] ?? '📘';
                $detailPage = $pageMap[$f['titre']] ?? ('inscription.php?formation_id=' . $f['id']);

                $nivClass = match($niv) {
                    'Débutant'      => 'niveau-debutant',
                    'Intermédiaire' => 'niveau-intermediaire',
                    'Avancé'        => 'niveau-avance',
                    default         => ''
                };
            ?>
            <div class="formation-card">
                <div class="card-header">
                    <span class="card-emoji"><?= $emoji ?></span>
                    <h2><?= $titre ?></h2>
                    <p><?= $desc ?></p>
                </div>

                <div class="card-body">
                    <div class="card-meta">
                        <span class="badge <?= $nivClass ?>"><?= $niv ?></span>
                        <?php if ($format): ?>
                        <span class="badge"><?= $format ?></span>
                        <?php endif; ?>
                        <span class="badge">📜 Certificat</span>
                    </div>

                    <div class="card-stats">
                        <div class="stat">
                            <div class="stat-label">Durée</div>
                            <div class="stat-value"><?= $duree ?></div>
                        </div>
                        <?php if ($places !== null && $total !== null): ?>
                        <div class="stat">
                            <div class="stat-label">Places</div>
                            <div class="stat-value"><?= $places ?> / <?= $total ?></div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="card-price">
                        <?php if ($prix == 0): ?>
                            Gratuite <span class="free-tag">Programme national</span>
                        <?php else: ?>
                            <?= number_format($prix, 2, ',', ' ') ?> DT
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card-footer">
                    <a href="<?= $detailPage ?>" class="btn-inscrire">Voir la formation →</a>
                </div>
            </div>
            <?php endforeach; ?>

        <?php endif; ?>

        </div><!-- /.formations-grid -->
    </div><!-- /.formations-container -->

    <footer>
        <p>© 2025 FormaDesk — Plateforme de Gestion des Formations</p>
    </footer>

</body>
</html>