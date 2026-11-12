# Chapter 5: Managing Secrets with Key

* `.gitignore`: the `/keys/` line keeps the keys on your own machine out of the repository. `/acquia-files/` is only needed if you mirror Acquia's path locally.
* `examples/acquia-secrets-include.php`: the end of `settings.php` on Acquia, which includes the environment's `nobackup/secrets.settings.php` for secrets `settings.php` needs itself.
* `examples/pantheon-key-override.php` and `examples/upsun-key-override.php`: the key overrides for Pantheon and Upsun. Add the one for your host to `settings.php`, and change `stripe` to your key's name. Pantheon's needs the Pantheon Secrets module.
* `examples/server-key-override.php`: the key override for your own server. Add it to the settings file outside the site, like `/etc/drupal/settings.php`.

The example Key provider is module code, so it's printed in the book but not included here.
