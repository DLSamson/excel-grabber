<?php

use ExcelGrabber\Domains\ExcelGrabber\Actions\ResolveTemplateFileNameForExcelFile;

beforeEach(function () {
    $this->action = new ResolveTemplateFileNameForExcelFile();
});

it('returns default template when file specific template not found', function () {
    $filename = INPUT_DIR . '/test.xlsx';
    $default = 'default';

    $template = $this->action->execute($filename, $default);

    expect($template)->toBe($default);
});

it('resolves template from file name if exists', function () {
    $templatePath = TEMPLATES_DIR . '/custom_template.tpl';
    touch($templatePath);

    $filename = INPUT_DIR . '/custom_template.xlsx';
    $result = $this->action->execute($filename, 'default');

    expect($result)->toContain('custom_template');

    unlink($templatePath);
});
