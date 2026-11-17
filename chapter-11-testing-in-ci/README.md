# Chapter 11: Testing in CI

* `.github/workflows/cicd.yml`: the workflow with the test job added, and its environment variables. The build job now saves its build for the test job.
* `examples/mariadb-service.yml`: the MariaDB service, for hosts that run it.
* `examples/settings.php-snippet.php` and `examples/settings.ci.php`: the CI database settings.
* `scripts/ci-install.php`: installs Drupal for the test job, since Drush 15 has no `site:install`. It calls Drupal's installer with the Minimal profile and a random admin account, against the database in `settings.ci.php`. Keep it at `scripts/ci-install.php` in your project, and change `web` if your docroot has another name.
* `examples/browser.yml`: ChromeDriver, for functional JavaScript tests.
* `examples/playwright.yml`: Playwright, before merge.
* `examples/production-database.yml`: testing against a sanitized copy of production, on Acquia. Needs the `ACLI_KEY` and `ACLI_SECRET` repository secrets.
* `examples/js-tests.yml`: a job that installs, builds, and runs JavaScript unit tests with `npm test`. Add it to the `jobs` in `cicd.yml`, and change `my_theme`.
