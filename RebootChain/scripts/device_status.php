<?php
/* Made with Open Code (AI) for the world */
/* ============================================================
   device_status.php - is the device up? (JSON)
   Answer: {"id":1,"online":true,"rebooting":false}
   "rebooting" = the device is up again but was down shortly before
   (used by the chain view to show the warte -> online transition).
   ============================================================ */

require_once __DIR__ . '/access-guard.php';

header('Content-Type: application/json; charset=UTF-8');

include __DIR__ . '/../settings/device_config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$online = false;
$ip = '';

if (isset($DEVICES[$id])) {
    $ip = isset($DEVICES[$id]['ip']) ? $DEVICES[$id]['ip'] : '';
    if ($ip !== '') {
        exec('ping -c 1 -W 2 ' . escapeshellarg($ip) . ' >/dev/null 2>&1', $out, $ret);
        $online = ($ret === 0);
    }
}

echo json_encode(array(
    'id'     => $id,
    'online' => $online,
));
