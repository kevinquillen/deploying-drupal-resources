<?php

if (getenv('PLATFORM_ENVIRONMENT')) {
  $config['key.key.stripe']['key_provider'] = 'env';
  $config['key.key.stripe']['key_provider_settings'] = [
    'env_variable' => 'STRIPE_API_KEY',
    'strip_line_breaks' => TRUE,
  ];
}
