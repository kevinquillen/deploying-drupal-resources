<?php

/**
 * Asks GitHub to run the smoke tests after a deployment
 * to Live.
 */

if ($_ENV['PANTHEON_ENVIRONMENT'] !== 'live') {
  return;
}

$repository = 'owner/repo';
$token = pantheon_get_secret('github_dispatch_token');

$curl = curl_init(
  "https://api.github.com/repos/$repository/dispatches"
);
curl_setopt_array($curl, [
  CURLOPT_POST => TRUE,
  CURLOPT_POSTFIELDS => '{"event_type": "smoke"}',
  CURLOPT_HTTPHEADER => [
    'Accept: application/vnd.github+json',
    'Authorization: Bearer ' . $token,
    'User-Agent: pantheon-quicksilver',
  ],
  CURLOPT_RETURNTRANSFER => TRUE,
  CURLOPT_TIMEOUT => 30,
]);
curl_exec($curl);

$status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);

if ($status !== 204) {
  echo "Could not request smoke tests: HTTP $status.\n";
}
