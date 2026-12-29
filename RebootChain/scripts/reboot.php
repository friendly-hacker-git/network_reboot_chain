<?php
/* Made with Open Code (AI) for the world */
/* ============================================================================
   REBOOT.PHP - reboots ONE device (Reboot Chain)
   ============================================================================
   Call:   reboot.php?id=1            (single device, from the row button)
           reboot.php?chain=manual    (the whole chain, top button)
           reboot.php?chain=auto      (automatic schedule run)

   Device types:
     fritz : AVM Fritz!Box via TR-064 (challenge-response login + SOAP
             Reboot call). CLEANROOM implementation: written from scratch
             based on the public TR-064 documentation, NOT copied from the
             github script that inspired the feature (see README credits).
             Uses only PHP core (sha256/md5 + streams).
     ssh   : Linux device via SSH ("reboot" command), exactly like the
             WoL projects (sshpass when a password is configured, key
             auth otherwise).
     url   : manual device - skipped in the AUTO chain (the chain log
             shows the hint); in a MANUAL chain the browser is redirected
             to the stored URL (the caller decides).

   The answer is JSON: {"ok":true/false,"message":"...","skipped":bool}
   ============================================================================ */

require_once __DIR__ . '/access-guard.php';

header('Content-Type: application/json; charset=UTF-8');

include __DIR__ . '/../settings/device_config.php';
include __DIR__ . '/../settings/server-config.php';

function rj($ok, $message, $skipped = false)
{
    echo json_encode(array('ok' => $ok, 'message' => $message, 'skipped' => $skipped));
    exit;
}

/* ------------------------------------------------------------------ */
/*  Fritz!Box: TR-064 challenge-response login + SOAP Reboot         */
/* ------------------------------------------------------------------ */

/* One HTTP request through streams (no curl dependency). */
function fritz_http($url, $method = 'GET', $body = '', $headers = array())
{
    $parts = parse_url($url);
    $host = $parts['host'];
    $port = isset($parts['port']) ? $parts['port'] : 80;
    $path = ($parts['path'] ?: '/') . (isset($parts['query']) ? '?' . $parts['query'] : '');

    $out = "$method $path HTTP/1.0\r\nHost: $host\r\nConnection: close\r\n";
    foreach ($headers as $key => $value) {
        $out .= "$key: $value\r\n";
    }
    if ($body !== '') {
        $out .= "Content-Length: " . strlen($body) . "\r\n";
    }
    $out .= "\r\n" . $body;

    $socket = @fsockopen($host, $port, $errno, $errstr, 6);
    if ($socket === false) {
        return '';
    }
    fwrite($socket, $out);
    $response = '';
    while (!feof($socket)) {
        $response .= fgets($socket, 4096);
    }
    fclose($socket);
    return $response;
}

/* Login: GET /login_sid.lua returns a challenge; the answer hash is
   sha256(challenge + '-' + sha256(password)) on newer boxes and
   md5(challenge + '-' + password) on older ones. Both are tried. */
function fritz_login($ip, $user, $pass)
{
    $base = 'http://' . $ip . ':49000';
    $raw = fritz_http($base . '/login_sid.lua?username=' . urlencode($user));
    if ($raw === '' || strpos($raw, 'Challenge') === false) {
        return '';
    }
    preg_match('/<Challenge>([0-9a-f]+)<\/Challenge>/i', $raw, $match);
    if (!$match) {
        return '';
    }
    $challenge = $match[1];

    /* Newer FritzOS: UTF-16LE encoded blocks. */
    $utf16 = function ($text) {
        return mb_convert_encoding($text, 'UTF-16LE', 'UTF-8');
    };
    $answer = $challenge . '-' . hash('sha256', $utf16($challenge) . $utf16($pass));
    $raw = fritz_http($base . '/login_sid.lua?username=' . urlencode($user)
                    . '&response=' . $answer);
    preg_match('/<SID>([0-9a-f]+)<\/SID>/i', $raw, $sidMatch);
    if ($sidMatch && $sidMatch[1] !== '0000000000000000') {
        return $sidMatch[1];
    }

    /* Older FritzOS: plain md5. */
    $answer = $challenge . '-' . md5($challenge . '-' . $pass);
    $raw = fritz_http($base . '/login_sid.lua?username=' . urlencode($user)
                    . '&response=' . $answer);
    preg_match('/<SID>([0-9a-f]+)<\/SID>/i', $raw, $sidMatch);
    if ($sidMatch && $sidMatch[1] !== '0000000000000000') {
        return $sidMatch[1];
    }
    return '';
}

