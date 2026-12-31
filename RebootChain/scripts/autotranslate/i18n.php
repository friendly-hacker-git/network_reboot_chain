<?php
/* ============================================================================
   Made with Open Code (AI) for the world
   I18N / LANGUAGE SYSTEM  (public version "Wol public (no PW)")
   ============================================================================
   Every visible text lives in this ONE file ("translation strings").

   How it works:
     1. The browser's language is read from "Accept-Language".
     2. English (en) and German (de) are maintained by hand in the two
        tables $I18N_EN and $I18N_DE below.
     3. Every other language is translated automatically – through a
        translation engine that you choose in the settings page
        ("Translation engine" tab):
- "auto"            : LibreTranslate is used IF it is reachable,
                                  otherwise MyMemory – and if that fails,
                                  Google Cloud Translate is the last resort.
           - "Only MyMemory"   : always MyMemory (free web service).
           - "Only LibreTranslate": always your own LibreTranslate server
                                    (the URL is stored in translation-config.php).
           - "Only Google Cloud Translate": always the Google web service.
           - "No Translation"  : the interface always stays English – fastest
                                 and most friendly to the server.
        The result is cached in the folder "i18n-cache/<lang>.php", so every
        language is translated only once (first time it is requested).
     4. If the automatic translation fails, everything falls back to English
        (= the "No Translation" behaviour).

   IMPORTANT: Device names are NEVER sent to a translation service – the
   settings page and the status page keep them scrambled (see devices.php).

Use in the pages:   require .../scripts/autotranslate/i18n.php;
                        echo t('page.status.title');          // works
                        echo t('modal.shutdown.msg', array('%name%' => $name));
   ============================================================================ */

/* ------------------------------------------------------------------ */
/*  English strings (the base – also used as the fallback language).   */
/* ------------------------------------------------------------------ */

