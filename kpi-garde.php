<?php
/**
 * kpi-garde.php — chien de garde des collectes KPI des sites suivis par NSY.
 *
 * Pourquoi : une collecte qui s'arrête ne dit rien. Du 13 au 18/09/2026, les
 * tâches KPI de prv-concept.com envoyaient la clé d'un autre script : 404 à
 * chaque passage, historique figé six jours, stories perdues — et le tableau de
 * bord ressemblait à une semaine calme. D'où une surveillance EXTÉRIEURE.
 *
 * Où : ici depuis le 15/12/2026. Le garde a vécu sur prv-concept.com du 18/09 au
 * 15/12/2026 ; ses alertes partaient donc sous l'identité de PRV (adresse et logo)
 * même quand elles portaient sur un autre site. Il a été déplacé chez l'agence,
 * qui est celle qui surveille. Le principe, lui, ne change pas : le garde ne vit
 * JAMAIS sur une tâche de collecte, ni sur le seul site qu'il surveille.
 *
 * Quoi : chaque nuit à 4 h, AVANT les collectes, vérifier la fraîcheur de
 *   - nsy.fr : lecture directe de _secret/kpi-history.json ;
 *   - les sites listés dans _secret/kpi-garde.php (prv-concept.com, lecerfthym.fr) :
 *     mode ?garde=<clé> de leur collecteur — clé À PART, lecture seule, deux dates.
 * Seuils :
 *   - historique : dernière journée plus vieille que J-2 → la collecte ne passe plus ;
 *   - stories : carnet non réécrit depuis plus de 14 h → le relevé ne passe plus
 *     (il tourne toutes les 6 h, et la collecte de nuit le réécrit aussi) ;
 *   - site muet (HTTP ≠ 200, JSON illisible) → alerte aussi : un garde qui ne
 *     voit rien ne dit pas « à jour ».
 * Courriels : un par destinataire et par jour au plus, tant que le problème dure.
 * nsy.fr et lecerfthym.fr → l'adresse de _secret/config.php ; prv-concept.com →
 * la sienne, que _secret/kpi-garde.php lui associe. Aucune clé n'apparaît jamais
 * dans un courriel, une ligne de rapport ou une réponse.
 *
 * Appel (tâche planifiée Infomaniak, quotidienne 4 h — URL dans _secret/kpi-cron-url.txt) :
 *   kpi-garde.php?key=<clé de _secret/kpi-garde-cron.key>            → essai, aucun envoi
 *   kpi-garde.php?key=<clé de _secret/kpi-garde-cron.key>&apply=1    → passe réelle
 */
declare(strict_types=1);

const NSY_KPI_GARDE_STORIES_H = 14;

function nsy_kpi_garde_jour(string $ymd): string
{
    return date('d/m/Y', (int) strtotime($ymd . ' 12:00:00'));
}

/** Fraîcheur lue sur place (nsy.fr). */
function nsy_kpi_garde_local(string $racine): array
{
    $fH = $racine . '/_secret/kpi-history.json';
    $fS = $racine . '/_secret/kpi-stories.json';
    $h = is_file($fH) ? json_decode((string) file_get_contents($fH), true) : null;
    $jours = is_array($h['days'] ?? null) ? array_keys($h['days']) : [];
    sort($jours);
    return ['dernier_jour' => $jours ? (string) end($jours) : null,
            'stories_maj'  => is_file($fS) ? date('c', (int) filemtime($fS)) : null];
}

/** Fraîcheur d'un autre site, par le mode ?garde= de son collecteur. */
function nsy_kpi_garde_distant(string $url, string $cle): array
{
    $ch = curl_init($url . (str_contains($url, '?') ? '&' : '?') . 'garde=' . rawurlencode($cle));
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20, CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_FOLLOWLOCATION => true, CURLOPT_MAXREDIRS => 3, CURLOPT_USERAGENT => 'nsy-kpi-garde-bot',   // « bot » : jamais compté comme visiteur chez l'autre site
    ]);
    $brut = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    // Pas de curl_close() : déprécié en PHP 8.5, il écrirait au journal d'erreurs (vécu le 14/09/2026).
    $j = is_string($brut) ? json_decode($brut, true) : null;
    if ($code !== 200 || !is_array($j) || ($j['mode'] ?? '') !== 'garde') {
        $pourquoi = $code === 0 ? 'aucune réponse (réseau ou délai dépassé)'
            : ($code === 404 ? 'HTTP 404 (clé de garde refusée, ou collecteur sans le mode garde)' : "HTTP $code");
        return ['muet' => $pourquoi];
    }
    return ['dernier_jour' => is_string($j['dernier_jour'] ?? null) ? $j['dernier_jour'] : null,
            'stories_maj'  => is_string($j['stories_maj'] ?? null) ? $j['stories_maj'] : null];
}

