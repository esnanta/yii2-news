#!/usr/bin/env bash
# Source in the shell that will run hosting commands.
case "${PATH-}" in
    "$HOME/.local/bin"|"$HOME/.local/bin:"*) ;;
    *) export PATH="$HOME/.local/bin${PATH:+:$PATH}" ;;
esac
hash -r

if command -v node >/dev/null 2>&1; then
    printf 'Node.js: '
    node -v || printf 'unavailable\n'
fi

if command -v npm >/dev/null 2>&1; then
    printf 'npm: '
    npm -v || printf 'unavailable\n'
fi
