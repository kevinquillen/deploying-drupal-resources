#!/bin/sh
#
# Asks GitHub to run the smoke tests after a production
# deployment. Sorts after drush-deploy.sh, so it only runs
# if that succeeded.

[ "$2" = prod ] || exit 0

api=https://api.github.com/repos
echo "Requesting smoke tests from GitHub."

printf 'header = "Authorization: Bearer %s"\n' \
  "$GITHUB_DISPATCH_TOKEN" |
  curl --silent --show-error --fail --config - \
    --connect-timeout 10 --max-time 30 \
    --header "Accept: application/vnd.github+json" \
    --header "Content-Type: application/json" \
    --data '{"event_type": "smoke"}' \
    "$api/$GITHUB_REPOSITORY/dispatches" ||
  echo "Could not request smoke tests." >&2
