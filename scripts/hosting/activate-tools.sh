#!/usr/bin/env bash
# Source in the shell that will run hosting commands.
case "${PATH-}" in
    "$HOME/.local/bin"|"$HOME/.local/bin:"*) ;;
    *) export PATH="$HOME/.local/bin${PATH:+:$PATH}" ;;
esac
hash -r
