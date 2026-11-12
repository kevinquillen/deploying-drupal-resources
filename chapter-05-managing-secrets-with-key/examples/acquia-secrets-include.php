<?php

$env = $_ENV['AH_SITE_ENVIRONMENT'] ?? '';
$group = $_ENV['AH_SITE_GROUP'] ?? '';
$secrets = "/mnt/gfs/$group.$env/nobackup"
  . '/secrets.settings.php';

if ($env && file_exists($secrets)) {
  require $secrets;
}
