<?php
declare(strict_types=1);

session_start();

define('APP_NAME', 'Forma Desk');
define('BASE_URL', 'index.php');

// CORRECTION 1 : liste blanche des pages autorisées pour éviter toute injection via $_GET['page']
const ALLOWED_PAGES = ['home', 'formations', 'formation', 'inscription', 'paiement', 'succes', 'cours'];

function redirect(string $page = 'home', array $params = []): void
{
    // CORRECTION 2 : logique unifiée — 'page' est toujours incluse sauf pour 'home'
    // ce qui évite l'ambiguïté de l'ancienne condition
    if ($page !== 'home') {
        $params = array_merge(['page' => $page], $params);
    }
    $url = BASE_URL . (empty($params) ? '' : '?' . http_build_query($params));
    header('Location: ' . $url);
    exit;
}

// CORRECTION 3 : validation stricte de la page demandée
$page = $_GET['page'] ?? 'home';
if (!in_array($page, ALLOWED_PAGES, true)) {
    $page = 'home';
}

try {
    switch ($page) {
        case 'formations':
            // CORRECTION 4 : uniformisation — require partout (pas de mélange require/require_once)
            // Les controllers ne doivent pas être inclus plusieurs fois ; c'est le routeur qui les charge une seule fois.
            require __DIR__ . '/controllers/FormationController.php';
            break;

        case 'formation':
            require __DIR__ . '/controllers/FormationDetailController.php';
            break;

        case 'inscription':
            require __DIR__ . '/controllers/InscriptionController.php';
            break;

        case 'paiement':
            require __DIR__ . '/controllers/PaiementController.php';
            break;

        case 'succes':
            require __DIR__ . '/views/succes.php';
            break;

        case 'cours':
            require __DIR__ . '/controllers/CoursController.php';
            break;

        case 'home':
        default:
            require_once __DIR__ . '/models/Formation.php';
            $formations = Formation::getAll();
            require __DIR__ . '/views/home.php';
            break;
    }
} catch (Throwable $e) {
    http_response_code(500);

    // CORRECTION 5 : ne jamais exposer le message d'erreur brut en production
    // Loguer l'erreur côté serveur et afficher un message générique à l'utilisateur
    error_log('[Forma Desk] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());

    $pageTitle = 'Erreur';
    require __DIR__ . '/views/partials/header.php';

    $errorMessage = (defined('APP_DEBUG') && APP_DEBUG)
        ? htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')
        : 'Une erreur interne est survenue. Veuillez réessayer plus tard.';

    echo '<main class="container section-pad"><div class="alert alert-error">'
       . '<strong>Erreur application</strong>'
       . '<p>' . $errorMessage . '</p>'
       . '</div></main>';

    require __DIR__ . '/views/partials/footer.php';
}
