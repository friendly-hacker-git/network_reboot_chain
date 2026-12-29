#!/usr/bin/env bash
# Made with Open Code (AI) for the world
# ============================================================================
#  REBOOT CHAIN (WITH PASSWORD) - START SCRIPT
# ============================================================================
#  Starts the project's own web server:
#      ./start-server.sh
#
#  Port + access mode live in RebootChain/settings/server-config.php
#  (settings page, "Server"/"Access" tabs). The supervisor watches
#  data/restart-request and restarts only the web server.
#
#  Default port: 8096. This version is password protected (admin / admin).
#  trusted home network or switch it to "local only" in the settings.
#  The background scheduler (scripts/scheduler.php) also runs: it
#  executes the automatic chain schedules.
# ============================================================================

DEFAULT_PORT=8096
HOST="0.0.0.0"

PHP_BIN="php"

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
APP_DIR="$SCRIPT_DIR/RebootChain"
DATA_DIR="$SCRIPT_DIR/data"
ROUTER="$SCRIPT_DIR/router.php"
CONFIG_FILE="$APP_DIR/settings/server-config.php"
RESTART_FILE="$DATA_DIR/restart-request"

read_config_port() {
    local port
    port="$("$PHP_BIN" -r '
        $file = $argv[1];
        $SERVER_PORT = 8096;
        if (is_file($file)) { include $file; }
        $port = (int)$SERVER_PORT;
        if ($port < 1 || $port > 65535) { $port = 8096; }
        echo $port;
    ' "$CONFIG_FILE" 2>/dev/null)"
    if [ -z "$port" ]; then
        port="$DEFAULT_PORT"
    fi
    echo "$port"
}

read_config_access() {
    local access
    access="$("$PHP_BIN" -r '
        $file = $argv[1];
        $SERVER_ACCESS = "public";
        if (is_file($file)) { include $file; }
        echo ($SERVER_ACCESS === "local") ? "local" : "public";
    ' "$CONFIG_FILE" 2>/dev/null)"
    if [ -z "$access" ]; then
        access="public"
    fi
    echo "$access"
}

bind_for_access() {
    if [ "$1" = "local" ]; then
        echo "127.0.0.1"
    else
        echo "0.0.0.0"
    fi
}

valid_port() {
    case "$1" in
        ''|*[!0-9]*) return 1 ;;
    esac
    [ "$1" -ge 1 ] && [ "$1" -le 65535 ]
}

if ! command -v "$PHP_BIN" >/dev/null 2>&1; then
    echo "ERROR: PHP was not found. Install PHP 7.4 or newer (php-cli)."
    exit 1
fi

if [ ! -f "$APP_DIR/index.php" ]; then
    echo "ERROR: Could not find $APP_DIR/index.php"
    exit 1
fi

if [ ! -f "$ROUTER" ]; then
    echo "ERROR: Could not find $ROUTER"
    exit 1
fi

PORT="$(read_config_port)"
if ! valid_port "$PORT"]; then
    PORT="$DEFAULT_PORT"
fi

ACCESS="$(read_config_access)"
HOST="$(bind_for_access "$ACCESS")"

mkdir -p "$DATA_DIR"
chmod 700 "$DATA_DIR" 2>/dev/null
umask 0077

rm -f "$RESTART_FILE"

echo "============================================================"
echo " Reboot Chain (with password)"
echo " Web UI:    http://<this-machine>:$PORT/RebootChain/"
echo " Local:     http://127.0.0.1:$PORT/RebootChain/"
echo " Port:      $PORT  (Settings -> Server)"
echo " Access:    $ACCESS  (Settings -> Access)"
echo " Data:      $DATA_DIR (restart requests + scheduler state)"
echo " Root:      not required"
echo "============================================================"

SERVER_PID=""

cleanup() {
    if [ -n "${SERVER_PID:-}" ] && kill -0 "$SERVER_PID" 2>/dev/null; then
        kill "$SERVER_PID" 2>/dev/null
        wait "$SERVER_PID" 2>/dev/null
    fi
}
trap cleanup EXIT
trap 'exit 0' INT TERM

# The background scheduler executes the automatic chain schedules
# (weekday rhythms + times). It writes its state into data/.
"$PHP_BIN" "$APP_DIR/scripts/scheduler.php" >> "$DATA_DIR/scheduler.log" 2>&1 &

while true; do
    if [ "$PORT" -lt 1024 ] && [ "$(id -u)" -ne 0 ]; then
        echo "ERROR: Port $PORT needs root. Choose a port >= 1024 in"
        echo "       Settings -> Server (or run this script with sudo)."
        exit 1
    fi

    RESTARTING=0
    "$PHP_BIN" -S "$HOST:$PORT" -t "$SCRIPT_DIR" "$ROUTER" &
    SERVER_PID=$!

    while kill -0 "$SERVER_PID" 2>/dev/null; do
        if [ -f "$RESTART_FILE" ]; then
            rm -f "$RESTART_FILE"
            NEW_PORT="$(read_config_port)"
            if ! valid_port "$NEW_PORT"]; then
                NEW_PORT="$PORT"
            fi
            NEW_ACCESS="$(read_config_access)"

            kill "$SERVER_PID" 2>/dev/null
            wait "$SERVER_PID" 2>/dev/null

            echo "Restarting web server: port $PORT -> $NEW_PORT, access $ACCESS -> $NEW_ACCESS"
            PORT="$NEW_PORT"
            ACCESS="$NEW_ACCESS"
            HOST="$(bind_for_access "$ACCESS")"
            RESTARTING=1
            break
        fi
        sleep 1
    done

    if [ "$RESTARTING" -eq 1 ]; then
        continue
    fi
    break
done

wait "$SERVER_PID" 2>/dev/null