$I18N_EN = array(
    'page.title'        => 'Reboot Chain',
    'brand.tagline'     => 'Made with Open Code (AI) for the world',
    'header.theme'      => 'Switch color scheme',
    'header.settings.title' => 'Settings',
    'header.logout'      => 'Logout',
    'page.login.title'  => 'Sign in - Reboot Chain',
    'login.eyebrow'      => 'Reboot Chain / Sign in',
    'login.title'        => 'Sign in',
    'login.intro'        => 'This interface is password protected. The default is admin / admin.',
    'login.user'         => 'Username',
    'login.pass'         => 'Password',
    'login.submit'       => 'Sign in',
    'login.error'        => 'Wrong username or password.',

    'status.offline'    => 'offline',
    'status.waiting'    => 'waiting',
    'status.pinged'     => 'contacted',
    'status.online'     => 'online',

    'type.fritz'        => 'FritzBox',
    'type.ssh'          => 'Linux (SSH, experimental)',
    'type.url'          => 'manual (URL)',

    'chain.button'      => 'Reboot chain now',
    'chain.ask'         => 'Really reboot the whole chain now?',
    'chain.running'     => 'Chain is running',
    'chain.done'        => 'Chain finished.',
    'chain.skipped.hint' => 'Skipped (url device): %name% - open its page manually',

    'row.ask'           => 'Really reboot \"%name%\" now?',

    'action.failed'     => 'The reboot command could not be sent.',

    /* Settings page */
    'sett.tab.devices'  => 'Devices',
    'sett.tab.schedule' => 'Schedule',
    'sett.tab.server'   => 'Server',
    'sett.tab.access'   => 'Access',
    'sett.tab.translation' => 'Translation engine',
    'sett.intro'        => 'Add your devices, set the chain order and the automatic runs.',
    'sett.saved'        => 'Settings saved.',
    'field.name'        => 'Name',
    'field.type'        => 'Device type',
    'field.ip'          => 'IP address',
    'field.mac'         => 'MAC address (optional)',
    'field.user'        => 'FritzBox user / SSH user',
    'field.pass'        => 'FritzBox password / SSH password (empty = SSH key)',
    'field.url'         => 'URL (manual devices)',
    'field.pause'       => 'Own pause after reboot (seconds, 0 = chain default)',
    'hint.type'         => 'Exactly one: FritzBox device, Linux device (SSH, experimental) or manual device (URL).',
    'hint.url.skip'     => 'Manual (URL) devices are skipped in automatic chains - a manual chain opens their URL.',
    'btn.save.devices'  => 'Save devices',
    'msg.devices_saved' => 'Devices saved.',
    'err.name_required' => 'Every device needs a name.',
    'err.ssh_fields'    => 'SSH devices need an IP address and an SSH user.',
    'err.fritz_fields'  => 'FritzBox devices need an IP address.',
    'err.url_fields'    => 'Manual (URL) devices need a URL.',

    'schedule.title'    => 'Automatic chain runs',
    'schedule.intro'    => 'One or more start times per weekday. The chain reboots every device in order (url devices are skipped).',
    'schedule.default.pause' => 'Default pause between two devices (seconds)',
    'schedule.days'     => 'Days',
    'schedule.times'   => 'Start times (HH:MM, comma separated)',
    'schedule.empty'    => 'No automatic runs configured yet.',
    'btn.save.schedule' => 'Save schedule',
    'msg.schedule_saved' => 'Schedule saved.',
    'err.time'          => 'Please enter valid times (HH:MM).',

    'server.port'       => 'Network port',
    'server.port.desc'  => 'Port of the built-in web server (start-server.sh). Default: 8096.',
    'server.port.restart' => 'Saving restarts the server automatically.',
    'server.root.yes'    => 'yes, this server runs with administrator rights.',
    'server.root.no'    => 'no, use a port of 1024 or higher.',
    'server.root.unknown' => 'unknown.',
    'server.open_new'   => 'Open the page on the new port',
    'btn.save.server'   => 'Save server settings',
    'msg.server_saved'  => 'Server settings saved. The server restarts now.',
    'msg.server_unchanged' => 'The port is unchanged.',
    'err.port.range'    => 'Please enter a port between 1 and 65535.',
    'err.port.used'     => 'This port is already in use.',
    'err.port.root'     => 'Ports below 1024 need administrator rights.',

    'access.title'      => 'Access to the web UI',
    'access.intro'      => 'Choose whether the web UI may be opened from the network or only from this machine. Recommended for insecure networks.',
    'access.public.label' => 'Public',
    'access.public.desc'  => 'All interfaces. Every client in the network can open the page.',
    'access.local.label' => 'Local only',
    'access.local.desc'  => 'Only localhost / 127.0.0.1 may open the page.',
    'access.restart.note' => 'After a change the built-in web server restarts automatically (binding 127.0.0.1 or 0.0.0.0). Under Apache the PHP access guard enforces the setting.',
    'access.webapp.summary' => 'Use as a web app in the application launcher',
    'access.webapp.local.summary' => 'On the local machine',
    'access.webapp.local.step1' => 'Open the page via localhost:%port% in the browser.',
    'access.webapp.local.step2' => 'Choose "Webapps" in the application launcher.',
    'access.webapp.local.step3' => 'Add the page as a web app.',
    'access.webapp.remote.summary' => 'On a remote client',
    'access.webapp.remote.step1' => 'Enter the following in your terminal on the remote client: ssh -L %port%:localhost:%port% user@your-servers-ip',
    'access.webapp.remote.step2' => 'Open the address in the browser: localhost:%port%',
    'btn.save.access'   => 'Save access settings',
    'msg.access_saved'  => 'Access settings saved. The server restarts now.',
    'msg.access_unchanged' => 'Nothing to change - this access mode is already active.',

    'tr.status.none'   => 'no auto translation active',
    'tr.status.error'  => 'Error! No service available!',
    'tr.status.auto'   => 'Currently used: %service%',
    'tr.status.reachable' => '%service% is reachable.',
    'tr.choose'        => 'Choose a translation service:',
    'tr.auto.label'    => 'Automatic (recommended)',
    'tr.auto.desc'     => 'Use LibreTranslate if it is available, otherwise MyMemory, then Google Cloud Translate.',
    'tr.mymemory.label' => 'Only MyMemory',
    'tr.mymemory.desc' => 'Always use the free MyMemory web service.',
    'tr.libretranslate.label' => 'Only LibreTranslate',
    'tr.libretranslate.desc' => 'Always use your own LibreTranslate server.',
    'tr.google.label'  => 'Only Google Cloud Translate',
    'tr.google.desc'   => 'Always use the Google Cloud Translate web service.',
    'tr.none.label'    => 'No Translation',
    'tr.none.desc'     => 'Only english. Resource friendly and very fast.',
    'tr.url.label'     => 'LibreTranslate address (URL)',
    'btn.save.translation' => 'Save translation settings',
    'msg.translation_saved' => 'Translation settings saved.',
        'tr.service.libre'          => 'LibreTranslate',
    'tr.service.mymemory'       => 'MyMemory',
    'tr.service.google'         => 'Google Cloud Translate',
);

