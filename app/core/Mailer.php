<?php
/**
 * D19 (Benchinech) : Service d'envoi d'e-mails de confirmation non bloquant.
 * - Tente un envoi PHP mail() en hébergement compatible (ex: serveur SMTP configuré).
 * - Journalise systématiquement le message dans app/logs/emails.log.
 * - Ne lève jamais d'exception et ne bloque jamais une commande ou réservation si l'envoi échoue.
 */

class Mailer
{
    public static function sendConfirmation(string $to, string $subject, string $bodyText): bool
    {
        $cfg = config('mail', []);
        if (empty($cfg['enabled'])) {
            return false;
        }

        $to = trim($to);
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        // Nettoyage des retours ligne pour prévenir l'injection d'en-têtes e-mail
        $safeSubject = str_replace(["\r", "\n"], ' ', $subject);
        $fromEmail   = str_replace(["\r", "\n"], '', $cfg['from_email'] ?? 'noreply@maisonseve.exemple');
        $fromName    = str_replace(["\r", "\n"], ' ', $cfg['from_name'] ?? 'Maison Sève');

        $sent = false;
        try {
            $headers = [
                'MIME-Version: 1.0',
                'Content-Type: text/plain; charset=UTF-8',
                'From: ' . $fromName . ' <' . $fromEmail . '>',
                'Reply-To: ' . $fromEmail,
            ];
            $sent = @mail($to, '=?UTF-8?B?' . base64_encode($safeSubject) . '?=', $bodyText, implode("\r\n", $headers));
        } catch (Throwable $e) {
            error_log('Mailer : échec envoi e-mail : ' . $e->getMessage());
            $sent = false;
        }

        self::logEmail($to, $safeSubject, $bodyText, $sent);
        return $sent;
    }

    public static function envoyerConfirmationReservation(array $reservation): bool
    {
        $nomResto = config('app.name', 'Maison Sève');
        $subject  = sprintf('[%s] Confirmation de réservation %s', $nomResto, $reservation['numero_confirmation']);
        $body = "Bonjour {$reservation['nom_client']},\n\n"
              . "Nous avons bien enregistré votre réservation chez {$nomResto}.\n\n"
              . "Numéro de confirmation : {$reservation['numero_confirmation']}\n"
              . "Date : " . formatDate($reservation['date_reservation']) . "\n"
              . "Heure : " . formatTime($reservation['heure_reservation']) . "\n"
              . "Nombre de personnes : {$reservation['nb_personnes']}\n";
        if (!empty($reservation['table_nom'])) {
            $body .= "Table attribuée : {$reservation['table_nom']} ({$reservation['table_numero']})\n";
        }
        $body .= "\nPour annuler ou consulter votre réservation, rendez-vous sur notre site muni de votre numéro.\n\n"
               . "Au plaisir de vous accueillir,\n"
               . "L'équipe {$nomResto}\n"
               . config('app.address', '') . ' — ' . config('app.phone', '');

        return self::sendConfirmation($reservation['email_client'], $subject, $body);
    }

    public static function envoyerConfirmationCommande(array $commande, array $lignes): bool
    {
        $nomResto = config('app.name', 'Maison Sève');
        $subject  = sprintf('[%s] Confirmation de commande %s', $nomResto, $commande['numero_confirmation']);
        $mode     = $commande['mode_reception'] === 'livraison' ? 'Livraison' : 'Retrait sur place';

        $body = "Bonjour {$commande['nom_client']},\n\n"
              . "Merci pour votre commande chez {$nomResto}.\n\n"
              . "Numéro de commande : {$commande['numero_confirmation']}\n"
              . "Mode de réception : {$mode}\n"
              . "Paiement : " . ($commande['mode_paiement'] === 'en_ligne' ? 'En ligne' : 'Sur place / à la réception') . "\n\n"
              . "Détail :\n";

        foreach ($lignes as $ligne) {
            $body .= sprintf(
                "- %d × %s : %s\n",
                (int) $ligne['quantite'],
                $ligne['nom_plat_snapshot'],
                formatPrice($ligne['sous_total'])
            );
        }

        if ((float) ($commande['frais_livraison'] ?? 0) > 0) {
            $body .= "Frais de livraison : " . formatPrice($commande['frais_livraison']) . "\n";
        }
        $body .= "\nTOTAL : " . formatPrice($commande['montant_total']) . "\n\n"
               . "Suivez l'avancement de votre commande depuis notre page de suivi.\n\n"
               . "L'équipe {$nomResto}";

        return self::sendConfirmation($commande['email_client'], $subject, $body);
    }

    private static function logEmail(string $to, string $subject, string $body, bool $sent): void
    {
        $logFile = config('mail.log_file', APP_PATH . '/logs/emails.log');
        $dir = dirname($logFile);
        if (!is_dir($dir)) {
            @mkdir($dir, 0750, true);
        }

        $status = $sent ? 'ENVOYE' : 'JOURNALISE_LOCAL';
        $entry  = str_repeat('=', 72) . "\n"
                . '[' . date('Y-m-d H:i:s') . "] STATUT : {$status}\n"
                . "À : {$to}\n"
                . "Objet : {$subject}\n"
                . str_repeat('-', 72) . "\n"
                . $body . "\n\n";

        @file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
    }
}
