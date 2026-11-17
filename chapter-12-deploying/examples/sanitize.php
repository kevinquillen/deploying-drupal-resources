<?php

// Never sanitize Live. It holds the only real copy.
if (getenv('PANTHEON_ENVIRONMENT') === 'live') {
  exit(0);
}

passthru(__DIR__ . '/../../../vendor/bin/dr sql:sanitize -n');
