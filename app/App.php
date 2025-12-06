<?php

namespace ExcelGrabber;

use Psr\Container\ContainerInterface;
use Symfony\Component\Console\Application;

final class App extends Application {
    public function __construct(ContainerInterface $container) {
        parent::__construct("ExcelGrabber", "1.0.0");
        $this->loadClassCommands($container);
    }

    private function loadClassCommands(ContainerInterface $container): void
    {
        $classes = ClassDirectoryFinder::findClasses(__DIR__.'/Commands/');
        $classObjects = array_map(fn(string $class) => $container->get($class), $classes);
        $this->addCommands($classObjects);
    }
}