<?php
/* Made with Open Code (AI) for the world */
/* ============================================================================
   SERVER SETTINGS (written by the settings page)
   ============================================================================
   The start-server.sh supervisor reads these values and restarts the
   built-in web server when this file changes:
     $SERVER_PORT   - port of the built-in web server ("Server" tab)
     $SERVER_ACCESS - 'public' = all interfaces, 'local' = localhost only
                      ("Access" tab)
   The CHAIN settings live here too ("Schedule" tab):
     $CHAIN_DEFAULT_PAUSE - seconds between two reboot commands when a
                            device has no own pause value (default 1)
     $CHAIN_SCHEDULES      - automatic chain runs: list of
                            {days:[1..7], times:["HH:MM", ...]}
                            (weekday rhythm; empty = no automatic runs)
   ============================================================================ */

$SERVER_PORT = 8096;
$SERVER_ACCESS = 'public';

$CHAIN_DEFAULT_PAUSE = 1;
$CHAIN_SCHEDULES = '[]';
