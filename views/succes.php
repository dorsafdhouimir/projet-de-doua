<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/Inscription.php';

$inscriptionId = isset($_GET['inscription_id']) ? (int) $_GET['inscription_id'] : 0;
$inscription = $inscriptionId > 0 ? Inscription::getById($inscriptionId) : false;

$pageTitle = 'Inscription confirmee';
require __DIR__ . '/partials/header.php';
?>

<main class="succes-page">
    <div class="steps">
        <div class="step done">
            <span class="step-num">&#10003;</span>
            <span>Inscription</span>
        </div>
        <div class="step done">
            <span class="step-num">&#10003;</span>
            <span>Paiement</span>
        </div>
        <div class="step active">
            <span class="step-num">3</span>
            <span>Confirmation</span>
        </div>
    </div>

    <section class="succes-card">
        <div class="succes-icon">&#10003;</div>
        <h1>Felicitations !</h1>
        <p>
            Votre inscription a ete confirmee avec succes.
            <?php if ($inscription): ?>
                Un e-mail de confirmation sera envoye a
                <strong><?= htmlspecialchars($inscription['email'], ENT_QUOTES, 'UTF-8') ?></strong>.
            <?php endif; ?>
        </p>

        <?php if ($inscription): ?>
            <div class="success-details">
                <div class="success-row">
                    <span>Apprenant</span>
                    <strong><?= htmlspecialchars($inscription['prenom'] . ' ' . $inscription['nom'], ENT_QUOTES, 'UTF-8') ?></strong>
                </div>
                <div class="success-row">
                    <span>Formation</span>
                    <strong><?= htmlspecialchars($inscription['formation_emoji'] . ' ' . $inscription['formation_titre'], ENT_QUOTES, 'UTF-8') ?></strong>
                </div>
                <div class="success-row">
                    <span>Statut</span>
                    <strong class="success-paid">&#10003; Paye</strong>
                </div>
                <div class="success-row">
                    <span>Date</span>
                    <strong><?= date('d/m/Y H:i') ?></strong>
                </div>
            </div>
        <?php endif; ?>

        <div class="succes-btns">
            <?php if ($inscription): ?>
                <a href="<?= BASE_URL ?>?page=cours&inscription_id=<?= (int)$inscription['id'] ?>" class="btn">
                    Acceder a mes cours
                </a>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>" class="btn">&#8962; Retour a l'accueil</a>
            <a href="<?= BASE_URL ?>?page=formations" class="btn-outline">&#128218; Autres formations</a>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
