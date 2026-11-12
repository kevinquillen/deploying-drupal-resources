# Chapter 13: Releasing

* `.releaserc.json`: the semantic-release configuration.
* `.github/workflows/release.yml`: the release workflow. Run it by hand from the Actions tab, on `main` for a release or a release branch for a preview. Needs the same `HOST_*` secret and variables as Chapter 12. The Confluence step is optional, and only runs when the `CONFLUENCE_SPACE_ID` variable is set.
* `examples/deploy-host-builds.yml`: the deploy job for hosts that build the site themselves. Replace the deploy job in `release.yml` with it.
* `examples/pantheon-dev.yml`: Pantheon only. A step for that deploy job, after the push, that moves Pantheon's `master` to the release, so it reaches Dev, ready to promote.
* `examples/upsun-production.yml`: Upsun only. A step for that deploy job that stages each release from `main` on Upsun's production environment, where it waits until someone deploys it.
