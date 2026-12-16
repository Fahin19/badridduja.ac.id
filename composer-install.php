<?php
putenv('COMPOSER_ROOT_VERSION=13.11.0');
chdir('C:/Users/PC/Downloads/pesantren-badridduja-kit/project');
$_SERVER['argv'] = ['composer', 'install', '--no-interaction', '--no-scripts', '--prefer-source', '-vvv'];
$_SERVER['argc'] = count($_SERVER['argv']);
require 'C:/Users/PC/.config/herd-lite/bin/composer.phar';
