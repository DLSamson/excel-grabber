<?php

use ExcelGrabber\Domains\ExcelGrabber\Actions\RenderCellsAsJsonAction;

beforeEach(function () {
    $this->action = new RenderCellsAsJsonAction();
});

it('renders cells as json string', function () {
    $cells = [
        ['Name', 'Age'],
        ['John', '30'],
        ['Jane', '25'],
    ];

    $json = $this->action->execute($cells);

    expect($json)
        ->toBeString()
        ->toContain('Name')
        ->toContain('John');
});

it('produces valid json', function () {
    $cells = [['test' => 'value']];

    $json = $this->action->execute($cells);

    expect(json_decode($json))->not->toBeNull();
});

it('preserves unicode characters', function () {
    $cells = [['Привет', 'мир']];

    $json = $this->action->execute($cells);

    expect($json)
        ->toContain('Привет')
        ->toContain('мир');
});
