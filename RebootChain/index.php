<?php
/* ============================================================================
   Made with Open Code (AI) for the world
   REBOOT CHAIN - dashboard (public version, no password)
   ============================================================================
   Shows every device in chain order with its live status
   (kontaktiert -> offline -> warte -> online, refresh every 5 s like the
   WoL projects). The "Reboot chain now" button at the very top starts the
   whole chain; every row has a permanently visible reboot button.
   Automatic runs (schedule) are executed by the background scheduler
   (scripts/scheduler.php via start-server.sh).
   ============================================================================ */

require __DIR__ . '/scripts/access-guard.php';

require __DIR__ . '/scripts/php-auth.php';
php_auth_guard();
require __DIR__ . '/scripts/autotranslate/i18n.php';

$js_i18n = array(
    'statusOffline'   => t('status.offline'),
    'statusWaiting'   => t('status.waiting'),
    'statusPinged'    => t('status.pinged'),
    'statusOnline'    => t('status.online'),
    'typeFritz'       => t('type.fritz'),
    'typeSsh'         => t('type.ssh'),
    'typeUrl'         => t('type.url'),
    'chainButton'     => t('chain.button'),
    'chainRunning'    => t('chain.running'),
    'chainDone'       => t('chain.done'),
    'chainAsk'        => t('chain.ask'),
    'rowAsk'          => t('row.ask'),
    'skippedHint'     => t('chain.skipped.hint'),
    'failed'          => t('action.failed'),
);
?>
<!DOCTYPE html>
<!-- Made with Open Code (AI) for the world -->
<html lang="<?php echo i18n_html_lang(); ?>" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <base />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo t('page.title'); ?></title>

  <!-- Applies the saved color scheme BEFORE the page is drawn. -->
  <script type="text/javascript">
    (function(){
      var theme = localStorage.getItem('theme');
      if (!theme) {
        theme = (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) ? 'light' : 'dark';
      }
      document.documentElement.setAttribute('data-theme', theme);
    })();
  </script>

  <link rel="stylesheet" href="../systemdata/css/base.layout.css?v=21" type="text/css" media="all" />
</head>

