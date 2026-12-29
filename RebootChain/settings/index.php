<?php
/* ============================================================================
   Made with Open Code (AI) for the world
   SETTINGS (Reboot Chain, no password version)
   ============================================================================
   No login required - the page is open to everyone (like the dashboard).
   Tabs: Devices | Schedule | Server | Access | Translation engine.
   ============================================================================ */

/* Access guard FIRST: enforces the "local only" setting ("Access" tab)
   on every request, also under Apache. */
require __DIR__ . '/../scripts/access-guard.php';

require __DIR__ . '/../scripts/php-auth.php';
php_auth_guard();

require __DIR__ . '/../scripts/autotranslate/i18n.php';

/* ------------------------------------------------------------------ */
/*  Helpers                                                            */
/* ------------------------------------------------------------------ */

function load_devices() {
    $DEVICES = array();
    if (is_file(__DIR__ . '/device_config.php')) {
        include __DIR__ . '/device_config.php';
    }
    return is_array($DEVICES) ? $DEVICES : array();
}

function render_devices_php($devices) {
    $out  = "<?php\n";
    $out .= "/* ============================================================================\n";
    $out .= "   Made with Open Code (AI) for the world\n";
    $out .= "   DEVICE CONFIGURATION - written by the settings page\n";
    $out .= "   ============================================================================ */\n\n";
    $out .= "\$DEVICES = array(\n";
    $i = 1;
    foreach ($devices as $d) {
        $out .= "    $i => array(\n";
        $out .= "        'name'  => " . var_export($d['name'], true) . ",\n";
        $out .= "        'type'  => " . var_export($d['type'], true) . ",\n";
        $out .= "        'ip'    => " . var_export($d['ip'], true) . ",\n";
        $out .= "        'mac'   => " . var_export($d['mac'], true) . ",\n";
        $out .= "        'user'  => " . var_export($d['user'], true) . ",\n";
        $out .= "        'pass'  => " . var_export($d['pass'], true) . ",\n";
        $out .= "        'url'   => " . var_export($d['url'], true) . ",\n";
        $out .= "        'pause' => " . (int)$d['pause'] . ",\n";
        $out .= "    ),\n";
        $i++;
    }
    $out .= ");\n";
    return $out;
}

function load_server_port() {
    $SERVER_PORT = 8096;
    if (is_file(__DIR__ . '/server-config.php')) {
        include __DIR__ . '/server-config.php';
    }
    $port = (int)$SERVER_PORT;
    return ($port >= 1 && $port <= 65535) ? $port : 8096;
}

/* Reads the login-bypass flag (true = page opens without any login). */
function load_login_bypass() {
    $AUTH_BYPASS = false;
    if (is_file(__DIR__ . '/php-auth-config.php')) {
        include __DIR__ . '/php-auth-config.php';
    }
    return !empty($AUTH_BYPASS);
}

function load_server_access() {
    $SERVER_ACCESS = 'public';
    if (is_file(__DIR__ . '/server-config.php')) {
        include __DIR__ . '/server-config.php';
    }
    return $SERVER_ACCESS === 'local' ? 'local' : 'public';
}

function load_chain_settings() {
    $CHAIN_DEFAULT_PAUSE = 1;
    $CHAIN_SCHEDULES = '[]';
    if (is_file(__DIR__ . '/server-config.php')) {
        include __DIR__ . '/server-config.php';
    }
    return array(
        'pause' => max(1, (int)$CHAIN_DEFAULT_PAUSE),
        'schedules' => json_decode((string)$CHAIN_SCHEDULES, true) ?: array(),
    );
}

function render_server_php($port, $access, $pause, $schedulesJson) {
    $out  = "<?php\n";
    $out .= "/* Made with Open Code (AI) for the world */\n";
    $out .= "/* ============================================================================\n";
    $out .= "   SERVER SETTINGS (written by the settings page)\n";
    $out .= "   ============================================================================ */\n\n";
    $out .= "\$SERVER_PORT = " . (int)$port . ";\n";
    $out .= "\$SERVER_ACCESS = " . ($access === 'local' ? "'local'" : "'public'") . ";\n\n";
    $out .= "\$CHAIN_DEFAULT_PAUSE = " . (int)$pause . ";\n";
    $out .= "\$CHAIN_SCHEDULES = " . var_export($schedulesJson, true) . ";\n";
    return $out;
}

