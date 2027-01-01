#!/usr/bin/env bash

set -euo pipefail

cd "$(dirname -- "${BASH_SOURCE[0]}")/../.."

command -v setfacl >/dev/null || {
    echo 'Missing setfacl; install the acl package first.' >&2
    exit 1
}

developer_user="${SUDO_USER:-$(id -un)}"

directories=(
    frontend/runtime/debug
    backend/runtime/debug
)

mkdir -p "${directories[@]}"

sudo setfacl \
    -m "u:${developer_user}:rwx,u:www-data:rwx" \
    -m "d:u:${developer_user}:rwx,d:u:www-data:rwx" \
    "${directories[@]}"

printf '%s\n' 'Yii2 debug runtime directory permissions updated.'