/* ------------------------------------------------------------------ */
/*  German strings (maintained by hand).                               */
/* ------------------------------------------------------------------ */

$I18N_DE = array(
    'page.title'        => 'Neustart-Kette',
    'brand.tagline'     => 'Made with Open Code (AI) for the world',
    'header.theme'      => 'Farbe wechseln',
    'header.settings.title' => 'Einstellungen',
    'header.logout'      => 'Abmelden',
    'page.login.title'  => 'Anmelden – Neustart-Kette',
    'login.eyebrow'      => 'Neustart-Kette / Zugang',
    'login.title'        => 'Anmelden',
    'login.intro'        => 'Diese Oberfläche ist passwortgeschützt. Standard ist admin / admin.',
    'login.user'         => 'Benutzername',
    'login.pass'         => 'Passwort',
    'login.submit'       => 'Anmelden',
    'login.error'        => 'Benutzername oder Passwort ist falsch.',

    'status.offline'    => 'offline',
    'status.waiting'    => 'warte',
    'status.pinged'     => 'kontaktiert',
    'status.online'     => 'online',

    'type.fritz'        => 'FritzBox',
    'type.ssh'          => 'Linux (SSH, experimentell)',
    'type.url'          => 'manuell (URL)',

    'chain.button'      => 'Reboot-Kette jetzt starten',
    'chain.ask'         => 'Wirklich die gesamte Kette jetzt neu starten?',
    'chain.running'     => 'Kette läuft',
    'chain.done'        => 'Kette abgeschlossen.',
    'chain.skipped.hint' => 'Übersprungen (URL-Gerät): %name% – Seite manuell öffnen',

    'row.ask'           => '\"%name%\" wirklich jetzt neu starten?',

    'action.failed'     => 'Der Neustart-Befehl konnte nicht gesendet werden.',

    'sett.tab.devices'  => 'Geräte',
    'sett.tab.schedule' => 'Zeitplan',
    'sett.tab.server'   => 'Server',
    'sett.tab.access'   => 'Zugriff',
    'sett.tab.translation' => 'Übersetzungs-Engine',
    'sett.intro'        => 'Trage deine Geräte ein, lege die Kette-Reihenfolge und die automatischen Durchläufe fest.',
    'sett.saved'        => 'Einstellungen gespeichert.',
    'field.name'        => 'Name',
    'field.type'        => 'Gerätetyp',
    'field.ip'          => 'IP-Adresse',
    'field.mac'         => 'MAC-Adresse (optional)',
    'field.user'        => 'FritzBox-Benutzer / SSH-Benutzer',
    'field.pass'        => 'FritzBox-Passwort / SSH-Passwort (leer = SSH-Schlüssel)',
    'field.url'         => 'URL (manuelle Geräte)',
    'field.pause'       => 'Eigene Pause nach dem Reboot (Sekunden, 0 = Ketten-Standard)',
    'hint.type'         => 'Genau eines: Fritz-Gerät, Linux-Gerät (SSH, experimentell) oder anderes Gerät (manuell über URL).',
    'hint.url.skip'     => 'Manuelle (URL-)Geräte werden in automatischen Ketten übersprungen – eine manuelle Kette öffnet ihre URL.',
    'btn.save.devices'  => 'Geräte speichern',
    'msg.devices_saved' => 'Geräte gespeichert.',
    'err.name_required' => 'Jedes Gerät braucht einen Namen.',
    'err.ssh_fields'    => 'SSH-Geräte brauchen eine IP-Adresse und einen SSH-Benutzer.',
    'err.fritz_fields'  => 'FritzBox-Geräte brauchen eine IP-Adresse.',
    'err.url_fields'    => 'Manuelle (URL-)Geräte brauchen eine URL.',

    'schedule.title'    => 'Automatische Ketten-Durchläufe',
    'schedule.intro'    => 'Eine oder mehrere Start-Uhrzeiten je Wochentag. Die Kette startet jedes Gerät der Reihe nach (URL-Geräte werden übersprungen).',
    'schedule.default.pause' => 'Standard-Pause zwischen zwei Geräten (Sekunden)',
    'schedule.days'     => 'Tage',
    'schedule.times'   => 'Start-Zeiten (HH:MM, mit Komma getrennt)',
    'schedule.empty'    => 'Noch keine automatischen Durchläufe eingerichtet.',
    'btn.save.schedule' => 'Zeitplan speichern',
    'msg.schedule_saved' => 'Zeitplan gespeichert.',
    'err.time'          => 'Bitte gültige Zeiten eingeben (HH:MM).',

    'server.port'       => 'Netzwerk-Port',
    'server.port.desc'  => 'Port des eingebauten Webservers (start-server.sh). Standard: 8096.',
    'server.port.restart' => 'Nach dem Speichern startet der Server automatisch neu.',
    'server.root.yes'    => 'ja, dieser Server läuft mit Administrator-Rechten.',
    'server.root.no'    => 'nein, einen Port ab 1024 verwenden.',
    'server.root.unknown' => 'unbekannt.',
    'server.open_new'   => 'Seite auf dem neuen Port öffnen',
    'btn.save.server'   => 'Servereinstellungen speichern',
    'msg.server_saved'  => 'Servereinstellungen gespeichert. Der Server startet jetzt neu.',
    'msg.server_unchanged' => 'Der Port ist unverändert.',
    'err.port.range'    => 'Bitte einen Port zwischen 1 und 65535 eingeben.',
    'err.port.used'     => 'Dieser Port ist schon belegt.',
    'err.port.root'     => 'Ports unter 1024 brauchen Administrator-Rechte.',

    'access.title'      => 'Zugriff auf das Web-UI',
    'access.intro'      => 'Wähle, ob das Web-UI aus dem Netzwerk oder nur von diesem Rechner aus geöffnet werden darf. Empfohlen für unsichere Netze.',
    'access.public.label' => 'Öffentlich',
    'access.public.desc'  => 'Alle Interfaces. Jeder Client im Netzwerk kann die Seite öffnen.',
    'access.local.label' => 'Nur lokal',
    'access.local.desc'  => 'Nur localhost / 127.0.0.1 darf die Seite öffnen.',
    'access.restart.note' => 'Nach einer Änderung startet der eingebaute Webserver automatisch neu (Bindung 127.0.0.1 bzw. 0.0.0.0). Unter Apache setzt der PHP-Zugriffsschutz die Einstellung durch.',
    'access.webapp.summary' => 'Als Web-App im Appstarter nutzen',
    'access.webapp.local.summary' => 'Auf dem lokalen Rechner',
    'access.webapp.local.step1' => 'Seite via localhost:%port% im Browser öffnen.',
    'access.webapp.local.step2' => 'Im Appstarter „Webapps“ wählen.',
    'access.webapp.local.step3' => 'Seite als Webapp hinzufügen.',
    'access.webapp.remote.summary' => 'Auf entferntem Client',
    'access.webapp.remote.step1' => 'Gebe folgendes in dein Terminal im entfernten Client ein: ssh -L %port%:localhost:%port% user@your-servers-ip',
    'access.webapp.remote.step2' => 'Adresse im Browser öffnen: localhost:%port%',
    'btn.save.access'   => 'Zugriffseinstellungen speichern',
    'msg.access_saved'  => 'Zugriffseinstellungen gespeichert. Der Server startet jetzt neu.',
    'msg.access_unchanged' => 'Nichts zu ändern – dieser Zugriffsmodus ist bereits aktiv.',

    'tr.status.none'   => 'keine automatische Übersetzung aktiv',
    'tr.status.error'  => 'Fehler! Kein Dienst verfügbar!',
    'tr.status.auto'   => 'Aktuell genutzt: %service%',
    'tr.status.reachable' => '%service% ist erreichbar.',
    'tr.choose'        => 'Übersetzungsdienst wählen:',
    'tr.auto.label'    => 'Automatisch (empfohlen)',
    'tr.auto.desc'     => 'LibreTranslate nutzen, falls verfügbar, sonst MyMemory, dann Google Cloud Translate.',
    'tr.mymemory.label' => 'Nur MyMemory',
    'tr.mymemory.desc' => 'Immer den kostenlosen MyMemory-Webdienst nutzen.',
    'tr.libretranslate.label' => 'Nur LibreTranslate',
    'tr.libretranslate.desc' => 'Immer den eigenen LibreTranslate-Server nutzen.',
    'tr.google.label'  => 'Nur Google Cloud Translate',
    'tr.google.desc'   => 'Immer den Google-Cloud-Translate-Webdienst nutzen.',
    'tr.none.label'    => 'Keine Übersetzung',
    'tr.none.desc'     => 'Nur englisch. Ressourcenschonend und sehr schnell.',
    'tr.url.label'     => 'LibreTranslate-Adresse (URL)',
    'btn.save.translation' => 'Übersetzungseinstellungen speichern',
    'msg.translation_saved' => 'Übersetzungseinstellungen gespeichert.',
        'tr.service.libre'          => 'LibreTranslate',
    'tr.service.mymemory'       => 'MyMemory',
    'tr.service.google'         => 'Google Cloud Translate',
);

