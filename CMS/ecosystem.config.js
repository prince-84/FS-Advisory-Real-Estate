module.exports = {
  apps: [
    {
      name: 'fs-cms',
      script: 'server.js',
      instances: 1,
      exec_mode: 'fork',
      autorestart: true,
      watch: false,
      max_memory_restart: '500M',
      env: {
        NODE_ENV: 'production',
        PORT: 3008,
        NEXT_PUBLIC_API_URL: 'https://panel.fsadvisory.ae',
        NEXT_PUBLIC_FRONTEND_URL: 'https://fsadvisory.ae',
      },
    },
  ],
};
