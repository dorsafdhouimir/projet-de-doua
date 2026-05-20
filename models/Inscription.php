<?php
declare(strict_types=1);

require_once __DIR__ . '/Database.php';

class Inscription
{
    public static function create(array $data): int
    {
        $pdo = Database::getInstance();
        $participantId = null;

        try {
            $pdo->beginTransaction();

            $participantId = self::findOrCreateParticipant($data);
            $existingId = self::findExistingInscription((int) $data['formation_id'], $participantId);

            if ($existingId !== null) {
                $pdo->commit();
                return $existingId;
            }

            $stmt = $pdo->prepare(
                'INSERT INTO inscriptions (formation_id, participant_id, date_inscription, statut, paiement)
                 VALUES (:formation_id, :participant_id, CURDATE(), :statut, :paiement)'
            );
            $stmt->execute([
                ':formation_id'   => $data['formation_id'],
                ':participant_id' => $participantId,
                ':statut'         => 'En attente',
                ':paiement'       => 'Non paye',
            ]);

            $inscriptionId = (int) $pdo->lastInsertId();
            $pdo->commit();

            return $inscriptionId;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            if (($e instanceof PDOException) && $e->getCode() === '23000' && $participantId !== null) {
                $existingId = self::findExistingInscription((int) $data['formation_id'], $participantId);
                if ($existingId !== null) {
                    return $existingId;
                }
            }

            throw $e;
        }
    }

    public static function getById(int $id): array|false
    {
        $sql = 'SELECT
                    i.*,
                    p.nom,
                    p.prenom,
                    p.email,
                    f.titre AS formation_titre,
                    f.prix AS formation_prix,
                    COALESCE(f.categorie, "Formation") AS formation_categorie,
                    "📚" AS formation_emoji
                FROM inscriptions i
                JOIN participants p ON p.id = i.participant_id
                JOIN formations f ON f.id = i.formation_id
                WHERE i.id = ?';
        $stmt = Database::getInstance()->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function updateStatut(int $id, string $statut): void
    {
        $stmt = Database::getInstance()->prepare('UPDATE inscriptions SET paiement = ? WHERE id = ?');
        $stmt->execute([$statut, $id]);
    }

    public static function marquerPaye(int $id): void
    {
        $stmt = Database::getInstance()->prepare(
            'UPDATE inscriptions SET paiement = :paiement, statut = :statut WHERE id = :id'
        );
        $stmt->execute([
            ':paiement' => 'Paye',
            ':statut'   => 'Confirmee',
            ':id'       => $id,
        ]);
    }

    public static function marquerEchoue(int $id): void
    {
        $stmt = Database::getInstance()->prepare(
            'UPDATE inscriptions SET paiement = :paiement, statut = :statut WHERE id = :id'
        );
        $stmt->execute([
            ':paiement' => 'Non paye',
            ':statut'   => 'En attente',
            ':id'       => $id,
        ]);
    }

    public static function enregistrerPaiement(int $inscriptionId, string $status, string $method = 'Carte bancaire'): void
    {
        $inscription = self::getById($inscriptionId);
        if (!$inscription) {
            return;
        }

        $stmt = Database::getInstance()->prepare(
            'INSERT INTO payments
                (reference, formation_id, participant_id, inscription_id, amount, method, status, card_last4, payer_name, payer_email)
             VALUES
                (:reference, :formation_id, :participant_id, :inscription_id, :amount, :method, :status, :card_last4, :payer_name, :payer_email)'
        );

        $stmt->execute([
            ':reference'      => self::generatePaymentReference(),
            ':formation_id'   => $inscription['formation_id'],
            ':participant_id' => $inscription['participant_id'],
            ':inscription_id' => $inscriptionId,
            ':amount'         => $inscription['formation_prix'],
            ':method'         => $method,
            ':status'         => $status,
            ':card_last4'     => '4242',
            ':payer_name'     => trim($inscription['prenom'] . ' ' . $inscription['nom']),
            ':payer_email'    => $inscription['email'],
        ]);
    }

    private static function findOrCreateParticipant(array $data): int
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT id FROM participants WHERE email = ?');
        $stmt->execute([$data['email']]);
        $participantId = $stmt->fetchColumn();

        if ($participantId) {
            $stmt = $pdo->prepare(
                'UPDATE participants SET nom = :nom, prenom = :prenom WHERE id = :id'
            );
            $stmt->execute([
                ':nom'    => $data['nom'],
                ':prenom' => $data['prenom'],
                ':id'     => $participantId,
            ]);

            return (int) $participantId;
        }

        $stmt = $pdo->prepare(
            'INSERT INTO participants (nom, prenom, email) VALUES (:nom, :prenom, :email)'
        );
        $stmt->execute([
            ':nom'    => $data['nom'],
            ':prenom' => $data['prenom'],
            ':email'  => $data['email'],
        ]);

        return (int) $pdo->lastInsertId();
    }

    private static function findExistingInscription(int $formationId, int $participantId): ?int
    {
        $stmt = Database::getInstance()->prepare(
            'SELECT id
             FROM inscriptions
             WHERE formation_id = ? AND participant_id = ?
             ORDER BY id DESC
             LIMIT 1'
        );
        $stmt->execute([$formationId, $participantId]);
        $id = $stmt->fetchColumn();

        return $id ? (int) $id : null;
    }

    private static function generatePaymentReference(): string
    {
        return 'PAY-' . date('Ymd-His') . '-' . random_int(1000, 9999);
    }
}
