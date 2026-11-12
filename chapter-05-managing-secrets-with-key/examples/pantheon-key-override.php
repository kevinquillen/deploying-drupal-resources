<?php

if (getenv('PANTHEON_ENVIRONMENT')) {
  $config['key.key.stripe']['key_provider'] = 'pantheon';
  $config['key.key.stripe']['key_provider_settings'] = [
    'secret_name' => 'stripe_api_key',
    'base64_encoded' => FALSE,
  ];
}