/* ------------------------------------------------------------------ */
/*  Language detection (from the browser's "Accept-Language" header).  */
/* ------------------------------------------------------------------ */

function i18n_lang() {
    $header = isset($_SERVER['HTTP_ACCEPT_LANGUAGE']) ? $_SERVER['HTTP_ACCEPT_LANGUAGE'] : '';
    if ($header === '') { return 'en'; }

    $best   = 'en';
    $bestQ  = 0.0;

    foreach (explode(',', $header) as $part) {
        $part = trim($part);
        if ($part === '') { continue; }

        $bits = explode(';', $part);
        $tag  = strtolower(trim($bits[0]));
        $q    = 1.0;

        if (isset($bits[1])) {
            $qbit = trim($bits[1]);
            if (stripos($qbit, 'q=') === 0) {
                $q = floatval(substr($qbit, 2));
            }
        }
        if ($tag === '*') { continue; }

        /* Reduce "de-DE", "pt-BR", ... to the main language ("de", "pt"). */
        $lang = (strlen($tag) >= 2) ? substr($tag, 0, 2) : $tag;

        if ($q > $bestQ) { $bestQ = $q; $best = $lang; }
    }

    return ($best !== '') ? $best : 'en';
}

/* ------------------------------------------------------------------ */
/*  Translation engine selection (from the settings page).             */
/* ------------------------------------------------------------------ */

