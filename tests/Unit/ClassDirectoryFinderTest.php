<?php

use ExcelGrabber\ClassDirectoryFinder;

it('finds php files in directory', function () {
    $files = ClassDirectoryFinder::findPaths(__DIR__ . '/../../app/Commands');

    expect($files)
        ->toBeArray()
        ->not->toBeEmpty();

    foreach ($files as $file) {
        expect($file)->toEndWith('.php');
    }
});

it('converts file paths to class names', function () {
    $classes = ClassDirectoryFinder::findClasses(
        __DIR__ . '/../../app/Commands',
        'ExcelGrabber'
    );

    expect($classes)
        ->toBeArray()
        ->not->toBeEmpty();

    foreach ($classes as $class) {
        expect($class)->toContain('ExcelGrabber\\Commands\\');
    }
});
