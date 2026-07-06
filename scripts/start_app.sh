#!/bin/bash

echo "Starting Laravel app..."

sudo systemctl restart php8.2-fpm
sudo systemctl restart nginx