<?php
$pageTitle = 'Inscription';
require __DIR__ . '/partials/header.php';

$formation_preselect = $formation_preselect ?? null;
$formations = $formations ?? [];
?>

<section class="form-section">
    <div class="form-card">
        <div class="fp-left">
            <div>
                <div class="fp-badge">Forma Desk Premium</div>
                <h2 class="fp-title">D&eacute;veloppez vos comp&eacute;tences avec les meilleurs experts</h2>
                <p class="fp-subtitle">
                    Rejoignez une communaut&eacute; de professionnels et acc&eacute;dez &agrave; des formations certifi&eacute;es,
                    dispens&eacute;es par des experts reconnus dans leur domaine.
                </p>

                <div class="fp-benefits">
                    <div class="fp-benefit">
                        <div class="fp-check">
                            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        </div>
                        <p>Formations certifi&eacute;es et reconnues &agrave; l'&eacute;chelle nationale</p>
                    </div>
                    <div class="fp-benefit">
                        <div class="fp-check">
                            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        </div>
                        <p>Accompagnement personnalis&eacute; tout au long de votre parcours</p>
                    </div>
                    <div class="fp-benefit">
                        <div class="fp-check">
                            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        </div>
                        <p>Acc&egrave;s illimit&eacute; aux cours en ligne et ressources p&eacute;dagogiques</p>
                    </div>
                </div>
            </div>

            <div class="fp-footer-note">
                Notre &eacute;quipe vous contactera dans les 48h apr&egrave;s r&eacute;ception de votre candidature.
            </div>
        </div>

        <div class="fp-right">
            <div class="fp-form-header">
                <h2>Formulaire d'inscription</h2>
                <p>Tous les champs marqu&eacute;s d'un <span class="req">*</span> sont obligatoires</p>
            </div>

            <?php if (!empty($erreurs)): ?>
                <div class="alert alert-error">
                    <strong>Erreurs d&eacute;tect&eacute;es :</strong>
                    <ul>
                        <?php foreach ($erreurs as $e): ?>
                            <li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php?page=inscription">
                <p class="form-section-title">Informations personnelles</p>

                <div class="form-row">
                    <div class="form-group">
                        <label for="nom">Nom <span class="req">*</span></label>
                        <input type="text" id="nom" name="nom" placeholder="Ex : Ben Ali"
                               value="<?= htmlspecialchars($_POST['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="prenom">Pr&eacute;nom <span class="req">*</span></label>
                        <input type="text" id="prenom" name="prenom" placeholder="Ex : Mohamed"
                               value="<?= htmlspecialchars($_POST['prenom'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Adresse e-mail <span class="req">*</span></label>
                    <input type="email" id="email" name="email" placeholder="Ex : mohamed.benali@email.com"
                           value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>

                <p class="form-section-title">Formation souhait&eacute;e</p>

                <div class="form-group">
                    <label for="formation_id">Choisissez une formation <span class="req">*</span></label>
                    <select id="formation_id" name="formation_id" required>
                        <option value="">&mdash; S&eacute;lectionner une formation &mdash;</option>
                        <?php foreach ($formations as $f): ?>
                            <?php
                            $selectedFormation = (int)($_POST['formation_id'] ?? $formation_preselect) === (int)$f['id'];
                            ?>
                            <option value="<?= (int)$f['id'] ?>" <?= $selectedFormation ? 'selected' : '' ?>>
                                <?= htmlspecialchars($f['titre'], ENT_QUOTES, 'UTF-8') ?>
                                &mdash; <?= number_format((float)$f['prix'], 2, ',', ' ') ?> DT
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Votre niveau actuel</label>
                    <div class="radio-group">
                        <?php foreach (['D&eacute;butant', 'Interm&eacute;diaire', 'Avanc&eacute;'] as $niveau): ?>
                            <label class="radio-label">
                                <input type="radio" name="niveau" value="<?= $niveau ?>" <?= ($_POST['niveau'] ?? '') === $niveau ? 'checked' : '' ?>>
                                <span><?= $niveau ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label>Format pr&eacute;f&eacute;r&eacute;</label>
                    <div class="radio-group">
                        <?php foreach (['Pr&eacute;sentiel', 'En ligne', 'Hybride'] as $format): ?>
                            <label class="radio-label">
                                <input type="radio" name="format" value="<?= $format ?>" <?= ($_POST['format'] ?? '') === $format ? 'checked' : '' ?>>
                                <span><?= $format ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Continuer vers le paiement &rarr;</button>
                <a href="index.php?page=formations" class="form-back">&larr; Retour aux formations</a>
            </form>
        </div>
    </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
