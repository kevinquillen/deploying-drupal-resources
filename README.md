# Deploying Drupal: Companion Code

The GitHub Actions workflows, shell scripts, and configuration files from
*Deploying Drupal*, by Kevin Quillen, in their finished form. Copy what you
need instead of typing it out.

Each chapter has a folder of its own, holding that chapter's files at the path
they take in a Drupal project, so `chapter-10-building-in-ci/.github/workflows/cicd.yml`
goes in your project as `.github/workflows/cicd.yml`. The README in each folder
says what every file does, and what it needs.

These are files to copy into your own project, not a project you can install
on its own. There's no Drupal code here: no `composer.json`, no modules, and no
tests. Those come from your own project and the steps in the book.

A few things to know:

* The book assumes Drupal 12, PHP 8.5, and a `web` docroot. On Acquia, your
  docroot is `docroot`, so change `web` where a file uses it.
* A file used in more than one chapter appears in each of them, in its
  finished form. `cicd.yml` is the exception: it grows over Chapters 10 to 12,
  and each of those folders has it as it stands at the end of that chapter.
* Placeholders like `my_theme`, `my-org`, and `example.com` are yours to
  change.

## Chapters

* [Chapter 1: Deploying DDEV](chapter-01-deploying-ddev/)
* [Chapter 4: Creating the Project](chapter-04-creating-the-project/)
* [Chapter 5: Managing Secrets with Key](chapter-05-managing-secrets-with-key/)
* [Chapter 6: Linting, Analyzing, and Building](chapter-06-linting-analyzing-and-building/)
* [Chapter 7: Testing](chapter-07-testing/)
* [Chapter 8: Branches, Commits, and Releases](chapter-08-branches-commits-and-releases/)
* [Chapter 9: Setting Up GitHub](chapter-09-setting-up-github/)
* [Chapter 10: Building in CI](chapter-10-building-in-ci/)
* [Chapter 11: Testing in CI](chapter-11-testing-in-ci/)
* [Chapter 12: Deploying](chapter-12-deploying/)
* [Chapter 13: Releasing](chapter-13-releasing/)
* [Chapter 14: Smoke Testing Production](chapter-14-smoke-testing-production/)
* [Chapter 15: Staying Up to Date](chapter-15-staying-up-to-date/)
* [Chapter 16: Automating SSL Certificates](chapter-16-automating-ssl-certificates/)

## License

MIT. See `LICENSE`.
