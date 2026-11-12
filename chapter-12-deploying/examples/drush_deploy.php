<?php

passthru('drush deploy -y', $status);

if ($status !== 0) {
  echo "drush deploy failed with exit code $status.\n";
  exit(1);
}