/* $reload = true re-reads the config file and refreshes the cache. The
   settings page calls this right after it saved a new engine, so the page
   shows the freshly saved value immediately (not a cached old one). */
function i18n_translation_config($reload = false) {
    static $cfg = null;
    if ($cfg !== null && !$reload) { return $cfg; }

    $engine = 'auto';
    $url    = '';
    $file   = __DIR__ . '/../../settings/translation-config.php';

    if (file_exists($file)) {
        include $file;

        if (isset($TRANSLATION_ENGINE) && in_array($TRANSLATION_ENGINE, array('auto', 'none', 'mymemory', 'libretranslate', 'google'), true)) {
            $engine = $TRANSLATION_ENGINE;
        }
        if (isset($LIBRETRANSLATE_URL)) {
            $url = trim((string)$LIBRETRANSLATE_URL);
        }
    }

    $cfg = array('engine' => $engine, 'url' => $url);
    return $cfg;
}

/* Returns a usable URL with a scheme ("http://" is added if missing). */
function i18n_full_url($url) {
    $url = trim((string)$url);
    if ($url === '') { return ''; }
    if (stripos($url, '://') === false) { $url = 'http://' . $url; }
    return rtrim($url, '/');
}

/* The current host is pre-filled as the default LibreTranslate address */
/* (the common setup: LibreTranslate and this page run on the same box). */
function i18n_default_lt_url() {
    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
    /* Strip a possible port like ":8080" from the host. */
    $host = preg_replace('/:\d+$/', '', $host);
    return 'http://' . $host . ':5000';
}

/* Is LibreTranslate reachable? The check result is cached in the session */
/* for a few minutes so it is not run on every single page view. */
function i18n_lt_available() {
    if (session_status() === PHP_SESSION_NONE) { session_start(); }

    
    $now   = time();
    $c     = isset($_SESSION['i18n_lt_ok']) ? $_SESSION['i18n_lt_ok'] : null;
    /* "OK" stays cached 30 minutes (the check is slow when the service
       throttles); a FAILURE is re-checked after only 2 minutes, so a
       temporary spike is not reported as an ongoing outage for long
       (the "no service available" message). */
    $ttl   = ($c && !empty($c['ok'])) ? 1800 : 20;
    if ($c && ($now - $c['t']) < $ttl) {
        return !empty($c['ok']);
    }


    $cfg = i18n_translation_config();
    $url = i18n_full_url($cfg['url']);
    if ($url === '') { $url = 'http://localhost:5000'; }

    /* LibreTranslate answers on "/languages" with a JSON list. */
    $res  = i18n_http_get($url . '/languages');
    $ok   = false;
    if ($res['ok']) {
        $j = json_decode($res['body'], true);
        $ok = is_array($j);
    }

    $_SESSION['i18n_lt_ok'] = array('t' => $now, 'ok' => $ok);
    return $ok;
}

