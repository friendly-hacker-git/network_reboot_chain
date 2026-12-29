<?php
/* ============================================================================
   Made with Open Code (AI) for the world
   DEVICE CONFIGURATION - Reboot Chain
   ============================================================================
   >>> This is the ONLY file where you enter your devices. <<<
   The settings page (settings/index.php) rewrites this file through the UI.

   Fields per device:
     'name'    => display name (required)
     'type'    => 'fritz' | 'ssh' | 'url'  (exactly ONE of the three)
       fritz : AVM Fritz!Box - rebooted through its TR-064 interface
               (cleanroom implementation, see scripts/reboot.php).
       ssh   : any Linux device - "reboot" via SSH (like the WoL projects).
       url   : manual device - the automatic chain SKIPS it (with a hint);
               a manually started chain REDIRECTS to the URL.
     'ip'     => IP address (status check + SSH address)
     'mac'    => MAC address (documentation / wake helper)
     'user'   => login user (FritzBox config login / SSH user)
     'pass'   => login password (FritzBox config password / SSH password,
                 empty = SSH key)
     'url'    => the address that opens for url devices (manual chain)
     'pause'  => seconds the AUTOMATIC chain waits AFTER this device's
                reboot command before the next device is rebooted
                (default from the chain settings, per device adjustable).

   Device order in the chain = the order in this file (settings page can
   reorder it with the arrows).
   ============================================================================ */

$DEVICES = array(
    1 => array(
        'name'  => 'My FritzBox',
        'type'  => 'fritz',
        'ip'    => '192.168.0.1',
        'mac'   => '',
        'user'  => '',
        'pass'  => '',
        'url'   => '',
        'pause' => 0,
    ),
);
