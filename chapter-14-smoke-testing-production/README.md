# Chapter 14: Smoke Testing Production

* `.github/workflows/smoke.yml`: runs the Playwright tests tagged `@smoke` against production. Starts by hand, every three days on a schedule, or when a host's deployment hook sends a `smoke` repository dispatch. Needs the `PRODUCTION_URL` repository variable.
* `hooks/common/post-code-deploy/github-dispatch.sh`: the Acquia Cloud Hook that asks GitHub for the smoke tests after a production deployment. It sorts after `drush-deploy.sh`, so it only runs if that succeeded. Needs the `GITHUB_DISPATCH_TOKEN` and `GITHUB_REPOSITORY` environment variables on production. Make it executable.
* `examples/pantheon.yml` and `examples/github_dispatch.php`: the same for Pantheon. Merge the first into your `pantheon.yml`, and save the second as `web/private/scripts/github_dispatch.php`, with your repository in place of `owner/repo`. Needs a `github_dispatch_token` secret, with the `runtime` type and the `web` scope.
* `examples/playwright-use.ts`: the `use` section for `test/playwright/playwright.config.ts`, with a fallback to your local DDEV address. Change `my-project.ddev.site`.
* `examples/events.spec.ts`: an example smoke test for a Drupal search powered by React. Adapt it to your own.