/* Is MyMemory reachable? Same caching trick: a tiny real query also proves
   that the service really answers. Result is cached in the session. */
function i18n_mymemory_available() {
    if (session_status() === PHP_SESSION_NONE) { session_start(); }

    
    $now   = time();
    $c     = isset($_SESSION['i18n_mm_ok']) ? $_SESSION['i18n_mm_ok'] : null;
    /* "OK" stays cached 30 minutes (the check is slow when the service
       throttles); a FAILURE is re-checked after only 2 minutes, so a
       temporary spike is not reported as an ongoing outage for long
       (the "no service available" message). */
    $ttl   = ($c && !empty($c['ok'])) ? 1800 : 20;
    if ($c && ($now - $c['t']) < $ttl) {
        return !empty($c['ok']);
    }


    $url = 'https://api.mymemory.translated.net/get?q=Hello&langpair=en|de';
    $res = i18n_http_get($url);
    $ok  = false;
    if ($res['ok']) {
        $j  = json_decode($res['body'], true);
        $ok = isset($j['responseData']['translatedText']);
    }

    $_SESSION['i18n_mm_ok'] = array('t' => $now, 'ok' => $ok);
    return $ok;
}

/* Is Google Cloud Translate reachable? Cache in the session like the
   other two checks. A tiny query also proves the endpoint really works. */
function i18n_google_available() {
    if (session_status() === PHP_SESSION_NONE) { session_start(); }

    
    $now   = time();
    $c     = isset($_SESSION['i18n_gg_ok']) ? $_SESSION['i18n_gg_ok'] : null;
    /* "OK" stays cached 30 minutes (the check is slow when the service
       throttles); a FAILURE is re-checked after only 2 minutes, so a
       temporary spike is not reported as an ongoing outage for long
       (the "no service available" message). */
    $ttl   = ($c && !empty($c['ok'])) ? 1800 : 20;
    if ($c && ($now - $c['t']) < $ttl) {
        return !empty($c['ok']);
    }


    $url = 'https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl=de&dt=t&q=Hello';
    $res = i18n_http_get($url);
    $ok  = false;
    if ($res['ok']) {
        $j  = json_decode($res['body'], true);
        $ok = is_array($j) && isset($j[0][0][0]);
    }

    $_SESSION['i18n_gg_ok'] = array('t' => $now, 'ok' => $ok);
    return $ok;
}

/* Is a single engine reachable? Central helper used by the status bar. */
function i18n_service_reachable($svc) {
    if ($svc === 'libretranslate') { return i18n_lt_available(); }
    if ($svc === 'mymemory')       { return i18n_mymemory_available(); }
    if ($svc === 'google')         { return i18n_google_available(); }
    return false;
}

/* Status for the translation-tab status bar:
     mode    – the configured engine (auto / libretranslate / mymemory /
               google / none)
     service – which service is currently in use (null on error / none)
     error   – true when no service is available and the page falls back
               to English                                           */
function i18n_service_status() {
    $cfg   = i18n_translation_config();
    $mode  = $cfg['engine'];

    /* "No Translation": nothing is active. */
    if ($mode === 'none') {
        return array('mode' => 'none', 'service' => null, 'error' => false);
    }

    /* "Automatic": show the first reachable service of the fallback chain. */
    if ($mode === 'auto') {
        foreach (array('libretranslate', 'mymemory', 'google') as $svc) {
            if (i18n_service_reachable($svc)) {
                return array('mode' => 'auto', 'service' => $svc, 'error' => false);
            }
        }
        return array('mode' => 'auto', 'service' => null, 'error' => true);
    }

    /* Fixed mode: show whether exactly THIS service is reachable. */
    $ok = i18n_service_reachable($mode);
    return array('mode' => $mode, 'service' => $ok ? $mode : null, 'error' => !$ok);
}

/* Decides which engine to use for the automatic translations. */
function i18n_detect_engine() {
    $cfg = i18n_translation_config();

    if ($cfg['engine'] === 'none')          { return 'none'; }
    if ($cfg['engine'] === 'mymemory')      { return 'mymemory'; }
    if ($cfg['engine'] === 'libretranslate'){ return 'libretranslate'; }
    if ($cfg['engine'] === 'google')        { return 'google'; }

    /* "auto" (default): LibreTranslate if reachable, otherwise MyMemory.
       If none of the engines can be reached, the pages automatically fall
       back to "none" (English only – see i18n_translate_one + i18n_strings). */
    return i18n_lt_available() ? 'libretranslate' : 'mymemory';
}

