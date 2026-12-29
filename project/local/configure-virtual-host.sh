#!/usr/bin/env bash
set -euo pipefail
[[ $(id -u) != 0 ]] || { echo 'Run as a normal user' >&2; exit 1; }
cd "$(dirname -- "${BASH_SOURCE[0]}")/../.."
php project/check-tools.php
tmp=$(mktemp -d)
trap 'rm -rf -- "$tmp"' EXIT
php project/local/render-virtual-host.php "$@" > "$tmp/site.conf"
host=$(awk '$1 == "ServerName" {print $2}' "$tmp/site.conf")
socket=$(sed -n 's/.*proxy:unix:\([^|]*\)|.*/\1/p' "$tmp/site.conf")
[[ -S "$socket" ]] || { echo "Missing PHP-FPM socket: $socket" >&2; exit 1; }
site="$host.conf"
dest="/etc/apache2/sites-available/$site"
enabled="/etc/apache2/sites-enabled/$site"
cat "$tmp/site.conf"
printf 'Apply VirtualHost configuration to %s and reload Apache? [y/N]: ' "$dest"
read -r answer
[[ "$answer" == y || "$answer" == Y ]] || exit 1
sudo apache2ctl configtest
had_file=0
had_enabled=0
if sudo test -e "$dest"; then sudo cp "$dest" "$tmp/previous"; had_file=1; fi
if sudo test -L "$enabled"; then had_enabled=1; fi
rollback() {
    if [[ $had_enabled == 0 ]]; then sudo a2dissite "$site" || true; fi
    if [[ $had_file == 1 ]]; then sudo install -m 0644 "$tmp/previous" "$dest"; else sudo rm -f "$dest"; fi
}
sudo a2enmod rewrite alias proxy_fcgi
if ! sudo install -m 0644 "$tmp/site.conf" "$dest" ||
   ! sudo a2ensite "$site" ||
   ! sudo apache2ctl configtest ||
   ! sudo systemctl reload apache2; then
    rollback
    echo 'Site configuration restored; enabled modules may remain.' >&2
    exit 1
fi
printf 'VirtualHost configured successfully: http://%s/; verify frontend, backend and storage in browser.\n' "$host"