function save_file($path, $content) {
    if (!is_writable($path) && !is_writable(dirname($path))) {
        return 'The file is not writable: ' . basename($path);
    }
    $ok = @file_put_contents($path, $content, LOCK_EX);
    return $ok === false ? 'Could not write the file: ' . basename($path) : '';
}

function port_is_available($port) {
    $current = isset($_SERVER['SERVER_PORT']) ? (int)$_SERVER['SERVER_PORT'] : 0;
    if ($port === $current) { return true; }
    $errno = 0;
    $errstr = '';
    $socket = @stream_socket_server('tcp://0.0.0.0:' . $port, $errno, $errstr);
    if ($socket === false) { return false; }
    fclose($socket);
    return true;
}

function settings_is_root() {
    if (function_exists('posix_geteuid')) { return posix_geteuid() === 0; }
    return null;
}

function settings_url_for_port($port) {
    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
    $hostname = $host;
    if (preg_match('/^\[(.+)\](?::\d+)?$/', $host, $m)) { $hostname = '[' . $m[1] . ']'; }
    elseif (preg_match('/^([^:]+)(?::\d+)?$/', $host, $m)) { $hostname = $m[1]; }
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $scheme = $https ? 'https' : 'http';
    $portPart = '';
    if (($scheme === 'http' && $port !== 80) || ($scheme === 'https' && $port !== 443)) {
        $portPart = ':' . $port;
    }
    $path = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '/';
    return $scheme . '://' . $hostname . $portPart . $path . '?tab=server&saved=1';
}

/* ------------------------------------------------------------------ */
/*  POST handling                                                      */
/* ------------------------------------------------------------------ */

