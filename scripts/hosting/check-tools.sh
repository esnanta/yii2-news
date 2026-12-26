#!/usr/bin/env bash
set -euo pipefail
export PATH="$HOME/.local/bin:$PATH"
cd "$(dirname -- "${BASH_SOURCE[0]}")/../.."
php scripts/check-tools.php
composer --version
node -e 'if (+process.versions.node.split(".")[0] < 24) process.exit(1)'
node --version
npm --version
make --version
if command -v taskctl >/dev/null; then taskctl --version; fi
