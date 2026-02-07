#!/bin/bash

set -e

git config --global --add safe.directory /app

composer install
composer update

source /root/.nvm/nvm.sh \
    && npm install --save-dev chokidar \
    && npm install \
    && npm update

php artisan migrate
php artisan db:seed

npm run build
php artisan optimize:clear

php artisan serve --host=0.0.0.0 --port=8000