$msg = '';
$msgType = '';
$restartUrl = '';
$tab = isset($_GET['tab']) ? $_GET['tab'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($action === 'save_devices') {
        $tab = 'devices';
        $names  = isset($_POST['device_name'])  ? (array)$_POST['device_name']  : array();
        $types  = isset($_POST['device_type'])  ? (array)$_POST['device_type']  : array();
        $ips    = isset($_POST['device_ip'])    ? (array)$_POST['device_ip']    : array();
        $macs   = isset($_POST['device_mac'])   ? (array)$_POST['device_mac']   : array();
        $users  = isset($_POST['device_user'])  ? (array)$_POST['device_user']  : array();
        $passes = isset($_POST['device_pass'])  ? (array)$_POST['device_pass']  : array();
        $urls   = isset($_POST['device_url'])   ? (array)$_POST['device_url']   : array();
        $pauses = isset($_POST['device_pause']) ? (array)$_POST['device_pause'] : array();

        $devices = array();
        $count = max(count($names), count($ips), count($urls));
        $error = '';
        $nextId = 1;
        for ($n = 0; $n < $count; $n++) {
            $name = trim(isset($names[$n]) ? $names[$n] : '');
            $type = isset($types[$n]) && in_array($types[$n], array('fritz', 'ssh', 'url'), true)
                  ? $types[$n] : 'ssh';
            $ip   = trim(isset($ips[$n]) ? $ips[$n] : '');
            $mac  = trim(isset($macs[$n]) ? $macs[$n] : '');
            $user = trim(isset($users[$n]) ? $users[$n] : '');
            $pass = isset($passes[$n]) ? $passes[$n] : '';
            $url  = trim(isset($urls[$n]) ? $urls[$n] : '');
            $pause = (int)(isset($pauses[$n]) ? $pauses[$n] : 0);

            if ($name === '' && $ip === '' && $url === '') { continue; }

            if ($name === '') { $error = t('err.name_required'); break; }
            if ($type === 'ssh' && ($ip === '' || $user === '')) { $error = t('err.ssh_fields'); break; }
            if ($type === 'fritz' && $ip === '') { $error = t('err.fritz_fields'); break; }
            if ($type === 'url' && $url === '') { $error = t('err.url_fields'); break; }

            $devices[$nextId] = array(
                'name' => $name, 'type' => $type, 'ip' => $ip, 'mac' => $mac,
                'user' => $user, 'pass' => $pass, 'url' => $url, 'pause' => $pause,
            );
            $nextId++;
        }

        if ($error !== '') {
            $msg = $error; $msgType = 'error';
        } else {
            $err = save_file(__DIR__ . '/device_config.php', render_devices_php($devices));
            if ($err !== '') { $msg = $err; $msgType = 'error'; }
            else { $msg = t('msg.devices_saved'); $msgType = 'ok'; }
        }

    } elseif ($action === 'save_schedule') {
        $tab = 'schedule';
        $rawPause = isset($_POST['default_pause']) ? trim($_POST['default_pause']) : '1';
        $pause = preg_match('/^\d{1,3}$/', $rawPause) ? max(1, (int)$rawPause) : 1;

        $schedules = array();
        $dayGroups = isset($_POST['sched_days']) ? (array)$_POST['sched_days'] : array();
        $timeGroups = isset($_POST['sched_times']) ? (array)$_POST['sched_times'] : array();
        $error = '';
        for ($g = 0; $g < max(count($dayGroups), count($timeGroups)); $g++) {
            $days = array();
            $groupDays = isset($dayGroups[$g]) ? (array)$dayGroups[$g] : array();
            foreach ($groupDays as $day) {
                $day = (int)$day;
                if ($day >= 1 && $day <= 7) { $days[] = $day; }
            }
            $timesRaw = isset($timeGroups[$g]) ? (string)$timeGroups[$g] : '';
            $times = array();
            foreach (explode(',', $timesRaw) as $time) {
                $time = trim($time);
                if ($time === '') { continue; }
                if (!preg_match('/^(\d{1,2}):(\d{2})$/', $time, $m)) { $error = t('err.time'); break 2; }
                $times[] = sprintf('%02d:%02d', (int)$m[1], (int)$m[2]);
            }
            if ($days && $times) {
                $schedules[] = array('days' => array_values(array_unique($days)), 'times' => $times);
            }
        }

        if ($error !== '') {
            $msg = $error; $msgType = 'error';
        } else {
            $json = json_encode(array_values($schedules));
            $err = save_file(__DIR__ . '/server-config.php',
                render_server_php(load_server_port(), load_server_access(), $pause, $json));
            if ($err !== '') { $msg = $err; $msgType = 'error'; }
            else { $msg = t('msg.schedule_saved'); $msgType = 'ok'; }
        }

    } elseif ($action === 'save_server') {
        $tab = 'server';
        $rawPort = isset($_POST['server_port']) ? trim($_POST['server_port']) : '';
        $newPort = preg_match('/^\d{1,5}$/', $rawPort) ? (int)$rawPort : 0;
        $currentPort = load_server_port();
        $chain = load_chain_settings();
        $error = '';

        if ($newPort < 1 || $newPort > 65535) { $error = t('err.port.range'); }
        elseif ($newPort !== $currentPort && !port_is_available($newPort)) { $error = t('err.port.used'); }
        elseif ($newPort !== $currentPort && $newPort < 1024 && settings_is_root() === false) { $error = t('err.port.root'); }

        if ($error !== '') {
            $msg = $error; $msgType = 'error';
        } elseif ($newPort === $currentPort) {
            $msg = t('msg.server_unchanged'); $msgType = 'ok';
        } else {
            $err = save_file(__DIR__ . '/server-config.php',
                render_server_php($newPort, load_server_access(), $chain['pause'],
                                   json_encode(array_values($chain['schedules']))));
            if ($err !== '') { $msg = $err; $msgType = 'error'; }
            else {
                $restartUrl = settings_url_for_port($newPort);
                $msg = t('msg.server_saved'); $msgType = 'ok';
                $restartFile = dirname(__DIR__, 2) . '/data/restart-request';
                register_shutdown_function(function () use ($restartFile) {
                    $dir = dirname($restartFile);
                    if (!is_dir($dir)) { @mkdir($dir, 0770, true); }
                    @file_put_contents($restartFile, (string)time(), LOCK_EX);
                });
            }
        }

    } elseif ($action === 'save_access') {
        $tab = 'access';
        $newAccess = isset($_POST['access_mode']) && $_POST['access_mode'] === 'local' ? 'local' : 'public';
        $currentAccess = load_server_access();
        /* Login bypass belongs to this form as well. */
        $newBypass = isset($_POST['login_mode']) && $_POST['login_mode'] === 'bypass';
        $currentBypass = load_login_bypass();

        $error = '';

        if ($newAccess !== $currentAccess) {
            $chain = load_chain_settings();
            $err = save_file(__DIR__ . '/server-config.php',
                render_server_php(load_server_port(), $newAccess, $chain['pause'],
                                   json_encode(array_values($chain['schedules']))));
            if ($err !== '') { $error = $err; }
        }

        if ($error === '' && $newBypass !== $currentBypass) {
            /* php-auth-config.php neu schreiben (users bleiben, bypass ändert sich). */
            $out  = "<?php\n";
            $out .= "/* Made with Open Code (AI) for the world */\n";
            $out .= "/* LOGIN ACCOUNTS - written by the settings page */\n\n";
            $out .= "\$AUTH_USERS = array('admin' => 'admin');\n\n";
            $out .= "/* Login shown (false) or bypassed (true). */\n";
            $out .= "\$AUTH_BYPASS = " . (!empty($newBypass) ? 'true' : 'false') . ";\n";
            $err = save_file(__DIR__ . '/php-auth-config.php', $out);
            if ($err !== '') { $error = $err; }
        }

        if ($error !== '') {
            $msg = $error; $msgType = 'error';
        } elseif ($newAccess === $currentAccess && $newBypass === $currentBypass) {
            $msg = t('msg.access_unchanged'); $msgType = 'ok';
        } else {
            $msg = t('msg.access_saved'); $msgType = 'ok';
            if ($newAccess !== $currentAccess) {
                $restartFile = dirname(__DIR__, 2) . '/data/restart-request';
                register_shutdown_function(function () use ($restartFile) {
                    $dir = dirname($restartFile);
                    if (!is_dir($dir)) { @mkdir($dir, 0770, true); }
                    @file_put_contents($restartFile, (string)time(), LOCK_EX);
                });
            }
        }
    }
}

