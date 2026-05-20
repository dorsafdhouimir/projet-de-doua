<?php
$pageTitle = 'Paiement';
require __DIR__ . '/partials/header.php';

$inscription = $inscription ?? [];
?>

<section class="page-hero">
    <div class="page-hero-inner">
        <p class="breadcrumb">
            <a href="index.php">Accueil</a> &rsaquo;
            <a href="index.php?page=formations">Formations</a> &rsaquo;
            Paiement
        </p>
        <h1>Simulation de paiement</h1>
        <p class="page-hero-desc">
            R&eacute;capitulatif de votre inscription. Choisissez le r&eacute;sultat du paiement pour simuler le tunnel complet.
        </p>
    </div>
</section>

<section class="paiement-page">
    <?php if (!empty($erreur_paiement)): ?>
        <div class="alert alert-error">
            <strong>Paiement refus&eacute;.</strong> Veuillez r&eacute;essayer ou modifier votre inscription.
        </div>
    <?php endif; ?>

    <div class="paiement-card">
        <p class="form-section-title">R&eacute;capitulatif de la commande</p>

        <div class="recap-box">
            <div class="recap-row">
                <span>&Eacute;tudiant</span>
                <span><?= htmlspecialchars($inscription['prenom'] . ' ' . $inscription['nom'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div class="recap-row">
                <span>E-mail</span>
                <span><?= htmlspecialchars($inscription['email'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div class="recap-row">
                <span>Formation</span>
                <span><?= htmlspecialchars($inscription['formation_titre'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div class="recap-row recap-total">
                <span>Total &agrave; payer</span>
                <span><?= number_format((float)$inscription['formation_prix'], 2, ',', ' ') ?> DT</span>
            </div>
        </div>

        <form method="POST" action="index.php?page=paiement&inscription_id=<?= (int)$inscription['id'] ?>">
            <p class="form-section-title">Simulation du paiement</p>
            <p class="paiement-note">
                Aucun vrai paiement n'est effectu&eacute;. Choisissez un mode, puis simulez une r&eacute;ussite ou un refus.
            </p>

            <div class="payment-methods" aria-label="Mode de paiement">
                <label class="payment-method active-method">
                    <input type="radio" name="payment_method" value="Carte bancaire" checked>
                    <span>Carte bancaire</span>
                    <small>**** **** **** 4242</small>
                </label>
                <label class="payment-method">
                    <input type="radio" name="payment_method" value="Virement">
                    <span>Virement</span>
                    <small>R&eacute;f&eacute;rence simul&eacute;e</small>
                </label>
                <label class="payment-method">
                    <input type="radio" name="payment_method" value="Esp&egrave;ces">
                    <span>Esp&egrave;ces</span>
                    <small>Paiement au centre</small>
                </label>
            </div>

            <div class="paiement-btns">
                <button type="submit" name="mode" value="ok" class="btn-paiement btn-paiement-ok">
                    &#10004; Paiement r&eacute;ussi
                </button>
                <button type="submit" name="mode" value="refuse" class="btn-paiement btn-paiement-ko">
                    &#10006; Paiement refus&eacute;
                </button>
            </div>
        </form>

        <a href="index.php?page=inscription&formation_id=<?= (int)$inscription['formation_id'] ?>" class="form-back">
            &larr; Modifier mon inscription
        </a>
    </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
