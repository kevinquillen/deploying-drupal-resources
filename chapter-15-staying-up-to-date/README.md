# Chapter 15: Staying Up to Date

* `.github/workflows/core-updates.yml`: checks for Drupal core patch releases four times a day, and opens a pull request when there is one. Needs `drupal/core-*` constraints like `~12.0.0`, and the `UPDATE_TOKEN` secret: a fine-grained token with Contents and Pull requests set to read and write.
* `.github/workflows/contrib-updates.yml`: the same for contributed modules, on Tuesdays and Fridays, using `valicm/drupal-update`. Needs the same `UPDATE_TOKEN`.
* `.github/workflows/npm-security-updates.yml`: once a day, runs `npm audit` on every committed `package-lock.json`, fixes what it can within the ranges in `package.json`, and opens a pull request with the audit report. Does nothing in a project without npm. Needs the same `UPDATE_TOKEN`.
* `examples/npmrc`: npm's one-day wait for new releases. Save it as `.npmrc` next to each `package.json`. The Composer wait is set with `ddev composer config`, as the chapter shows, so it isn't included here.
* `examples/renovate.json`: the Renovate alternative to the three update workflows. Copy it to the root of your repository as `renovate.json`, merge it through a pull request, install the Mend Renovate App, then delete the three workflows and `UPDATE_TOKEN`.
* `examples/renovate-full.json`: the same, with automerge on Drupal core and the rules for Docker images in your local stack.
* `examples/docker-compose.services.yaml`: the trimmed DDEV services file the Docker rules are written for.
* `.github/workflows/audit.yml`: `composer audit` on every push and pull request, and every day. Leave it out of your required checks.
