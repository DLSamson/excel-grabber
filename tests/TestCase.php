<?php

namespace Tests;

use DI\Container;
use DI\ContainerBuilder;
use PHPUnit\Framework\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected Container $container;

    protected function setUp(): void
    {
        parent::setUp();

        if (!defined('ROOT_DIR')) {
            define('ROOT_DIR', dirname(__DIR__));
            define('CONFIG_DIR', ROOT_DIR . '/config');
            define('INPUT_DIR', __DIR__ . '/fixtures/input');
            define('OUTPUT_DIR', __DIR__ . '/temp/output');
            define('RESOURCES_DIR', ROOT_DIR . '/resources');
            define('TEMPLATES_DIR', __DIR__ . '/fixtures/templates');
        }

        $this->container = $this->createContainer();
    }

    protected function createContainer(): Container
    {
        $builder = new ContainerBuilder();
        $builder->useAutowiring(true);
        $builder->useAttributes(false);
        $builder->addDefinitions(require CONFIG_DIR . '/di.php');

        return $builder->build();
    }

    protected function get(string $class): mixed
    {
        return $this->container->get($class);
    }
}