/**
 * Une passe par jour, la première après 4 h (heure de Paris). Le cron de modération
 * qui l'appelle tourne TOUS LES QUARTS D'HEURE (relevé du 19/09/2026) : sans ce
 * témoin, la garde interrogeait les deux autres sites 96 fois par jour chacun.
 * Le témoin n'est posé qu'en passe réelle ; un essai (sans apply) passe toujours.
 */
function nsy_kpi_garde_a_passer(): bool
{
    $maintenant = new DateTimeImmutable('now', new DateTimeZone('Europe/Paris'));
    if ((int) $maintenant->format('G') < 4) { return false; }
    $f = __DIR__ . '/_secret/kpi-garde-passage.txt';
    $jour = $maintenant->format('Y-m-d');
    if (is_file($f) && trim((string) file_get_contents($f)) === $jour) { return false; }
    @file_put_contents($f, $jour . "\n", LOCK_EX);
    return true;
}

/** Ce qui ne va pas sur un site — liste vide = à jour. */
function nsy_kpi_garde_constats(array $etat, int $maintenant): array
{
    if (isset($etat['muet'])) {
        return ['le collecteur ne répond pas au chien de garde : ' . $etat['muet']];
    }
    $c = [];
    $attendu = date('Y-m-d', strtotime('-2 days', $maintenant));
    $dernier = $etat['dernier_jour'] ?? null;
    if (!$dernier) {
        $c[] = 'historique vide ou illisible';
    } elseif ($dernier < $attendu) {
        $c[] = sprintf('historique : dernière journée collectée le %s (attendue : le %s au moins) — la collecte de nuit ne passe plus',
            nsy_kpi_garde_jour($dernier), nsy_kpi_garde_jour($attendu));
    }
    $stories = $etat['stories_maj'] ?? null;          // null = site sans carnet de stories : rien à surveiller
    if ($stories !== null) {
        $age = ($maintenant - (int) strtotime($stories)) / 3600;
        if ($age > NSY_KPI_GARDE_STORIES_H) {
            $c[] = sprintf('stories : carnet non réécrit depuis %d h (il l\'est toutes les 6 h) — le relevé des stories ne passe plus',
                (int) round($age));
        }
    }
    return $c;
}

/** Objet et corps du courriel d'un destinataire. */
function nsy_kpi_garde_courriel(array $constats, int $maintenant): array
{
    $sujet = '[KPI] Collecte en panne — ' . implode(', ', array_keys($constats));
    $corps = 'Chien de garde des indicateurs — passage du ' . date('d/m/Y à H:i', $maintenant) . ".\n\n";
    foreach ($constats as $nom => $lignes) {
        $corps .= $nom . "\n";
        foreach ($lignes as $l) { $corps .= '  - ' . $l . "\n"; }
        $corps .= "\n";
    }
    $corps .= "Que faire\n"
        . "  1. Manager Infomaniak > hébergement du site > Planificateur de tâches : les tâches KPI (collecte\n"
        . "     quotidienne, relevé des stories) sont-elles actives, et leur adresse porte-t-elle la bonne clé ?\n"
        . "     Vécu du 13 au 18/09/2026 sur prv-concept.com : la clé d'un autre script y avait été collée.\n"
        . "  2. Faire rejouer les journées manquantes : elles se rattrapent tant que l'hébergeur conserve ses\n"
        . "     journaux (environ 38 jours). Les stories, elles, ne se rattrapent pas (24 h de vie).\n\n"
        . "Ce courriel part au plus une fois par jour, tant que le problème dure. Il vient de la\n"
        . "tâche planifiée de 4 h de nsy.fr (kpi-garde.php).\n";
    return [$sujet, $corps];
}

/**
 * Passe complète : constats pour chaque site, courriels si $apply.
 * Retour : ['lignes' => lignes de rapport, 'apercus' => [destinataire => [objet, corps]]].
 */
function nsy_kpi_garde(array $cfgSite, bool $apply, ?int $maintenant = null): array
{
    /* Dates et heures en heure de Paris, sans changer le fuseau du cron qui
       nous appelle : il est rétabli à la sortie, quoi qu'il arrive. */
    $fuseau = date_default_timezone_get();
    date_default_timezone_set('Europe/Paris');
    try {
        return nsy_kpi_garde_passe($cfgSite, $apply, $maintenant ?? time());
    } finally {
        date_default_timezone_set($fuseau);
    }
}

