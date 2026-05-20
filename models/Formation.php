<?php
declare(strict_types=1);

require_once __DIR__ . '/Database.php';

class Formation
{
    public static function getAll(): array
    {
        $stmt = Database::getInstance()->query(
            'SELECT
                id,
                titre,
                description,
                categorie,
                niveau,
                prix,
                CONCAT(duree_heures, "h") AS duree,
                "📚" AS emoji
             FROM formations
             ORDER BY id ASC'
        );
        return $stmt->fetchAll();
    }

    public static function getById(int $id): array|false
    {
        $stmt = Database::getInstance()->prepare(
            'SELECT
                id,
                titre,
                description,
                categorie,
                niveau,
                prix,
                CONCAT(duree_heures, "h") AS duree,
                "📚" AS emoji
             FROM formations
             WHERE id = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function getDetailContent(array $formation): array
    {
        $title = strtolower((string) ($formation['titre'] ?? ''));
        $category = strtolower((string) ($formation['categorie'] ?? ''));

        if (str_contains($title, 'html') || str_contains($category, 'web')) {
            return [
                'intro' => 'Une formation pratique pour apprendre a creer des pages web modernes, accessibles et responsives, puis ajouter des interactions avec JavaScript.',
                'learn' => [
                    'Structurer une page avec HTML',
                    'Styliser une interface avec CSS',
                    'Construire une mise en page responsive',
                    'Manipuler le DOM avec JavaScript',
                    'Realiser un projet web complet',
                ],
                'program' => [
                    'Introduction HTML',
                    'Bases CSS',
                    'Responsive Design',
                    'JavaScript DOM',
                    'Projet final',
                ],
                'skills' => [
                    'Integration web',
                    'Design responsive',
                    'Logique JavaScript',
                    'Organisation d un mini-projet',
                ],
                'technologies' => ['HTML5', 'CSS3', 'JavaScript', 'DOM', 'Git'],
                'trainer' => 'Formateur web full stack',
            ];
        }

        if (str_contains($title, 'php') || str_contains($category, 'backend')) {
            return [
                'intro' => 'Une formation orientee pratique pour developper des applications dynamiques avec PHP, MySQL et une architecture simple a maintenir.',
                'learn' => [
                    'Comprendre le fonctionnement client-serveur',
                    'Creer des scripts PHP propres',
                    'Manipuler une base MySQL avec PDO',
                    'Gerer les formulaires et validations',
                    'Construire un mini-projet CRUD',
                ],
                'program' => [
                    'Bases PHP',
                    'Formulaires et sessions',
                    'Connexion MySQL avec PDO',
                    'CRUD complet',
                    'Projet final',
                ],
                'skills' => [
                    'Developpement backend',
                    'Requetes SQL securisees',
                    'Validation des donnees',
                    'Organisation MVC simple',
                ],
                'technologies' => ['PHP', 'MySQL', 'PDO', 'HTML', 'CSS'],
                'trainer' => 'Formateur backend PHP',
            ];
        }

        return [
            'intro' => 'Une formation complete pour acquerir des bases solides, pratiquer sur des cas concrets et construire un projet final presentable.',
            'learn' => [
                'Comprendre les notions essentielles du domaine',
                'Utiliser les bons outils de travail',
                'Analyser un besoin et proposer une solution',
                'Construire des exercices pratiques',
                'Presenter un projet final',
            ],
            'program' => [
                'Introduction a la formation',
                'Concepts fondamentaux',
                'Ateliers pratiques',
                'Etude de cas',
                'Projet final',
            ],
            'skills' => [
                'Analyse',
                'Methode de travail',
                'Pratique projet',
                'Presentation professionnelle',
            ],
            'technologies' => ['Outils numeriques', 'Tableaux de suivi', 'Documentation', 'Projet final'],
            'trainer' => 'Formateur expert du domaine',
        ];
    }
}
