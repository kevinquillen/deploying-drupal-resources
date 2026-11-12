# Chapter 10: Building in CI

* `.github/workflows/pr-title.yml`: the pull request title check.
* `.github/workflows/branch-name.yml`: the branch name check. Optional.
* `.github/actions/setup/action.yml`: the composite action that sets up PHP and Composer.
* `.github/workflows/cicd.yml`: the build, with PHP 8.5 and 8.6, as it stands at the end of Chapter 10.
* `.github/workflows/npm-platform.yml` and `.nvmrc`: the npm check on Ubuntu, macOS, and Windows. Optional. It does nothing until you set the `NPM_PACKAGE_DIRECTORY` repository variable.
* `examples/cicd-theme-job.yml`: the simpler theme build, for teams that only run npm in DDEV. Add it to the `jobs` in `cicd.yml`, and change `my_theme`.

Make each check required in your rulesets only after it has run once.
