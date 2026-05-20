<?php
// Connexion & récupération des formations — adapter selon votre config
// require_once 'includes/db.php';
// $stmt = $pdo->query("SELECT id, titre, prix FROM formations ORDER BY titre");
// $formations = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Données d'exemple si la BDD n'est pas connectée (à supprimer en prod)
if (!isset($formations)) {
    $formations = [
        ['id' => 1, 'titre' => 'Intelligence Artificielle', 'prix' => 490],
        ['id' => 2, 'titre' => 'Data Science',              'prix' => 450],
        ['id' => 3, 'titre' => 'Cybersécurité',             'prix' => 420],
        ['id' => 4, 'titre' => 'Cloud Computing',           'prix' => 380],
        ['id' => 5, 'titre' => 'Développement Web',         'prix' => 350],
        ['id' => 6, 'titre' => 'Développement Mobile',      'prix' => 370],
    ];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire d'inscription — FormaDesk</title>
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <!-- PAS de lien vers stylee.css ici — le CSS du formulaire est auto-suffisant -->
    <style>

        /* ── RESET COMPLET ── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        /* ── BASE ── */
        body {
            font-family: 'DM Sans', sans-serif;
            background: #f4f1eb;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 0 0 2rem;
        }

        /* ── NAV ── */
        nav {
            position: sticky;
            top: 0;
            width: 100%;
            height: 64px;
            background: #0F0F14;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2.5rem;
            z-index: 100;
            border-bottom: 1px solid rgba(255,255,255,0.07);
            backdrop-filter: blur(12px);
        }

        .logo {
            font-family: 'Cinzel', 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 600;
            color: #D4AF37;
            text-decoration: none;
            letter-spacing: 1px;
        }

        .logo span { color: #ffffff; }

        nav ul {
            display: flex;
            align-items: center;
            gap: 6px;
            list-style: none;
        }

        nav ul a {
            font-size: 14px;
            font-weight: 400;
            color: rgba(245,240,232,0.6);
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 8px;
            transition: all 0.25s;
        }

        nav ul a:hover { color: #fff; background: rgba(255,255,255,0.06); }

        nav ul .btn-nav {
            background: linear-gradient(135deg, #D4AF37, #F3D67A);
            color: #000 !important;
            font-weight: 700;
            padding: 9px 20px;
            border-radius: 8px;
        }

        nav ul .btn-nav:hover { opacity: 0.9; background: linear-gradient(135deg, #D4AF37, #F3D67A); }

        /* ── PAGE WRAPPER ── */
        .form-page {
            width: 100%;
            max-width: 980px;
            padding: 3rem 1.5rem 2rem;
        }

        /* ── CARD DEUX COLONNES ── */
        .form-card {
            display: grid;
            grid-template-columns: 1fr 1.55fr;
            min-height: 700px;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 60px rgba(0,0,0,0.18);
        }

        /* ── PANNEAU GAUCHE ── */
        .fp-left {
            background: #181820;
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .fp-left::before {
            content: '';
            position: absolute;
            top: -70px; right: -70px;
            width: 240px; height: 240px;
            border-radius: 50%;
            border: 1px solid rgba(212,175,55,0.15);
            pointer-events: none;
        }

        .fp-left::after {
            content: '';
            position: absolute;
            bottom: 30px; left: -90px;
            width: 280px; height: 280px;
            border-radius: 50%;
            border: 1px solid rgba(212,175,55,0.08);
            pointer-events: none;
        }

        .fp-badge {
            display: inline-block;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 0.2em;
            color: #D4AF37;
            border: 0.5px solid rgba(212,175,55,0.4);
            padding: 5px 13px;
            border-radius: 2px;
            text-transform: uppercase;
            width: fit-content;
            margin-bottom: 2rem;
        }

        .fp-title {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 500;
            color: #F5F0E8;
            line-height: 1.3;
            margin-bottom: 1rem;
        }

        .fp-subtitle {
            font-size: 13px;
            font-weight: 300;
            color: rgba(245,240,232,0.45);
            line-height: 1.8;
            margin-bottom: 2.5rem;
        }

        .fp-benefits { display: flex; flex-direction: column; gap: 16px; margin-bottom: 2.5rem; }

        .fp-benefit { display: flex; align-items: flex-start; gap: 12px; }

        .fp-check {
            width: 20px; height: 20px;
            border-radius: 50%;
            background: rgba(212,175,55,0.12);
            border: 0.5px solid rgba(212,175,55,0.35);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; margin-top: 1px;
        }

        .fp-check svg {
            width: 10px; height: 10px;
            stroke: #D4AF37; fill: none;
            stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round;
        }

        .fp-benefit p {
            font-size: 13px; font-weight: 300;
            color: rgba(245,240,232,0.6); line-height: 1.55;
        }

        .fp-footer-note {
            font-size: 11px;
            color: rgba(245,240,232,0.22);
            letter-spacing: 0.04em;
            border-top: 0.5px solid rgba(255,255,255,0.07);
            padding-top: 1.5rem;
            position: relative; z-index: 1;
            line-height: 1.7;
        }

        /* ── PANNEAU DROIT ── */
        .fp-right {
            background: #ffffff;
            padding: 2.75rem 3rem;
            overflow-y: auto;
        }

        .fp-form-header { margin-bottom: 1.75rem; }

        .fp-form-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 24px; font-weight: 500;
            color: #1a1a18; margin-bottom: 5px;
        }

        .fp-form-header p { font-size: 12px; color: #9a9590; }

        .req { color: #D4AF37; margin-left: 2px; }

        /* ── TITRES DE SECTION ── */
        .form-section-title {
            font-size: 10px; font-weight: 500;
            letter-spacing: 0.15em; color: #D4AF37;
            text-transform: uppercase;
            margin: 1.5rem 0 1rem;
            display: flex; align-items: center; gap: 10px;
        }

        .form-section-title::after {
            content: ''; flex: 1;
            height: 0.5px; background: #e8e4de;
        }

        /* ── GRILLE ── */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .form-group {
            display: flex; flex-direction: column;
            gap: 6px; margin-bottom: 12px;
        }

        .form-group label {
            font-size: 10px; font-weight: 500;
            letter-spacing: 0.08em; color: #6b6762;
            text-transform: uppercase;
        }

        /* ── INPUTS & SELECTS ── */
        .form-group input,
        .form-group select {
            height: 41px;
            padding: 0 13px;
            border-radius: 8px;
            border: 0.5px solid #ddd9d3;
            background: #faf9f7;
            color: #1a1a18;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px; font-weight: 400;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            width: 100%;
            -webkit-appearance: none; appearance: none;
        }

        .form-group select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%239a9590' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 13px center;
            padding-right: 36px;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #D4AF37;
            box-shadow: 0 0 0 3px rgba(212,175,55,0.13);
            background: #fff;
        }

        .form-group input::placeholder { color: #bbb7b2; }

        /* ── RADIO CARDS ── */
        .radio-group {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }

        /* Correction de l'erreur : label.radio-card → label.radio-label */
        .radio-label {
            position: relative;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
        }

        .radio-label input[type="radio"] {
            position: absolute;
            opacity: 0; width: 0; height: 0;
        }

        .radio-label span {
            display: flex;
            align-items: center; justify-content: center;
            width: 100%;
            padding: 9px 6px;
            font-size: 12px; font-weight: 400;
            color: #6b6762;
            border: 0.5px solid #ddd9d3;
            border-radius: 8px;
            background: #faf9f7;
            transition: all 0.15s;
            text-align: center;
            user-select: none;
        }

        .radio-label input:checked + span {
            border-color: #D4AF37;
            color: #9a6f1a;
            background: rgba(212,175,55,0.09);
            font-weight: 500;
        }

        .radio-label:hover span {
            border-color: #c4bfb9;
            color: #1a1a18;
        }

        /* ── BOUTON SUBMIT ── */
        .btn-submit {
            width: 100%; height: 47px;
            margin-top: 1.5rem;
            background: #181820;
            color: #D4AF37;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px; font-weight: 500;
            letter-spacing: 0.07em;
            border: none; border-radius: 8px;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: background 0.2s;
        }

        .btn-submit:hover { background: #23232D; }

        .btn-submit svg {
            width: 16px; height: 16px;
            stroke: #D4AF37; fill: none;
            stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        }

        /* ── LIEN RETOUR ── */
        .form-back {
            display: block; text-align: center;
            margin-top: 13px; font-size: 12px;
            color: #b0aca7; text-decoration: none;
            transition: color 0.2s;
        }

        .form-back:hover { color: #6b6762; }

        /* ── FOOTER ── */
        footer {
            text-align: center; margin-top: 2rem;
            font-size: 11px; color: #9a9590;
            letter-spacing: 0.04em;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 700px) {
            nav { padding: 0 1.25rem; }
            nav ul { gap: 4px; }
            .form-card { grid-template-columns: 1fr; }
            .fp-left { display: none; }
            .fp-right { padding: 2rem 1.5rem; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
        }

    </style>
</head>
<body>

<!-- ── NAV ── -->
<nav>
    <a href="index.php" class="logo">Forma<span>Pro</span></a>
    <ul>
        <li><a href="index.php">Accueil</a></li>
        <li><a href="index.php#formations">Formations</a></li>
        <li><a href="inscription.php" class="btn-nav">S'inscrire</a></li>
    </ul>
</nav>

<!-- ── PAGE ── -->
<div class="form-page">

    <div class="form-card">

        <!-- ── GAUCHE ── -->
        <div class="fp-left">
            <div>
                <div class="fp-badge">FormaDesk Premium</div>
                <h1 class="fp-title">Développez vos compétences avec les meilleurs experts</h1>
                <p class="fp-subtitle">Rejoignez une communauté de professionnels et accédez à des formations certifiées, dispensées par des experts reconnus dans leur domaine.</p>

                <div class="fp-benefits">
                    <div class="fp-benefit">
                        <div class="fp-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
                        <p>Formations certifiées et reconnues à l'échelle nationale</p>
                    </div>
                    <div class="fp-benefit">
                        <div class="fp-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
                        <p>Accompagnement personnalisé tout au long de votre parcours</p>
                    </div>
                    <div class="fp-benefit">
                        <div class="fp-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
                        <p>Accès illimité aux cours en ligne et ressources pédagogiques</p>
                    </div>
                </div>
            </div>

            <div class="fp-footer-note">
                Notre équipe vous contactera dans les 48h après réception de votre candidature.
            </div>
        </div>

        <!-- ── DROITE ── -->
        <div class="fp-right">

            <div class="fp-form-header">
                <h2>Formulaire d'inscription</h2>
                <p>Tous les champs marqués d'un <span class="req">*</span> sont obligatoires</p>
            </div>

            <form method="POST" action="traitement.php">

                <p class="form-section-title">Informations personnelles</p>

                <div class="form-row">
                    <div class="form-group">
                        <label for="nom">Nom <span class="req">*</span></label>
                        <input type="text" id="nom" name="nom" placeholder="Ex : Farhat" required>
                    </div>
                    <div class="form-group">
                        <label for="prenom">Prénom <span class="req">*</span></label>
                        <input type="text" id="prenom" name="prenom" placeholder="Ex : Douaa" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Adresse e-mail <span class="req">*</span></label>
                    <input type="email" id="email" name="email" placeholder="Ex : douaa@email.com" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="tel">Téléphone <span class="req">*</span></label>
                        <input type="tel" id="tel" name="tel" placeholder="+216 XX XXX XXX" required>
                    </div>
                    <div class="form-group">
                        <label for="date_naissance">Date de naissance</label>
                        <input type="date" id="date_naissance" name="date_naissance">
                    </div>
                </div>

                <div class="form-group">
                    <label for="diplome">Diplôme le plus élevé obtenu</label>
                    <select id="diplome" name="diplome">
                        <option value="" disabled selected>— Sélectionner —</option>
                        <option>Baccalauréat</option>
                        <option>Licence / Bachelor</option>
                        <option>Master</option>
                        <option>Ingénieur</option>
                        <option>Doctorat</option>
                        <option>Autre</option>
                    </select>
                </div>

                <p class="form-section-title">Formation souhaitée</p>

                <div class="form-group">
                    <label for="formation_id">Choisissez une formation <span class="req">*</span></label>
                    <select id="formation_id" name="formation_id" required>
                        <option value="" disabled selected>— Sélectionner une formation —</option>
                        <?php foreach ($formations as $f): ?>
                        <option value="<?= htmlspecialchars($f['id']) ?>">
                            <?= htmlspecialchars($f['titre']) ?> — <?= htmlspecialchars($f['prix']) ?> DT
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Votre niveau actuel <span class="req">*</span></label>
                    <div class="radio-group">
                        <label class="radio-label">
                            <input type="radio" name="niveau" value="Débutant" required>
                            <span>Débutant</span>
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="niveau" value="Intermédiaire">
                            <span>Intermédiaire</span>
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="niveau" value="Avancé">
                            <span>Avancé</span>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label>Format préféré</label>
                    <div class="radio-group">
                        <label class="radio-label">
                            <input type="radio" name="format" value="Présentiel">
                            <span>Présentiel</span>
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="format" value="En ligne">
                            <span>En ligne</span>
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="format" value="Hybride">
                            <span>Hybride</span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    Envoyer ma candidature
                    <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </button>

                <a href="index.php" class="form-back">← Retour à l'accueil</a>

            </form>

        </div>

    </div>

    <footer>
        <p>&copy; 2025 FormaDesk — Plateforme de Gestion des Formations</p>
    </footer>

</div>

</body>
</html>