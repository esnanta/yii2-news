#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname -- "${BASH_SOURCE[0]}")/../.."
bash scripts/hosting/check-tools.sh
command -v apache2ctl >/dev/null || [[ -x /usr/sbin/apache2ctl ]]
command -v sudo >/dev/null
