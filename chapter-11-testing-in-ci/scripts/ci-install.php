<?php

$class_loader = require __DIR__ . '/../vendor/autoload.php';
chdir(__DIR__ . '/../web');
require_once 'core/includes/install.core.inc';

$name = 'ci-' . bin2hex(random_bytes(4));
$mail = $name . '@ci.invalid';
$pass = bin2hex(random_bytes(16));

install_drupal($class_loader, [
  'parameters' => ['profile' => 'minimal', 'langcode' => 'en'],
  'forms' => [
    'install_configure_form' => [
      'site_name' => 'CI',
      'site_mail' => $mail,
      'account' => [
        'name' => $name,
        'mail' => $mail,
        'pass' => ['pass1' => $pass, 'pass2' => $pass],
      ],
    ],
  ],
]);
