<?php

passthru(__DIR__ . '/../../../vendor/bin/dr deploy', $status);

if ($status !== 0) {
  echo "dr deploy failed with exit code $status.\n";
  exit(1);
}
