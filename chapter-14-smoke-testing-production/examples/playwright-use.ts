  use: {
    baseURL:
      process.env.BASE_URL ??
      process.env.DDEV_PRIMARY_URL ??
      'https://my-project.ddev.site',
    trace: 'on-first-retry',
    ignoreHTTPSErrors: !process.env.BASE_URL,
  },
