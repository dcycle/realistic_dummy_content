#!/bin/bash
#
# Run fast tests.
#
set -e

if [ "$1" != "11" ] && [ "$1" != "12" ]; then
  >&2 echo "Please specify 11 or 12"
  exit 1;
fi

echo '=> Linting code.'
./scripts/shell-lint.sh
./scripts/yaml-lint.sh
./scripts/php-lint.sh

echo '=> Static analysis.'
./scripts/php-drupal"$1".sh
./scripts/php-static-analysis.sh

echo '=> Unit tests.'
./scripts/php-unit.sh
