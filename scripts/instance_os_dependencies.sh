#!/bin/bash

echo "Installing OS dependencies for Laravel..."

sudo apt update -y

# PHP + extensions
sudo apt install -y php php-cli php-fpm php-mbstring php-xml php-curl php-zip unzip curl git

# Composer (dependency manager PHP)
if ! command -v composer &> /dev/null
then
    echo "Installing Composer..."
    curl -sS https://getcomposer.org/installer | php
    sudo mv composer.phar /usr/local/bin/composer
fi

echo "OS dependencies installed."