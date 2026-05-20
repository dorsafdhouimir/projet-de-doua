<?php
// ═══════════════════════════════════════════════════════════
//  FormaDesk — Point d'entrée unique (Front Controller)
//  Fichier : index.php
// ═══════════════════════════════════════════════════════════
declare(strict_types=1);

session_start();

// ── Constantes globales ──────────────────────────────────────
define('APP_NAME', 'FormaDesk');
define('BASE_URL', 'index.php');
define('ROOT',     __DIR__);

// ── Fonction de redirection ──────────────────────────────────
function redirect(string $page = 'home', array $params = []): void
{
    // Si on redirige vers home, pas besoin du paramètre ?page=home
    $query = ($page === 'home') ? $params : array_merge(['page' => $page], $params);
    $url   = BASE_URL . (empty($query) ? '' : '?' . http_build_query($query));
    header('Location: ' . $url);
    exit;
}

// ── Routage ──────────────────────────────────────────────────
// ✅ CORRECTION : filtrage de $page pour n'autoriser que des valeurs connues
$allowedPages = ['home', 'formations', 'inscription', 'paiement', 'succes', 'cours'];
$page = $_GET['page'] ?? 'home';

if (!in_array($page, $allowedPages, true)) {
    $page = 'home';
}

try {
    switch ($page) {

        case 'formations':
            require ROOT . '/controllers/FormationController.php';
            break;

        case 'inscription':
            require ROOT . '/controllers/InscriptionController.php';
            break;

        case 'paiement':
            require ROOT . '/controllers/PaiementController.php';
            break;

        case 'succes':
            // ✅ CORRECTION : succes.php a besoin des modèles, on charge Database + Inscription
            require_once ROOT . '/models/Database.php';
            require_once ROOT . '/models/Inscription.php';
            require ROOT . '/views/succes.php';
            break;

        case 'cours':
            require ROOT . '/controllers/CoursController.php';
            break;

        case 'home':
        default:
            require_once ROOT . '/models/Database.php';
            require_once ROOT . '/models/Formation.php';
            $formations = Formation::getAll();
            $pageTitle  = 'Accueil';
            require ROOT . '/views/home.php';
            break;
    }

} catch (Throwable $e) {
    http_response_code(500);
    $pageTitle = 'Erreur serveur';
    require ROOT . '/views/partials/header.php';
    echo '<main class="container section-pad">
            <div class="alert alert-error">
              <span class="alert-icon">❌</span>
              <div>
                <strong>Une erreur est survenue</strong>
                <p>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>
              </div>
            </div>
          </main>';
    require ROOT . '/views/partials/footer.php';
}