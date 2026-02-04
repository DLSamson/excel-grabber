<?php

use Symfony\Component\Console\Application;
use Symfony\Component\Console\Tester\CommandTester;
use ExcelGrabber\Commands\GrabExcelCommand;

beforeEach(function () {
    $this->application = new Application();
    $this->command = $this->get(GrabExcelCommand::class);
    $this->application->add($this->command);
});

it('processes single excel file to json', function () {
    $inputFile = fixtures_path('input/test.xlsx');
    $outputFile = temp_path('output/json/test.json');

    $commandTester = new CommandTester($this->command);
    $commandTester->execute([
        '--file' => $inputFile,
        '--render' => 'json',
    ]);

    expect($outputFile)->toBeFile();
    expect(json_decode(file_get_contents($outputFile)))->not->toBeNull();

    expect($commandTester->getStatusCode())->toBe(0);
});

it('processes single excel file to html', function () {
    $inputFile = fixtures_path('input/test.xlsx');

    $commandTester = new CommandTester($this->command);
    $commandTester->execute([
        '--file' => $inputFile,
        '--render' => 'html',
    ]);

    expect($commandTester->getStatusCode())->toBe(0);
    expect($commandTester->getDisplay())->toContain('Grabbing file');
});

it('processes all files in directory', function () {
    $commandTester = new CommandTester($this->command);
    $commandTester->execute([
        '--render' => 'both',
    ]);

    expect($commandTester->getStatusCode())->toBe(0);
    expect($commandTester->getDisplay())->toContain('Grabbing all files');
});

it('uses custom template', function () {
    $inputFile = fixtures_path('input/test.xlsx');

    $commandTester = new CommandTester($this->command);
    $commandTester->execute([
        '--file' => $inputFile,
        '--template' => 'custom',
        '--render' => 'html',
    ]);

    expect($commandTester->getStatusCode())->toBe(0);
});
