<?php

use ExcelGrabber\RecursiveFileFinder;

it('finds all files in directory', function () {
    $files = RecursiveFileFinder::findPaths(fixtures_path('input'));

    expect($files)
        ->toBeArray()
        ->not->toBeEmpty();
});

it('finds only excel files', function () {
    $files = RecursiveFileFinder::findExcelFiles(fixtures_path('input'));

    foreach ($files as $file) {
        expect($file)->toMatch('/\.(xlsx|xls|csv|xml|ods)$/i');
    }
});

it('returns empty array for non-existent directory', function () {
    $files = RecursiveFileFinder::findPaths('/non/existent/path');

    expect($files)->toBeArray()->toBeEmpty();
})->skip('RecursiveDirectoryIterator throws exception, need to handle it');
