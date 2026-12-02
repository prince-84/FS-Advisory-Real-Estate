module.exports = {
  apps: [
    {
      name: 'fs-frontend',
      script: 'server.js',
      instances: 1, // Agar VPS pe multiple cores hain to 'max' bhi rakh sakte hain
      exec_mode: 'fork', // cluster ya fork
      autorestart: true,
      watch: false,
      max_memory_restart: '500M',
      env: {
        NODE_ENV: 'production',
        PORT: 3000,
        HOSTNAME: '0.0.0.0',
        NEXT_PUBLIC_API_URL: 'https://panel.fsadvisory.ae',
        NEXT_PUBLIC_SITE_URL: 'https://fsadvisory.ae',
      },
    },
  ],
};
