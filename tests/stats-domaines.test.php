<?php
/**
 * stats-collector.php — FILTRE DE DOMAINE du journal d'accès, par son point d'entrée réel (php-cgi), hors ligne.
 *   docker run --rm --network none -v "$PWD:/app:ro" php:8.5-cli-alpine php /app/tests/stats-domaines.test.php
 *
 * L'hébergement porte plusieurs sites et un seul journal d'accès, lignes préfixées par le domaine. Vécu le
 * 29/12/2026 : les visites d'un autre site entraient dans l'audience de nsy.fr. Le collecteur est appelé dans un bac à
 * sable (faux secrets, faux journal, bases de géolocalisation factices) ; tout ce qu'il écrirait au journal
 * d'erreurs de l'hébergement sort sur la sortie d'erreur de php-cgi, qui doit rester VIDE.
 */
declare(strict_types=1);
error_reporting(E_ALL);
set_error_handler(static function (int $no, string $msg, string $f, int $l): bool {
    fwrite(STDERR, "  ⚠️  PHP [$no] $msg @ $f:$l\n");
    exit(2);
});
date_default_timezone_set('Europe/Paris');
$ko = 0; $n = 0;
function t(string $nom, bool $ok, mixed $info = null): void {
    global $ko, $n; $n++;
    echo ($ok ? '  ✓ ' : '  ✗ ÉCHEC ') . $nom . ($ok || $info === null ? '' : ' — ' . json_encode($info, JSON_UNESCAPED_UNICODE)) . "\n";
    if (!$ok) $ko++;
}
$COLLECTEUR = $argv[1] ?? dirname(__DIR__) . '/stats-collector.php';
$CLE = str_repeat('k', 48);                               // clé d'essai, jamais une vraie
$J = date('Y-m-d', strtotime('yesterday'));
$JL = date('d/M/Y', strtotime($J));
$SAFARI = 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Safari/605.1.15';

/** 6 lignes de nsy.fr, 5 d'un autre site, 1 ligne illisible. $prefixe = false : aucun domaine en tête. */
$journal = static function (bool $prefixe) use ($JL, $SAFARI): string {
    $l = static fn (string $dom, string $ip, string $h, string $chemin, string $ua = '', string $ref = '-'): string =>
        ($prefixe ? "$dom " : '') . "$ip - - [$JL:$h +0100] \"GET $chemin HTTP/1.1\" 200 5120 \"$ref\" \"" . ($ua ?: $SAFARI) . "\"\n";
    $t = $l('nsy.fr', '203.0.113.5', '10:00:00', '/index.html') . $l('nsy.fr', '203.0.113.5', '10:05:00', '/services.html')
       . $l('www.nsy.fr', '203.0.113.9', '11:00:00', '/', '', 'https://autre-site.example/contact.html')
       . $l('www.nsy.fr', '66.249.66.1', '11:30:00', '/index.html', 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)')
       . $l('nsy.fr', '192.0.2.7', '11:40:00', '/llms.txt', 'Mozilla/5.0 (compatible; GPTBot/1.2; +https://openai.com/gptbot)')
       . $l('nsy.fr', '203.0.113.9', '11:50:00', '/css/style.css');
    for ($i = 1; $i <= 5; $i++) {
        $t .= $l($i % 2 ? 'autre-site.example' : 'www.autre-site.example', "198.51.100.$i", "13:0$i:00", '/ailleurs.html');
    }
    return $t . "ligne tronquée par une rotation [$JL:14:00:00\n";
};
$prepare = static function (string $texte, array $cfg = []) use ($COLLECTEUR, $CLE): string {
    $d = sys_get_temp_dir() . '/nsy-' . bin2hex(random_bytes(5));
    foreach (['/_secret/geoip', '/home/ik-logs'] as $s) mkdir($d . $s, 0700, true);
    copy($COLLECTEUR, $d . '/stats-collector.php');
    copy(dirname(__DIR__) . '/formulaires.php', $d . '/formulaires.php');
    file_put_contents($d . '/_secret/kpi.php', '<?php return ' . var_export($cfg + ['cron_key' => $CLE, 'fb_page_id' => '', 'fb_page_token' => ''], true) . ';');
    file_put_contents($d . '/home/ik-logs/access.log', $texte);
    file_put_contents($d . '/_secret/geoip/dbip-city-lite.csv.gz', gzencode("198.51.100.0,198.51.100.255,EU,CH,Geneve,Geneve,46.2,6.1\n203.0.113.0,203.0.113.255,EU,FR,Centre-Val de Loire,Orleans,47.9,1.9\n"));
    file_put_contents($d . '/_secret/geoip/dbip-asn-lite.csv.gz', gzencode("198.51.100.0,198.51.100.255,64501,Exemple Hosting\n203.0.113.0,203.0.113.255,64500,Exemple Telecom\n"));
    return $d;
};
$appel = static function (string $d) use ($CLE, $J): array {
    $e = ['REDIRECT_STATUS' => '1', 'GATEWAY_INTERFACE' => 'CGI/1.1', 'SERVER_PROTOCOL' => 'HTTP/1.1', 'REQUEST_METHOD' => 'GET',
        'SCRIPT_FILENAME' => "$d/stats-collector.php", 'QUERY_STRING' => "key=$CLE&run=1&date=$J", 'HOME' => "$d/home", 'PATH' => (string) getenv('PATH'), 'DOCUMENT_ROOT' => $d];
    $p = proc_open(['php-cgi', '-d', 'log_errors=1', '-d', 'error_log=', '-d', 'display_errors=0'], [['pipe', 'r'], ['pipe', 'w'], ['pipe', 'w']], $q, $d, $e);
    fclose($q[0]);
    $out = (string) stream_get_contents($q[1]); $err = trim((string) stream_get_contents($q[2]));
    proc_close($p);
    $h = json_decode((string) @file_get_contents("$d/_secret/kpi-history.json"), true);
    return ['json' => json_decode(explode("\r\n\r\n", $out, 2)[1] ?? '', true), 'err' => $err, 'jour' => $h['days'][$J] ?? []];
};

