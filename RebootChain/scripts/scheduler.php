<?php
/* Made with Open Code (AI) for the world */
/* ============================================================================
   SCHEDULER (Reboot Chain) - automatic chain runs, CLI only.
   ============================================================================
   Started by start-server.sh. Checks the schedule every 60 seconds:
   $CHAIN_SCHEDULES = JSON list of {days:[1..7], times:["HH:MM",...]}
   (1 = Monday .. 7 = Sunday; ONE OR MORE times per weekday are allowed).
   When a time is due, the chain runs in AUTO mode (url devices skipped,
   per-device pause respected). A run happens at most once per time slot
   (state file in data/).
   ============================================================================ */

if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit("This script can only be started from the command line.\n");
}

include __DIR__ . '/../settings/device_config.php';
include __DIR__ . '/../settings/server-config.php';

$dataDir = dirname(__DIR__, 2) . '/data';
if (!is_dir($dataDir)) { @mkdir($dataDir, 0770, true); }

$stateFile = $dataDir . '/chain-state.json';
$state = array('done' => array());
if (is_file($stateFile)) {
    $loaded = json_decode((string)@file_get_contents($stateFile), true);
    if (is_array($loaded) && isset($loaded['done']) && is_array($loaded['done'])) {
        $state = $loaded;
    }
}

echo 'Reboot Chain scheduler started at ' . date('Y-m-d H:i:s') . "\n";

function schedules()
{
    global $CHAIN_SCHEDULES;
    $raw = isset($CHAIN_SCHEDULES) ? (string)$CHAIN_SCHEDULES : '[]';
    $list = json_decode($raw, true);
    if (!is_array($list)) { return array(); }
    $clean = array();
    foreach ($list as $entry) {
        if (!is_array($entry)) { continue; }
        $days = isset($entry['days']) && is_array($entry['days']) ? $entry['days'] : array();
        $times = isset($entry['times']) && is_array($entry['times']) ? $entry['times'] : array();
        $daysClean = array();
        foreach ($days as $day) {
            $day = (int)$day;
            if ($day >= 1 && $day <= 7) { $daysClean[] = $day; }
        }
        $timesClean = array();
        foreach ($times as $time) {
            if (preg_match('/^\d{1,2}:\d{2}$/', (string)$time)) {
                $timesClean[] = sprintf('%02d:%02d', (int)substr($time, 0, strpos($time, ':')), (int)substr($time, strpos($time, ':') + 1));
            }
        }
        if ($daysClean && $timesClean) {
            $clean[] = array('days' => array_values(array_unique($daysClean)), 'times' => $timesClean);
        }
    }
    return $clean;
}

function run_chain_auto()
{
    global $DEVICES, $CHAIN_DEFAULT_PAUSE;
    $defaultPause = isset($CHAIN_DEFAULT_PAUSE) ? max(1, (int)$CHAIN_DEFAULT_PAUSE) : 1;
    $log = array();
    foreach ($DEVICES as $id => $d) {
        $type = isset($d['type']) ? $d['type'] : 'ssh';
        if ($type === 'url') {
            $log[] = date('Y-m-d H:i:s') . ' | skipped | ' . (isset($d['name']) ? $d['name'] : $id) . ' | url device - manual only';
            continue;
        }
        /* Reuse reboot.php's single-device logic by calling it as a
           subprocess (it answers with JSON). */
        $command = PHP_BINARY . ' ' . escapeshellarg(__DIR__ . '/reboot.php')
                 . ' id=' . (int)$id . ' 2>&1';
        exec($command, $out, $ret);
        $raw = implode("\n", $out);
        $ok = strpos($raw, '"ok":true') !== false;
        $log[] = date('Y-m-d H:i:s') . ' | ' . ($ok ? 'ok' : 'failed') . ' | '
               . (isset($d['name']) ? $d['name'] : $id) . ' | auto chain';
        $pause = isset($d['pause']) ? (int)$d['pause'] : 0;
        if ($pause <= 0) { $pause = $defaultPause; }
        if ($pause > 600) { $pause = 600; }
        sleep($pause);
    }
    return $log;
}

while (true) {
    $now = time();
    $today = date('Y-m-d', $now);
    $weekday = ((int)date('N', $now));          /* 1 = Monday .. 7 = Sunday */
    $minute = date('H:i', $now);

    /* The state remembers every time slot that already ran today. */
    if (!isset($state['day']) || $state['day'] !== $today) {
        $state = array('day' => $today, 'done' => array());
    }

    foreach (schedules() as $entry) {
        if (!in_array($weekday, $entry['days'], true)) { continue; }
        foreach ($entry['times'] as $time) {
            $key = $time;
            if (in_array($key, $state['done'], true)) { continue; }
            if ($minute === $time) {
                echo date('Y-m-d H:i:s') . " | auto chain starts (" . $time . ")\n";
                $log = run_chain_auto();
                foreach ($log as $line) { echo $line . "\n"; }
                $state['done'][] = $key;
                @file_put_contents($stateFile, json_encode($state), LOCK_EX);
            }
        }
    }

    sleep(50);
}
