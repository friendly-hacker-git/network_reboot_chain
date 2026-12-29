<?php
/* Made with Open Code (AI) for the world */
/* ============================================================================
   LOGIN ACCOUNTS (Reboot Chain, with password)
   ============================================================================
   Standard login per workspace norm: admin / admin.
   ============================================================================ */

$AUTH_USERS = array(
    'admin' => 'admin',
);

/* LOGIN SHOWN / BYPASSED (settings page, "Access" tab):
   false = the login is shown (default - the page is protected),
   true  = the login is bypassed: dashboard AND settings open WITHOUT
           any login. Only use this on a trusted home network -
           ideally together with the "local only" access mode. */
$AUTH_BYPASS = false;
