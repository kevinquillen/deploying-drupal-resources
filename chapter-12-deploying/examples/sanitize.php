<?php

// Never sanitize Live. It holds the only real copy.
if (getenv('PANTHEON_ENVIRONMENT') === 'live') {
  exit(0);
}

passthru('drush sql:sanitize -y');
