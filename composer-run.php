<?php
putenv('COMPOSER_ROOT_VERSION=12.0.0');
$_SERVER['argv'] = [
    'composer',
    'create-project',
    'laravel/laravel',
    'C:/Users/PC/Downloads/pesantren-badridduja-kit/project',
    '--prefer-dist',
    '--no-interaction',
    '--no-scripts',
];
$_SERVER['argc'] = count($_SERVER['argv']);
require 'C:/Users/PC/.config/herd-lite/bin/composer.phar';
