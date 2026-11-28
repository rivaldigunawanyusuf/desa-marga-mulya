const path = require('path');

module.exports = {
  apps: [
    {
      name: 'desa-marga-mulya',
      cwd: path.join(__dirname, 'public'),
      script: 'php',
      args: '-d expose_php=0 -d upload_max_filesize=20M -d post_max_size=22M -d memory_limit=256M -S 127.0.0.1:24831 ../server.php',
      interpreter: 'none',
      instances: 1,
      autorestart: true,
      watch: false,
      max_memory_restart: '350M',
      env: {
        APP_ENV: 'production',
        PHP_CLI_SERVER_WORKERS: '4',
      },
    },
  ],
};
