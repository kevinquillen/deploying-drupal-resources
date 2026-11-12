# Chapter 1: Deploying DDEV

* `.ddev/hooks/pre-start/init`: checks the project name and copies the git hooks in `.ddev/git/hooks` into `.git/hooks` every time the project starts. Make it executable.
* `.ddev/config.yaml`: the `hooks:` block wires it up.