function nsy_kpi_garde_passe(array $cfgSite, bool $apply, int $maintenant): array
{
    $fConf = __DIR__ . '/_secret/kpi-garde.php';
    $conf = is_file($fConf) ? (require $fConf) : [];
    $conf = is_array($conf) ? $conf : [];

    $sites = [['nom' => 'nsy.fr', 'etat' => nsy_kpi_garde_local(__DIR__), 'dest' => 'nsy']];
    foreach ((array) ($conf['sites'] ?? []) as $s) {
        if (!is_array($s) || empty($s['url']) || empty($s['cle'])) { continue; }
        $sites[] = ['nom' => (string) ($s['nom'] ?? $s['url']),
                    'etat' => nsy_kpi_garde_distant((string) $s['url'], (string) $s['cle']),
                    'dest' => (string) ($s['alerte'] ?? 'nsy')];
    }
    $dests = ['nsy' => ['adresse' => (string) ($cfgSite['to_address'] ?? ''), 'nom' => (string) ($cfgSite['to_name'] ?? 'NSY')]]
           + (array) ($conf['destinataires'] ?? []);

    $lignes = [];
    $parDest = [];
    foreach ($sites as $s) {
        $c = nsy_kpi_garde_constats($s['etat'], $maintenant);
        if ($c) {
            $d = isset($dests[$s['dest']]) ? $s['dest'] : 'nsy';   // destinataire inconnu : NSY plutôt que personne
            $parDest[$d][$s['nom']] = $c;
            foreach ($c as $x) { $lignes[] = "Garde KPI — {$s['nom']} : ⚠️ $x"; }
        } else {
            $st = $s['etat']['stories_maj'] ?? null;
            $lignes[] = sprintf('Garde KPI — %s : à jour (dernière journée le %s%s).', $s['nom'],
                nsy_kpi_garde_jour((string) $s['etat']['dernier_jour']),
                $st ? sprintf(', stories il y a %d h', (int) round(($maintenant - (int) strtotime($st)) / 3600)) : '');
        }
    }
    if (!$conf) {
        $lignes[] = 'Garde KPI : _secret/kpi-garde.php absent — seul nsy.fr est surveillé.';
    }

    $apercus = [];
    $fTemoin = __DIR__ . '/_secret/kpi-garde-temoin.json';
    $temoin = is_file($fTemoin) ? (json_decode((string) file_get_contents($fTemoin), true) ?: []) : [];
    $jour = date('Y-m-d', $maintenant);
    $envoye = false;
    foreach ($parDest as $d => $constats) {
        [$sujet, $corps] = $apercus[$d] = nsy_kpi_garde_courriel($constats, $maintenant);
        if (!$apply) { $lignes[] = "Garde KPI : un courriel partirait vers le destinataire « $d » (essai : rien n'est envoyé)."; continue; }
        if (($temoin[$d] ?? '') === $jour) { $lignes[] = "Garde KPI : alerte déjà envoyée aujourd'hui au destinataire « $d »."; continue; }
        $dest = $dests[$d];
        if (empty($cfgSite['smtp_host']) || empty($dest['adresse'])) {
            $lignes[] = "Garde KPI : alerte IMPOSSIBLE vers « $d » (SMTP ou adresse absente de la configuration).";
            continue;
        }
        try {
            foreach (['Exception', 'PHPMailer', 'SMTP'] as $cl) {
                if (!class_exists('\\PHPMailer\\PHPMailer\\' . $cl)) { require_once __DIR__ . '/vendor/PHPMailer/src/' . $cl . '.php'; }
            }
            $m = new \PHPMailer\PHPMailer\PHPMailer(true);
            $m->isSMTP();
            $m->Host       = $cfgSite['smtp_host'];
            $m->SMTPAuth   = true;
            $m->Username   = $cfgSite['smtp_username'];
            $m->Password   = $cfgSite['smtp_password'];
            $m->SMTPSecure = $cfgSite['smtp_secure'];
            $m->Port       = (int) $cfgSite['smtp_port'];
            $m->CharSet    = 'UTF-8';
            $m->Timeout    = 15;
            /* Nom d'hôte EXPLICITE (19/09/2026) : sinon PHPMailer le devine en lisant $_SERVER, que
               phpBB a neutralisé — l'envoi échouait (« Résumé email KO … deactivated_super_global »). */
            $m->Hostname = 'www.nsy.fr';
            $m->setFrom($cfgSite['smtp_username'], 'Chien de garde KPI');
            $m->addAddress((string) $dest['adresse'], (string) ($dest['nom'] ?? ''));
            $m->Subject = $sujet;
            $m->Body    = $corps;
            if (is_file(__DIR__ . '/courriel-logo.php')) { require_once __DIR__ . '/courriel-logo.php'; site_courriel_logo($m); }   // logo en tête (owner, 19/09/2026)
            $m->send();
            $temoin[$d] = $jour;                  // noté seulement une fois le courriel PARTI
            $envoye = true;
            $lignes[] = "Garde KPI : alerte envoyée au destinataire « $d ».";
        } catch (Throwable $e) {
            $lignes[] = "Garde KPI : envoi vers « $d » en ÉCHEC — " . $e->getMessage();
        }
    }
    if ($envoye) {
        @file_put_contents($fTemoin, json_encode($temoin), LOCK_EX);
    }
    return ['lignes' => $lignes, 'apercus' => $apercus];
}

