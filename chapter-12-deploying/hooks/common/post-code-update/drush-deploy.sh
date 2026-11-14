#!/bin/sh

site="$1"
target_env="$2"
source_branch="$3"
deployed_tag="$4"

env_root="/var/www/html/$site.$target_env"

drush() {
  "$env_root/vendor/bin/drush" --root="$env_root/docroot" "$@"
}

echo "Running drush deploy on $site.$target_env."

if ! drush maint:set 1; then
  echo "Could not put $site.$target_env in maintenance mode."
  echo "Nothing was deployed."
  exit 1
fi

if ! drush deploy -y; then
  echo "drush deploy failed on $site.$target_env."
  echo "The site stays in maintenance mode."
  exit 1
fi

if ! drush maint:set 0; then
  echo "drush deploy finished on $site.$target_env."
  echo "The site is still in maintenance mode."
  exit 1
fi

if [ -e "$HOME/newrelic_settings" ]; then
  . "$HOME/newrelic_settings"

  version="${deployed_tag:-$source_branch}"
  search="domainId = '$APPID' AND domain = 'APM'"
  description="$version deployed to $site.$target_env"

  tr -d '\n' <<JSON | curl -s https://api.newrelic.com/graphql \
    -H "Content-Type: application/json" \
    -H "API-Key: $APIKEY" \
    --data-binary @-
{"query": "mutation { changeTrackingCreateEvent(
  changeTrackingEvent: {
    entitySearch: {query: \"$search\"}
    categoryAndTypeData: {
      kind: {category: \"DEPLOYMENT\", type: \"BASIC\"}
      categoryFields: {deployment: {version: \"$version\"}}
    }
    description: \"$description\"
  }) { changeTrackingEvent { changeTrackingId } } }"}
JSON
fi
