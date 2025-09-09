#!/usr/bin/env bash
sudo pecl install mongodb
sudo mkdir -p /etc/php.d/
sudo echo "extension=mongodb.so" | sudo tee /etc/php.d/99-mongodb.ini
cd /var/app/staging
sudo /usr/bin/composer.phar install --no-dev --no-interaction --ignore-platform-req=ext-mongodb