echo "── Journal partagé, lignes préfixées par le domaine ──\n";
$d = $prepare($journal(true));
$r = $appel($d); $v = $r['jour'];
t('collecte acceptée, journal d\'erreurs vierge', ($r['json']['ok'] ?? false) === true && $r['err'] === '', $r['err'] ?: $r['json']);
t('6 lignes de nsy.fr comptées, 5 de l\'autre site écartées', ($v['hits'] ?? -1) === 6 && ($v['log_hors_domaine'] ?? -1) === 5 && ($r['json']['lignes_autres_domaines'] ?? -1) === 5, [$v['hits'] ?? null, $v['log_hors_domaine'] ?? null]);
t('2 visiteurs, 3 pages vues', ($v['visiteurs'] ?? -1) === 2 && ($v['pages_vues'] ?? -1) === 3, [$v['visiteurs'] ?? null, $v['pages_vues'] ?? null]);
$pages = array_keys($v['top_pages'] ?? []); sort($pages);
t('aucune page de l\'autre site au classement', $pages === ['/', '/index.html', '/services.html'], $pages);
t('horodatage lu au bon rang de la capture : visite de 2 pages = 300 s', ($v['parcours']['duree_tot_s'] ?? -1) === 300, $v['parcours'] ?? null);
t('robots classés : Google 1, IA 1', ($v['se_hits'] ?? -1) === 1 && ($v['ai_hits'] ?? -1) === 1, [$v['se_hits'] ?? null, $v['ai_hits'] ?? null]);
t('l\'autre site reste un référent ordinaire', ($v['ref_hosts'] ?? []) === ['autre-site.example' => 1], $v['ref_hosts'] ?? null);
t('pays : les seuls visiteurs de nsy.fr', ($v['pays']['compte'] ?? []) === ['FR' => 2], $v['pays']['compte'] ?? null);
$arch = (string) gzdecode((string) file_get_contents("$d/_secret/log-archive/$J.log.gz"));
t('archive : les 6 lignes du site + l\'illisible, aucune de l\'autre site', substr_count($arch, "\n") === 7 && !preg_match('/^(www\.)?autre-site\.example /m', $arch));

echo "── Une archive d'avant le filtre porte les deux sites : la relire trie aussi ──\n";
$J30 = date('Y-m-d', strtotime('-40 days'));
$d = $prepare(''); mkdir("$d/_secret/log-archive", 0700, true);
file_put_contents("$d/_secret/log-archive/$J30.log.gz", gzencode(str_replace($JL, date('d/M/Y', strtotime($J30)), $journal(true))));
$e = ['REDIRECT_STATUS' => '1', 'GATEWAY_INTERFACE' => 'CGI/1.1', 'SERVER_PROTOCOL' => 'HTTP/1.1', 'REQUEST_METHOD' => 'GET', 'SCRIPT_FILENAME' => "$d/stats-collector.php",
    'QUERY_STRING' => "key=$CLE&run=1&date=$J30", 'HOME' => "$d/home", 'PATH' => (string) getenv('PATH'), 'DOCUMENT_ROOT' => $d];
$p = proc_open(['php-cgi', '-d', 'log_errors=1', '-d', 'error_log=', '-d', 'display_errors=0'], [['pipe', 'r'], ['pipe', 'w'], ['pipe', 'w']], $q, $d, $e);
fclose($q[0]); stream_get_contents($q[1]); $err = trim((string) stream_get_contents($q[2])); proc_close($p);
$v = json_decode((string) file_get_contents("$d/_secret/kpi-history.json"), true)['days'][$J30] ?? [];
t('rejeu à plus de 30 jours : 6 lignes gardées, 5 écartées, journal d\'erreurs vierge', $err === '' && ($v['hits'] ?? -1) === 6 && ($v['log_hors_domaine'] ?? -1) === 5, [$err, $v['hits'] ?? null]);

echo "── Lignes sans domaine, réglages ──\n";
$r = $appel($prepare($journal(false))); $v = $r['jour'];
t('sans domaine en tête : rien à trier, 11 lignes comptées', $r['err'] === '' && ($v['hits'] ?? -1) === 11 && ($v['log_hors_domaine'] ?? -1) === 0, $v['hits'] ?? null);
$r = $appel($prepare($journal(true), ['log_domaines' => []])); $v = $r['jour'];
t('log_domaines = [] : aucun filtre', $r['err'] === '' && ($v['hits'] ?? -1) === 11, $v['hits'] ?? null);
$r = $appel($prepare($journal(true), ['log_domaines' => 'A_REMPLIR'])); $v = $r['jour'];
t('log_domaines mal rempli : les domaines du site par défaut', $r['err'] === '' && ($v['hits'] ?? -1) === 6, $v['hits'] ?? null);
$d = $prepare(preg_replace('/^(www\.)?nsy\.fr /m', 'autre-site.example ', $journal(true)));
$r = $appel($d);
t('journée où tout est à un autre domaine : rien d\'écrit, et la réponse le dit', ($r['json']['conserve'] ?? false) === true && ($r['json']['lignes_autres_domaines'] ?? 0) === 11 && $r['jour'] === []);

echo $ko ? "DOMAINES : $ko ÉCHEC(S) sur $n\n" : "DOMAINES : $n/$n OK\n";
exit($ko ? 1 : 0);
