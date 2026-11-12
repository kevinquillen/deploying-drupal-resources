<?php

use Symfony\Component\Yaml\Yaml;

$databases['default']['default'] = [
  'driver' => 'mysql',
  'host' => getenv('DB_HOST'),
  'port' => getenv('DB_PORT'),
  'database' => getenv('DB_NAME'),
  'username' => getenv('DB_USER'),
  'password' => getenv('DB_PASSWORD'),
];

$settings['hash_salt'] = 'github-actions';

$mail_file = $app_root . '/'
  . $settings['config_sync_directory'] . '/system.mail.yml';

if (is_file($mail_file)) {
  $mail = Yaml::parseFile($mail_file);

  foreach (array_keys($mail['interface'] ?? []) as $key) {
    $config['system.mail']['interface'][$key] =
      'test_mail_collector';
  }
}

$config['system.mail']['interface']['default'] =
  'test_mail_collector';
