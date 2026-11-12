# Chapter 12: Deploying

* `.github/workflows/cicd.yml`: the workflow with the deploy job added, for hosts where the pipeline builds the artifact (Acquia without Pipelines, your own server). Needs the `HOST_SSH_KEY` secret and the `HOST_KNOWN_HOSTS`, `HOST_GIT_URL`, and `HOST_GIT_REMOTE` variables, and the public key added on the host.
* `examples/deploy-host-builds.yml`: the deploy job for hosts that build the site themselves. Replace the deploy job in `cicd.yml` with it.
* `hooks/common/post-code-deploy/drush-deploy.sh` and `hooks/common/post-code-update/drush-deploy.sh`: Acquia Cloud Hooks that run `drush deploy`.
* `examples/deploy` and `examples/post-receive`: for your own server. Save them as `deploy` and `hooks/post-receive` in the bare repository, and make both executable. `deploy` checks out a branch or tag and runs `drush deploy`; the hook runs it for the branch set with `git config deploy.branch`. Tags are deployed by running `deploy` by hand. Change the paths at the top of `deploy` to match your server.
* `examples/deploy-server-builds`: the version of `deploy` for a server that builds the site itself, with `composer install` and the theme build. Use it with `examples/deploy-host-builds.yml`. Change `my_theme`.
* `examples/pantheon.yml`, `examples/drush_deploy.php`, `examples/upsun-config.yaml`: the Pantheon and Upsun pieces, to merge into your own `pantheon.yml` and `.upsun/config.yaml`.
* `drush/sites/self.site.yml`: example Drush site aliases.
* `examples/push-to-pantheon.yml`: the deploy job for Pantheon, using `pantheon-systems/push-to-pantheon`, set to deploy every branch to a Multidev of its own, created from Live's database and files when it doesn't exist yet. Replace the deploy job in `cicd.yml` with it. Needs the `PANTHEON_MACHINE_TOKEN` and `PANTHEON_SSH_KEY` secrets and the `PANTHEON_SITE` variable.
* `hooks/common/post-db-copy/sanitize.sh`: the Acquia Cloud Hook that runs `drush sql:sanitize` after a database is copied to another environment, and never on production. Make it executable.
* `examples/pantheon-clone-database.yml` and `examples/sanitize.php`: the same for Pantheon. Merge the first into your `pantheon.yml`, and save the second as `web/private/scripts/sanitize.php`.
