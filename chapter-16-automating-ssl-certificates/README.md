# Chapter 16: Automating SSL Certificates

For Acquia, or any host that doesn't renew certificates for you. On Pantheon and Upsun, skip the certificate files. The HTTPS redirect is for Acquia and your own server.

* `.github/workflows/acquia-ssl-renew.yml`: the reusable workflow that renews each environment's Let's Encrypt certificate and installs it on Acquia. Keep one copy in a shared repository if several projects use it.
* `.github/workflows/ssl-renew.yml`: runs it every Monday, or by hand with `environment`, `force`, and `dry_run`.
* `assets/scaffold/htaccess-prepend.txt`: the rewrite rules that go at the top of `.htaccess`: one serves challenge files from `sites/default/files/acme-challenge`, the other sends plain HTTP to HTTPS. If you skip the certificate workflow, keep only the second.
* `examples/composer-scaffold.json`: the `extra.drupal-scaffold` entry in `composer.json` that puts the rule at the top of `.htaccess`.
* `.github/workflows/server-ssl-renew.yml`: the same workflow for a server you manage yourself. It reads expiry dates from the site, and installs the certificate over SSH with `install-cert`. Point `uses` in `ssl-renew.yml` at it.
* `examples/nginx-acme-challenge.conf`: the nginx `location` that serves challenge files, in place of the rewrite rule.
* `examples/nginx-https.conf`: the nginx `server` block for plain HTTP, which answers challenges and redirects everything else to HTTPS.
* `examples/install-cert`: goes in `/usr/local/bin` on the server, owned by root. Installs the certificate the workflow sends on standard input and reloads nginx, and puts the previous files back if nginx rejects the new ones.
* `examples/sudoers`: the line that lets `deploy` run `install-cert`, and nothing else, as root.
* `.ddev/commands/host/ssl-setup`: `ddev ssl-setup`, which reads your Acquia application with Acquia CLI and sets every GitHub Environment, variable, and secret the workflow needs. Make it executable. Needs `gh` logged in and `jq`. Not printed in the book.
