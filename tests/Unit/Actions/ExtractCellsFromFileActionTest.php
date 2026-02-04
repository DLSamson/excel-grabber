<?php

use ExcelGrabber\Domains\ExcelGrabber\Actions\ExtractCellsFromFileAction;

beforeEach(function () {
    $this->action = new ExtractCellsFromFileAction();
});

it('extracts cells from excel file', function () {
    $file = fixtures_path('input/test.xlsx');

    $cells = $this->action->execute($file);

    expect($cells)
        ->toBeArray()
        ->not->toBeEmpty();
});

it('returns array of arrays', function () {
    $file = fixtures_path('input/test.xlsx');

    $cells = $this->action->execute($file);

    expect($cells[0])->toBeArray();
});

it('throws exception for non-existent file', function () {
    $this->action->execute('non-existent.xlsx');
})->throws(Exception::class);
