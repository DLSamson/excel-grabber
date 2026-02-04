<?php

use ExcelGrabber\Commands\GrabExcelCommand;
use ExcelGrabber\Domains\ExcelGrabber\Actions\ExtractCellsFromFileAction;
use ExcelGrabber\Domains\ExcelGrabber\Actions\RenderCellsAsHtmlAction;
use ExcelGrabber\Domains\ExcelGrabber\Actions\RenderCellsAsJsonAction;
use ExcelGrabber\Domains\ExcelGrabber\Actions\ResolveTemplateFileNameForExcelFile;
use ExcelGrabber\Domains\ExcelGrabber\Actions\SaveRenderToFileAction;

beforeEach(function () {
    $this->command = new GrabExcelCommand(
        new ExtractCellsFromFileAction(),
        new RenderCellsAsJsonAction(),
        new ResolveTemplateFileNameForExcelFile(),
        $this->get(RenderCellsAsHtmlAction::class),
        new SaveRenderToFileAction(),
    );
});

it('validates render option correctly', function (string $option, bool $shouldPass) {
    if ($shouldPass) {
        expect(fn() => $this->command->validateRenderOption($option))
            ->not->toThrow(RuntimeException::class);
    } else {
        expect(fn() => $this->command->validateRenderOption($option))
            ->toThrow(RuntimeException::class);
    }
})->with([
    ['json', true],
    ['html', true],
    ['both', true],
    ['invalid', false],
    ['xml', false],
]);

it('determines working mode for file', function () {
    $testFile = fixtures_path('input/test.xlsx');
    touch($testFile);

    $mode = $this->command->getWorkingMode($testFile);

    expect($mode)->toBe('file');
});

it('determines working mode for directory', function () {
    $mode = $this->command->getWorkingMode(fixtures_path('input'));

    expect($mode)->toBe('dir');
});

it('throws exception for non-existent path', function () {
    $this->command->getWorkingMode('/non/existent/path');
})->throws(Exception::class, "Couldn't resolve file or a directory");

it('resolves real path for null input', function () {
    $method = new ReflectionMethod($this->command, 'resolveRealPathForProcessing');
    $method->setAccessible(true);

    $path = $method->invoke($this->command, null);

    expect($path)->toBe(INPUT_DIR);
});

it('resolves real path for directory', function () {
    $method = new ReflectionMethod($this->command, 'resolveRealPathForProcessing');
    $method->setAccessible(true);

    $dir = fixtures_path('input');
    $path = $method->invoke($this->command, $dir);

    expect($path)->toBe($dir);
});

it('resolves real path for filename in input dir', function () {
    $method = new ReflectionMethod($this->command, 'resolveRealPathForProcessing');
    $method->setAccessible(true);

    $testFile = 'test.xlsx';
    $fullPath = INPUT_DIR . "/$testFile";
    touch($fullPath);

    $path = $method->invoke($this->command, $testFile);

    expect($path)->toBe($fullPath);
});

it('throws runtime exception for invalid path', function () {
    $method = new ReflectionMethod($this->command, 'resolveRealPathForProcessing');
    $method->setAccessible(true);

    $method->invoke($this->command, 'definitely_not_existing_file.xlsx');
})->throws(RuntimeException::class, 'Could not determine the file path');
