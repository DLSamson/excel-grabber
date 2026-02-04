<?php

use ExcelGrabber\Domains\ExcelGrabber\Actions\SaveRenderToFileAction;

beforeEach(function () {
    $this->action = new SaveRenderToFileAction();
});

it('saves content to file', function () {
    $content = 'test content';
    $path = temp_path('test.txt');

    $this->action->execute($content, $path);

    expect(file_get_contents($path))->toBe($content);
});

it('creates directory if not exists', function () {
    $content = 'test';
    $path = temp_path('nested/dir/test.txt');

    $this->action->execute($content, $path);

    expect(file_exists($path))->toBeTrue();
});

it('overwrites existing file', function () {
    $path = temp_path('test.txt');
    file_put_contents($path, 'old');

    $this->action->execute('new', $path);

    expect(file_get_contents($path))->toBe('new');
});