// ── Appel direct (essai à la main) ──────────────────────────────────────────
/* Ce fichier n'est appelé que par la tâche planifiée, jamais inclus ailleurs ;
   la condition le garantit et le laisse inerte si un jour il l'était. */
if (PHP_SAPI !== 'cli' && realpath((string) (get_included_files()[0] ?? '')) === __FILE__) {
    /* Garde-fou du 30/08/2026 (skill execution-scripts-serveur) : au-delà de 10
       erreurs PHP, on abandonne — jamais un journal d'hébergement qui déborde.
       19/09/2026 : les 5 traces vont dans _secret/kpi-garde-diag.log (nsy_form_diag() de
       formulaires.php : daté, remis à zéro au-delà de 2 Mo), jamais dans ~/ik-logs/error.log.
       Chargé ICI seulement : le cron de modération n'entre jamais dans cette branche. */
    require_once __DIR__ . '/formulaires.php';
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
    ini_set('display_errors', '0');
    $nsyErreurs = 0;
    set_error_handler(static function ($no, $msg, $fichier, $ligne) use (&$nsyErreurs) {
        if (!(error_reporting() & $no)) { return true; }
        if (++$nsyErreurs <= 5) { nsy_form_diag("kpi-garde: [$no] $msg @ " . basename($fichier) . ":$ligne", __DIR__ . '/_secret/kpi-garde-diag.log'); }
        if ($nsyErreurs > 10) {
            http_response_code(500);
            die("traitement STOPPÉ : $nsyErreurs erreurs PHP — règle du 30/08/2026\n");
        }
        return true;
    }, E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);

    $cfgG = is_file(__DIR__ . '/_secret/config.php') ? (require __DIR__ . '/_secret/config.php') : [];
    $cfgG = is_array($cfgG) ? $cfgG : [];
    /* Clé PROPRE au garde : jamais celle de la collecte. C'est tout l'intérêt —
       une clé erronée dans les tâches KPI ne doit pas faire taire le garde en
       même temps qu'elle arrête la collecte (vécu du 13 au 18/09/2026). */
    $fCleG = __DIR__ . '/_secret/kpi-garde-cron.key';
    $attendue = is_readable($fCleG) ? trim((string) file_get_contents($fCleG)) : '';
    if ($attendue === '' || !hash_equals($attendue, (string) ($_GET['key'] ?? ''))) {
        http_response_code(404);
        exit;
    }
    header('Content-Type: text/plain; charset=utf-8');
    header('Cache-Control: no-store');
    $applyG = !empty($_GET['apply']);
    /* Une passe réelle par jour, la première après 4 h ; un essai passe toujours.
       La tâche planifiée ne tourne qu'une fois la nuit, mais le témoin protège
       d'une relance à la main ou d'une tâche dédoublée. */
    if ($applyG && !nsy_kpi_garde_a_passer()) {
        header('Content-Type: text/plain; charset=utf-8');
        echo "Garde KPI : déjà passée aujourd'hui — rien à faire.\n";
        exit;
    }
    $r = nsy_kpi_garde($cfgG, $applyG);
    echo implode("\n", $r['lignes']), "\n";
    if (!$applyG) {
        foreach ($r['apercus'] as $d => [$sujet, $corps]) {
            echo "\n──── aperçu du courriel pour « $d » ────\nObjet : $sujet\n\n$corps";
        }
    }
    exit;
}
