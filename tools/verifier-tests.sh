#!/usr/bin/env bash
# Signale les changements qui exigent l'accord du développeur.
# Usage : tools/verifier-tests.sh <base> [<tête>]
# Ajouter des lignes dans tests/ est libre ; en supprimer ou en modifier ne l'est pas.
set -euo pipefail

base="$1"
tete="${2:-HEAD}"

retouches=$(git diff --no-renames --numstat "$base...$tete" -- tests | awk '$1 == "-" || $2 > 0 {print "  " $3}')
proteges=$(git diff --no-renames --name-only "$base...$tete" -- \
  tests/Acceptance tests/Architecture tests/bootstrap.php tools .github .claude CLAUDE.md \
  composer.json 'phpunit*.xml*' 'phpstan*.neon*' 'infection*.json*' | sed 's/^/  /')

if [ -z "$retouches$proteges" ]; then
  echo "OK : aucun test existant ni contrôle modifié."
  exit 0
fi
[ -z "$retouches" ] || printf 'Tests existants modifiés ou supprimés :\n%s\n' "$retouches"
[ -z "$proteges" ] || printf 'Fichiers protégés modifiés :\n%s\n' "$proteges"
echo "Accord du développeur nécessaire."
exit 1
