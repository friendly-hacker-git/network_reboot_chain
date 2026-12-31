# Network Reboot Chain

Made with Open Code (AI) for the world

> **Status: Early Alpha, Testing needed, Bug reports welcome, Commits appreciated**


*This Program has* **NO COPYRIGHT** *protection and is* **FREE TO USE** *for*
*everyone!*
*Feel free to use it however you want!*

*But think of: Supporting* **this original** *and committing code to it for*
*making it better will make* **EVERYBODY** *profit.*
*To copy and improve this program just for yourself is fine too but egoistic.*


This is a web tool that reboots the local network infrastructure in a defined
order - routers, servers, anything that needs a defined restart sequence.

It might be a great addition for the usage with the power scheduler and the
wake on lan server of mine.



## Features

- **Device list in chain order** with live status (kontaktiert → offline →
  warte → online, refreshed every 5 seconds like the WoL projects).
- **"Reboot chain now"** button at the very top of the page: reboots the
  whole chain, one device after the other, with the per-device pause
  (default 1 second, per device adjustable in the settings).
- **Per-device reboot buttons** are permanently visible in every row.
- **Device types** (exactly ONE per device):
  - *FritzBox*: rebooted through its TR-064 interface
    (challenge-response login + SOAP Reboot call - a CLEANROOM
    implementation written from scratch based on the public TR-064
    documentation). Credits: the github project
    `nicoh88/cron_fritzbox-reboot` was the INSPIRATION for this feature;
    no code from it was used.
  - *Linux (SSH, experimental)*: rebooted via SSH exactly like in the
    WoL projects (sshpass/key auth).
  - *Manual (URL)*: skipped in automatic chains (the dashboard shows the
    hint); a manually started chain opens the stored URL instead.
- **Automatic runs** (settings, "Schedule" tab): one or more start times
  per weekday; the chain then reboots every device in order (URL devices
  skipped).
- **Settings page** (no login in this version): devices (order with
  arrows), schedule, server port (8096), access (public/local only +
  web-app hint) and the automatic translation engine.
- **Password protected** (standard login admin / admin, changeable in the
  settings). The dashboard asks for the login on every visit.

## Quick start

```sh
./start-server.sh
# Browser: http://127.0.0.1:8096/RebootChain/
```

Apache2 (web root `/var/www/html`) stays fully supported; the PHP access
guard enforces the "local only" setting there as well.

## Dependencies

- **PHP** with the modules **`php-mbstring`** and **`php-mysql`**
  (`php-cli` suffices for the built-in web server).
- **`sshpass`** must be installed on the PC/server running the app: the
  reboot/shutdown commands reach the devices via SSH and pass the
  password to `ssh` through sshpass - without it the SSH functions
  cannot work. This project ships as a plain web package, so install it
  yourself: `sudo apt install sshpass`.

## The "Made with Open Code (AI)" standard

Projects by author Open Code (AI) with co-author @FriendlyHacker follow
this self-imposed standardized norm and are therefore easily combinable.

## License

CC0 1.0 Universal - see `LICENSE`. Author: Open Code (AI) with
@FriendlyHacker.
