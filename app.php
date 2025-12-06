<?php

use DI\ContainerBuilder;
use ExcelGrabber\App;

require 'vendor/autoload.php';

try {
    ini_set('memory_limit', '-1');
    ini_set('max_execution_time', '-1');
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);

    define('ROOT_DIR', __DIR__);
    define('CONFIG_DIR', ROOT_DIR . '/config');
    define('INPUT_DIR', ROOT_DIR . '/public/input');
    define('OUTPUT_DIR', ROOT_DIR . '/public/output');
    define('RESOURCES_DIR', ROOT_DIR . '/resources');
    define('TEMPLATES_DIR', RESOURCES_DIR . '/templates');

    $builder = new ContainerBuilder();
    $builder->useAutowiring(true);
    $builder->useAttributes(false);
    $builder->addDefinitions(require CONFIG_DIR . '/di.php');
    $container = $builder->build();

    $app = new App($container);
    $container->call([$app, 'run']);
} catch(Throwable $e) {
    dd($e);
}