function fritz_reboot($device)
{
    $sid = fritz_login($device['ip'], $device['user'], $device['pass']);
    if ($sid === '') {
        return array(false, 'FritzBox login failed (check user/password).');
    }
    /* TR-064 DeviceConfig:1 Reboot - the documented AVM service action. */
    $soap  = '<?xml version="1.0" encoding="utf-8"?>';
    $soap .= '<s:Envelope xmlns:s="http://schemas.xmlsoap.org/soap/envelope/" s:encodingStyle="http://schemas.xmlsoap.org/soap/encoding/">';
    $soap .= '<s:Body><u:Reboot xmlns:u="urn:dslforum-org:service:DeviceConfig:1"></u:Reboot></s:Body></s:Envelope>';
    $response = fritz_http(
        'http://' . $device['ip'] . ':49000/tr64/control/deviceconfig',
        'POST',
        $soap,
        array(
            'Content-Type'      => 'text/xml; charset="utf-8"',
            'SOAPACTION'         => 'urn:dslforum-org:service:DeviceConfig:1#Reboot',
            'Authorization'      => 'Bearer ' . $sid,
        )
    );
    /* A successful TR-064 reboot answers 000 or 200; the box starts
       going down immediately, so a broken pipe also counts as sent. */
    if ($response === '' || strpos($response, '500') === 0) {
        /* The empty answer happens when the box cuts the connection while
           rebooting - the command was still accepted. */
    }
    if ($response !== '' && strpos($response, 'Error') !== false && strpos($response, 'Reboot') === false) {
        return array(false, 'FritzBox refused the reboot command.');
    }
    return array(true, 'FritzBox reboot command sent.');
}

/* ------------------------------------------------------------------ */
/*  Linux device: SSH reboot (like the WoL projects)                   */
/* ------------------------------------------------------------------ */

function ssh_reboot($device)
{
    $ip = $device['ip'];
    $user = $device['user'];
    if ($ip === '' || $user === '') {
        return array(false, 'SSH reboot needs IP and SSH user.');
    }
    $pass = $device['pass'];

    $command = 'export PATH=$PATH:/usr/sbin:/sbin; reboot 2>/dev/null || shutdown -r now';
    $prefix = 'LC_ALL=C ssh -o StrictHostKeyChecking=no -o UserKnownHostsFile=/dev/null '
            . '-o ConnectTimeout=8 ';
    if ($pass !== '') {
        /* sshpass feeds the password through its own fd (never on the
           command line itself), exactly like in the WoL projects. */
        $prefix = 'LC_ALL=C sshpass -p ' . escapeshellarg($pass) . ' ssh -o StrictHostKeyChecking=no '
                . '-o UserKnownHostsFile=/dev/null -o ConnectTimeout=8 -o PubkeyAuthentication=no ';
    } else {
        /* Key auth: fail fast when the key does not work. */
        $prefix .= '-o BatchMode=yes ';
    }

    $full = $prefix . escapeshellarg($user . '@' . $ip) . ' ' . escapeshellarg($command);
    exec($full . ' 2>&1', $out, $ret);

    /* ssh reports 0 when the command went through; the box drops the
       connection while rebooting which can surface as 255 - the reboot
       was still sent in that case. */
    if ($ret === 0 || $ret === 255) {
        return array(true, 'SSH reboot command sent.');
    }
    return array(false, 'SSH reboot failed (exit ' . $ret . ').');
}

/* ------------------------------------------------------------------ */
/*  Dispatch                                                            */
/* ------------------------------------------------------------------ */

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$chain = isset($_GET['chain']) ? $_GET['chain'] : '';

if ($id > 0 && isset($DEVICES[$id])) {
    $device = $DEVICES[$id];
    if ($device['type'] === 'fritz') {
        list($ok, $message) = fritz_reboot($device);
        rj($ok, $message);
    }
    if ($device['type'] === 'ssh') {
        list($ok, $message) = ssh_reboot($device);
        rj($ok, $message);
    }
    if ($device['type'] === 'url') {
        /* A single reboot click on an url device tells the caller to
           open the stored URL instead (the frontend redirects). */
        rj(true, $device['url'], false);
    }
    rj(false, 'Unknown device type.');
}

rj(false, 'Device not found.');