<body class="no-js tmpl-index html-default layout-1col_3 lang-<?php echo i18n_html_lang(); ?> page-status">

  <div class="ym-column">
  <div class="ym-col3" role="main">
  <div class="ym-cbox ym-clearfix">
  <div class="ym-contain-fl">
    <a id="content" name="content" class="skiplink-anchor"></a>

    <header class="page-header status-header">
      <h1 class="page-title status-title"><?php echo t('page.title'); ?></h1>
      <div class="header-actions">
        <a href="scripts/logout.php" class="logout-btn" title="<?php echo t('header.logout'); ?>"><?php echo t('header.logout'); ?></a>
        <a href="settings/" class="theme-toggle settings-btn" aria-label="<?php echo t('header.settings.title'); ?>" title="<?php echo t('header.settings.title'); ?>">
          <img class="theme-icon" src="../systemdata/images/Buttons_etc/gear.svg" alt="" />
        </a>
        <button type="button" id="theme-toggle" class="theme-toggle" aria-label="<?php echo t('header.theme'); ?>">
          <img class="theme-icon theme-moon" src="../systemdata/images/Buttons_etc/moon.svg" alt="" />
          <img class="theme-icon theme-sun"  src="../systemdata/images/Buttons_etc/sun.svg"  alt="" />
        </button>
      </div>
    </header>

    <div class="item-page status-page">

      <!-- THE chain button sits at the very top of the page. -->
      <div class="chain-bar">
        <button type="button" id="chain-btn" class="chain-btn"><?php echo t('chain.button'); ?></button>
        <span id="chain-status" class="chain-status" hidden></span>
      </div>

      <div id="device-list" class="device-list"></div>

      <footer class="page-footer status-footer">
        <?php echo t('brand.tagline'); ?>
      </footer>

    </div>
  </div>
  </div>
  </div>
  </div>

  <!-- Colour scheme switch script (dark / light) -->
  <script type="text/javascript">
    (function(){
      var btn = document.getElementById('theme-toggle');
      btn.addEventListener('click', function(){
        var html = document.documentElement;
        var next = (html.getAttribute('data-theme') === 'dark') ? 'light' : 'dark';
        html.setAttribute('data-theme', next);
        localStorage.setItem('theme', next);
      });
    })();
  </script>

  <!-- Dashboard logic: device rows, live status every 5 s, chain + row reboot -->
  <script type="text/javascript">
    (function(){
      var I18N = <?php echo json_encode($js_i18n); ?>;
      var LIST_URL = 'scripts/devices.php';
      var STATUS_URL = 'scripts/device_status.php';
      var POLL_MS = 5000;

      var listBox = document.getElementById('device-list');
      var chainBtn = document.getElementById('chain-btn');
      var chainStatus = document.getElementById('chain-status');
      var rows = [];

      function esc(text) {
        var div = document.createElement('div');
        div.textContent = String(text);
        return div.innerHTML;
      }

      function setState(row, state) {
        row.setAttribute('data-state', state);
        var btn = row.querySelector('input[type="submit"]');
        var box = row.querySelector('.device-status');
        if (btn) {
          btn.classList.remove('st-offline', 'st-pinged', 'st-online', 'st-waiting');
          btn.classList.add('st-' + state);
        }
        if (box) {
          box.classList.remove('status-offline', 'status-pinged', 'status-online', 'status-waiting');
          box.classList.add('status-' + state);
          var labels = { offline: I18N.statusOffline, waiting: I18N.statusWaiting,
                         pinged: I18N.statusPinged, online: I18N.statusOnline };
          box.querySelector('.status-text').textContent = labels[state] || state;
        }
      }

      function typeLabel(type) {
        if (type === 'fritz') { return I18N.typeFritz; }
        if (type === 'url') { return I18N.typeUrl; }
        return I18N.typeSsh;
      }

      function buildRow(device) {
        var id = device.id;
        var row = document.createElement('div');
        row.className = 'device-card visible';
        row.setAttribute('data-id', id);
        row.setAttribute('data-type', device.type);

        var h3 = document.createElement('h3');
        h3.className = 'device-name';
        h3.textContent = (device.name || ('Device ' + id)) + '  ·  ' + typeLabel(device.type);

        var box = document.createElement('span');
        box.className = 'device-status status-offline';
        var dot = document.createElement('span');
        dot.className = 'status-dot';
        var txt = document.createElement('span');
        txt.className = 'status-text';
        txt.textContent = I18N.statusOffline;
        box.appendChild(dot);
        box.appendChild(txt);

        var form = document.createElement('form');
        var input = document.createElement('input');
        input.type = 'submit';
        input.value = 'reboot';
        form.appendChild(input);
        form.addEventListener('submit', function(e){
          e.preventDefault();
          if (!window.confirm(I18N.rowAsk.replace('%name%', device.name))) { return; }
          input.disabled = true;
          fetch('scripts/reboot.php?id=' + encodeURIComponent(id))
            .then(function(r){ return r.json(); })
            .then(function(d){
              input.disabled = false;
              if (d && d.ok && device.type === 'url') {
                window.open(d.message, '_blank', 'noopener');
              }
            })
            .catch(function(){ input.disabled = false; });
        });

        var actions = document.createElement('div');
        actions.className = 'device-actions';
        var btnGroup = document.createElement('div');
        btnGroup.className = 'btn-group';
        btnGroup.appendChild(form);
        actions.appendChild(box);
        actions.appendChild(btnGroup);

        row.appendChild(h3);
        row.appendChild(actions);
        listBox.appendChild(row);
        return row;
      }

      function updateRow(row) {
        var id = row.getAttribute('data-id');
        fetch(STATUS_URL + '?id=' + encodeURIComponent(id))
          .then(function(r){ return r.json(); })
          .then(function(d){
            if (d && d.online) {
              setState(row, 'waiting');
              window.setTimeout(function(){ setState(row, 'online'); }, 3000);
            } else {
              setState(row, 'offline');
            }
          })
          .catch(function(){ setState(row, 'offline'); });
      }

      /* The CHAIN button: manual chain, top of the page. */
      chainBtn.addEventListener('click', function(){
        if (!window.confirm(I18N.chainAsk)) { return; }
        chainBtn.disabled = true;
        chainStatus.hidden = false;
        chainStatus.textContent = I18N.chainRunning;

        /* Step through the devices one by one in the BROWSER so the
           progress is visible live; the per-device pause comes from the
           device list (pause or the chain default). */
        fetch(LIST_URL)
          .then(function(r){ return r.json(); })
          .then(function(devices){
            var index = 0;
            function step() {
              if (index >= devices.length) {
                chainBtn.disabled = false;
                chainStatus.textContent = I18N.chainDone;
                window.setTimeout(function(){ chainStatus.hidden = true; }, 4000);
                return;
              }
              var device = devices[index];
              var row = rows[index];
              if (device.type === 'url') {
                chainStatus.textContent = I18N.skippedHint.replace('%name%', device.name);
                window.open(device.urlHint || 'about:blank', '_blank', 'noopener');
                index += 1;
                step();
                return;
              }
              chainStatus.textContent = I18N.chainRunning + ' → ' + device.name;
              fetch('scripts/reboot.php?id=' + encodeURIComponent(device.id))
                .then(function(r){ return r.json(); })
                .then(function(){
                  var pause = (device.pause && device.pause > 0) ? device.pause : 1;
                  window.setTimeout(function(){ index += 1; step(); }, pause * 1000);
                })
                .catch(function(){
                  index += 1;
                  step();
                });
            }
            step();
          });
      });

      fetch(LIST_URL)
        .then(function(r){ return r.json(); })
        .then(function(list){
          listBox.textContent = '';
          rows = [];
          list.forEach(function(device){
            var row = buildRow(device);
            rows.push(row);
            updateRow(row);
          });
          setInterval(function(){
            rows.forEach(function(row){ updateRow(row); });
          }, POLL_MS);
        });
    })();
  </script>

</body>
</html>