if (!in_array($tab, array('devices', 'schedule', 'server', 'access', 'translation'), true)) {
    $tab = 'devices';
}

$devices = load_devices();
$serverPort = load_server_port();
$serverAccess = load_server_access();
$serverIsRoot = settings_is_root();
$chain = load_chain_settings();

$trCfg = i18n_translation_config();
$trEngine = $trCfg['engine'];
$trUrl = $trCfg['url'];
$trStatus = i18n_service_status();
?>
<!DOCTYPE html>
<!-- Made with Open Code (AI) for the world -->
<html lang="<?php echo i18n_html_lang(); ?>" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <base />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo t('page.title'); ?> – <?php echo t('header.settings.title'); ?></title>

  <script type="text/javascript">
    (function(){
      var theme = localStorage.getItem('theme');
      if (!theme) {
        theme = (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) ? 'light' : 'dark';
      }
      document.documentElement.setAttribute('data-theme', theme);
    })();
  </script>

  <link rel="stylesheet" href="../../systemdata/css/base.layout.css?v=21" type="text/css" media="all" />
</head>

<body class="no-js tmpl-index html-default layout-1col_3 lang-<?php echo i18n_html_lang(); ?> page-settings">

  <div class="ym-column">
  <div class="ym-col3" role="main">
  <div class="ym-cbox ym-clearfix">
  <div class="ym-contain-fl">
    <a id="content" name="content" class="skiplink-anchor"></a>

    <header class="page-header status-header">
      <div class="header-left">
        <a href="../" class="logout-btn back-btn">&larr; <?php echo t('page.title'); ?></a>
      </div>
      <h1 class="page-title status-title"><?php echo t('header.settings.title'); ?></h1>
      <div class="header-actions">
        <a href="index.php" class="theme-toggle settings-btn" aria-label="<?php echo t('header.settings.title'); ?>" title="<?php echo t('header.settings.title'); ?>">
          <img class="theme-icon" src="../../systemdata/images/Buttons_etc/gear.svg" alt="" />
        </a>
        <button type="button" id="theme-toggle" class="theme-toggle" aria-label="<?php echo t('header.theme'); ?>">
          <img class="theme-icon theme-moon" src="../../systemdata/images/Buttons_etc/moon.svg" alt="" />
          <img class="theme-icon theme-sun"  src="../../systemdata/images/Buttons_etc/sun.svg"  alt="" />
        </button>
      </div>
    </header>

    <div class="item-page settings-page">

      <?php if ($msg !== '') { ?>
        <div class="notice <?php echo $msgType; ?>"><?php echo htmlspecialchars($msg, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php } ?>

      <?php if ($restartUrl !== '') { ?>
        <div class="notice ok">
          <a href="<?php echo htmlspecialchars($restartUrl, ENT_QUOTES, 'UTF-8'); ?>"><?php echo t('server.open_new'); ?></a>
        </div>
      <?php } ?>

      <!-- Settings tabs -->
      <div class="sett-tabs">
        <button type="button" class="sett-tab js-tab <?php echo $tab === 'devices' ? 'is-active' : ''; ?>" data-tab="devices"><?php echo t('sett.tab.devices'); ?></button>
        <button type="button" class="sett-tab js-tab <?php echo $tab === 'schedule' ? 'is-active' : ''; ?>" data-tab="schedule"><?php echo t('sett.tab.schedule'); ?></button>
        <button type="button" class="sett-tab js-tab <?php echo $tab === 'server' ? 'is-active' : ''; ?>" data-tab="server"><?php echo t('sett.tab.server'); ?></button>
        <button type="button" class="sett-tab js-tab <?php echo $tab === 'access' ? 'is-active' : ''; ?>" data-tab="access"><?php echo t('sett.tab.access'); ?></button>
        <button type="button" class="sett-tab js-tab <?php echo $tab === 'translation' ? 'is-active' : ''; ?>" data-tab="translation"><?php echo t('sett.tab.translation'); ?></button>
      </div>

      <!-- ============================ DEVICES ============================ -->
      <div class="sett-panel <?php echo $tab === 'devices' ? 'is-active' : ''; ?>" id="panel-devices">
        <form method="post" action="index.php?tab=devices" id="devices-form">
          <input type="hidden" name="action" value="save_devices" />
          <div class="sett-list" id="devices-list">
            <?php
            $rowN = 0;
            foreach ($devices as $id => $d) {
                $name = isset($d['name']) ? $d['name'] : '';
                $type = isset($d['type']) ? $d['type'] : 'ssh';
                $ip   = isset($d['ip']) ? $d['ip'] : '';
                $mac  = isset($d['mac']) ? $d['mac'] : '';
                $user = isset($d['user']) ? $d['user'] : '';
                $pass = isset($d['pass']) ? $d['pass'] : '';
                $url  = isset($d['url']) ? $d['url'] : '';
                $pause = isset($d['pause']) ? (int)$d['pause'] : 0;
            ?>
            <div class="sett-row" data-row="device">
              <div class="sett-row-head">
                <span class="row-title"><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></span>
                <span class="row-actions">
                  <button type="button" class="icon-btn js-move-up" title="Up">&uarr;</button>
                  <button type="button" class="icon-btn js-move-down" title="Down">&darr;</button>
                  <button type="button" class="icon-btn danger js-delete" title="Delete"><img class="icon-delete" src="../../systemdata/images/Buttons_etc/trash.svg" alt="" /></button>
                </span>
              </div>
              <div class="sett-row-body">
                <div class="field">
                  <label><?php echo t('field.name'); ?></label>
                  <input type="text" name="device_name[<?php echo $rowN; ?>]" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>" />
                </div>
                <div class="field">
                  <label><?php echo t('field.type'); ?></label>
                  <select name="device_type[<?php echo $rowN; ?>]">
                    <option value="fritz" <?php echo $type === 'fritz' ? 'selected' : ''; ?>><?php echo t('type.fritz'); ?></option>
                    <option value="ssh" <?php echo $type === 'ssh' ? 'selected' : ''; ?>><?php echo t('type.ssh'); ?></option>
                    <option value="url" <?php echo $type === 'url' ? 'selected' : ''; ?>><?php echo t('type.url'); ?></option>
                  </select>
                  <p class="field-hint"><?php echo t('hint.type'); ?> <?php echo t('hint.url.skip'); ?></p>
                </div>
                <div class="field-grid">
                  <div class="field">
                    <label><?php echo t('field.ip'); ?></label>
                    <input type="text" name="device_ip[<?php echo $rowN; ?>]" value="<?php echo htmlspecialchars($ip, ENT_QUOTES, 'UTF-8'); ?>" />
                  </div>
                  <div class="field">
                    <label><?php echo t('field.mac'); ?></label>
                    <input type="text" name="device_mac[<?php echo $rowN; ?>]" value="<?php echo htmlspecialchars($mac, ENT_QUOTES, 'UTF-8'); ?>" />
                  </div>
                </div>
                <div class="field-grid">
                  <div class="field">
                    <label><?php echo t('field.user'); ?></label>
                    <input type="text" name="device_user[<?php echo $rowN; ?>]" value="<?php echo htmlspecialchars($user, ENT_QUOTES, 'UTF-8'); ?>" />
                  </div>
                  <div class="field">
                    <label><?php echo t('field.pass'); ?></label>
                    <input type="password" name="device_pass[<?php echo $rowN; ?>]" value="<?php echo htmlspecialchars($pass, ENT_QUOTES, 'UTF-8'); ?>" />
                  </div>
                </div>
                <div class="field">
                  <label><?php echo t('field.url'); ?></label>
                  <input type="text" name="device_url[<?php echo $rowN; ?>]" value="<?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>" placeholder="https://&hellip;" />
                </div>
                <div class="field">
                  <label><?php echo t('field.pause'); ?></label>
                  <input type="number" name="device_pause[<?php echo $rowN; ?>]" min="0" max="600" value="<?php echo (int)$pause; ?>" />
                </div>
              </div>
            </div>
            <?php $rowN++; } ?>
          </div>

          <div class="save-bar">
            <input type="submit" value="<?php echo t('btn.save.devices'); ?>" />
          </div>
        </form>
      </div>

      <!-- ============================ SCHEDULE ============================ -->
      <div class="sett-panel <?php echo $tab === 'schedule' ? 'is-active' : ''; ?>" id="panel-schedule">
        <form method="post" action="index.php?tab=schedule" id="schedule-form">
          <input type="hidden" name="action" value="save_schedule" />
          <div class="sett-list">
            <div class="sett-row">
              <div class="sett-row-body">
                <div class="sett-subtitle-row">
                  <label class="sett-subtitle"><?php echo t('schedule.title'); ?></label>
                </div>
                <p class="sett-hint"><?php echo t('schedule.intro'); ?></p>
                <div class="field">
                  <label><?php echo t('schedule.default.pause'); ?></label>
                  <input type="number" name="default_pause" min="1" max="600" value="<?php echo (int)$chain['pause']; ?>" />
                </div>
              </div>
            </div>

            <?php foreach ($chain['schedules'] as $index => $entry) { ?>
            <div class="sett-row js-sched-row">
              <div class="sett-row-head">
                <span class="row-title"><?php echo t('schedule.days'); ?></span>
                <span class="row-actions">
                  <button type="button" class="icon-btn danger js-sched-delete" title="Delete"><img class="icon-delete" src="../../systemdata/images/Buttons_etc/trash.svg" alt="" /></button>
                </span>
              </div>
              <div class="sett-row-body">
                <div class="field-choice">
                  <?php
                  $dayNames = array(1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun');
                  foreach ($dayNames as $dayNumber => $dayName) { ?>
                  <label class="field-check">
                    <input type="checkbox" name="sched_days[<?php echo $index; ?>][]" value="<?php echo $dayNumber; ?>" <?php echo in_array($dayNumber, (array)$entry['days']) ? 'checked' : ''; ?> />
                    <?php echo $dayName; ?>
                  </label>
                  <?php } ?>
                </div>
                <div class="field">
                  <label><?php echo t('schedule.times'); ?></label>
                  <input type="text" name="sched_times[<?php echo $index; ?>]" value="<?php echo htmlspecialchars(implode(', ', (array)$entry['times']), ENT_QUOTES, 'UTF-8'); ?>" placeholder="03:00, 04:30" />
                </div>
              </div>
            </div>
            <?php } ?>

            <button type="button" class="add-row js-add-sched">+</button>
          </div>

          <div class="save-bar">
            <input type="submit" value="<?php echo t('btn.save.schedule'); ?>" />
          </div>
        </form>
      </div>

      <!-- ============================ SERVER ============================ -->
      <div class="sett-panel <?php echo $tab === 'server' ? 'is-active' : ''; ?>" id="panel-server">
        <form method="post" action="index.php?tab=server" id="server-form">
          <input type="hidden" name="action" value="save_server" />
          <div class="sett-list">
            <div class="sett-row">
              <div class="sett-row-body">
                <div class="sett-subtitle-row">
                  <label class="sett-subtitle" for="server-port"><?php echo t('server.port'); ?></label>
                </div>
                <p class="sett-hint"><?php echo t('server.port.desc'); ?></p>
                <div class="field">
                  <label for="server-port"><?php echo t('server.port'); ?></label>
                  <input type="number" id="server-port" name="server_port" min="1" max="65535" value="<?php echo (int)$serverPort; ?>" />
                </div>
                <p class="sett-hint"><?php echo t('server.port.restart'); ?></p>
              </div>
            </div>
          </div>
          <div class="save-bar">
            <input type="submit" value="<?php echo t('btn.save.server'); ?>" />
          </div>
        </form>
      </div>

      <!-- ============================ ACCESS ============================ -->
      <div class="sett-panel <?php echo $tab === 'access' ? 'is-active' : ''; ?>" id="panel-access">
        <form method="post" action="index.php?tab=access" id="access-form">
          <input type="hidden" name="action" value="save_access" />
          <div class="sett-list">
            <div class="sett-row">
              <div class="sett-row-body">
                <div class="sett-subtitle-row">
                  <label class="sett-subtitle"><?php echo t('access.title'); ?></label>
                </div>
                <p class="sett-hint"><?php echo t('access.intro'); ?></p>
                <label class="tr-radio">
                  <span>
                    <input type="radio" name="access_mode" value="public" <?php echo $serverAccess === 'public' ? 'checked' : ''; ?> />
                    <?php echo t('access.public.label'); ?>
                  </span>
                  <span class="tr-desc"><?php echo t('access.public.desc'); ?></span>
                </label>
                <label class="tr-radio">
                  <span>
                    <input type="radio" name="access_mode" value="local" <?php echo $serverAccess === 'local' ? 'checked' : ''; ?> />
                    <?php echo t('access.local.label'); ?>
                  </span>
                  <span class="tr-desc"><?php echo t('access.local.desc'); ?></span>
                </label>
                <p class="sett-hint"><?php echo t('access.restart.note'); ?></p>

                <div class="sett-subtitle-row" style="margin-top:.8rem">
                  <label class="sett-subtitle"><?php echo t('login.mode.title'); ?></label>
                </div>
                <label class="tr-radio">
                  <span>
                    <input type="radio" name="login_mode" value="login" <?php echo !load_login_bypass() ? 'checked' : ''; ?> />
                    <?php echo t('login.mode.shown'); ?>
                  </span>
                  <span class="tr-desc"><?php echo t('login.mode.shown.desc'); ?></span>
                </label>
                <label class="tr-radio">
                  <span>
                    <input type="radio" name="login_mode" value="bypass" <?php echo load_login_bypass() ? 'checked' : ''; ?> />
                    <?php echo t('login.mode.bypass'); ?>
                  </span>
                  <span class="tr-desc"><?php echo t('login.mode.bypass.desc'); ?></span>
                </label>
                <p class="sett-hint"><?php echo t('login.mode.note'); ?></p>

                <details class="sett-details">
                  <summary><?php echo t('access.webapp.summary'); ?></summary>
                  <details class="sett-details-inner">
                    <summary><?php echo t('access.webapp.local.summary'); ?></summary>
                    <ol class="sett-ol">
                      <li><?php echo t('access.webapp.local.step1', array('%port%' => (string)$serverPort)); ?></li>
                      <li><?php echo t('access.webapp.local.step2'); ?></li>
                      <li><?php echo t('access.webapp.local.step3'); ?></li>
                    </ol>
                  </details>
                  <details class="sett-details-inner">
                    <summary><?php echo t('access.webapp.remote.summary'); ?></summary>
                    <ol class="sett-ol">
                      <li><?php echo t('access.webapp.remote.step1', array('%port%' => (string)$serverPort)); ?></li>
                      <li><?php echo t('access.webapp.remote.step2', array('%port%' => (string)$serverPort)); ?></li>
                    </ol>
                  </details>
                </details>
              </div>
            </div>
          </div>
          <div class="save-bar">
            <input type="submit" value="<?php echo t('btn.save.access'); ?>" />
          </div>
        </form>
      </div>

      <!-- ============================ TRANSLATION ============================ -->
      <div class="sett-panel <?php echo $tab === 'translation' ? 'is-active' : ''; ?>" id="panel-translation">
        <form method="post" action="index.php?tab=translation" id="translation-form">
          <input type="hidden" name="action" value="save_translation" />
          <div class="sett-list">
            <div class="sett-row">
              <div class="sett-row-body">
                <div class="tr-status <?php
                  echo $trStatus['error'] ? 'is-error' : ($trStatus['mode'] === 'none' ? 'is-none' : 'is-ok');
                ?>" id="tr-status-bar">
                  <?php
                  if ($trStatus['mode'] === 'none') {
                      echo htmlspecialchars(t('tr.status.none'), ENT_QUOTES, 'UTF-8');
                  } elseif ($trStatus['error']) {
                      echo htmlspecialchars(t('tr.status.error'), ENT_QUOTES, 'UTF-8');
                  } elseif ($trStatus['mode'] === 'auto' && $trStatus['service']) {
                      echo htmlspecialchars(t('tr.status.auto', array('%service%' => $trStatus['service'])), ENT_QUOTES, 'UTF-8');
                  } elseif ($trStatus['service']) {
                      echo htmlspecialchars(t('tr.status.reachable', array('%service%' => $trStatus['service'])), ENT_QUOTES, 'UTF-8');
                  }
                  ?>
                </div>
                <div class="tr-field tr-url-wrap" <?php echo ($trEngine === 'libretranslate' || $trEngine === 'auto') ? '' : 'hidden'; ?>>
                  <label for="libretranslate-url"><?php echo t('tr.url.label'); ?></label>
                  <?php $fieldUrl = $trUrl !== '' ? $trUrl : i18n_default_lt_url(); ?>
                  <input type="text" id="libretranslate-url" name="libretranslate_url"
                         value="<?php echo htmlspecialchars($fieldUrl, ENT_QUOTES, 'UTF-8'); ?>"
                         placeholder="<?php echo htmlspecialchars(i18n_default_lt_url(), ENT_QUOTES, 'UTF-8'); ?>" autocomplete="off" />
                </div>
                <div class="field field-gap">
                  <label><?php echo t('tr.choose'); ?></label>
                </div>
                <?php foreach (array(
                  'auto' => 'tr.auto', 'libretranslate' => 'tr.libretranslate',
                  'mymemory' => 'tr.mymemory', 'google' => 'tr.google', 'none' => 'tr.none',
                ) as $engineKey => $labelKey): ?>
                <label class="tr-radio">
                  <span>
                    <input type="radio" name="translation_engine" value="<?php echo $engineKey; ?>" <?php echo $trEngine === $engineKey ? 'checked' : ''; ?> />
                    <?php echo t($labelKey . '.label'); ?>
                  </span>
                  <span class="tr-desc"><?php echo t($labelKey . '.desc'); ?></span>
                </label>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
          <div class="save-bar">
            <input type="submit" value="<?php echo t('btn.save.translation'); ?>" />
          </div>
        </form>
      </div>

    </div>

    <footer class="page-footer status-footer">
      <?php echo t('brand.tagline'); ?>
    </footer>

  </div>
  </div>
  </div>
  </div>

  <script type="text/javascript">
    (function(){
      var btn = document.getElementById('theme-toggle');
      btn.addEventListener('click', function(){
        var html = document.documentElement;
        var next = (html.getAttribute('data-theme') === 'dark') ? 'light' : 'dark';
        html.setAttribute('data-theme', next);
        localStorage.setItem('theme', next);
      });

      /* Tabs */
      var tabs = document.querySelectorAll('.sett-tab');
      for (var i = 0; i < tabs.length; i++) {
        tabs[i].addEventListener('click', function(){
          var name = this.getAttribute('data-tab');
          for (var j = 0; j < tabs.length; j++) { tabs[j].classList.remove('is-active'); }
          this.classList.add('is-active');
          var panels = ['devices', 'schedule', 'server', 'access', 'translation'];
          for (var k = 0; k < panels.length; k++) {
            var panel = document.getElementById('panel-' + panels[k]);
            if (panel) { panel.classList.toggle('is-active', panels[k] === name); }
          }
        });
      }

      /* Row sorting + delete (devices) - the DOM order is the chain order. */
      function bindRow(row) {
        var up = row.querySelector('.js-move-up');
        var down = row.querySelector('.js-move-down');
        var del = row.querySelector('.js-delete');
        if (up) { up.addEventListener('click', function(){
          var prev = row.previousElementSibling;
          if (prev && prev.hasAttribute('data-row')) { row.parentNode.insertBefore(row, prev); }
        }); }
        if (down) { down.addEventListener('click', function(){
          var next = row.nextElementSibling;
          if (next && next.hasAttribute('data-row')) { row.parentNode.insertBefore(next, row); }
        }); }
        if (del) { del.addEventListener('click', function(){ row.remove(); }); }
      }
      document.querySelectorAll('[data-row="device"]').forEach(bindRow);

      /* Schedule rows: delete + add. */
      document.querySelectorAll('.js-sched-row').forEach(function(row){
        var del = row.querySelector('.js-sched-delete');
        if (del) { del.addEventListener('click', function(){ row.remove(); }); }
      });
      var addSched = document.querySelector('.js-add-sched');
      if (addSched) { addSched.addEventListener('click', function(){
        var first = document.querySelector('.js-sched-row');
        if (first) {
          var clone = first.cloneNode(true);
          clone.querySelectorAll('input[type=checkbox]').forEach(function(c){ c.checked = false; });
          var times = clone.querySelector('input[name^="sched_times"]');
          if (times) { times.value = ''; }
          var del = clone.querySelector('.js-sched-delete');
          if (del) { del.addEventListener('click', function(){ clone.remove(); }); }
          first.parentNode.insertBefore(clone, addSched.parentNode);
        }
      }); }
    })();
  </script>

</body>
</html>