/* ------------------------------------------------------------------ */
/*  Small HTTP helpers (try cURL, fall back to file_get_contents).     */
/* ------------------------------------------------------------------ */

function i18n_http_get($url) {
    /* One retry on failure (standard fix 2026-11-28, first applied in
       Open Code Contingent; applied here during the 2026-12-31 test
       round): single DNS hiccups of MyMemory made one failed request
       look like a complete outage. A failed GET is repeated once
       after ~150 ms - two attempts in total. */
    $res = i18n_http_get_once($url);
    if (!empty($res['ok'])) { return $res; }
    usleep(150000);
    return i18n_http_get_once($url);
}

function i18n_http_get_once($url) {
    /* A browser-like user agent: some services answer politely only to
       a recognisable client (Google returns HTTP 429 to curl without
       one, even from browsers it stays stricter). */
    $ua = 'Mozilla/5.0 (X11; Linux x86_64) Gecko/20100101 Firefox/128.0';
    /* 20 sec per request. MyMemory is fast when it wants to be, but it
       also throttles and then needs 15 sec and more – a shorter limit
       cuts the answer off and wrongly reports "no service available".
       A dead service fails fast via the 3 sec connect timeout, and
       failures are re-checked after just 20 seconds (see the
       *_available functions). */
    $to = 20;

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $to,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_USERAGENT      => $ua,
        ));
        $body    = curl_exec($ch);
        $status  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err     = curl_error($ch);
        curl_close($ch);
        return array('ok' => ($err === '' && $status >= 200 && $status < 300), 'body' => $body === false ? '' : $body);
    }

    $ctx = stream_context_create(array('http' => array(
        'method'        => 'GET',
        'header'        => 'User-Agent: ' . $ua . "\r\n",
        'timeout'       => $to,
        'ignore_errors' => true,
    )));
    $body = @file_get_contents($url, false, $ctx);
    return array('ok'  => ($body !== false),
                 'body'=> ($body === false ? '' : $body));
}

function i18n_http_post_json($url, $payload) {
    $data = json_encode($payload);
    $ua   = 'Mozilla/5.0 (X11; Linux x86_64) Gecko/20100101 Firefox/128.0';

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 8,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_USERAGENT      => $ua,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $data,
            CURLOPT_HTTPHEADER     => array(
                'Content-Type: application/json',
                'Content-Length: ' . strlen($data),
            ),
        ));
        $body   = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err    = curl_error($ch);
        curl_close($ch);
        return array('ok' => ($err === '' && $status >= 200 && $status < 300), 'body' => $body === false ? '' : $body);
    }

    $ctx = stream_context_create(array('http' => array(
        'method'        => 'POST',
        'header'        => "Content-Type: application/json\r\nUser-Agent: " . $ua . "\r\nContent-Length: " . strlen($data) . "\r\n",
        'content'       => $data,
        'timeout'       => 8,
        'ignore_errors' => true,
    )));
    $body = @file_get_contents($url, false, $ctx);
    return array('ok'  => ($body !== false),
                 'body'=> ($body === false ? '' : $body));
}

/* ------------------------------------------------------------------ */
/*  The two translation engines.                                       */
/*  (Always from English "en" into the target language.)               */
/* ------------------------------------------------------------------ */

function i18n_translate_libretranslate($text, $target, $ltUrl) {
    $res = i18n_http_post_json($ltUrl . '/translate', array(
        'q'      => $text,
        'source' => 'en',
        'target' => $target,
        'format' => 'text',
    ));
    if (!$res['ok']) { return null; }

    $j = json_decode($res['body'], true);
    if (isset($j['translatedText']) && $j['translatedText'] !== '') {
        return (string)$j['translatedText'];
    }
    return null;
}

function i18n_translate_mymemory($text, $target) {
    $url  = 'https://api.mymemory.translated.net/get'
          . '?q='  . rawurlencode($text)
          . '&langpair=en|' . rawurlencode($target);
    $res = i18n_http_get($url);
    if (!$res['ok']) { return null; }

    $j = json_decode($res['body'], true);
    /* MyMemory says "no result / limit reached": responseData is missing. */
    if (isset($j['responseData']['translatedText'])) {
        $t = trim((string)$j['responseData']['translatedText']);
        if ($t !== '') { return $t; }
    }
    return null;
}

