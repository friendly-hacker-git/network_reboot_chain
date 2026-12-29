<?php
/* Made with Open Code (AI) for the world */
/* ============================================================
   devices.php - the device list for the dashboard (JSON).
   The order in this list IS the chain order.
   IP/MAC/passwords NEVER leave this server; only name, type and
   the pause value are sent to the browser.
   ============================================================ */

require_once __DIR__ . '/access-guard.php';

header('Content-Type: application/json; charset=UTF-8');

include __DIR__ . '/../settings/device_config.php';

$list = array();
foreach ($DEVICES as $id => $d) {
    $type = isset($d['type']) ? $d['type'] : 'ssh';
    if (!in_array($type, array('fritz', 'ssh', 'url'), true)) {
        $type = 'ssh';
    }
    $list[] = array(
        'id'    => $id,
        'name'  => isset($d['name']) ? $d['name'] : ('Device ' . $id),
        'type'  => $type,
        'pause' => isset($d['pause']) ? (int)$d['pause'] : 0,
    );
}

echo json_encode($list);
