#!/bin/sh

site="$1"
target_env="$2"
db_name="$3"
source_env="$4"

if [ "$target_env" = prod ]; then
  echo "Not sanitizing the production database."
  exit 0
fi

env_root="/var/www/html/$site.$target_env"

echo "Sanitizing $db_name, copied from $source_env."
"$env_root/vendor/bin/drush" \
  --root="$env_root/docroot" sql:sanitize -y
