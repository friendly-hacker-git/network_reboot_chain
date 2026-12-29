<?php
/* Made with Open Code (AI) for the world */
/* ============================================================
   chain.php - runs the whole reboot chain (server side, JSON).
   Call:   chain.php?mode=manual   (top button)
           chain.php?mode=auto     (schedule run - url devices skipped)

   Sequence: every device gets its reboot command in chain order; after
   each command the chain waits the device's pause (default from the
   chain settings when pause=0) before the next one. The frontend shows
   the progress live (this answer comes back when the chain finished).
   ============================================================ */

require_once __DIR__ . '/access-guard.php';
header('Content-Type: application/json; charset=UTF-8');

include __DIR__ . '/../settings/device_config.php';
include __DIR__ . '/../settings/server-config.php';

$defaultPause = 1;
if (isset($CHAIN_DEFAULT_PAUSE) && (int)$CHAIN_DEFAULT_PAUSE >= 1) {
    $defaultPause = (int)$CHAIN_DEFAULT_PAUSE;
}

$mode = isset($_GET['mode']) && $_GET['mode'] === 'auto' ? 'auto' : 'manual';

/* The reboot dispatch (fritz/ssh) lives in reboot.php - reuse its logic
   instead of duplicating it. */
$rebootFile = __DIR__ . '/reboot.php';
$command = PHP_BINARY() . ' ' . escapeshellarg($rebootFile) . ' id=%d';

$results = array();
$skipped = array();
foreach ($DEVICES as $id => $d) {
    $type = isset($d['type']) ? $d['type'] : 'ssh';
    if ($type === 'url') {
        if ($mode === 'auto') {
            /* url devices are skipped in the automatic chain (the hint
               says so right on the dashboard). */
            $skipped[] = array('id' => $id, 'name' => $d['name'],
                                'reason' => 'url device - manual only');
            continue;
        }
        /* A manual chain opens the URL: the frontend redirects, the
           server side simply notes it. */
        $results[] = array('id' => $id, 'name' => $d['name'], 'ok' => true,
                           'message' => 'URL opened: ' . (isset($d['url']) ? $d['url'] : ''));
        continue;
    }
    /* reboot.php exits with the JSON of one device - call it inline. */
    $_GET = array('id' => $id);
    ob_start();
    include $rebootFile;
    $raw = ob_get_clean();
    $answer = json_decode($raw, true);
    $ok = is_array($answer) && !empty($answer['ok']);
    $message = is_array($answer) ? $answer['message'] : 'no answer';
    $results[] = array('id' => $id, 'name' => $d['name'], 'ok' => $ok, 'message' => $message);

    /* Pause after this device (its own pause or the chain default). */
    $pause = isset($d['pause']) ? (int)$d['pause'] : 0;
    if ($pause <= 0) { $pause = $defaultPause; }
    if ($pause > 600) { $pause = 600; }
    sleep($pause);
}

echo json_encode(array(
    'ok' => true,
    'mode' => $mode,
    'rebooted' => $results,
    'skipped' => $skipped,
));
