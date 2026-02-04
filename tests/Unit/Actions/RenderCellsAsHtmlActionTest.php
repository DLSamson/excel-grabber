<?php

use ExcelGrabber\Domains\ExcelGrabber\Actions\RenderCellsAsHtmlAction;
use ExcelGrabber\Domains\ExcelGrabber\Enums\RenderVia;
use Fenom;

beforeEach(function () {
    $fenom = Fenom::factory(TEMPLATES_DIR);
    $this->action = new RenderCellsAsHtmlAction($fenom, RenderVia::Php);
});

it('renders cells using php template', function () {
    $cells = [
        ['Name', 'Age'],
        ['John', '30'],
    ];

    $html = $this->action->execute($cells, 'default');

    expect($html)
        ->toBeString()
        ->toContain('John');
});

it('throws exception for non-existent template', function () {
    $cells = [['test']];

    $this->action->execute($cells, 'non_existent_template');
})->throws(RuntimeException::class, 'Couldn\'t resolve template file');

it('validates template before rendering', function () {
    $cells = [['test']];

    expect(fn() => $this->action->validateTemplate('non_existent'))
        ->toThrow(RuntimeException::class);
});