/* Google Cloud Translate as the LAST fallback. It uses the same free
   interface as the Google Translate widget (no account, no API key). */
function i18n_translate_google($text, $target) {
    $url  = 'https://translate.googleapis.com/translate_a/single'
          . '?client=gtx&sl=en&tl=' . rawurlencode($target)
          . '&dt=t&q=' . rawurlencode($text);
    $res = i18n_http_get($url);
    if (!$res['ok']) { return null; }

    $j = json_decode($res['body'], true);
    /* The answer is nested: [[ ["translated", "original", ...], ... ], ... ]. */
    if (isset($j[0][0][0])) {
        $t = trim((string)$j[0][0][0]);
        if ($t !== '') { return $t; }
    }
    return null;
}

/* One text through the currently selected engine. */
/* Fallback chain so a translation almost always gets through:
   LibreTranslate -> MyMemory -> Google Cloud Translate.
   (MyMemory not available -> Google; see scripts/autotranslate/i18n.php.) */
function i18n_translate_one($text, $target) {
    $engine = i18n_detect_engine();
    $cfg    = i18n_translation_config();

    /* "No Translation": nothing to translate – the caller uses the English
       table directly (see i18n_strings). This is also the automatic fallback
       when every engine above failed. */
    if ($engine === 'none') { return null; }

    if ($engine === 'libretranslate') {
        $ltUrl = i18n_full_url($cfg['url']);
        if ($ltUrl === '') { $ltUrl = 'http://localhost:5000'; }
        $one = i18n_translate_libretranslate($text, $target, $ltUrl);
        if ($one !== null) { return $one; }
    }

    if ($engine !== 'google') {
        $one = i18n_translate_mymemory($text, $target);
        if ($one !== null) { return $one; }
    }

    return i18n_translate_google($text, $target);
}

/* ------------------------------------------------------------------ */
/*  Caching: one PHP file per language in "i18n-cache/".               */
/* ------------------------------------------------------------------ */

function i18n_cache_path($lang) {
    return __DIR__ . '/i18n-cache/' . preg_replace('/[^a-z0-9]/', '', $lang) . '.php';
}

function i18n_cache_write($lang, $strings) {
    $dir  = __DIR__ . '/i18n-cache';
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
    $php  = "<?php\n/* Made with Open Code (AI) for the world - translation cache ($lang). */\nreturn " . var_export($strings, true) . ";\n";
    return @file_put_contents(i18n_cache_path($lang), $php, LOCK_EX) !== false;
}

/* ------------------------------------------------------------------ */
/*  The main lookup: return the translated table for the current page. */
/* ------------------------------------------------------------------ */

function i18n_strings() {
    static $cache = null;
    if ($cache !== null) { return $cache; }

    global $I18N_EN, $I18N_DE;

    $lang = i18n_lang();

    if ($lang === 'en') { return $cache = $I18N_EN; }
    if ($lang === 'de') { return $cache = $I18N_DE; }

    /* "No Translation" selected -> English only (fast, no external service).
       The same happens automatically in "auto" mode once every engine fails
       (the 3-failure rule below returns the English table = "none"). */
    if (i18n_detect_engine() === 'none') { return $cache = $I18N_EN; }

    /* 1st choice: a cached translation (if it already exists). */
    $path = i18n_cache_path($lang);
    if (file_exists($path)) {
        $loc = include $path;
        if (is_array($loc)) { return $cache = $loc; }
    }

    /* 2nd choice: translate all strings now (once per language). */
    $translated = array();
    $failures   = 0;
    foreach ($I18N_EN as $key => $enText) {
        $one = i18n_translate_one($enText, $lang);
        if ($one === null) {
            /* Give up early after a few failures -> English fallback. */
            $failures++;
            if ($failures >= 3) { return $cache = $I18N_EN; }
            $translated[$key] = $enText;
            continue;
        }
        $translated[$key] = $one;
    }

    i18n_cache_write($lang, $translated);
    return $cache = $translated;
}

/* The short translation helper used everywhere in the pages.          */
function t($key, $args = array()) {
    global $I18N_EN;
    $s = i18n_strings();

    $value = isset($s[$key]) ? $s[$key]
           : (isset($I18N_EN[$key]) ? $I18N_EN[$key] : $key);

    if (!empty($args)) {
        $value = strtr($value, $args);
    }
    return $value;
}

/* Returns the current language for the <html lang="..."> attribute.    */
function i18n_html_lang() {
    return i18n_lang();
}