<?php

if (getenv('GITHUB_ACTIONS') === 'true') {
  include $app_root . '/' . $site_path . '/settings.ci.php';
}
