# Chapter 4: Creating the Project

* `.ddev/config.yaml`: DDEV's defaults for a Drupal 12 project. Change `php_version`, `webserver_type`, and `database` to match your host. On Acquia, set `docroot` to `docroot`.
* `.gitignore`: what stays out of the repository.

Done with commands or one-line edits, so not included here:

* The scaffold and `installer-paths` changes in `composer.json`, for a `docroot` docroot.
* `$settings['config_sync_directory'] = '../config/sync';` at the bottom of `web/sites/default/settings.php`.
* Leaving `robots.txt` out of scaffolding, with `ddev composer config`, and installing the RobotsTxt module.
