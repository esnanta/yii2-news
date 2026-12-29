#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname -- "${BASH_SOURCE[0]}")/../.."
command -v setfacl >/dev/null || { echo 'Missing setfacl; install the acl package first.' >&2; exit 1; }
mkdir -p frontend/runtime/debug backend/runtime/debug
setfacl -m u:www-data:rwx frontend/runtime/debug backend/runtime/debug
printf '%s\n' 'Yii2 debug runtime directory permissions updated for www-data.'
